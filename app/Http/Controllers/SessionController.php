<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SessionMeeting;
use App\Models\SessionDocument;
use App\Models\DocumentRemark;
use App\Models\SessionAgendaAction;
use App\Models\MemberDocument;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class SessionController extends Controller
{

    public function index()
    {
        // First query approved documents from the LIS database.
        $approvedDocumentIds = MemberDocument::query()
            ->where('status', 'approved')
            ->pluck('id');

        // Then query CMS agenda rows using those document IDs.
        $sessionIds = SessionDocument::query()
            ->whereIn('document_id', $approvedDocumentIds)
            ->distinct()
            ->pluck('session_id');

        $sessions = SessionMeeting::query()
            ->whereIn('id', $sessionIds)
            ->whereIn('status', [
                'upcoming',
                'ongoing',
                'completed',
                'cancelled',
            ])
            ->orderBy('session_date')
            ->get();

        return view('sessions.index', compact('sessions'));
    }

    public function agenda($id)
    {
        $session = SessionMeeting::findOrFail($id);

        $documents = $this->getApprovedAgendaDocuments($id);
        $committeeReports = $this->getCommitteeReportAgendaItems($id);

        $agendaItems = $documents
            ->map(function ($item) {
                $item->agenda_type = 'document';
                return $item;
            })
            ->concat($committeeReports)
            ->sortBy('agenda_order')
            ->values();

        return view('sessions.agenda', compact(
            'session',
            'documents',
            'agendaItems'
        ));
    }

    
    
    public function viewer($id)
{
    $session = SessionMeeting::findOrFail($id);

    $currentAgendaItemId = $session->current_agenda_item_id;
    $currentAgendaItemType = $session->current_agenda_item_type ?? 'document';

    $sessionStatus = strtolower((string) $session->status);

    $canViewAgenda = (
        $sessionStatus === 'ongoing'
        && !empty($currentAgendaItemId)
    ) || $sessionStatus === 'completed';

    $documents = $canViewAgenda
        ? $this->getApprovedAgendaDocuments($id)
        : collect();

    $committeeReports = $canViewAgenda
        ? $this->getCommitteeReportAgendaItems($id)
        : collect();

    $previousMinutes = $canViewAgenda
        ? $this->getPreviousMinutesAgendaItems($id)
        : collect();    

    $agendaItems = $documents
        ->map(function ($item) {
            $item->agenda_type = 'document';
            return $item;
        })
        ->concat($committeeReports)
        ->concat($previousMinutes)
        ->sortBy('agenda_order')
        ->values();

    $actionsByItem = SessionAgendaAction::query()
        ->where('session_id', $id)
        ->orderByDesc('acted_at')
        ->get()
        ->groupBy(function ($action) {
            return $action->committee_report_agenda_item_id
                ? 'committee_report:' . $action->committee_report_agenda_item_id
                : 'document:' . $action->session_document_id;
        });

    return view('sessions.viewer', compact(
        'session',
        'documents',
        'agendaItems',
        'actionsByItem',
        'currentAgendaItemId',
        'currentAgendaItemType'
    ));
}

    private function getPreviousMinutesAgendaItems($sessionId)
    {
        return DB::connection('cms_mysql')
            ->table('session_previous_minutes_agenda_items as a')
            ->join('session_meetings as previous_session', 'previous_session.id', '=', 'a.previous_session_id')
            ->where('a.session_id', $sessionId)
            ->where('previous_session.minutes_status', 'finalized')
            ->whereNotNull('previous_session.minutes_pdf_path')
            ->select([
                'a.id',
                'a.session_id',
                'a.agenda_order',
                'a.status',
                'previous_session.id as previous_session_id',
                'previous_session.title as previous_session_title',
                'previous_session.session_date as previous_session_date',
                'previous_session.minutes_pdf_path',
            ])
            ->orderBy('a.agenda_order')
            ->get()
            ->map(function ($item) {
                return (object) [
                    'id' => $item->id,
                    'session_id' => $item->session_id,
                    'agenda_order' => $item->agenda_order,
                    'status' => $item->status,
                    'agenda_type' => 'previous_minutes',
                    'document' => null,
                    'title' => 'Previous Minutes — ' . ($item->previous_session_title ?? 'Previous Session'),
                    'previous_session_id' => $item->previous_session_id,
                    'previous_session_date' => $item->previous_session_date,
                    'minutes_pdf_path' => $item->minutes_pdf_path,
                ];
            });
    }

    /**
     * Retrieve CMS agenda rows linked to approved LIS documents.
     */
    private function getApprovedAgendaDocuments($sessionId)
    {
        $approvedDocumentIds = MemberDocument::query()
            ->where('status', 'approved')
            ->pluck('id');

        return SessionDocument::query()
            ->where('session_id', $sessionId)
            ->whereIn('document_id', $approvedDocumentIds)
            ->with([
                'document.member',
                'document.documentRemarks' => function ($query) {
                    $query->whereNull('parent_id')
                        ->with([
                            'member.member',
                            'replies.member.member',
                        ]);
                },
            ])
            ->orderBy('agenda_order')
            ->get();
    }

    /**
         * Retrieve committee reports added to the session agenda.
         */
        private function getCommitteeReportAgendaItems($sessionId)
        {
            return DB::connection('cms_mysql')
                ->table('committee_report_agenda_items as a')
                ->join('committee_referrals as r', 'r.id', '=', 'a.committee_referral_id')
                ->join('standing_comittee as c', 'c.id', '=', 'r.committee_id')
                ->join('session_documents as sd', 'sd.id', '=', 'r.session_document_id')
                ->select([
                    'a.id',
                    'a.session_id',
                    'a.agenda_order',
                    'a.status',
                    'r.id as referral_id',
                    'r.recommendation',
                    'r.report_file_path',
                    'r.report_submitted_at',
                    'c.name as committee_name',
                    'sd.document_id',
                ])
                ->where('a.session_id', $sessionId)
                ->whereNotNull('r.report_file_path')
                ->orderBy('a.agenda_order')
                ->get()
                ->map(function ($item) {
                    $document = MemberDocument::find($item->document_id);

                    return (object) [
                        'id' => $item->id,
                        'session_id' => $item->session_id,
                        'agenda_order' => $item->agenda_order,
                        'status' => $item->status,
                        'agenda_type' => 'committee_report',
                        'document' => $document,
                        'committee_name' => $item->committee_name,
                        'recommendation' => $item->recommendation,
                        'report_file_path' => $item->report_file_path,
                        'referral_id' => $item->referral_id,
                        'report_submitted_at' => $item->report_submitted_at,
                    ];
                });
        }

        public function committeeReportPdf($id, $agendaItemId)
        {
            $agendaItem = DB::connection('cms_mysql')
                ->table('committee_report_agenda_items as a')
                ->join('committee_referrals as r', 'r.id', '=', 'a.committee_referral_id')
                ->where('a.id', $agendaItemId)
                ->where('a.session_id', $id)
                ->whereNotNull('r.report_file_path')
                ->select('r.report_file_path', 'r.id as referral_id')
                ->first();

            abort_unless($agendaItem, 404);

            $session = SessionMeeting::findOrFail($id);

            abort_unless(
                $session->status === 'ongoing' || $session->status === 'completed',
                403
            );

            $disk = Storage::disk('cms_private');

            abort_unless(
                $disk->exists($agendaItem->report_file_path),
                404,
                'Committee report not found.'
            );

            return response()->file(
                $disk->path($agendaItem->report_file_path),
                [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'inline; filename="committee-report-' . $agendaItem->referral_id . '.pdf"',
                    'X-Content-Type-Options' => 'nosniff',
                ]
            );
        }
    public function previousMinutesPdf($id, $agendaItemId)
    {
        $agendaItem = DB::connection('cms_mysql')
            ->table('session_previous_minutes_agenda_items as a')
            ->join(
                'session_meetings as previous_session',
                'previous_session.id',
                '=',
                'a.previous_session_id'
            )
            ->where('a.id', $agendaItemId)
            ->where('a.session_id', $id)
            ->where('previous_session.minutes_status', 'finalized')
            ->whereNotNull('previous_session.minutes_pdf_path')
            ->select([
                'a.id',
                'a.previous_session_id',
                'previous_session.minutes_pdf_path',
            ])
            ->first();

        abort_unless($agendaItem, 404);

        $session = SessionMeeting::findOrFail($id);

        abort_unless(
            in_array($session->status, ['ongoing', 'completed'], true),
            403
        );

        $disk = Storage::disk('cms_private');
        $path = $agendaItem->minutes_pdf_path;

        abort_unless(
            $disk->exists($path),
            404,
            'Previous session minutes not found.'
        );

        return response()->file(
            $disk->path($path),
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="previous-minutes-' .
                    $agendaItem->previous_session_id . '.pdf"',
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, no-store',
            ]
        );
    }

    
    public function remark(Request $request, $id)
    {
        $validated = $request->validate([
            'document_id' => ['required', 'integer'],
            'remark' => ['required', 'string', 'max:5000'],
            'parent_id' => ['nullable', 'integer'],
        ]);

        $session = SessionMeeting::findOrFail($id);

        $document = MemberDocument::query()
            ->whereKey($validated['document_id'])
            ->where('status', 'approved')
            ->firstOrFail();

        $agendaItem = SessionDocument::query()
            ->where('session_id', $session->id)
            ->where('document_id', $document->id)
            ->first();

        abort_unless($agendaItem, 404);

        $parentId = $validated['parent_id'] ?? null;

        // If this is a reply, ensure the parent remark belongs
        // to the same document.
        if ($parentId !== null) {
            $parentExists = DocumentRemark::query()
                ->whereKey($parentId)
                ->where('document_id', $document->id)
                ->exists();

            abort_unless($parentExists, 422);
        }

        DocumentRemark::create([
            'document_id' => $document->id,
            'parent_id' => $parentId,
            'member_account_id' => auth('member')->id(),
            'remark' => $validated['remark'],
        ]);

        return back()->with('success', 'Remark added.');
    }


    public function getRemarks($id)
    {
        $remarks = DocumentRemark::where('document_id',$id)
            ->with('member.member')
            ->latest()
            ->get();

        return response()->json($remarks);
    }

}