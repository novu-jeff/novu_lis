@extends('layouts.app')

@section('styles')
<style>
    .session-agenda-page {
        --agenda-primary: #2563eb;
        --agenda-primary-dark: #1d4ed8;
        --agenda-text: #0f172a;
        --agenda-muted: #64748b;
        --agenda-border: #e2e8f0;
        --agenda-surface: #ffffff;
        --agenda-soft: #f8fafc;

        color: var(--agenda-text);
        padding-bottom: 2.5rem;
    }

    .session-agenda-page .page-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .session-agenda-page .page-eyebrow {
        display: flex;
        align-items: center;
        gap: .5rem;
        color: var(--agenda-primary);
        font-size: .72rem;
        font-weight: 750;
        letter-spacing: .09em;
        text-transform: uppercase;
        margin-bottom: .6rem;
    }

    .session-agenda-page .page-title {
        color: var(--agenda-text);
        font-size: clamp(1.55rem, 3vw, 2.1rem);
        font-weight: 750;
        letter-spacing: -.04em;
        margin: 0 0 .5rem;
    }

    .session-agenda-page .page-description {
        color: var(--agenda-muted);
        font-size: .9rem;
        line-height: 1.65;
        margin: 0;
    }

    .session-agenda-page .header-icon {
        width: 3.25rem;
        height: 3.25rem;
        flex: 0 0 3.25rem;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--agenda-primary);
        background: #eff6ff;
        border: 1px solid #dbeafe;
        border-radius: 1rem;
        font-size: 1.3rem;
    }

    .session-agenda-page .session-overview {
        background: var(--agenda-surface);
        border: 1px solid var(--agenda-border);
        border-radius: 1rem;
        box-shadow: 0 5px 24px rgba(15, 23, 42, .035);
        overflow: hidden;
        margin-bottom: 1.75rem;
    }

    .session-agenda-page .overview-accent {
        height: 4px;
        background: linear-gradient(90deg, #2563eb, #60a5fa);
    }

    .session-agenda-page .overview-body {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.25rem;
        padding: 1.5rem;
    }

    .session-agenda-page .overview-main {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        min-width: 0;
    }

    .session-agenda-page .overview-icon {
        width: 3rem;
        height: 3rem;
        flex: 0 0 3rem;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--agenda-primary);
        background: #eff6ff;
        border-radius: .85rem;
        font-size: 1.15rem;
    }

    .session-agenda-page .overview-label {
        color: var(--agenda-muted);
        font-size: .7rem;
        font-weight: 750;
        letter-spacing: .075em;
        text-transform: uppercase;
        margin-bottom: .35rem;
    }

    .session-agenda-page .session-title {
        color: var(--agenda-text);
        font-size: 1.15rem;
        font-weight: 750;
        line-height: 1.45;
        overflow-wrap: anywhere;
        margin-bottom: .55rem;
    }

    .session-agenda-page .session-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: .75rem 1rem;
        color: var(--agenda-muted);
        font-size: .83rem;
    }

    .session-agenda-page .session-meta-item {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
    }

    .session-agenda-page .session-meta-item i {
        color: #94a3b8;
    }

    .session-agenda-page .session-state {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        border-radius: 999px;
        padding: .45rem .75rem;
        font-size: .73rem;
        font-weight: 750;
        white-space: nowrap;
    }

    .session-agenda-page .session-state::before {
        content: "";
        width: .4rem;
        height: .4rem;
        border-radius: 50%;
        background: currentColor;
    }

    .session-agenda-page .state-upcoming {
        color: #9a3412;
        background: #fff7ed;
        border: 1px solid #fed7aa;
    }

    .session-agenda-page .state-ongoing {
        color: #1d4ed8;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
    }

    .session-agenda-page .state-completed {
        color: #047857;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
    }

    .session-agenda-page .state-cancelled {
        color: #b91c1c;
        background: #fef2f2;
        border: 1px solid #fecaca;
    }

    .session-agenda-page .state-unknown {
        color: #475569;
        background: #f8fafc;
        border: 1px solid var(--agenda-border);
    }

    .session-agenda-page .packet-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .55rem;
        min-height: 40px;
        padding: .65rem .95rem;
        color: #fff;
        background: var(--agenda-primary);
        border: 1px solid var(--agenda-primary);
        border-radius: .65rem;
        font-size: .8rem;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        transition: background .18s ease, transform .18s ease;
    }

    .session-agenda-page .packet-button:hover {
        color: #fff;
        background: var(--agenda-primary-dark);
        border-color: var(--agenda-primary-dark);
        transform: translateY(-1px);
    }

    .session-agenda-page .closed-notice {
        display: flex;
        align-items: flex-start;
        gap: .85rem;
        padding: 1rem 1.15rem;
        margin-bottom: 1.5rem;
        color: #854d0e;
        background: #fffbeb;
        border: 1px solid #fde68a;
        border-radius: .85rem;
    }

    .session-agenda-page .closed-notice-icon {
        flex: 0 0 auto;
        margin-top: .15rem;
        font-size: 1.05rem;
    }

    .session-agenda-page .closed-notice-title {
        font-size: .85rem;
        font-weight: 750;
        margin-bottom: .2rem;
    }

    .session-agenda-page .closed-notice-text {
        color: #92400e;
        font-size: .82rem;
        line-height: 1.55;
        margin: 0;
    }

    .session-agenda-page .section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .session-agenda-page .section-title {
        color: var(--agenda-text);
        font-size: 1.05rem;
        font-weight: 750;
        margin: 0;
    }

    .session-agenda-page .section-subtitle {
        color: var(--agenda-muted);
        font-size: .82rem;
        margin: .3rem 0 0;
    }

    .session-agenda-page .agenda-accordion {
        display: flex;
        flex-direction: column;
        gap: .85rem;
    }

    .session-agenda-page .agenda-item {
        border: 1px solid var(--agenda-border);
        border-radius: .9rem;
        background: #fff;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .025);
    }

    .session-agenda-page .agenda-item .accordion-header {
        margin: 0;
    }

    .session-agenda-page .agenda-item .accordion-button {
        display: flex;
        align-items: center;
        gap: .9rem;
        padding: 1.1rem 1.25rem;
        color: var(--agenda-text);
        background: #fff;
        box-shadow: none;
        font-size: .9rem;
        font-weight: 700;
        line-height: 1.5;
    }

    .session-agenda-page .agenda-item .accordion-button:not(.collapsed) {
        color: #1d4ed8;
        background: #f8fbff;
        border-bottom: 1px solid var(--agenda-border);
    }

    .session-agenda-page .agenda-item .accordion-button:focus {
        box-shadow: inset 0 0 0 2px rgba(37, 99, 235, .15);
    }

    .session-agenda-page .agenda-number {
        width: 2.1rem;
        height: 2.1rem;
        flex: 0 0 2.1rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #475569;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: .65rem;
        font-size: .8rem;
        font-weight: 800;
    }

    .session-agenda-page .accordion-button:not(.collapsed) .agenda-number {
        color: #1d4ed8;
        background: #dbeafe;
        border-color: #bfdbfe;
    }

    .session-agenda-page .agenda-heading-text {
        min-width: 0;
        flex: 1;
        overflow-wrap: anywhere;
    }

    .session-agenda-page .agenda-item .accordion-body {
        padding: 1.35rem;
    }

    .session-agenda-page .document-panel {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1rem;
        margin-bottom: 1.5rem;
        background: var(--agenda-soft);
        border: 1px solid var(--agenda-border);
        border-radius: .8rem;
    }

    .session-agenda-page .document-info {
        display: flex;
        align-items: center;
        gap: .75rem;
        min-width: 0;
    }

    .session-agenda-page .document-icon {
        width: 2.65rem;
        height: 2.65rem;
        flex: 0 0 2.65rem;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--agenda-primary);
        background: #dbeafe;
        border-radius: .7rem;
        font-size: 1rem;
    }

    .session-agenda-page .document-title {
        color: #334155;
        font-size: .84rem;
        font-weight: 750;
        margin-bottom: .2rem;
    }

    .session-agenda-page .document-description {
        color: var(--agenda-muted);
        font-size: .76rem;
        margin: 0;
    }

    .session-agenda-page .document-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .45rem;
        flex-shrink: 0;
        padding: .55rem .75rem;
        color: #1d4ed8;
        background: #fff;
        border: 1px solid #bfdbfe;
        border-radius: .55rem;
        font-size: .76rem;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
    }

    .session-agenda-page .document-button:hover {
        color: #1e40af;
        background: #eff6ff;
    }

    .session-agenda-page .discussion-heading {
        display: flex;
        align-items: center;
        gap: .65rem;
        padding-bottom: .85rem;
        margin-bottom: 1rem;
        border-bottom: 1px solid var(--agenda-border);
    }

    .session-agenda-page .discussion-heading-icon {
        width: 2.15rem;
        height: 2.15rem;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--agenda-primary);
        background: #eff6ff;
        border-radius: .65rem;
        font-size: .9rem;
    }

    .session-agenda-page .discussion-title {
        color: var(--agenda-text);
        font-size: .925rem;
        font-weight: 750;
        margin: 0;
    }

    .session-agenda-page .discussion-subtitle {
        color: var(--agenda-muted);
        font-size: .77rem;
        margin: .2rem 0 0;
    }

    .session-agenda-page .remarks-list {
        display: flex;
        flex-direction: column;
        gap: .8rem;
    }

    .session-agenda-page .remark-card {
        padding: 1rem;
        background: #fff;
        border: 1px solid var(--agenda-border);
        border-radius: .8rem;
    }

    .session-agenda-page .remark-card.remark-mine {
        background: #f8fbff;
        border-color: #bfdbfe;
    }

    .session-agenda-page .remark-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: .75rem;
        margin-bottom: .6rem;
    }

    .session-agenda-page .remark-author {
        display: flex;
        align-items: center;
        gap: .6rem;
        min-width: 0;
    }

    .session-agenda-page .author-avatar {
        width: 2.15rem;
        height: 2.15rem;
        flex: 0 0 2.15rem;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #475569;
        background: #e2e8f0;
        border-radius: 50%;
        font-size: .8rem;
    }

    .session-agenda-page .remark-mine .author-avatar {
        color: #1d4ed8;
        background: #dbeafe;
    }

    .session-agenda-page .author-name {
        color: #334155;
        font-size: .82rem;
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    .session-agenda-page .author-label {
        display: inline-block;
        margin-left: .35rem;
        padding: .15rem .4rem;
        color: #1d4ed8;
        background: #dbeafe;
        border-radius: 999px;
        font-size: .64rem;
        font-weight: 750;
        vertical-align: middle;
    }

    .session-agenda-page .remark-time {
        color: #94a3b8;
        font-size: .72rem;
        white-space: nowrap;
    }

    .session-agenda-page .remark-text {
        color: #475569;
        font-size: .85rem;
        line-height: 1.7;
        overflow-wrap: anywhere;
        white-space: pre-line;
        margin: 0;
    }

    .session-agenda-page .replies-list {
        display: flex;
        flex-direction: column;
        gap: .65rem;
        margin: 1rem 0 0 1.1rem;
        padding-left: 1rem;
        border-left: 2px solid #e2e8f0;
    }

    .session-agenda-page .reply-card {
        padding: .85rem;
        background: #f8fafc;
        border: 1px solid #e8edf4;
        border-radius: .7rem;
    }

    .session-agenda-page .reply-card.remark-mine {
        background: #eff6ff;
        border-color: #bfdbfe;
    }

    .session-agenda-page .reply-card .author-avatar {
        width: 1.85rem;
        height: 1.85rem;
        flex-basis: 1.85rem;
        font-size: .7rem;
    }

    .session-agenda-page .reply-card .remark-text {
        font-size: .82rem;
    }

    .session-agenda-page .reply-form {
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 1px solid #e8edf4;
    }

    .session-agenda-page .form-label {
        color: #334155;
        font-size: .78rem;
        font-weight: 750;
        margin-bottom: .5rem;
    }

    .session-agenda-page .remark-input {
        min-height: 92px;
        padding: .8rem .9rem;
        color: var(--agenda-text);
        background: #fff;
        border: 1px solid #cbd5e1;
        border-radius: .7rem;
        font-size: .84rem;
        line-height: 1.6;
        resize: vertical;
    }

    .session-agenda-page .remark-input::placeholder {
        color: #94a3b8;
    }

    .session-agenda-page .remark-input:focus {
        border-color: #60a5fa;
        box-shadow: 0 0 0 .2rem rgba(37, 99, 235, .1);
    }

    .session-agenda-page .remark-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .5rem;
        min-height: 37px;
        padding: .55rem .85rem;
        color: #fff;
        background: var(--agenda-primary);
        border: 1px solid var(--agenda-primary);
        border-radius: .55rem;
        font-size: .78rem;
        font-weight: 750;
    }

    .session-agenda-page .remark-submit:hover {
        background: var(--agenda-primary-dark);
        border-color: var(--agenda-primary-dark);
    }

    .session-agenda-page .reply-submit {
        color: #334155;
        background: #fff;
        border: 1px solid #cbd5e1;
    }

    .session-agenda-page .reply-submit:hover {
        color: #1d4ed8;
        background: #eff6ff;
        border-color: #bfdbfe;
    }

    .session-agenda-page .no-remarks {
        display: flex;
        align-items: center;
        gap: .75rem;
        padding: 1rem;
        color: var(--agenda-muted);
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: .75rem;
        font-size: .82rem;
    }

    .session-agenda-page .no-remarks i {
        color: #94a3b8;
        font-size: 1.1rem;
    }

    .session-agenda-page .empty-agenda {
        padding: 3rem 1rem;
        color: var(--agenda-muted);
        background: #fff;
        border: 1px dashed #cbd5e1;
        border-radius: .9rem;
        text-align: center;
    }

    .session-agenda-page .empty-agenda i {
        display: block;
        margin-bottom: .8rem;
        color: #94a3b8;
        font-size: 1.8rem;
    }

    .session-agenda-page .empty-agenda-title {
        color: #334155;
        font-weight: 750;
        margin-bottom: .3rem;
    }

    .session-agenda-page .empty-agenda-description {
        font-size: .82rem;
        margin: 0;
    }

    @media (max-width: 767.98px) {
        .session-agenda-page {
            padding-top: 1.25rem !important;
        }

        .session-agenda-page .overview-body {
            align-items: flex-start;
            flex-direction: column;
            padding: 1.1rem;
        }

        .session-agenda-page .overview-actions {
            width: 100%;
        }

        .session-agenda-page .packet-button {
            width: 100%;
        }

        .session-agenda-page .agenda-item .accordion-button {
            gap: .65rem;
            padding: 1rem;
            font-size: .84rem;
        }

        .session-agenda-page .agenda-item .accordion-body {
            padding: 1rem;
        }

        .session-agenda-page .document-panel {
            align-items: flex-start;
            flex-direction: column;
        }

        .session-agenda-page .document-button {
            width: 100%;
        }

        .session-agenda-page .replies-list {
            margin-left: .35rem;
            padding-left: .7rem;
        }
    }

    @media (max-width: 575.98px) {
        .session-agenda-page .page-header {
            gap: .65rem;
        }

        .session-agenda-page .header-icon {
            width: 2.65rem;
            height: 2.65rem;
            flex-basis: 2.65rem;
            border-radius: .8rem;
            font-size: 1rem;
        }

        .session-agenda-page .page-description {
            font-size: .83rem;
        }

        .session-agenda-page .overview-main {
            gap: .7rem;
        }

        .session-agenda-page .overview-icon {
            width: 2.5rem;
            height: 2.5rem;
            flex-basis: 2.5rem;
        }

        .session-agenda-page .session-title {
            font-size: 1rem;
        }

        .session-agenda-page .remark-header {
            flex-direction: column;
            gap: .35rem;
        }

        .session-agenda-page .remark-time {
            padding-left: 2.75rem;
        }

        .session-agenda-page .remark-submit {
            width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .session-agenda-page .packet-button {
            transition: none;
        }

        .session-agenda-page .packet-button:hover {
            transform: none;
        }
    }
</style>
@endsection

@section('content')
<div class="container py-4 py-lg-5 session-agenda-page">

    {{-- Page header --}}
    <header class="page-header">
        <div>
            <div class="page-eyebrow">
                <i class="fas fa-landmark" aria-hidden="true"></i>
                Legislative Information System
            </div>

            <h1 class="page-title">Session Agenda</h1>

            <p class="page-description">
                Review agenda items, access supporting documents, and participate in session discussions.
            </p>
        </div>

        <div class="header-icon" aria-hidden="true">
            <i class="far fa-calendar-alt"></i>
        </div>
    </header>

    {{-- Session overview --}}
    <section class="session-overview" aria-labelledby="sessionOverviewTitle">
        <div class="overview-accent"></div>

        <div class="overview-body">
            <div class="overview-main">
                <div class="overview-icon" aria-hidden="true">
                    <i class="fas fa-calendar-check"></i>
                </div>

                <div>
                    <div class="overview-label" id="sessionOverviewTitle">
                        Legislative Session
                    </div>

                    <h2 class="session-title">{{ $session->title }}</h2>

                    <div class="session-meta">
                        <span class="session-meta-item">
                            <i class="far fa-calendar" aria-hidden="true"></i>
                            {{ \Carbon\Carbon::parse($session->session_date)->format('F d, Y') }}
                        </span>

                        <span class="session-meta-item">
                            <i class="fas fa-list-ol" aria-hidden="true"></i>
                            {{ $agendaItems->count() }}
                            {{ \Illuminate\Support\Str::plural('agenda item', $agendaItems->count()) }}
                        </span>

                        <span>
                            @if($session->status === 'upcoming')
                                <span class="session-state state-upcoming">Upcoming</span>
                            @elseif($session->status === 'ongoing')
                                <span class="session-state state-ongoing">Ongoing</span>
                            @elseif($session->status === 'completed')
                                <span class="session-state state-completed">Completed</span>
                            @elseif($session->status === 'cancelled')
                                <span class="session-state state-cancelled">Cancelled</span>
                            @else
                                <span class="session-state state-unknown">
                                    {{ ucfirst($session->status ?? 'Unknown') }}
                                </span>
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            @if($session->packet_file)
                <div class="overview-actions">
                    <a href="{{ rtrim(env('CMS_STORAGE_URL'), '/') . '/' . ltrim($session->packet_file, '/') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="packet-button">
                        <i class="fas fa-file-arrow-down" aria-hidden="true"></i>
                        Download Agenda Packet
                    </a>
                </div>
            @endif
        </div>
    </section>

    {{-- Closed discussion notice --}}
    @if($session->status === 'completed')
        <div class="closed-notice" role="status">
            <i class="fas fa-lock closed-notice-icon" aria-hidden="true"></i>

            <div>
                <div class="closed-notice-title">Discussion closed</div>
                <p class="closed-notice-text">
                    This session has already been completed. Existing remarks and replies remain available for review.
                </p>
            </div>
        </div>
    @endif

    {{-- Agenda list --}}
    <section aria-labelledby="agendaSectionTitle">
        <div class="section-heading">
            <div>
                <h2 class="section-title" id="agendaSectionTitle">Agenda Items</h2>
                <p class="section-subtitle">
                    Select an agenda item to view its document and discussion.
                </p>
            </div>
        </div>

       @if($agendaItems->isEmpty())
            <div class="empty-agenda">
                <i class="far fa-folder-open" aria-hidden="true"></i>
                <div class="empty-agenda-title">No agenda items available</div>
                <p class="empty-agenda-description">
                    Agenda items will appear here when they have been added to this session.
                </p>
            </div>
        @else
            <div class="accordion agenda-accordion" id="agendaAccordion">
                @foreach($agendaItems as $index => $doc)
                    @php
                        $isCommitteeReport = $doc->agenda_type === 'committee_report';
                        $document = $doc->document ?? null;

                        $itemId = 'agenda-item-' . $doc->agenda_type . '-' . $doc->id;
                        $collapseId = 'collapse-' . $itemId;
                        $showFirst = $index === 0;

                        $isMine = !$isCommitteeReport && $document &&
                            $document->member_account_id === auth('member')->id();

                        $remarks = $document->documentRemarks ?? collect();
                    @endphp

                    <article class="accordion-item agenda-item">
                        <h3 class="accordion-header" id="heading-{{ $itemId }}">
                            <button
                                class="accordion-button {{ $showFirst ? '' : 'collapsed' }}"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#{{ $collapseId }}"
                                aria-expanded="{{ $showFirst ? 'true' : 'false' }}"
                                aria-controls="{{ $collapseId }}">

                                <span class="agenda-number">
                                    {{ $doc->agenda_order }}.
                                </span>

                                <span class="agenda-heading-text">
                                    {{ $isCommitteeReport
                                        ? 'Committee Report — ' . $doc->committee_name
                                        : ($document->title ?? 'Untitled agenda item') }}
                                </span>
                            </button>
                        </h3>

                        <div
                            id="{{ $collapseId }}"
                            class="accordion-collapse collapse {{ $showFirst ? 'show' : '' }}"
                            aria-labelledby="heading-{{ $itemId }}"
                            data-bs-parent="#agendaAccordion">

                            <div class="accordion-body">


                            @if($isCommitteeReport)

                                {{-- Committee Report --}}
                                <div class="document-panel">
                                    <div class="document-info">
                                        <div class="document-icon" aria-hidden="true">
                                            <i class="fas fa-file-signature"></i>
                                        </div>

                                        <div>
                                            <div class="document-title">Committee Report</div>
                                            <p class="document-description">
                                                Submitted by:
                                                <strong>{{ $doc->committee_name }}</strong>
                                            </p>
                                        </div>
                                    </div>

                                    <a href="{{ route('sessions.committee-report.pdf', [
                                            'id' => $session->id,
                                            'agendaItemId' => $doc->id,
                                        ]) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="document-button">
                                        <i class="fas fa-file-pdf" aria-hidden="true"></i>
                                        View Committee Report
                                    </a>
                                </div>

                                @if($doc->recommendation)
                                    <div class="mt-3 p-3 border rounded">
                                        <h4 class="discussion-title">Committee Recommendation</h4>
                                        <p class="mb-0">{{ $doc->recommendation }}</p>
                                    </div>
                                @endif

                            @else

                                {{-- Regular Supporting Document --}}
                                <div class="document-panel">
                                    <div class="document-info">
                                        <div class="document-icon" aria-hidden="true">
                                            <i class="fas fa-file-alt"></i>
                                        </div>

                                        <div>
                                            <div class="document-title">Supporting Document</div>
                                            <p class="document-description">
                                                Proponent:
                                                <strong>
                                                    @if($isMine)
                                                        You
                                                    @else
                                                        {{ optional($document->member)->name ?? 'Member' }}
                                                    @endif
                                                </strong>
                                            </p>
                                        </div>
                                    </div>

                                    @if($document && $document->file_path)
                                        <a href="{{ asset('storage/' . ltrim($document->file_path, '/')) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="document-button">
                                            <i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i>
                                            View Document
                                        </a>
                                    @endif
                                </div>
                             
                                {{-- Discussion --}}
                                <div class="discussion-heading">
                                    <div class="discussion-heading-icon" aria-hidden="true">
                                        <i class="far fa-comments"></i>
                                    </div>

                                    <div>
                                        <h4 class="discussion-title">Discussion & Remarks</h4>
                                        <p class="discussion-subtitle">
                                            Comments and replies for this agenda item
                                        </p>
                                    </div>
                                </div>

                                @if($remarks->isEmpty())
                                    <div class="no-remarks">
                                        <i class="far fa-comment-dots" aria-hidden="true"></i>
                                        <span>No remarks yet. Start the discussion by adding a remark below.</span>
                                    </div>
                                @else
                                    <div class="remarks-list">
                                        @foreach($remarks as $remark)
                                            @php
                                                $remarkIsMine = $remark->member_account_id === auth('member')->id();
                                                $remarkAuthor = $remarkIsMine
                                                    ? 'You'
                                                    : ($remark->member->member->name ?? 'Member');
                                            @endphp

                                            <article class="remark-card {{ $remarkIsMine ? 'remark-mine' : '' }}">
                                                <div class="remark-header">
                                                    <div class="remark-author">
                                                        <div class="author-avatar" aria-hidden="true">
                                                            <i class="fas fa-user"></i>
                                                        </div>

                                                        <div class="author-name">
                                                            {{ $remarkAuthor }}

                                                            @if($remarkIsMine)
                                                                <span class="author-label">You</span>
                                                            @endif
                                                        </div>
                                                    </div>

                                                    <time class="remark-time"
                                                          datetime="{{ $remark->created_at->toIso8601String() }}">
                                                        {{ $remark->created_at->diffForHumans() }}
                                                    </time>
                                                </div>

                                                <p class="remark-text">{{ $remark->remark }}</p>

                                                {{-- Replies --}}
                                                @if($remark->replies->count())
                                                    <div class="replies-list">
                                                        @foreach($remark->replies as $reply)
                                                            @php
                                                                $replyIsMine = $reply->member_account_id === auth('member')->id();
                                                                $replyAuthor = $replyIsMine
                                                                    ? 'You'
                                                                    : ($reply->member->member->name ?? 'Member');
                                                            @endphp

                                                            <article class="reply-card {{ $replyIsMine ? 'remark-mine' : '' }}">
                                                                <div class="remark-header">
                                                                    <div class="remark-author">
                                                                        <div class="author-avatar" aria-hidden="true">
                                                                            <i class="fas fa-reply"></i>
                                                                        </div>

                                                                        <div class="author-name">
                                                                            {{ $replyAuthor }}

                                                                            @if($replyIsMine)
                                                                                <span class="author-label">You</span>
                                                                            @endif
                                                                        </div>
                                                                    </div>

                                                                    <time class="remark-time"
                                                                          datetime="{{ $reply->created_at->toIso8601String() }}">
                                                                        {{ $reply->created_at->diffForHumans() }}
                                                                    </time>
                                                                </div>

                                                                <p class="remark-text">{{ $reply->remark }}</p>
                                                            </article>
                                                        @endforeach
                                                    </div>
                                                @endif

                                                {{-- Reply form --}}
                                                @if($session->status !== 'completed')
                                                    <form
                                                        method="POST"
                                                        action="{{ route('sessions.remark', $session->id) }}"
                                                        class="reply-form">

                                                        @csrf

                                                        <input type="hidden"
                                                               name="document_id"
                                                               value="{{ $document->id }}">

                                                        <input type="hidden"
                                                               name="parent_id"
                                                               value="{{ $remark->id }}">

                                                        <label class="form-label"
                                                               for="reply-{{ $remark->id }}">
                                                            Reply to this remark
                                                        </label>

                                                        <textarea
                                                            id="reply-{{ $remark->id }}"
                                                            name="remark"
                                                            class="form-control remark-input mb-2"
                                                            rows="2"
                                                            maxlength="5000"
                                                            placeholder="Write your reply..."
                                                            required></textarea>

                                                        <div class="d-flex justify-content-end">
                                                            <button type="submit"
                                                                    class="remark-submit reply-submit">
                                                                <i class="fas fa-reply" aria-hidden="true"></i>
                                                                Submit Reply
                                                            </button>
                                                        </div>
                                                    </form>
                                                @endif
                                            </article>
                                        @endforeach
                                    </div>
                                @endif

                                {{-- New remark form --}}
                                @if($session->status !== 'completed')
                                    <form
                                        method="POST"
                                        action="{{ route('sessions.remark', $session->id) }}"
                                        class="reply-form">

                                        @csrf

                                        <input type="hidden"
                                               name="document_id"
                                               value="{{ $document->id }}">

                                        <label class="form-label"
                                               for="remark-{{ $document->id }}">
                                            Add a remark
                                        </label>

                                        <textarea
                                            id="remark-{{ $document->id }}"
                                            name="remark"
                                            class="form-control remark-input mb-3"
                                            rows="3"
                                            maxlength="5000"
                                            placeholder="Share your comments or observations about this agenda item..."
                                            required></textarea>

                                        <div class="d-flex justify-content-end">
                                            <button type="submit" class="remark-submit">
                                                <i class="fas fa-paper-plane" aria-hidden="true"></i>
                                                Submit Remark
                                            </button>
                                        </div>
                                    </form>
                                @endif
                            @endif  
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection