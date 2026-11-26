@extends('layouts.app')

@section('styles')
<style>
    .upcoming-sessions-page {
        --lis-primary: #2563eb;
        --lis-primary-dark: #1d4ed8;
        --lis-text: #0f172a;
        --lis-muted: #64748b;
        --lis-border: #e2e8f0;
        --lis-surface: #ffffff;
        --lis-background: #f8fafc;

        color: var(--lis-text);
        padding-bottom: 2.5rem;
    }

    .upcoming-sessions-page .page-heading {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1.25rem;
        margin-bottom: 1.75rem;
    }

    .upcoming-sessions-page .heading-content {
        min-width: 0;
    }

    .upcoming-sessions-page .page-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        color: var(--lis-primary);
        font-size: .72rem;
        font-weight: 750;
        letter-spacing: .09em;
        text-transform: uppercase;
        margin-bottom: .6rem;
    }

    .upcoming-sessions-page .page-title {
        color: var(--lis-text);
        font-size: clamp(1.6rem, 3vw, 2.15rem);
        font-weight: 750;
        letter-spacing: -.045em;
        line-height: 1.2;
        margin: 0 0 .55rem;
    }

    .upcoming-sessions-page .page-description {
        color: var(--lis-muted);
        font-size: .925rem;
        line-height: 1.65;
        max-width: 650px;
        margin: 0;
    }

    .upcoming-sessions-page .heading-icon {
        width: 3.25rem;
        height: 3.25rem;
        flex: 0 0 3.25rem;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--lis-primary);
        background: #eff6ff;
        border: 1px solid #dbeafe;
        border-radius: 1rem;
        font-size: 1.3rem;
    }

    .upcoming-sessions-page .sessions-card {
        background: var(--lis-surface);
        border: 1px solid var(--lis-border);
        border-radius: 1rem;
        overflow: hidden;
        box-shadow: 0 5px 24px rgba(15, 23, 42, .035);
    }

    .upcoming-sessions-page .sessions-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.25rem 1.5rem;
        background: #fff;
        border-bottom: 1px solid var(--lis-border);
    }

    .upcoming-sessions-page .sessions-card-title {
        display: flex;
        align-items: center;
        gap: .65rem;
        color: var(--lis-text);
        font-size: 1rem;
        font-weight: 750;
        margin: 0;
    }

    .upcoming-sessions-page .card-title-icon {
        color: var(--lis-primary);
        font-size: .95rem;
    }

    .upcoming-sessions-page .sessions-card-subtitle {
        color: var(--lis-muted);
        font-size: .825rem;
        margin: .35rem 0 0;
    }

    .upcoming-sessions-page .session-count {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        flex-shrink: 0;
        padding: .45rem .75rem;
        color: #334155;
        background: #f8fafc;
        border: 1px solid var(--lis-border);
        border-radius: .65rem;
        font-size: .78rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .upcoming-sessions-page .sessions-table {
        width: 100%;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .upcoming-sessions-page .sessions-table thead th {
        padding: .9rem 1.35rem;
        color: #64748b;
        background: #f8fafc;
        border-bottom: 1px solid var(--lis-border);
        font-size: .69rem;
        font-weight: 750;
        letter-spacing: .075em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .upcoming-sessions-page .sessions-table tbody td {
        padding: 1.15rem 1.35rem;
        background: #fff;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .upcoming-sessions-page .sessions-table tbody tr {
        transition: background-color .18s ease;
    }

    .upcoming-sessions-page .sessions-table tbody tr:hover td {
        background: #fafcff;
    }

    .upcoming-sessions-page .sessions-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .upcoming-sessions-page .session-info {
        display: flex;
        align-items: flex-start;
        gap: .8rem;
        min-width: 180px;
    }

    .upcoming-sessions-page .session-icon {
        width: 2.4rem;
        height: 2.4rem;
        flex: 0 0 2.4rem;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #475569;
        background: #f1f5f9;
        border-radius: .7rem;
        font-size: .9rem;
    }

    .upcoming-sessions-page .session-title {
        color: var(--lis-text);
        font-size: .9rem;
        font-weight: 700;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .upcoming-sessions-page .session-date {
        display: inline-flex;
        align-items: center;
        gap: .55rem;
        color: #475569;
        font-size: .85rem;
        font-weight: 550;
        white-space: nowrap;
    }

    .upcoming-sessions-page .session-date i {
        color: #94a3b8;
        font-size: .85rem;
    }

    .upcoming-sessions-page .session-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .45rem;
        padding: .42rem .7rem;
        border-radius: 999px;
        font-size: .73rem;
        font-weight: 750;
        line-height: 1.2;
        white-space: nowrap;
    }

    .upcoming-sessions-page .session-status::before {
        content: "";
        width: .4rem;
        height: .4rem;
        flex: 0 0 .4rem;
        border-radius: 50%;
        background: currentColor;
    }

    .upcoming-sessions-page .status-upcoming {
        color: #9a3412;
        background: #fff7ed;
        border: 1px solid #fed7aa;
    }

    .upcoming-sessions-page .status-ongoing {
        color: #1d4ed8;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
    }

    .upcoming-sessions-page .status-completed {
        color: #047857;
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
    }

    .upcoming-sessions-page .status-cancelled {
        color: #b91c1c;
        background: #fef2f2;
        border: 1px solid #fecaca;
    }

    .upcoming-sessions-page .status-unknown {
        color: #475569;
        background: #f8fafc;
        border: 1px solid var(--lis-border);
    }

    .upcoming-sessions-page .session-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: .5rem;
        min-width: 250px;
    }

    .upcoming-sessions-page .session-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .5rem;
        min-height: 36px;
        padding: .5rem .75rem;
        border-radius: .55rem;
        font-size: .775rem;
        font-weight: 700;
        line-height: 1.25;
        white-space: nowrap;
        text-decoration: none;
        transition: background-color .18s ease,
                    border-color .18s ease,
                    box-shadow .18s ease,
                    transform .18s ease;
    }

    .upcoming-sessions-page .session-action:hover {
        transform: translateY(-1px);
    }

    .upcoming-sessions-page .session-action:focus-visible {
        outline: 3px solid rgba(37, 99, 235, .25);
        outline-offset: 2px;
    }

    .upcoming-sessions-page .action-agenda {
        color: #1d4ed8;
        background: #fff;
        border: 1px solid #bfdbfe;
    }

    .upcoming-sessions-page .action-agenda:hover {
        color: #1e40af;
        background: #eff6ff;
        border-color: #93c5fd;
    }

    .upcoming-sessions-page .action-viewer {
        color: #fff;
        background: var(--lis-primary);
        border: 1px solid var(--lis-primary);
        box-shadow: 0 2px 5px rgba(37, 99, 235, .12);
    }

    .upcoming-sessions-page .action-viewer:hover {
        color: #fff;
        background: var(--lis-primary-dark);
        border-color: var(--lis-primary-dark);
        box-shadow: 0 4px 10px rgba(37, 99, 235, .18);
    }

    .upcoming-sessions-page .empty-state {
        padding: 4rem 1.25rem !important;
        text-align: center;
        color: var(--lis-muted);
    }

    .upcoming-sessions-page .empty-state-icon {
        width: 4rem;
        height: 4rem;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.15rem;
        color: #64748b;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 1.1rem;
        font-size: 1.5rem;
    }

    .upcoming-sessions-page .empty-state-title {
        color: #334155;
        font-size: .975rem;
        font-weight: 750;
        margin-bottom: .4rem;
    }

    .upcoming-sessions-page .empty-state-description {
        max-width: 360px;
        margin: 0 auto;
        color: var(--lis-muted);
        font-size: .85rem;
        line-height: 1.6;
    }

    @media (max-width: 991.98px) {
        .upcoming-sessions-page .sessions-table thead th,
        .upcoming-sessions-page .sessions-table tbody td {
            padding-left: 1rem;
            padding-right: 1rem;
        }

        .upcoming-sessions-page .session-actions {
            min-width: 0;
        }
    }

    @media (max-width: 767.98px) {
        .upcoming-sessions-page {
            padding-top: 1.25rem !important;
        }

        .upcoming-sessions-page .page-heading {
            margin-bottom: 1.25rem;
        }

        .upcoming-sessions-page .heading-icon {
            width: 2.8rem;
            height: 2.8rem;
            flex-basis: 2.8rem;
            border-radius: .85rem;
            font-size: 1.1rem;
        }

        .upcoming-sessions-page .sessions-card {
            border-radius: .85rem;
        }

        .upcoming-sessions-page .sessions-card-header {
            padding: 1rem;
        }

        .upcoming-sessions-page .session-actions {
            justify-content: flex-start;
        }
    }

    @media (max-width: 575.98px) {
        .upcoming-sessions-page .page-heading {
            gap: .75rem;
        }

        .upcoming-sessions-page .page-description {
            font-size: .85rem;
        }

        .upcoming-sessions-page .sessions-card-header {
            align-items: flex-start !important;
        }

        .upcoming-sessions-page .session-count {
            font-size: .72rem;
            padding: .4rem .55rem;
        }

        .upcoming-sessions-page .sessions-table thead th,
        .upcoming-sessions-page .sessions-table tbody td {
            padding: .9rem .8rem;
        }

        .upcoming-sessions-page .session-info {
            gap: .6rem;
        }

        .upcoming-sessions-page .session-icon {
            width: 2rem;
            height: 2rem;
            flex-basis: 2rem;
            font-size: .8rem;
        }

        .upcoming-sessions-page .session-actions {
            align-items: stretch;
            flex-direction: column;
        }

        .upcoming-sessions-page .session-action {
            width: 100%;
            min-height: 38px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .upcoming-sessions-page .sessions-table tbody tr,
        .upcoming-sessions-page .session-action {
            transition: none;
        }

        .upcoming-sessions-page .session-action:hover {
            transform: none;
        }
    }
</style>
@endsection

@section('content')
<div class="container py-4 py-lg-5 upcoming-sessions-page">

    <header class="page-heading">
        <div class="heading-content">
            <div class="page-eyebrow">
                <i class="fas fa-landmark" aria-hidden="true"></i>
                Legislative Information System
            </div>

            <h1 class="page-title">Upcoming Sessions</h1>

            <p class="page-description">
                Review scheduled legislative sessions and access their published agendas and digital session viewers.
            </p>
        </div>

        <div class="heading-icon" aria-hidden="true">
            <i class="far fa-calendar-alt"></i>
        </div>
    </header>

    <section class="sessions-card" aria-labelledby="sessionsCardTitle">
        <div class="sessions-card-header">
            <div>
                <h2 class="sessions-card-title" id="sessionsCardTitle">
                    <i class="fas fa-calendar-check card-title-icon" aria-hidden="true"></i>
                    Session Schedule
                </h2>

                <p class="sessions-card-subtitle">
                    Sessions available to your account
                </p>
            </div>

            <span class="session-count">
                <i class="fas fa-layer-group" aria-hidden="true"></i>
                {{ $sessions->count() }}
                {{ \Illuminate\Support\Str::plural('session', $sessions->count()) }}
            </span>
        </div>

        <div class="table-responsive">
            <table class="table sessions-table">
                <thead>
                    <tr>
                        <th scope="col">Session</th>
                        <th scope="col">Date</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($sessions as $session)
                        <tr>
                            <td>
                                <div class="session-info">
                                    <div class="session-icon" aria-hidden="true">
                                        <i class="far fa-calendar-alt"></i>
                                    </div>

                                    <div class="session-title">
                                        {{ $session->title }}
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="session-date">
                                    <i class="far fa-clock" aria-hidden="true"></i>
                                    {{ \Carbon\Carbon::parse($session->session_date)->format('M d, Y') }}
                                </span>
                            </td>

                            <td>
                                @if($session->status == 'upcoming')
                                    <span class="session-status status-upcoming">Upcoming</span>
                                @elseif($session->status == 'completed')
                                    <span class="session-status status-completed">Completed</span>
                                @elseif($session->status == 'cancelled')
                                    <span class="session-status status-cancelled">Cancelled</span>
                                @elseif($session->status == 'ongoing')
                                    <span class="session-status status-ongoing">Ongoing</span>
                                @else
                                    <span class="session-status status-unknown">
                                        {{ ucfirst($session->status ?? 'Unknown') }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="session-actions">
                                    <a href="{{ route('sessions.agenda', $session->id) }}"
                                       class="session-action action-agenda">
                                        <i class="fas fa-list-alt" aria-hidden="true"></i>
                                        View Agenda
                                    </a>

                                    <a href="{{ route('sessions.viewer', $session->id) }}"
                                       class="session-action action-viewer">
                                        <i class="fas fa-display" aria-hidden="true"></i>
                                        Digital Viewer
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-state">
                                <div class="empty-state-icon" aria-hidden="true">
                                    <i class="far fa-calendar"></i>
                                </div>

                                <div class="empty-state-title">
                                    No sessions available
                                </div>

                                <p class="empty-state-description">
                                    Scheduled legislative sessions will appear here when they become available.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
