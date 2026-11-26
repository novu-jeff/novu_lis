@extends('layouts.app')

@section('content')
<style>
    .calendar-page {
        --cal-primary: #315ee8;
        --cal-ink: #172033;
        --cal-muted: #748096;
        padding: clamp(1rem, 2.5vw, 2.25rem);
        color: var(--cal-ink);
    }
    .cal-hero {
        display: flex; align-items: flex-end; justify-content: space-between; gap: 1rem;
        margin-bottom: 1.5rem; flex-wrap: wrap;
    }
    .cal-eyebrow {
        display: inline-flex; align-items: center; gap: .5rem; margin-bottom: .5rem;
        color: var(--cal-primary); font-size: .75rem; font-weight: 800; letter-spacing: .12em; text-transform: uppercase;
    }
    .cal-title { margin: 0; color: var(--cal-ink); font-size: clamp(1.65rem, 2.4vw, 2.2rem); font-weight: 800; letter-spacing: -.04em; }
    .cal-subtitle { margin: .45rem 0 0; color: var(--cal-muted); }
    .cal-status { display: inline-flex; align-items: center; gap: .5rem; padding: .55rem .8rem; border: 1px solid #e7ecf5; border-radius: 999px; background: #fff; color: #58647a; font-size: .8rem; font-weight: 700; }
    .cal-status-dot { width: .5rem; height: .5rem; border-radius: 50%; background: #22a06b; }
    .cal-panel { padding: clamp(.85rem, 2vw, 1.5rem); border: 1px solid #e8edf5; border-radius: 20px; background: #fff; box-shadow: 0 8px 28px rgba(22,34,58,.045); }
    #calendar { min-height: 620px; }
    .fc { --fc-border-color: #e9edf5; --fc-page-bg-color: #fff; --fc-neutral-bg-color: #f8faff; --fc-today-bg-color: #eef3ff; color: var(--cal-ink); }
    .fc .fc-toolbar { gap: .75rem; flex-wrap: wrap; margin-bottom: 1.25rem !important; }
    .fc .fc-toolbar-title { font-size: clamp(1.15rem, 2vw, 1.5rem); font-weight: 800; letter-spacing: -.03em; }
    .fc .fc-button-primary { background: var(--cal-primary); border-color: var(--cal-primary); border-radius: 9px; box-shadow: none !important; font-weight: 700; }
    .fc .fc-button-primary:hover, .fc .fc-button-primary:focus { background: #244dcc; border-color: #244dcc; }
    .fc .fc-button-primary:disabled { background: #9eafea; border-color: #9eafea; }
    .fc .fc-button-group > .fc-button { border-radius: 8px; }
    .fc .fc-button-group > .fc-button:not(:first-child) { margin-left: 3px; }
    .fc .fc-col-header-cell { padding: .75rem .25rem; background: #f8faff; }
    .fc .fc-col-header-cell-cushion { color: #66728a; font-size: .75rem; font-weight: 800; text-decoration: none; text-transform: uppercase; letter-spacing: .04em; }
    .fc .fc-daygrid-day-number { padding: .55rem; color: #536078; font-size: .85rem; text-decoration: none; }
    .fc .fc-daygrid-day-frame { min-height: 90px; }
    .fc .fc-event { border: 0; border-radius: 6px; padding: 2px 4px; font-size: .78rem; font-weight: 700; cursor: pointer; }
    .fc .fc-list-event:hover td { background: #f4f7ff; }
    .fc .fc-list-event-title a { color: var(--cal-ink); font-weight: 700; text-decoration: none; }
    .cal-loading { display: none; margin: 0 0 1rem; padding: .75rem 1rem; border: 1px solid #dfe7ff; border-radius: 12px; background: #f5f7ff; color: #3155c9; font-size: .9rem; }
    .cal-loading.is-visible { display: block; }
    .cal-modal-icon { display: inline-flex; align-items: center; justify-content: center; width: 2.65rem; height: 2.65rem; margin-right: .8rem; border-radius: 12px; background: #eef3ff; color: var(--cal-primary); font-size: 1.15rem; }
    .cal-detail-label { display: block; margin-bottom: .25rem; color: var(--cal-muted); font-size: .72rem; font-weight: 800; letter-spacing: .07em; text-transform: uppercase; }
    .cal-detail-value { color: var(--cal-ink); font-weight: 600; overflow-wrap: anywhere; }
    .cal-detail-card { height: 100%; padding: .9rem; border: 1px solid #e9edf5; border-radius: 12px; background: #fbfcff; }
    @media (max-width: 767.98px) {
        .calendar-page { padding: 1rem; }
        .cal-panel { padding: .65rem; border-radius: 15px; }
        #calendar { min-height: 500px; }
        .fc .fc-toolbar { align-items: flex-start; }
        .fc .fc-toolbar-title { font-size: 1.1rem; }
        .fc .fc-button { padding: .35rem .5rem; font-size: .8rem; }
        .fc .fc-daygrid-day-frame { min-height: 62px; }
    }
</style>

<div class="container-fluid calendar-page">
    <header class="cal-hero">
        <div>
            <div class="cal-eyebrow"><i class="fa-regular fa-calendar-days" aria-hidden="true"></i> Events & Activities</div>
            <h1 class="cal-title">Calendar Events</h1>
            <p class="cal-subtitle">Browse upcoming meetings, programs, and scheduled activities.</p>
        </div>
        <div class="cal-status"><span class="cal-status-dot"></span> Event calendar</div>
    </header>

    <div id="calendar-loading" class="cal-loading" role="status" aria-live="polite">
        <i class="fa-solid fa-spinner fa-spin me-2" aria-hidden="true"></i>Loading calendar events…
    </div>

    <section class="cal-panel" aria-label="Calendar of events">
        <div id="calendar"></div>
    </section>
</div>

<div class="modal fade" id="eventModal" tabindex="-1" aria-labelledby="eventModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius:20px; overflow:hidden;">
            <div class="modal-header border-bottom-0 px-4 pt-4 pb-3">
                <div class="d-flex align-items-center min-w-0">
                    <span class="cal-modal-icon"><i class="fa-regular fa-calendar-check" aria-hidden="true"></i></span>
                    <div class="min-w-0">
                        <div class="cal-eyebrow mb-1">Event information</div>
                        <h2 class="modal-title fs-5 fw-bold mb-0" id="eventModalLabel">Event Details</h2>
                    </div>
                </div>
                <button type="button" class="btn-close ms-3" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4 pb-4 pt-2">
                <div class="mb-3">
                    <span class="cal-detail-label">Title</span>
                    <div class="cal-detail-value" id="event-title">—</div>
                </div>
                <div class="mb-3">
                    <span class="cal-detail-label">Description</span>
                    <div class="cal-detail-value" id="event-description" style="white-space:pre-line;">—</div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-sm-6"><div class="cal-detail-card"><span class="cal-detail-label"><i class="fa-regular fa-clock me-1" aria-hidden="true"></i>Start</span><div class="cal-detail-value" id="event-start">—</div></div></div>
                    <div class="col-sm-6"><div class="cal-detail-card"><span class="cal-detail-label"><i class="fa-regular fa-clock me-1" aria-hidden="true"></i>End</span><div class="cal-detail-value" id="event-end">—</div></div></div>
                </div>
                <div class="d-flex align-items-center justify-content-between gap-3 p-3 rounded-3" style="background:#f7f9fc;">
                    <span class="text-muted small fw-semibold">All-day event</span>
                    <span class="badge rounded-pill text-bg-light border" id="event-allDay">—</span>
                </div>
            </div>
            <div class="modal-footer border-top-0 px-4 pb-4 pt-0">
                <button type="button" class="btn btn-outline-secondary rounded-3 px-4 fw-semibold" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
(() => {
    'use strict';

    const BASE_URL = @json($api);

    document.addEventListener('DOMContentLoaded', () => {
        const calendarEl = document.getElementById('calendar');
        const modalEl = document.getElementById('eventModal');
        const loadingEl = document.getElementById('calendar-loading');

        if (!calendarEl || !modalEl || !window.FullCalendar || !window.axios || !window.bootstrap) {
            console.error('Calendar setup failed: required element or library is missing.');
            if (loadingEl) {
                loadingEl.classList.add('is-visible');
                loadingEl.textContent = 'The calendar could not be initialized. Please refresh the page.';
            }
            return;
        }

        const eventModal = bootstrap.Modal.getOrCreateInstance(modalEl);
        const formatDate = date => date ? date.toLocaleString(undefined, {
            year: 'numeric', month: 'short', day: 'numeric', hour: 'numeric', minute: '2-digit'
        }) : '—';

        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            height: 'auto',
            contentHeight: 650,
            expandRows: true,
            nowIndicator: true,
            dayMaxEvents: true,
            navLinks: true,
            selectable: false,
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
            },
            buttonText: { today: 'Today', month: 'Month', week: 'Week', day: 'Day', list: 'Agenda' },
            loading(isLoading) {
                if (loadingEl) loadingEl.classList.toggle('is-visible', isLoading);
            },
            events(fetchInfo, successCallback, failureCallback) {
                axios.get(`${String(BASE_URL).replace(/\/$/, '')}/api/calendar-event`, {
                    headers: { Accept: 'application/json' }
                }).then(response => {
                    const rawEvents = response?.data?.data;
                    if (!Array.isArray(rawEvents)) throw new Error('Unexpected calendar API response format.');
                    const events = rawEvents.map(event => ({
                        id: event.id,
                        title: event.title || 'Untitled event',
                        start: event.start,
                        end: event.end || undefined,
                        color: event.color || '#315ee8',
                        allDay: event.all_day === 1 || event.all_day === true || event.all_day === '1',
                        extendedProps: { description: event.description || 'No description provided.' }
                    }));
                    successCallback(events);
                }).catch(error => {
                    console.error('Error fetching calendar events:', error);
                    failureCallback(error);
                });
            },
            eventClick(info) {
                info.jsEvent.preventDefault();
                const event = info.event;
                const text = (id, value) => {
                    const el = document.getElementById(id);
                    if (el) el.textContent = value ?? '—';
                };
                text('event-title', event.title || 'Untitled event');
                text('event-description', event.extendedProps.description || 'No description provided.');
                text('event-start', formatDate(event.start));
                text('event-end', formatDate(event.end));
                text('event-allDay', event.allDay ? 'Yes' : 'No');
                eventModal.show();
            },
            eventDidMount(info) {
                info.el.setAttribute('title', info.event.title);
            }
        });

        calendar.render();
    });
})();
</script>
@endsection
