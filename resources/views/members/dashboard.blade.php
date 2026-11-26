@extends('layouts.app')

@section('styles')
<style>
    .dashboard-page {
        --sb-primary: #173b63;
        --sb-primary-dark: #102b49;
        --sb-border: #e5eaf0;
        --sb-muted: #64748b;
        color: #1e293b;
        padding-bottom: 2rem;
    }

    .dashboard-page .page-heading {
        padding: .25rem 0 1.35rem;
        margin-bottom: 1.5rem;
        border-bottom: 1px solid var(--sb-border);
    }

    .dashboard-page .eyebrow {
        color: var(--sb-primary);
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .1em;
        text-transform: uppercase;
        margin-bottom: .4rem;
    }

    .dashboard-page .page-title {
        font-size: clamp(1.45rem, 2vw, 1.8rem);
        font-weight: 700;
        letter-spacing: -.035em;
        margin: 0;
        color: #172b43;
    }

    .dashboard-page .page-subtitle {
        color: var(--sb-muted);
        font-size: .92rem;
        margin: .45rem 0 0;
    }

    .dashboard-page .section-card {
        background: #fff;
        border: 1px solid var(--sb-border);
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .035);
        overflow: hidden;
    }

    .dashboard-page .section-card-header {
        display: flex;
        align-items: center;
        gap: .85rem;
        padding: 1.1rem 1.35rem;
        border-bottom: 1px solid var(--sb-border);
        background: #fff;
    }

    .dashboard-page .section-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        border-radius: 11px;
        color: var(--sb-primary);
        background: #edf3f9;
        font-size: 1rem;
    }

    .dashboard-page .section-title {
        color: #1e293b;
        font-size: 1rem;
        font-weight: 700;
        margin: 0;
    }

    .dashboard-page .section-description {
        color: var(--sb-muted);
        font-size: .82rem;
        margin: .2rem 0 0;
    }

    .dashboard-page .section-card-body { padding: 1.35rem; }

    .dashboard-page .form-label {
        color: #334155;
        font-size: .86rem;
        font-weight: 600;
        margin-bottom: .45rem;
    }

    .dashboard-page .form-control,
    .dashboard-page .form-select {
        min-height: 43px;
        border: 1px solid #d8e0e9;
        border-radius: 8px;
        color: #1e293b;
        font-size: .9rem;
        box-shadow: none;
    }

    .dashboard-page textarea.form-control { min-height: 90px; }
    .dashboard-page .form-control::placeholder { color: #94a3b8; }

    .dashboard-page .form-control:focus,
    .dashboard-page .form-select:focus {
        border-color: #6688aa;
        box-shadow: 0 0 0 .2rem rgba(23, 59, 99, .1);
    }

    .dashboard-page .file-guidance {
        color: var(--sb-muted);
        font-size: .78rem;
        margin-top: .45rem;
    }

    .dashboard-page .btn-primary {
        --bs-btn-bg: var(--sb-primary);
        --bs-btn-border-color: var(--sb-primary);
        --bs-btn-hover-bg: var(--sb-primary-dark);
        --bs-btn-hover-border-color: var(--sb-primary-dark);
        --bs-btn-active-bg: var(--sb-primary-dark);
        --bs-btn-active-border-color: var(--sb-primary-dark);
        border-radius: 8px;
        font-weight: 600;
    }

    .dashboard-page .btn-upload {
        min-height: 43px;
        padding: .65rem 1rem;
        white-space: nowrap;
    }

    .dashboard-page .documents-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
        padding: 1rem 1.35rem;
        border-bottom: 1px solid var(--sb-border);
        background: #fff;
    }

    .dashboard-page .document-count {
        color: var(--sb-muted);
        font-size: .8rem;
        white-space: nowrap;
    }

    .dashboard-page .doc-table { margin: 0; }

    .dashboard-page .doc-table thead th {
        background: #f7f9fc;
        color: #64748b;
        font-size: .71rem;
        font-weight: 700;
        letter-spacing: .055em;
        text-transform: uppercase;
        border-bottom: 1px solid var(--sb-border);
        padding: .9rem 1rem;
        white-space: nowrap;
    }

    .dashboard-page .doc-table tbody td {
        color: #334155;
        font-size: .86rem;
        padding: 1rem;
        vertical-align: middle;
        border-color: #eef2f6;
    }

    .dashboard-page .doc-table tbody tr { transition: background-color .15s ease; }
    .dashboard-page .doc-table tbody tr:hover { background: #f8fafc; }
    .dashboard-page .document-title { color: #1e293b; font-weight: 650; }
    .dashboard-page .document-description { color: var(--sb-muted); max-width: 230px; }
    .dashboard-page .file-name { color: #475569; font-size: .8rem; }
    .dashboard-page .uploaded-date { color: #64748b; font-size: .8rem; white-space: nowrap; }

    .dashboard-page .status-badge {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        border-radius: 999px;
        padding: .38rem .65rem;
        font-size: .72rem;
        font-weight: 650;
        white-space: nowrap;
    }

    .dashboard-page .status-draft { color: #475569; background: #eef2f6; }
    .dashboard-page .status-forwarded { color: #8a5a00; background: #fff4d6; }
    .dashboard-page .status-approved { color: #166534; background: #dcfce7; }
    .dashboard-page .status-rejected { color: #991b1b; background: #fee2e2; }
    .dashboard-page .status-unknown { color: #475569; background: #f1f5f9; }

    .dashboard-page .action-buttons { display: inline-flex; justify-content: flex-end; gap: .35rem; }

    .dashboard-page .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        padding: 0;
        border-radius: 8px !important;
        font-size: .8rem;
    }

    .dashboard-page .btn-outline-primary { color: var(--sb-primary); border-color: #cbd7e4; }
    .dashboard-page .btn-outline-primary:hover { color: #fff; background: var(--sb-primary); border-color: var(--sb-primary); }
    .dashboard-page .btn-outline-secondary { border-color: #d8e0e9; }
    .dashboard-page .btn-outline-warning { color: #8a5a00; border-color: #f1d58b; }
    .dashboard-page .btn-outline-warning:hover { color: #3f2b00; }

    .dashboard-page .table-empty { padding: 3.5rem 1rem !important; text-align: center; }
    .dashboard-page .empty-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 54px;
        height: 54px;
        margin-bottom: .85rem;
        border-radius: 16px;
        color: #7890a8;
        background: #f1f5f9;
        font-size: 1.3rem;
    }
    .dashboard-page .empty-title { color: #334155; font-weight: 650; margin-bottom: .25rem; }
    .dashboard-page .empty-description { color: var(--sb-muted); font-size: .84rem; margin: 0; }

    .dashboard-page .alert { border-radius: 10px; }
    .dashboard-page .alert-success { border: 1px solid #bbf7d0; }
    .dashboard-page .modal-content { border: 1px solid var(--sb-border); border-radius: 14px; box-shadow: 0 24px 70px rgba(15, 23, 42, .18); overflow: hidden; }
    .dashboard-page .modal-header { padding: 1.1rem 1.35rem; border-bottom: 1px solid var(--sb-border); }
    .dashboard-page .modal-body { padding: 1.35rem; }
    .dashboard-page .modal-footer { padding: 1rem 1.35rem; border-top: 1px solid var(--sb-border); }
    .dashboard-page .modal-title { color: #1e293b; font-weight: 700; }
    .dashboard-page .btn-light { border: 1px solid #d8e0e9; border-radius: 8px; }

    @media (max-width: 767.98px) {
        .dashboard-page { padding-left: .25rem; padding-right: .25rem; }
        .dashboard-page .section-card-header,
        .dashboard-page .section-card-body,
        .dashboard-page .documents-toolbar { padding: 1rem; }
        .dashboard-page .doc-table thead th,
        .dashboard-page .doc-table tbody td { padding: .8rem; }
    }
</style>
@endsection

@section('content')
@php use Illuminate\Support\Str; @endphp

<div class="container mt-4 dashboard-page">
    <div class="page-heading d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <div class="eyebrow">Legislative Information System</div>
            <h1 class="page-title">SB Councilor Dashboard</h1>
            <p class="page-subtitle">Submit legislative matters, track their review, and prepare for upcoming sessions.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
            <i class="fas fa-check-circle" aria-hidden="true"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger mb-4" role="alert">
            <div class="fw-semibold mb-1">Please review the following:</div>
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        // These collections should be supplied by the dashboard controller.
        $dashboardSessions = collect($upcomingSessions ?? []);
        $dashboardAgendaItems = collect($publishedAgendaItems ?? []);
        $dashboardDiscussions = collect($discussionItems ?? []);
        $myDocumentCount = collect($documents ?? [])->count();
        $pendingDocumentCount = collect($documents ?? [])->whereIn('status', ['draft', 'forwarded'])->count();
        $approvedDocumentCount = collect($documents ?? [])->where('status', 'approved')->count();
    @endphp

    {{-- Dashboard summary --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="section-card p-3 h-100">
                <div class="small text-secondary fw-semibold">My submissions</div>
                <div class="fs-2 fw-bold">{{ $myDocumentCount }}</div>
                <div class="small text-secondary">All uploaded legislative matters</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="section-card p-3 h-100">
                <div class="small text-secondary fw-semibold">In progress</div>
                <div class="fs-2 fw-bold">{{ $pendingDocumentCount }}</div>
                <div class="small text-secondary">Draft or forwarded for review</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="section-card p-3 h-100">
                <div class="small text-secondary fw-semibold">Approved matters</div>
                <div class="fs-2 fw-bold">{{ $approvedDocumentCount }}</div>
                <div class="small text-secondary">Approved for legislative processing</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="section-card p-3 h-100">
                <div class="small text-secondary fw-semibold">Upcoming sessions</div>
                <div class="fs-2 fw-bold">{{ $dashboardSessions->count() }}</div>
                <div class="small text-secondary">Scheduled sessions available to you</div>
            </div>
        </div>
    </div>

    {{-- Councilor Voting Status --}}
<section class="section-card mb-4" aria-labelledby="votingStatusTitle">
    <div class="section-card-header">
        <div class="section-icon">
            <i class="fas fa-check-to-slot" aria-hidden="true"></i>
        </div>
        <div>
            <h2 class="section-title" id="votingStatusTitle">
                Council Voting
            </h2>
            <p class="section-description">
                Check your current voting status and previously submitted votes.
            </p>
        </div>
    </div>

    <div class="section-card-body">
        @if($activeVote)
            <div class="border rounded-3 p-3 mb-4">
                <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
                    <div>
                        <span class="badge bg-success mb-2">Voting Open</span>
                        <h3 class="h6 fw-bold">
                            {{ $activeVote['motion_title'] ?? 'Active Motion' }}
                        </h3>
                    </div>
                    @if(!empty($activeVote['has_voted']))
                        <span class="badge bg-primary">Vote Submitted</span>
                    @else
                        <span class="badge bg-warning text-dark">Awaiting Your Vote</span>
                    @endif
                </div>

                @if(!empty($activeVote['motion_description']))
                    <p class="text-secondary small mb-3">
                        {{ $activeVote['motion_description'] }}
                    </p>
                @endif

                <a href="{{ route('member.voting.index') }}"
                   class="btn btn-primary btn-sm">
                    <i class="fas fa-vote-yea me-1"></i>
                    {{ !empty($activeVote['has_voted']) ? 'View Voting Status' : 'Vote Now' }}
                </a>
            </div>
        @else
            <div class="alert alert-light border mb-4">
                <i class="fas fa-info-circle me-1"></i>
                There is no active vote available to you at the moment.
            </div>
        @endif

        <h3 class="h6 fw-bold mb-3">My Voting History</h3>

        @forelse($votingHistory as $record)
            <div class="py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
                    <div>
                        <div class="document-title">
                            {{ $record['motion_title'] ?? 'Motion' }}
                        </div>
                        <div class="small text-secondary mt-1">
                            @if(!empty($record['cast_at']))
                                Submitted
                                {{ \Illuminate\Support\Carbon::parse($record['cast_at'])->format('M d, Y g:i A') }}
                            @else
                                Submission date unavailable
                            @endif
                        </div>
                    </div>

                    @if(($record['voting_method'] ?? '') === 'secret')
                        <span class="badge bg-secondary">Secret Ballot</span>
                    @else
                        @php
                            $choice = strtolower($record['vote'] ?? '');
                        @endphp

                        @if($choice === 'yes')
                            <span class="badge bg-success">Yes</span>
                        @elseif($choice === 'no')
                            <span class="badge bg-danger">No</span>
                        @elseif($choice === 'abstain')
                            <span class="badge bg-secondary">Abstain</span>
                        @else
                            <span class="badge bg-light text-dark">Choice unavailable</span>
                        @endif
                    @endif
                </div>
            </div>
        @empty
            <p class="text-secondary small mb-0">
                You have no recorded votes yet.
            </p>
        @endforelse
    </div>
</section>

    {{-- Upcoming sessions --}}
    <section class="section-card mb-4" aria-labelledby="upcomingSessionsTitle">
        <div class="documents-toolbar">
            <div class="d-flex align-items-center gap-3">
                <div class="section-icon"><i class="fas fa-calendar-alt" aria-hidden="true"></i></div>
                <div>
                    <h2 class="section-title" id="upcomingSessionsTitle">Upcoming Sessions and Agendas</h2>
                    <p class="section-description">Review scheduled sessions, published agenda materials, and related discussion threads.</p>
                </div>
            </div>
        </div>
        <div class="section-card-body">
            @forelse($dashboardSessions as $session)
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                    <div class="d-flex align-items-start gap-3">
                        <div class="section-icon"><i class="fas fa-landmark" aria-hidden="true"></i></div>
                        <div>
                            <div class="document-title">{{ $session->title ?? 'Session' }}</div>
                            <div class="small text-secondary mt-1">
                                @if(!empty($session->session_number))Session No. {{ $session->session_number }} · @endif
                                @if(!empty($session->session_date)){{ \Illuminate\Support\Carbon::parse($session->session_date)->format('M d, Y') }}@else Date to be announced @endif
                                @if(!empty($session->start_time)) · {{ \Illuminate\Support\Carbon::parse($session->start_time)->format('g:i A') }}@endif
                                @if(!empty($session->venue)) · {{ $session->venue }}@endif
                            </div>
                            @if(!empty($session->status))<span class="status-badge status-{{ $session->status === 'ongoing' ? 'approved' : 'forwarded' }} mt-2">{{ ucfirst($session->status) }}</span>@endif
                        </div>
                    </div>
                    @if(\Illuminate\Support\Facades\Route::has('sessions.agenda'))
                        <a href="{{ route('sessions.agenda', $session->id) }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-book-open me-1" aria-hidden="true"></i>View agenda & discussions
                        </a>
                    @endif
                </div>
            @empty
                <div class="text-center py-4">
                    <div class="empty-icon"><i class="fas fa-calendar-day" aria-hidden="true"></i></div>
                    <div class="empty-title">No upcoming sessions to display</div>
                    <p class="empty-description">Scheduled sessions will appear here when they are made available by the SB Secretary.</p>
                </div>
            @endforelse
        </div>
    </section>

    {{-- Published agenda matters and discussion activity --}}
    <div class="row g-4 mb-4">
        <div class="col-12 col-xl-7">
            <section class="section-card h-100" aria-labelledby="publishedAgendaTitle">
                <div class="documents-toolbar">
                    <div class="d-flex align-items-center gap-3">
                        <div class="section-icon"><i class="fas fa-list-ol" aria-hidden="true"></i></div>
                        <div>
                            <h2 class="section-title" id="publishedAgendaTitle">Published Agenda Matters</h2>
                            <p class="section-description">Approved legislative matters placed on a session agenda.</p>
                        </div>
                    </div>
                    <span class="document-count">{{ $dashboardAgendaItems->count() }} item(s)</span>
                </div>
                <div class="section-card-body">
                    @forelse($dashboardAgendaItems->take(6) as $agendaItem)
                        @php
                            $agendaDocument = $agendaItem->document ?? null;
                            $agendaSession = $agendaItem->session ?? ($agendaItem->sessionDocument->session ?? null);
                            $agendaTitle = $agendaItem->title ?? ($agendaDocument->title ?? 'Agenda matter');
                        @endphp
                        <div class="py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                            <div class="document-title">{{ $agendaTitle }}</div>
                            <div class="small text-secondary mt-1">
                                {{ $agendaSession->title ?? 'Session not assigned' }}
                                @if(!empty($agendaItem->agenda_order)) · Agenda item {{ $agendaItem->agenda_order }}@endif
                            </div>
                            @if($agendaSession && \Illuminate\Support\Facades\Route::has('sessions.agenda'))
                                <a class="small text-decoration-none" href="{{ route('sessions.agenda', $agendaSession->id) }}">Open agenda and discussion <i class="fas fa-arrow-right ms-1" aria-hidden="true"></i></a>
                            @endif
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <div class="empty-icon"><i class="fas fa-folder-open" aria-hidden="true"></i></div>
                            <div class="empty-title">No published agenda matters yet</div>
                            <p class="empty-description">Approved items assigned to a session will appear here.</p>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
        <div class="col-12 col-xl-5">
            <section class="section-card h-100" aria-labelledby="discussionActivityTitle">
                <div class="documents-toolbar">
                    <div class="d-flex align-items-center gap-3">
                        <div class="section-icon"><i class="fas fa-comments" aria-hidden="true"></i></div>
                        <div>
                            <h2 class="section-title" id="discussionActivityTitle">Session Discussions</h2>
                            <p class="section-description">Continue remarks and replies on agenda matters.</p>
                        </div>
                    </div>
                </div>
                <div class="section-card-body">
                    @forelse($dashboardDiscussions->take(5) as $discussion)
                        @php
                            $discussionSession = $discussion->session ?? ($discussion->sessionDocument->session ?? null);
                            $discussionDocument = $discussion->document ?? null;
                        @endphp
                        <div class="py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                            <div class="document-title">{{ $discussion->title ?? ($discussionDocument->title ?? 'Session agenda item') }}</div>
                            <div class="small text-secondary mt-1">{{ $discussionSession->title ?? 'Session discussion' }}</div>
                            @if($discussionSession && \Illuminate\Support\Facades\Route::has('sessions.agenda'))
                                <a class="small text-decoration-none" href="{{ route('sessions.agenda', $discussionSession->id) }}">View remarks and replies <i class="fas fa-arrow-right ms-1" aria-hidden="true"></i></a>
                            @endif
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <div class="empty-icon"><i class="fas fa-comment-dots" aria-hidden="true"></i></div>
                            <div class="empty-title">No discussion activity to show</div>
                            <p class="empty-description">Open a session agenda to participate in remarks and replies on its matters.</p>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>

    {{-- Upload Form --}}
    <section class="section-card mb-4" aria-labelledby="uploadSectionTitle">
        <div class="section-card-header">
            <div class="section-icon"><i class="fas fa-cloud-upload-alt" aria-hidden="true"></i></div>
            <div>
                <h2 class="section-title" id="uploadSectionTitle">Submit a Document</h2>
                <p class="section-description">Provide the document details and attach a PDF for review.</p>
            </div>
        </div>
        <div class="section-card-body">
            <form method="POST" action="{{ route('members.upload') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-12">
                        <label for="document_title" class="form-label">Document Title <span class="text-danger">*</span></label>
                        <input type="text" id="document_title" name="title" value="{{ old('title') }}" class="form-control" placeholder="Enter a clear, descriptive title" required>
                    </div>
                    <div class="col-12">
                        <label for="document_description" class="form-label">Description <span class="text-muted fw-normal">(Optional)</span></label>
                        <textarea id="document_description" name="description" class="form-control" rows="3" placeholder="Briefly describe the purpose or contents of this document">{{ old('description') }}</textarea>
                    </div>
                    <div class="col-md-8">
                        <label for="document_file" class="form-label">PDF Document <span class="text-danger">*</span></label>
                        <input type="file" id="document_file" name="file" class="form-control" accept=".pdf,application/pdf" required>
                        <div class="file-guidance"><i class="far fa-file-pdf me-1" aria-hidden="true"></i>PDF format only. Ensure the file is complete and readable.</div>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary btn-upload w-100">
                            <i class="fas fa-upload me-2" aria-hidden="true"></i>Upload Document
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </section>

    {{-- Uploaded Documents --}}
    <section class="section-card" aria-labelledby="documentsSectionTitle">
        <div class="documents-toolbar">
            <div class="d-flex align-items-center gap-3">
                <div class="section-icon"><i class="fas fa-folder-open" aria-hidden="true"></i></div>
                <div>
                    <h2 class="section-title" id="documentsSectionTitle">My Submitted Documents</h2>
                    <p class="section-description">Review your uploaded files and monitor their current status.</p>
                </div>
            </div>
            <div class="document-count">
                <i class="fas fa-file-alt me-1" aria-hidden="true"></i>
                {{ $documents->count() }} {{ Str::plural('document', $documents->count()) }}
            </div>
        </div>

        <div class="table-responsive">
            <table class="table doc-table align-middle">
                <thead>
                    <tr>
                        <th scope="col" style="width: 3.5rem;">#</th>
                        <th scope="col">Document</th>
                        <th scope="col">Description</th>
                        <th scope="col">File Name</th>
                        <th scope="col">Date Uploaded</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-end" style="width: 8.5rem;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($documents as $doc)
                        <tr>
                            <td class="text-muted">{{ $loop->iteration }}</td>
                            <td><div class="document-title">{{ $doc->title }}</div></td>
                            <td><div class="document-description">{{ $doc->description ? Str::limit($doc->description, 55) : '—' }}</div></td>
                            <td>
                                <span class="file-name"><i class="far fa-file-pdf text-danger me-1" aria-hidden="true"></i>{{ Str::limit($doc->file_name, 28) }}</span>
                            </td>
                            <td><span class="uploaded-date">{{ $doc->created_at->format('M d, Y') }}<br>{{ $doc->created_at->format('h:i A') }}</span></td>
                            <td>
                                @if($doc->status == 'draft')
                                    <span class="status-badge status-draft"><i class="fas fa-pencil-alt" aria-hidden="true"></i>Draft</span>
                                @elseif($doc->status == 'forwarded')
                                    <span class="status-badge status-forwarded"><i class="fas fa-paper-plane" aria-hidden="true"></i>Forwarded</span>
                                @elseif($doc->status == 'approved')
                                    <span class="status-badge status-approved"><i class="fas fa-check-circle" aria-hidden="true"></i>Approved</span>
                                @elseif($doc->status == 'rejected')
                                    <span class="status-badge status-rejected"><i class="fas fa-times-circle" aria-hidden="true"></i>Rejected</span>
                                @else
                                    <span class="status-badge status-unknown">{{ ucfirst($doc->status ?? 'Unknown') }}</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="action-buttons" role="group" aria-label="Actions for {{ $doc->title }}">
                                    <a href="{{ asset('storage/'.$doc->file_path) }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary btn-action" title="View document" aria-label="View {{ $doc->title }}">
                                        <i class="fas fa-eye" aria-hidden="true"></i>
                                    </a>
                                    @if($doc->status == 'draft')
                                        <button type="button" class="btn btn-outline-secondary btn-action" title="Edit document" aria-label="Edit {{ $doc->title }}"
                                            data-bs-toggle="modal" data-bs-target="#editDocumentModal"
                                            data-id="{{ $doc->id }}" data-title="{{ $doc->title }}" data-description="{{ $doc->description }}">
                                            <i class="fas fa-edit" aria-hidden="true"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-warning btn-action" onclick="openSecurityModal({{ $doc->id }}, 'forward')" title="Forward for review" aria-label="Forward {{ $doc->title }}">
                                            <i class="fas fa-paper-plane" aria-hidden="true"></i>
                                        </button>
                                        <button type="button" class="btn btn-outline-danger btn-action" onclick="openSecurityModal({{ $doc->id }}, 'delete')" title="Delete document" aria-label="Delete {{ $doc->title }}">
                                            <i class="fas fa-trash-alt" aria-hidden="true"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="table-empty">
                                <div class="empty-icon"><i class="fas fa-folder-open" aria-hidden="true"></i></div>
                                <div class="empty-title">No documents submitted yet</div>
                                <p class="empty-description">Your uploaded documents will appear here once you submit them.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

{{-- Security Confirmation Modal --}}
<div class="modal fade dashboard-page" id="securityModal" tabindex="-1" aria-labelledby="securityModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="secureActionForm">
                @csrf
                <input type="hidden" name="document_id" id="modal_document_id">
                <input type="hidden" name="action" id="modal_action">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title" id="securityModalLabel">Confirm Action</h5>
                        <p class="section-description mb-0">Verify your identity to continue.</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="modalError" class="alert alert-danger py-2 d-none small mb-3" role="alert"></div>
                    <label for="confirmation_password" class="form-label">Account Password</label>
                    <input type="password" id="confirmation_password" name="password" class="form-control" placeholder="Enter your password" required autocomplete="current-password">
                    <div class="file-guidance">Your password is required to confirm this action.</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-shield-alt me-1" aria-hidden="true"></i>Confirm</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Document Modal --}}
<div class="modal fade dashboard-page" id="editDocumentModal" tabindex="-1" aria-labelledby="editDocumentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="editDocumentForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title" id="editDocumentModalLabel">Edit Document</h5>
                        <p class="section-description mb-0">Update the document details or replace the PDF file.</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_title" class="form-label">Document Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="edit_title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_description" class="form-label">Description</label>
                        <textarea name="description" id="edit_description" class="form-control" rows="3"></textarea>
                    </div>
                    <div>
                        <label for="edit_file" class="form-label">Replace PDF <span class="text-muted fw-normal">(Optional)</span></label>
                        <input type="file" name="file" id="edit_file" class="form-control" accept=".pdf,application/pdf">
                        <div class="file-guidance">Leave this blank to keep the current file.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1" aria-hidden="true"></i>Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    function openSecurityModal(documentId, actionType) {
        document.getElementById('modal_document_id').value = documentId;
        document.getElementById('modal_action').value = actionType;
        document.getElementById('modalError').classList.add('d-none');
        document.getElementById('secureActionForm').querySelector('input[name="password"]').value = '';

        var modalElement = document.getElementById('securityModal');
        var modal = bootstrap.Modal.getOrCreateInstance(modalElement);
        var title = actionType === 'forward' ? 'Confirm Document Submission' : 'Confirm Document Deletion';
        document.getElementById('securityModalLabel').textContent = title;
        modal.show();
    }

    window.openSecurityModal = openSecurityModal;
})();

document.getElementById('editDocumentModal').addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;
    if (!button) return;

    var id = button.getAttribute('data-id');
    var title = button.getAttribute('data-title') || '';
    var description = button.getAttribute('data-description') || '';
    var form = document.getElementById('editDocumentForm');
    var actionTemplate = "{{ route('members.document.update', ':id') }}";

    form.action = actionTemplate.replace(':id', id);
    document.getElementById('edit_title').value = title;
    document.getElementById('edit_description').value = description;
});

document.getElementById('secureActionForm').addEventListener('submit', function (event) {
    event.preventDefault();

    var form = this;
    var submitButton = form.querySelector('button[type="submit"]');
    var originalButtonHtml = submitButton.innerHTML;
    var formData = new FormData(form);
    var errorDiv = document.getElementById('modalError');
    var csrfInput = form.querySelector('input[name="_token"]');

    errorDiv.classList.add('d-none');
    submitButton.disabled = true;
    submitButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Processing...';

    fetch("{{ route('members.document.secure') }}", {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfInput ? csrfInput.value : '',
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(function (response) {
        return response.json().then(function (data) {
            if (!response.ok && !data.message) {
                data.message = 'The request could not be completed. Please try again.';
            }
            return data;
        });
    })
    .then(function (data) {
        if (!data.status) {
            errorDiv.textContent = data.message || 'Unable to complete this action.';
            errorDiv.classList.remove('d-none');
            return;
        }

        if (data.redirect) {
            window.open(data.redirect, '_blank', 'noopener,noreferrer');
            bootstrap.Modal.getInstance(document.getElementById('securityModal')).hide();
            return;
        }

        window.location.reload();
    })
    .catch(function (error) {
        console.error('Secure document action failed:', error);
        errorDiv.textContent = 'A connection error occurred. Please try again.';
        errorDiv.classList.remove('d-none');
    })
    .finally(function () {
        submitButton.disabled = false;
        submitButton.innerHTML = originalButtonHtml;
    });
});
</script>
@endpush
