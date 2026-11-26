<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class MemberVotingController extends Controller
{
    private function cmsApiUrl(): string
    {
        return rtrim(config('services.cms.api_url'), '/');
    }

    private function cmsToken(): ?string
    {
        // This must be the CMS Sanctum token for the logged-in member.
        return session('cms_member_token');
    }

    public function index()
    {
        $token = $this->cmsToken();

        if (!$token) {
            return redirect()
                ->route('members.login')
                ->with('error', 'Please sign in again before accessing voting.');
        }

        try {
            $response = Http::acceptJson()
                ->withToken($token)
                ->timeout(10)
                ->get($this->cmsApiUrl() . '/member/active-vote');

            if ($response->status() === 401 || $response->status() === 403) {
                session()->forget('cms_member_token');

                return redirect()
                    ->route('members.login')
                    ->with('error', 'Your voting session has expired. Please sign in again.');
            }

            if (!$response->successful()) {
                return view('member.voting', [
                    'vote' => null,
                    'errorMessage' => 'Unable to retrieve voting information. Please try again.',
                ]);
            }

            return view('member.voting', [
                'vote' => $response->json('vote'),
                'errorMessage' => null,
            ]);
        } catch (\Throwable $e) {
            report($e);

            return view('member.voting', [
                'vote' => null,
                'errorMessage' => 'The voting service is temporarily unavailable.',
            ]);
        }
    }

    public function cast(Request $request)
    {
        $validated = $request->validate([
            'vote_id' => ['required', 'integer', 'min:1'],
            'choice' => ['required', 'in:yes,no,abstain'],
        ]);

        $token = $this->cmsToken();

        if (!$token) {
            return redirect()
                ->route('members.login')
                ->with('error', 'Please sign in again before voting.');
        }

        try {
            $response = Http::acceptJson()
                ->withToken($token)
                ->timeout(10)
                ->post(
                    $this->cmsApiUrl() . '/votes/' . $validated['vote_id'] . '/cast',
                    ['vote' => $validated['choice']]
                );

            if ($response->successful()) {
                return redirect()
                    ->route('member.voting.index')
                    ->with('success', $response->json('message', 'Your vote was submitted successfully.'));
            }

            if ($response->status() === 401) {
                session()->forget('cms_member_token');

                return redirect()
                    ->route('members.login')
                    ->with('error', 'Your voting session has expired. Please sign in again.');
            }

            $message = $response->json('message')
                ?? 'Your vote could not be submitted.';

            return redirect()
                ->route('member.voting.index')
                ->with('error', $message);
        } catch (\Throwable $e) {
            report($e);

            return redirect()
                ->route('member.voting.index')
                ->with('error', 'The voting service is temporarily unavailable. Please try again.');
        }
    }
}