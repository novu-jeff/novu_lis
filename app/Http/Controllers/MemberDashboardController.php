<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MemberDocument;
use App\Models\SessionMeeting;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MemberDashboardController extends Controller
{
    public function index()
    {
        $documents = MemberDocument::where(
            'member_account_id',
            auth('member')->id()
        )->latest()->get();

        // Supply upcoming sessions to the Councilor Dashboard view.
        $upcomingSessions = SessionMeeting::where('status', 'upcoming')
            ->whereDate('session_date', '>=', now()->toDateString())
            ->orderBy('session_date')
            ->orderBy('start_time')
            ->limit(5)
            ->get();

        $activeVote = null;
        $votingHistory = collect();

        $token = session('cms_member_token');
        $cmsApiUrl = rtrim(
            config('services.cms.api_url'),
            '/'
        );

        if ($token) {
            try {
                $activeResponse = Http::acceptJson()
                    ->withToken($token)
                    ->timeout(10)
                    ->get($cmsApiUrl . '/member/active-vote');

                if ($activeResponse->successful()) {
                    $activeVote = $activeResponse->json('vote');

                    if ($activeVote) {
                        $activeVote['has_voted'] =
                            $activeResponse->json('has_voted', false);
                    }
                }

                $historyResponse = Http::acceptJson()
                    ->withToken($token)
                    ->timeout(10)
                    ->get($cmsApiUrl . '/member/voting-history');

                if ($historyResponse->successful()) {
                    $votingHistory = collect(
                        $historyResponse->json('voting_history', [])
                    );
                }
            } catch (\Throwable $e) {
                report($e);
            }
        }    

        return view('members.dashboard', compact(
            'documents',
            'upcomingSessions',
            'activeVote',
            'votingHistory'
        ));
    }

    public function edit($id)
    {
        $document = MemberDocument::where('id', $id)
            ->where('member_account_id', auth('member')->id())
            ->firstOrFail();

        return view('members.document-edit', compact('document'));
    }

    public function update(Request $request, $id)
    {
        $document = MemberDocument::where('id', $id)
            ->where('member_account_id', auth('member')->id())
            ->firstOrFail();

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'nullable|mimes:pdf|max:10240',
        ]);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
        ];

        if ($request->hasFile('file')) {
            \Storage::disk('public')->delete($document->file_path);

            $file = $request->file('file');
            $path = $file->store('member-documents', 'public');

            $data['file_name'] = $file->getClientOriginalName();
            $data['file_path'] = $path;
        }

        $document->update($data);

        return redirect()->route('members.dashboard')
            ->with('success', 'Document updated successfully.');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'required|mimes:pdf|max:10240',
        ]);

        $file = $request->file('file');
        $path = $file->store('member-documents', 'public');

        MemberDocument::create([
            'member_id' => auth('member')->user()->member_id,
            'member_account_id' => auth('member')->id(),
            'title' => $request->title,
            'description' => $request->description,
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'status' => 'draft'
        ]);

        return back()->with('success', 'Document uploaded successfully.');
    }

    public function destroy($id)
    {
        $document = MemberDocument::where('id', $id)
            ->where('member_account_id', auth('member')->id())
            ->firstOrFail();

        if (in_array($document->status, ['forwarded', 'approved', 'rejected'])) {
            return back()->with('error', 'Cannot delete forwarded document.');
        }

        \Storage::disk('public')->delete($document->file_path);
        $document->delete();

        return back()->with('success', 'Document deleted successfully.');
    }

    public function forward($id)
    {
        $document = MemberDocument::where('id', $id)
            ->where('member_account_id', auth('member')->id())
            ->firstOrFail();

        if ($document->status !== 'draft') {
            return back()->with('error', 'Document already forwarded.');
        }

        $document->update([
            'status' => 'forwarded'
        ]);

        

        $member = auth('member')->user();

        $response = Http::withToken(
            config('services.cms.internal_api_token')
        )->acceptJson()->post(
            rtrim(config('services.cms.api_url'), '/') .
                '/internal/lis/document-submitted',
            [
                'document_id' => $document->id,
                'title' => $document->title,
                'member_name' => auth('member')->user()->name,
                'document_url' => route('members.dashboard', [
                    'id' => $document->id,
                ]),
            ]
        );

        if (!$response->successful()) {
            Log::error('CMS Secretary notification failed', [
                'document_id' => $document->id,
                'status' => $response->status(),
                'response' => $response->body(),
            ]);
        }

        return back()->with('success', 'Document forwarded to SB Secretary.');
    }

    public function secureAction(Request $request)
    {
        $request->validate([
            'document_id' => 'required|exists:member_documents,id',
            'action' => 'required|in:delete,forward,view',
            'password' => 'required'
        ]);

        $user = auth('member')->user();

        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => false,
                'message' => 'Incorrect password.'
            ], 422);
        }

        $document = MemberDocument::where('id', $request->document_id)
            ->where('member_account_id', $user->id)
            ->firstOrFail();

        if ($request->action === 'delete') {
            if ($document->status !== 'draft') {
                return response()->json([
                    'status' => false,
                    'message' => 'Cannot delete forwarded document.'
                ], 422);
            }

            \Storage::disk('public')->delete($document->file_path);
            $document->delete();
        }

        if ($request->action === 'forward') {
            if ($document->status !== 'draft') {
                return response()->json([
                    'status' => false,
                    'message' => 'Already forwarded.'
                ], 422);
            }

            $document->update(['status' => 'forwarded']);

            $account = auth()->user();
            $member = $account->member;
            $memberName = $member?->name;

            $response = Http::withToken(
                config('services.cms.internal_api_token')
            )->acceptJson()->post(
                rtrim(config('services.cms.api_url'), '/') .
                    '/internal/lis/document-submitted',
                [
                    'document_id' => $document->id,
                    'title' => $document->title,
                    'member_name' => $memberName,
                    'document_url' => config('services.cms.cms_url'),
                ]
            );

            Log::info('CMS secureAction notification API response.', [
                'document_id' => $document->id,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            Log::info('LIS secureAction notification payload check.', [
                'document_id' => $document->id,
                'member_name' => $memberName,
            ]);

            Log::info('LIS authenticated user details.', [
            'user_id' => auth()->id(),
            'user_class' => get_class(auth()->user()),
            'user_data' => auth()->user()?->toArray(),
        ]);
        }

        if ($request->action === 'view') {
            return response()->json([
                'status' => true,
                'redirect' => asset('storage/'.$document->file_path)
            ]);
        }

        return response()->json([
            'status' => true,
            'message' => 'Action successful.'
        ]);
    }
}
