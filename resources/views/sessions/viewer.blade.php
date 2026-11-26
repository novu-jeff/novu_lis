@extends('layouts.app')

@section('styles')
<style>
    .digital-session-viewer {
        --dsv-primary: #2563eb;
        --dsv-primary-dark: #1d4ed8;
        --dsv-text: #0f172a;
        --dsv-muted: #64748b;
        --dsv-border: #e2e8f0;
        --dsv-surface: #fff;
        --dsv-soft: #f8fafc;
        color: var(--dsv-text);
        padding-bottom: 2.5rem;
    }

    .digital-session-viewer .dsv-page-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1.25rem;
        margin-bottom: 1.5rem;
    }

    .digital-session-viewer .dsv-eyebrow {
        color: var(--dsv-primary);
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: .09em;
        text-transform: uppercase;
        margin-bottom: .55rem;
    }

    .digital-session-viewer .dsv-page-title {
        color: var(--dsv-text);
        font-size: clamp(1.55rem, 3vw, 2.1rem);
        font-weight: 800;
        letter-spacing: -.04em;
        margin: 0 0 .65rem;
        overflow-wrap: anywhere;
    }

    .digital-session-viewer .dsv-session-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: .55rem 1rem;
        color: var(--dsv-muted);
        font-size: .82rem;
    }

    .digital-session-viewer .dsv-session-meta span {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
    }

    .digital-session-viewer .dsv-header-icon {
        width: 3.25rem;
        height: 3.25rem;
        flex: 0 0 3.25rem;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--dsv-primary);
        background: #eff6ff;
        border: 1px solid #dbeafe;
        border-radius: 1rem;
        font-size: 1.25rem;
    }

    .digital-session-viewer .dsv-header-actions {
        display: flex;
        flex-wrap: wrap;
        gap: .5rem;
        margin-top: 1rem;
    }

    .digital-session-viewer .dsv-header-actions .btn {
        border-radius: .65rem;
        font-size: .8rem;
        font-weight: 700;
        padding: .55rem .8rem;
    }

    .digital-session-viewer .card {
        border: 1px solid var(--dsv-border) !important;
        border-radius: .95rem;
        overflow: hidden;
        box-shadow: 0 5px 24px rgba(15, 23, 42, .035) !important;
    }

    .digital-session-viewer .card-header {
        background: #fff !important;
        border-bottom: 1px solid var(--dsv-border);
        padding: 1rem 1.15rem !important;
    }

    .digital-session-viewer .card-header h2 {
        color: var(--dsv-text);
        font-weight: 750;
    }

    .digital-session-viewer .card-header p {
        color: var(--dsv-muted);
    }

    .digital-session-viewer .dsv-card-heading {
        display: flex;
        align-items: center;
        gap: .6rem;
    }

    .digital-session-viewer .dsv-heading-icon {
        width: 2.15rem;
        height: 2.15rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: var(--dsv-primary);
        background: #eff6ff;
        border-radius: .65rem;
        flex: 0 0 2.15rem;
    }

    .digital-session-viewer .dsv-count {
        color: #334155;
        background: #f8fafc;
        border: 1px solid var(--dsv-border);
        border-radius: .6rem;
        font-size: .73rem;
        font-weight: 750;
        padding: .4rem .6rem;
    }

    .digital-session-viewer .agenda-document-button {
        padding: 1rem 1.05rem;
        border: 0;
        border-bottom: 1px solid #f1f5f9;
        border-left: 3px solid transparent;
        color: #334155;
        background: #fff;
        transition: background-color .18s ease, border-color .18s ease;
    }

    .digital-session-viewer .agenda-document-button:hover {
        color: #1d4ed8;
        background: #f8fbff;
    }

    .digital-session-viewer .agenda-document-button.active {
        color: #1e40af;
        background: #eff6ff;
        border-left-color: var(--dsv-primary);
    }

    .digital-session-viewer .agenda-document-button .fw-semibold {
        font-size: .84rem;
        line-height: 1.45;
        overflow-wrap: anywhere;
    }

    .digital-session-viewer .agenda-document-button .badge {
        font-size: .7rem;
        font-weight: 800;
        padding: .4rem .55rem;
    }

    .digital-session-viewer .dsv-side-note {
        padding: .9rem 1rem;
        color: #475569;
        background: #eff6ff;
        border: 1px solid #dbeafe;
        border-radius: .8rem;
        font-size: .78rem;
        line-height: 1.55;
    }

    .digital-session-viewer #documentEmptyState {
        min-height: 420px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 2rem !important;
    }

    .digital-session-viewer #documentEmptyState > i {
        display: flex;
        width: 4rem;
        height: 4rem;
        align-items: center;
        justify-content: center;
        color: #64748b !important;
        background: #f1f5f9;
        border-radius: 1rem;
        font-size: 1.65rem;
    }

    .digital-session-viewer #documentEmptyState h3 {
        color: #334155;
        font-weight: 750;
    }

    .digital-session-viewer #documentFrame {
        display: block;
        width: 100%;
        height: min(78vh, 900px) !important;
        min-height: 520px !important;
        background: #f1f5f9;
    }

    .digital-session-viewer #openDocumentButton {
        border-radius: .6rem;
        font-size: .76rem;
        font-weight: 700;
    }

    .digital-session-viewer .agenda-discussion-panel > .vstack > article,
    .digital-session-viewer .agenda-discussion-panel .border.rounded.p-3 {
        border-color: var(--dsv-border) !important;
        border-radius: .8rem !important;
        background: #fff;
        padding: 1rem !important;
    }

    .digital-session-viewer .agenda-discussion-panel article strong {
        color: #334155;
        font-size: .82rem;
    }

    .digital-session-viewer .agenda-discussion-panel article p {
        color: #475569;
        font-size: .85rem;
        line-height: 1.7;
        overflow-wrap: anywhere;
        white-space: pre-line;
    }

    .digital-session-viewer .agenda-discussion-panel .border-start {
        border-color: #bfdbfe !important;
    }

    .digital-session-viewer .agenda-discussion-panel .border-start > div {
        background: #f8fafc;
        border-radius: .65rem;
        padding: .75rem;
    }

    .digital-session-viewer #viewerRemarkForm {
        padding: 1.1rem;
        background: #f8fafc;
        border: 1px solid var(--dsv-border);
        border-radius: .85rem;
    }

    .digital-session-viewer #viewerRemarkForm .form-label {
        color: #334155;
        font-size: .84rem;
        font-weight: 750;
    }

    .digital-session-viewer #viewerRemark {
        min-height: 100px;
        padding: .8rem .9rem;
        border: 1px solid #cbd5e1;
        border-radius: .7rem;
        font-size: .85rem;
        line-height: 1.6;
        resize: vertical;
    }

    .digital-session-viewer #viewerRemark:focus {
        border-color: #60a5fa;
        box-shadow: 0 0 0 .2rem rgba(37, 99, 235, .1);
    }

    .digital-session-viewer #submitRemarkButton {
        border-radius: .6rem;
        font-size: .8rem;
        font-weight: 750;
        padding: .6rem .9rem;
    }

    .digital-session-viewer .alert {
        border-radius: .8rem;
    }

    .digital-session-viewer .alert-info {
        color: #1e40af;
        background: #eff6ff;
        border-color: #bfdbfe;
    }

    @media (min-width: 992px) {
        .digital-session-viewer #agendaDocumentList {
            max-height: calc(100vh - 320px);
            overflow-y: auto;
        }
    }

    @media (max-width: 991.98px) {
        .digital-session-viewer #agendaDocumentList {
            max-height: 390px;
            overflow-y: auto;
        }

        .digital-session-viewer #documentEmptyState {
            min-height: 300px;
        }

        .digital-session-viewer #documentFrame {
            height: 65vh !important;
            min-height: 420px !important;
        }
    }

    @media (max-width: 575.98px) {
        .digital-session-viewer {
            padding-top: 1rem !important;
        }

        .digital-session-viewer .dsv-page-header {
            gap: .7rem;
        }

        .digital-session-viewer .dsv-header-icon {
            width: 2.6rem;
            height: 2.6rem;
            flex-basis: 2.6rem;
            border-radius: .8rem;
            font-size: 1rem;
        }

        .digital-session-viewer .dsv-header-actions {
            width: 100%;
        }

        .digital-session-viewer .dsv-header-actions .btn {
            flex: 1 1 auto;
        }

        .digital-session-viewer .card-header {
            padding: .9rem !important;
        }

        .digital-session-viewer .card-body {
            padding: 1rem;
        }

        .digital-session-viewer #documentFrame {
            height: 60vh !important;
            min-height: 360px !important;
        }

        .digital-session-viewer #viewerRemarkForm .dsv-submit-row {
            align-items: stretch !important;
            flex-direction: column;
        }

        .digital-session-viewer #submitRemarkButton {
            width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .digital-session-viewer .agenda-document-button {
            transition: none;
        }
    }
</style>
@endsection

@section('content')

<div class="container-fluid py-4 digital-session-viewer">

    @php

        $sessionDate = $session->session_date

            ? \Illuminate\Support\Carbon::parse($session->session_date)->format('F d, Y')

            : 'Date not set';

        $statusClass = match (strtolower((string) $session->status)) {

            'upcoming' => 'primary',

            'ongoing' => 'success',

            'completed' => 'secondary',

            'cancelled' => 'danger',

            default => 'dark',

        };

        

    @endphp

    <header class="dsv-page-header">
        <div class="flex-grow-1 min-w-0">
            <div class="dsv-eyebrow"><i class="bi bi-broadcast-pin me-1"></i> Digital Session Viewer</div>
            <h1 class="dsv-page-title">{{ $session->title ?? 'Session Agenda' }}</h1>
            <div class="dsv-session-meta">
                <span><i class="bi bi-calendar-event"></i>{{ $sessionDate }}</span>
                @if($session->start_time)
                    <span><i class="bi bi-clock"></i>
                        {{ \Illuminate\Support\Str::of($session->start_time)->substr(0, 5) }}
                        @if($session->end_time)
                            – {{ \Illuminate\Support\Str::of($session->end_time)->substr(0, 5) }}
                        @endif
                    </span>
                @endif
                @if($session->venue)
                    <span><i class="bi bi-geo-alt"></i>{{ $session->venue }}</span>
                @endif
            </div>
            <div class="dsv-header-actions">
                <span class="badge text-bg-{{ $statusClass }} align-self-center text-uppercase px-3 py-2">
                    {{ $session->status ?? 'Unspecified' }}
                </span>
                @if(\Illuminate\Support\Facades\Route::has('sessions.agenda'))
                    <a href="{{ route('sessions.agenda', $session->id) }}" class="btn btn-outline-primary">
                        <i class="bi bi-chat-square-text me-1"></i> Open Agenda & Discussion
                    </a>
                @endif
                <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>
        <div class="dsv-header-icon" aria-hidden="true"><i class="bi bi-display"></i></div>
    </header>
    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show" role="alert">

            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>

        </div>

    @endif

    @if(session('error'))

        <div class="alert alert-danger alert-dismissible fade show" role="alert">

            {{ session('error') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>

        </div>

    @endif

    <div class="row g-4">

        {{-- Agenda and supporting documents --}}

        <div class="col-12 col-lg-4 col-xl-3">

            <section class="card border-0 shadow-sm">

                <div class="card-header bg-white py-3">

                    <div class="d-flex justify-content-between align-items-center">

                        <h2 class="h6 mb-0 dsv-card-heading"><span class="dsv-heading-icon"><i class="bi bi-list-task"></i></span>Agenda & Documents</h2>

                        <span class="dsv-count">{{ $agendaItems->count() }} {{ \Illuminate\Support\Str::plural('item', $agendaItems->count()) }}</span>

                    </div>

                </div>

                <div class="list-group list-group-flush" id="agendaDocumentList">

                @if(strtolower((string) $session->status) !== 'ongoing')
                    <div class="p-4 text-center text-muted">
                        <i class="bi bi-hourglass-split fs-2"></i>
                        <p class="mt-2 mb-0">
                            Waiting for the secretary to start the session.
                        </p>
                    </div>
                @elseif(empty($currentAgendaItemId))
                    <div class="p-4 text-center text-muted">
                        <i class="bi bi-list-check fs-2"></i>
                        <p class="mt-2 mb-0">
                            Waiting for the secretary to select an agenda item.
                        </p>
                    </div>
                @else

                    @forelse($agendaItems as $agendaItem)
                            @php
                                $isCommitteeReport = $agendaItem->agenda_type === 'committee_report';

                                $agendaDocument = $agendaItem->document ?? null;

                                $isPreviousMinutes = $agendaItem->agenda_type === 'previous_minutes';

                                $documentTitle = $isPreviousMinutes
                                    ? ($agendaItem->title ?? 'Previous Minutes')
                                    : ($agendaDocument->title ?? 'Untitled agenda matter');

                                $relativePath = $agendaDocument && $agendaDocument->file_path
                                    ? preg_replace(
                                        '#^(storage/|public/)#',
                                        '',
                                        ltrim($agendaDocument->file_path, '/')
                                    )
                                    : null;

                                $fileUrl = $isPreviousMinutes
                                    ? route('sessions.previous-minutes.pdf', [
                                        'id' => $session->id,
                                        'agendaItemId' => $agendaItem->id,
                                    ])
                                    : ($isCommitteeReport
                                        ? route('sessions.committee-report.pdf', [
                                            'id' => $session->id,
                                            'agendaItemId' => $agendaItem->id,
                                        ])
                                        : ($relativePath
                                            ? rtrim(config('app.lis_url', config('app.url')), '/') . '/storage/' . $relativePath
                                            : ''));

                                $isCurrentAgenda =
                                    (int) $currentAgendaItemId === (int) $agendaItem->id
                                    && ($currentAgendaItemType ?? 'document') === $agendaItem->agenda_type;

                                $agendaStatus = strtolower((string) ($agendaItem->status ?? 'pending'));

                                $agendaStatusClass = match ($agendaStatus) {
                                    'completed' => 'text-bg-success',
                                    'in_progress' => 'text-bg-primary',
                                    'deferred', 'referred', 'tabled' => 'text-bg-warning',
                                    'pending' => 'text-bg-secondary',
                                    default => 'text-bg-light border text-dark',
                                };
                            @endphp

                            <button
                                type="button"
                                class="list-group-item list-group-item-action agenda-document-button {{ $isCurrentAgenda ? 'active' : '' }}"
                                data-document-url="{{ $fileUrl }}"
                                data-document-id="{{ $isCommitteeReport ? '' : ($agendaDocument->id ?? '') }}"
                                data-agenda-type="{{ $agendaItem->agenda_type }}"
                                data-current-agenda="{{ $isCurrentAgenda ? '1' : '0' }}"
                                data-document-title="{{ e($documentTitle) }}"
                                data-document-description="{{ e($isCommitteeReport ? 'Committee Report — ' . $agendaItem->committee_name : ($agendaDocument->description ?? '')) }}"
                                data-recommendation="{{ e($agendaItem->recommendation ?? '') }}"
                                aria-pressed="{{ $isCurrentAgenda ? 'true' : 'false' }}"
                            >
                                <div class="d-flex gap-2">
                                    <span class="badge {{ $isCurrentAgenda ? 'text-bg-light text-primary' : 'text-bg-secondary' }} rounded-pill align-self-start">
                                        {{ $agendaItem->agenda_order ?? $loop->iteration }}
                                    </span>

                                    <span class="text-start flex-grow-1">
                                        <span class="d-block fw-semibold">{{ $documentTitle }}</span>

                                       @if($isPreviousMinutes)
                                            <span class="d-block small mt-1 {{ $isCurrentAgenda ? 'text-white-50' : 'text-muted' }}">
                                                Signed minutes from the previous session
                                            </span>
                                        @elseif($isCommitteeReport)
                                            <span class="d-block small mt-1 {{ $isCurrentAgenda ? 'text-white-50' : 'text-muted' }}">
                                                Committee Report · {{ $agendaItem->committee_name }}
                                            </span>
                                        @else
                                            <span class="d-block small mt-1 {{ $isCurrentAgenda ? 'text-white-50' : 'text-muted' }}">
                                                {{ $agendaDocument->file_name ?? 'No attached file' }}
                                            </span>
                                        @endif

                                        <span class="badge mt-2 {{ $agendaStatusClass }}">
                                            {{ ucwords(str_replace('_', ' ', $agendaStatus)) }}
                                        </span>
                                    </span>
                                </div>
                            </button>
                        @empty
                            <div class="p-4 text-center">
                                <i class="bi bi-folder2-open fs-2 text-muted"></i>
                                <p class="mb-0 mt-2 fw-semibold">No agenda documents</p>
                                <p class="small text-muted mb-0">
                                    Supporting documents assigned to this session will appear here.
                                </p>
                            </div>
                        @endforelse
                  @endif  
                </div>

            </section>

            <div class="dsv-side-note mt-3">

                <i class="bi bi-info-circle me-1"></i>

                Select an agenda item to display its supporting document in the viewer.

            </div>

        </div>

        {{-- Document preview --}}

        <div class="col-12 col-lg-8 col-xl-9">

            <section class="card border-0 shadow-sm">

                <div class="card-header bg-white py-3">

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

                        <div>

                            <h2 class="h6 mb-1" id="viewerDocumentTitle"><i class="bi bi-file-earmark-pdf text-primary me-2"></i>Select an agenda item</h2>

                            <p class="small text-muted mb-0" id="viewerDocumentDescription">

                                The selected supporting document will appear here.

                            </p>

                        </div>

                        <a href="#" id="openDocumentButton" class="btn btn-sm btn-outline-primary d-none" target="_blank" rel="noopener">

                            <i class="bi bi-box-arrow-up-right me-1"></i> Open PDF in New Tab

                        </a>

                    </div>

                </div>

                <div class="card-body p-0">

                    <div id="documentEmptyState" class="text-center p-5">

                        <i class="bi bi-file-earmark-pdf display-4 text-muted"></i>

                        <h3 class="h6 mt-3">No document selected</h3>

                        <p class="text-muted small mb-0">Choose an agenda item from the list to preview its PDF.</p>

                    </div>

                    <iframe

                        id="documentFrame"

                        title="Supporting document preview"

                        class="w-100 border-0 d-none"

                        style="height: 75vh; min-height: 480px;"

                        src="about:blank"

                    ></iframe>

                </div>

            </section>

            {{-- Remarks and discussion --}}

            <section class="card border-0 shadow-sm mt-4">

                <div class="card-header bg-white py-3">

                    <h2 class="h6 mb-0 dsv-card-heading"><span class="dsv-heading-icon"><i class="bi bi-chat-left-text"></i></span>Agenda Discussion</h2>

                    <p class="small text-muted mb-0 mt-1">Remarks are shown for the selected agenda document.</p>

                </div>

                <div class="card-body">

                    @forelse($documents as $agendaItem)

                        @php

                            $agendaDocument = $agendaItem->document;

                            $topLevelRemarks = $agendaDocument && $agendaDocument->documentRemarks

                                ? $agendaDocument->documentRemarks

                                : collect();

                        @endphp

                        <div class="agenda-discussion-panel {{ (int) $currentAgendaItemId === (int) $agendaItem->id ? '' : 'd-none' }}"

                             data-discussion-document="{{ $agendaDocument->id ?? '' }}">
                            @php
                                $itemActions = isset($actionsByItem)
                                    ? $actionsByItem->get($agendaItem->id, collect())
                                    : collect();
                            @endphp

                            @if($itemActions->isNotEmpty())
                                <div class="mb-4">
                                    <h3 class="h6 mb-3"><i class="bi bi-clock-history me-2"></i>Agenda Action History</h3>
                                    <div class="vstack gap-2">
                                        @foreach($itemActions as $agendaAction)
                                            <div class="border rounded p-3">
                                                <div class="d-flex justify-content-between flex-wrap gap-2">
                                                    <strong>{{ ucfirst(str_replace('_', ' ', $agendaAction->action ?? 'Action')) }}</strong>
                                                    <span class="small text-muted">{{ optional($agendaAction->acted_at)->format('M d, Y g:i A') }}</span>
                                                </div>
                                                @if($agendaAction->reason)
                                                    <p class="small mb-1 mt-2">{{ $agendaAction->reason }}</p>
                                                @endif
                                                @if($agendaAction->referred_to)
                                                    <p class="small text-muted mb-0">Referred to: {{ $agendaAction->referred_to }}</p>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if(!$agendaDocument)

                                <p class="text-muted small mb-0">The agenda document record could not be loaded.</p>

                            @elseif($topLevelRemarks->isEmpty())

                                <div class="text-center py-3">

                                    <i class="bi bi-chat-dots fs-3 text-muted"></i>

                                    <p class="small text-muted mt-2 mb-0">No remarks have been added to this document yet.</p>

                                </div>

                            @else

                                <div class="vstack gap-3">

                                    @foreach($topLevelRemarks as $remark)

                                        <article class="border rounded p-3">

                                            <div class="d-flex justify-content-between flex-wrap gap-2">

                                                <strong>{{ $remark->member->member->name ?? $remark->member->name ?? 'Council member' }}</strong>

                                                <span class="small text-muted">{{ optional($remark->created_at)->format('M d, Y g:i A') }}</span>

                                            </div>

                                            <p class="mb-2 mt-2">{{ $remark->remark }}</p>

                                            @if($remark->replies && $remark->replies->isNotEmpty())

                                                <div class="border-start border-3 ps-3 ms-2 mt-3 vstack gap-3">

                                                    @foreach($remark->replies as $reply)

                                                        <div>

                                                            <div class="d-flex justify-content-between flex-wrap gap-2">

                                                                <strong class="small">{{ $reply->member->member->name ?? $reply->member->name ?? 'Council member' }}</strong>

                                                                <span class="small text-muted">{{ optional($reply->created_at)->format('M d, Y g:i A') }}</span>

                                                            </div>

                                                            <p class="small mb-0 mt-1">{{ $reply->remark }}</p>

                                                        </div>

                                                    @endforeach

                                                </div>

                                            @endif

                                        </article>

                                    @endforeach

                                </div>

                            @endif

                        </div>

                    @empty

                        <p class="text-muted small mb-0">No agenda items are assigned to this session.</p>

                    @endforelse

                    @if(\Illuminate\Support\Facades\Route::has('sessions.remark'))

                        <hr class="my-4">

                        <form method="POST" action="{{ route('sessions.remark', $session->id) }}" id="viewerRemarkForm">

                            @csrf

                            <input type="hidden" name="document_id" id="remarkDocumentId" value="">
                            <label for="viewerRemark" class="form-label fw-semibold">Add a remark</label>

                            <textarea

                                name="remark"

                                id="viewerRemark"

                                class="form-control @error('remark') is-invalid @enderror"

                                rows="3"

                                maxlength="5000"

                                required

                                placeholder="Enter your remark for the selected agenda document..."

                            >{{ old('remark') }}</textarea>

                            @error('remark')

                                <div class="invalid-feedback">{{ $message }}</div>

                            @enderror

                            <div class="d-flex justify-content-between align-items-center mt-3 gap-2 dsv-submit-row">

                                <span class="small text-muted">Your remark will be associated with the selected agenda document.</span>

                                <button type="submit" class="btn btn-primary" id="submitRemarkButton" {{ $documents->isEmpty() ? 'disabled' : '' }}>

                                    <i class="bi bi-send me-1"></i> Submit Remark

                                </button>

                            </div>

                        </form>

                    @endif

                </div>

            </section>

        </div>

    </div>

</div>

@endsection

<script>

document.addEventListener('DOMContentLoaded', function () {

    const agendaButtons = document.querySelectorAll('.agenda-document-button');

    const documentFrame = document.getElementById('documentFrame');

    const emptyState = document.getElementById('documentEmptyState');

    const titleElement = document.getElementById('viewerDocumentTitle');

    const descriptionElement = document.getElementById('viewerDocumentDescription');

    const openButton = document.getElementById('openDocumentButton');

    const remarkDocumentId = document.getElementById('remarkDocumentId');

    const submitRemarkButton = document.getElementById('submitRemarkButton');

    const discussionPanels = document.querySelectorAll('.agenda-discussion-panel');

    function selectAgendaItem(button) {

        agendaButtons.forEach(function (item) {

            item.classList.remove('active');

            item.setAttribute('aria-pressed', 'false');

            const badge = item.querySelector('.badge');

            if (badge) {

                badge.classList.remove('text-bg-light', 'text-primary');

                badge.classList.add('text-bg-secondary');

            }

            const filename = item.querySelector('.small');

            if (filename) {

                filename.classList.remove('text-white-50');

                filename.classList.add('text-muted');

            }

        });

        button.classList.add('active');

        button.setAttribute('aria-pressed', 'true');

        const activeBadge = button.querySelector('.badge');

        if (activeBadge) {

            activeBadge.classList.remove('text-bg-secondary');

            activeBadge.classList.add('text-bg-light', 'text-primary');

        }

        const fileUrl = button.dataset.documentUrl || '';

        const documentTitle = button.dataset.documentTitle || 'Supporting document';

        const documentDescription = button.dataset.documentDescription || '';

        const documentId = button.dataset.documentId || '';

        titleElement.textContent = documentTitle;

        descriptionElement.textContent = documentDescription || 'Supporting document for this agenda matter.';

        if (fileUrl) {

            documentFrame.src = fileUrl;

            documentFrame.classList.remove('d-none');

            emptyState.classList.add('d-none');

            openButton.href = fileUrl;

            openButton.classList.remove('d-none');

        } else {

            documentFrame.src = 'about:blank';

            documentFrame.classList.add('d-none');

            emptyState.classList.remove('d-none');

            emptyState.querySelector('h3').textContent = 'No attached PDF';

            emptyState.querySelector('p').textContent = 'This agenda item does not have an attached file available for preview.';

            openButton.classList.add('d-none');

        }

        if (remarkDocumentId) {

            remarkDocumentId.value = documentId;

        }

        if (submitRemarkButton) {

            submitRemarkButton.disabled = !documentId;

        }

        discussionPanels.forEach(function (panel) {

            panel.classList.toggle('d-none', panel.dataset.discussionDocument !== documentId);

        });

    }

    agendaButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            selectAgendaItem(button);

        });

    });

    const currentAgendaButton = document.querySelector(
    '.agenda-document-button[data-current-agenda="1"]'
    );

    if (currentAgendaButton) {
        selectAgendaItem(currentAgendaButton);
    }

});

</script>




