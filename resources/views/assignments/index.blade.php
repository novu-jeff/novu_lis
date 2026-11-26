@extends('layouts.app')

<style>
    .assignments-page {
        --assignment-primary: #3457d5;
        --assignment-primary-light: #eef2ff;
        --assignment-border: #e8ecf3;
        --assignment-muted: #697586;
        padding-top: 2rem;
        padding-bottom: 3rem;
    }

    .assignments-page .page-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        color: var(--assignment-primary);
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .1em;
        text-transform: uppercase;
        margin-bottom: .6rem;
    }

    .assignments-page .page-title {
        color: #172033;
        font-size: clamp(1.65rem, 3vw, 2.2rem);
        font-weight: 750;
        letter-spacing: -.045em;
        margin-bottom: .5rem;
    }

    .assignments-page .page-description {
        color: var(--assignment-muted);
        font-size: .95rem;
        margin-bottom: 0;
    }

    .assignments-page .summary-card {
        background: #fff;
        border: 1px solid var(--assignment-border);
        border-radius: 16px;
        padding: 1.1rem 1.25rem;
        height: 100%;
        display: flex;
        align-items: center;
        gap: 1rem;
        box-shadow: 0 3px 12px rgba(24, 39, 75, .035);
    }

    .assignments-page .summary-icon {
        width: 46px;
        height: 46px;
        flex: 0 0 46px;
        display: grid;
        place-items: center;
        border-radius: 13px;
        background: var(--assignment-primary-light);
        color: var(--assignment-primary);
        font-size: 1.15rem;
    }

    .assignments-page .summary-label {
        color: var(--assignment-muted);
        font-size: .8rem;
        margin-bottom: .2rem;
    }

    .assignments-page .summary-value {
        color: #172033;
        font-size: 1.5rem;
        line-height: 1.2;
        font-weight: 750;
        margin: 0;
    }

    .assignments-page .toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin: 1.75rem 0 1.15rem;
    }

    .assignments-page .search-wrap {
        position: relative;
        flex: 1 1 280px;
        max-width: 470px;
    }

    .assignments-page .search-wrap > i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #8a94a6;
        pointer-events: none;
    }

    .assignments-page .search-input {
        width: 100%;
        min-height: 45px;
        border: 1px solid var(--assignment-border);
        border-radius: 11px;
        padding: .7rem 1rem .7rem 2.7rem;
        color: #172033;
        background: #fff;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .assignments-page .search-input:focus {
        border-color: var(--assignment-primary);
        box-shadow: 0 0 0 3px rgba(52, 87, 213, .1);
    }

    .assignments-page .toolbar-actions {
        display: flex;
        flex-wrap: wrap;
        gap: .55rem;
    }

    .assignments-page .toolbar-btn {
        min-height: 41px;
        border: 1px solid var(--assignment-border);
        background: #fff;
        color: #344054;
        border-radius: 10px;
        padding: .6rem .85rem;
        font-size: .84rem;
        font-weight: 600;
        transition: all .2s;
    }

    .assignments-page .toolbar-btn:hover {
        background: #f8faff;
        border-color: #cbd5e1;
    }

    .assignments-page .results-label {
        color: var(--assignment-muted);
        font-size: .83rem;
        margin-bottom: 1rem;
    }

    .assignments-page .assignment-card {
        height: 100%;
        overflow: hidden;
        background: #fff;
        border: 1px solid var(--assignment-border);
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(24, 39, 75, .035);
        transition: border-color .2s, box-shadow .2s, transform .2s;
    }

    .assignments-page .assignment-card:hover {
        border-color: #d5dcf0;
        box-shadow: 0 8px 25px rgba(24, 39, 75, .07);
        transform: translateY(-2px);
    }

    .assignments-page .assignment-toggle {
        display: flex;
        align-items: center;
        gap: .9rem;
        width: 100%;
        min-height: 98px;
        padding: 1.15rem;
        border: 0;
        background: transparent;
        text-align: left;
        cursor: pointer;
    }

    .assignments-page .assignment-toggle:focus-visible {
        outline: 3px solid rgba(52, 87, 213, .25);
        outline-offset: -3px;
    }

    .assignments-page .assignment-icon {
        display: grid;
        place-items: center;
        width: 46px;
        height: 46px;
        flex: 0 0 46px;
        border-radius: 13px;
        color: var(--assignment-primary);
        background: var(--assignment-primary-light);
        font-size: 1.1rem;
    }

    .assignments-page .assignment-info {
        min-width: 0;
        flex: 1;
    }

    .assignments-page .assignment-name {
        color: #1d2939;
        font-size: .98rem;
        line-height: 1.45;
        font-weight: 700;
        margin: 0 0 .35rem;
        overflow-wrap: anywhere;
    }

    .assignments-page .assignment-meta {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: .4rem;
        color: var(--assignment-muted);
        font-size: .78rem;
    }

    .assignments-page .member-count {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        padding: .22rem .55rem;
        border-radius: 7px;
        background: #f2f4f7;
        color: #475467;
        font-weight: 600;
    }

    .assignments-page .assignment-chevron {
        color: #7b8798;
        font-size: .9rem;
        transition: transform .25s ease;
    }

    .assignments-page .assignment-toggle[aria-expanded="true"] .assignment-chevron {
        transform: rotate(180deg);
    }

    .assignments-page .assignment-body {
        display: grid;
        grid-template-rows: 0fr;
        transition: grid-template-rows .28s ease;
        border-top: 0 solid var(--assignment-border);
    }

    .assignments-page .assignment-body.is-open {
        grid-template-rows: 1fr;
        border-top-width: 1px;
    }

    .assignments-page .assignment-body-inner {
        min-height: 0;
        overflow: hidden;
    }

    .assignments-page .roster-heading {
        display: flex;
        align-items: center;
        gap: .5rem;
        padding: .85rem 1rem;
        background: #fafbfc;
        border-bottom: 1px solid var(--assignment-border);
        color: #667085;
        font-size: .72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .06em;
    }

    .assignments-page .member-row {
        display: flex;
        align-items: center;
        gap: .75rem;
        padding: .85rem 1rem;
        border-bottom: 1px solid #f0f2f5;
    }

    .assignments-page .member-row:last-child {
        border-bottom: 0;
    }

    .assignments-page .member-avatar {
        width: 37px;
        height: 37px;
        flex: 0 0 37px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: #eef2ff;
        color: #3457d5;
        font-size: .75rem;
        font-weight: 750;
    }

    .assignments-page .member-details {
        flex: 1;
        min-width: 0;
    }

    .assignments-page .member-name {
        color: #344054;
        font-size: .87rem;
        font-weight: 650;
        line-height: 1.4;
        overflow-wrap: anywhere;
        margin-bottom: .2rem;
    }

    .assignments-page .member-position {
        color: var(--assignment-muted);
        font-size: .77rem;
        overflow-wrap: anywhere;
    }

    .assignments-page .position-badge {
        display: inline-block;
        margin-left: .3rem;
        padding: .13rem .4rem;
        border-radius: 5px;
        background: #eaf8ef;
        color: #218653;
        font-size: .65rem;
        font-weight: 700;
        vertical-align: middle;
    }

    .assignments-page .no-members {
        padding: 1.5rem 1rem;
        text-align: center;
        color: var(--assignment-muted);
        font-size: .85rem;
    }

    .assignments-page .state-panel {
        grid-column: 1 / -1;
        padding: 3rem 1.25rem;
        text-align: center;
        background: #fff;
        border: 1px dashed #d8dee9;
        border-radius: 16px;
    }

    .assignments-page .state-icon {
        width: 56px;
        height: 56px;
        display: grid;
        place-items: center;
        margin: 0 auto 1rem;
        border-radius: 16px;
        background: #f2f4f7;
        color: #667085;
        font-size: 1.35rem;
    }

    .assignments-page .state-title {
        color: #1d2939;
        font-size: 1rem;
        font-weight: 700;
        margin-bottom: .4rem;
    }

    .assignments-page .state-description {
        color: var(--assignment-muted);
        font-size: .87rem;
        margin-bottom: 0;
    }

    .assignments-page .state-action {
        margin-top: 1rem;
        border: 0;
        border-radius: 9px;
        padding: .65rem 1rem;
        background: var(--assignment-primary);
        color: #fff;
        font-size: .85rem;
        font-weight: 600;
    }

    .assignments-page .state-action:hover {
        background: #2946b7;
    }

    .assignments-page .loading-spinner {
        width: 30px;
        height: 30px;
        margin: 0 auto 1rem;
        border: 3px solid #e4e9f7;
        border-top-color: var(--assignment-primary);
        border-radius: 50%;
        animation: assignment-spin .7s linear infinite;
    }

    @keyframes assignment-spin {
        to { transform: rotate(360deg); }
    }

    @media (max-width: 575.98px) {
        .assignments-page {
            padding-top: 1.25rem;
        }

        .assignments-page .toolbar {
            align-items: stretch;
        }

        .assignments-page .search-wrap {
            max-width: none;
        }

        .assignments-page .toolbar-actions {
            width: 100%;
        }

        .assignments-page .toolbar-btn {
            flex: 1;
        }

        .assignments-page .assignment-toggle {
            padding: 1rem;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .assignments-page *,
        .assignments-page *::before,
        .assignments-page *::after {
            animation-duration: .01ms !important;
            transition-duration: .01ms !important;
        }
    }
</style>

@section('content')
<div class="container assignments-page">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <div class="page-eyebrow">
                <i class="fa-solid fa-landmark"></i>
                Legislative Information System
            </div>
            <h1 class="page-title">Assignments &amp; Members</h1>
            <p class="page-description">
                View district assignments and the members assigned to each one.
            </p>
        </div>
        <div class="text-muted small">
            <i class="fa-solid fa-users me-1"></i>
            Assignment directory
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="summary-card">
                <div class="summary-icon">
                    <i class="fa-solid fa-list-check"></i>
                </div>
                <div>
                    <div class="summary-label">Total Assignments</div>
                    <p class="summary-value" id="totalAssignments">—</p>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4">
            <div class="summary-card">
                <div class="summary-icon">
                    <i class="fa-solid fa-user-group"></i>
                </div>
                <div>
                    <div class="summary-label">Member Entries</div>
                    <p class="summary-value" id="totalMembers">—</p>
                </div>
            </div>
        </div>
    </div>

    <div class="toolbar">
        <div class="search-wrap">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input
                type="search"
                id="assignmentSearch"
                class="search-input"
                placeholder="Search assignments, members, or positions..."
                aria-label="Search assignments, members, or positions"
                autocomplete="off"
            >
        </div>

        <div class="toolbar-actions">
            <button type="button" class="toolbar-btn" id="expandAllBtn">
                <i class="fa-solid fa-angles-down me-1"></i>
                Expand all
            </button>
            <button type="button" class="toolbar-btn" id="collapseAllBtn">
                <i class="fa-solid fa-angles-up me-1"></i>
                Collapse all
            </button>
            <button type="button" class="toolbar-btn" id="refreshAssignmentsBtn">
                <i class="fa-solid fa-rotate me-1"></i>
                Refresh
            </button>
        </div>
    </div>

    <div class="results-label" id="resultsLabel" aria-live="polite">
        Loading assignments...
    </div>

    <div id="assignmentsContainer" class="row g-3"></div>
</div>
@endsection

<script>
    const BASE_URL = @json(rtrim($api, '/'));

    let assignmentsData = [];
    let searchTerm = '';
    let isLoadingAssignments = false;

    document.addEventListener('DOMContentLoaded', () => {
        document.getElementById('assignmentSearch')
            .addEventListener('input', event => {
                searchTerm = event.target.value.trim().toLowerCase();
                renderAssignments();
            });

        document.getElementById('expandAllBtn')
            .addEventListener('click', () => setAllAssignmentsExpanded(true));

        document.getElementById('collapseAllBtn')
            .addEventListener('click', () => setAllAssignmentsExpanded(false));

        document.getElementById('refreshAssignmentsBtn')
            .addEventListener('click', loadAssignments);

        loadAssignments();
    });

    async function loadAssignments() {
        if (isLoadingAssignments) return;

        isLoadingAssignments = true;
        showLoadingState();

        try {
            const response = await axios.get(`${BASE_URL}/api/district-assignments`);
            const payload = response.data;
            const data = payload && payload.data;

            if (!Array.isArray(data)) {
                throw new Error('Unexpected API response format.');
            }

            assignmentsData = data.map((assignment, index) => ({
                ...assignment,
                _key: String(assignment.id ?? `assignment-${index}`),
                members: Array.isArray(assignment.members)
                    ? [...assignment.members].sort(compareMembers)
                    : []
            }));

            updateSummary();
            renderAssignments();
        } catch (error) {
            console.error('Failed to load assignments:', error);
            showErrorState();
        } finally {
            isLoadingAssignments = false;
        }
    }

    function compareMembers(a, b) {
        const positionA = String(a.position || '').toLowerCase();
        const positionB = String(b.position || '').toLowerCase();

        const rank = position => {
            if (position.includes('chairman') || position.includes('chairperson')) return 0;
            if (position === 'chair') return 0;
            if (position.includes('vice chairman') || position.includes('vice-chair')) return 1;
            return 2;
        };

        return rank(positionA) - rank(positionB)
            || String(a.name || '').localeCompare(String(b.name || ''));
    }

    function updateSummary() {
        document.getElementById('totalAssignments').textContent = assignmentsData.length;

        const memberCount = assignmentsData.reduce((total, assignment) => {
            return total + assignment.members.length;
        }, 0);

        document.getElementById('totalMembers').textContent = memberCount;
    }

    function renderAssignments() {
        const container = document.getElementById('assignmentsContainer');
        const resultsLabel = document.getElementById('resultsLabel');

        container.replaceChildren();

        const filteredAssignments = assignmentsData.filter(assignment => {
            const assignmentName = String(assignment.name || '').toLowerCase();

            const assignmentMatches = assignmentName.includes(searchTerm);
            const memberMatches = assignment.members.some(member => {
                const name = String(member.name || '').toLowerCase();
                const position = String(member.position || '').toLowerCase();

                return name.includes(searchTerm) || position.includes(searchTerm);
            });

            return !searchTerm || assignmentMatches || memberMatches;
        });

        resultsLabel.textContent = searchTerm
            ? `${filteredAssignments.length} of ${assignmentsData.length} assignments found`
            : `${assignmentsData.length} assignment${assignmentsData.length === 1 ? '' : 's'} available`;

        if (assignmentsData.length === 0) {
            showEmptyState(
                'No assignments available',
                'There are currently no district assignments to display.',
                'fa-folder-open'
            );
            return;
        }

        if (filteredAssignments.length === 0) {
            showEmptyState(
                'No matching assignments',
                'Try another assignment name, member name, or position.',
                'fa-magnifying-glass'
            );
            return;
        }

        filteredAssignments.forEach((assignment, index) => {
            container.appendChild(createAssignmentCard(assignment, index));
        });
    }

    function createAssignmentCard(assignment, index) {
        const column = document.createElement('div');
        column.className = 'col-12 col-lg-6';

        const card = document.createElement('article');
        card.className = 'assignment-card';

        const toggle = document.createElement('button');
        toggle.type = 'button';
        toggle.className = 'assignment-toggle';
        toggle.setAttribute('aria-expanded', 'false');

        const bodyId = `assignment-members-${index}`;
        toggle.setAttribute('aria-controls', bodyId);

        const assignmentIcon = document.createElement('span');
        assignmentIcon.className = 'assignment-icon';
        assignmentIcon.innerHTML = '<i class="fa-solid fa-users-rectangle" aria-hidden="true"></i>';

        const info = document.createElement('div');
        info.className = 'assignment-info';

        const name = document.createElement('h2');
        name.className = 'assignment-name';
        name.textContent = assignment.name || 'Unnamed Assignment';

        const meta = document.createElement('div');
        meta.className = 'assignment-meta';

        const count = document.createElement('span');
        count.className = 'member-count';
        count.innerHTML = '<i class="fa-solid fa-user-group" aria-hidden="true"></i>';

        const countText = document.createElement('span');
        countText.textContent = `${assignment.members.length} member${assignment.members.length === 1 ? '' : 's'}`;
        count.appendChild(countText);
        meta.appendChild(count);

        info.append(name, meta);

        const chevron = document.createElement('i');
        chevron.className = 'fa-solid fa-chevron-down assignment-chevron';
        chevron.setAttribute('aria-hidden', 'true');

        toggle.append(assignmentIcon, info, chevron);

        const body = document.createElement('div');
        body.className = 'assignment-body';
        body.id = bodyId;
        body.setAttribute('aria-hidden', 'true');

        const bodyInner = document.createElement('div');
        bodyInner.className = 'assignment-body-inner';

        if (assignment.members.length === 0) {
            const empty = document.createElement('div');
            empty.className = 'no-members';
            empty.innerHTML = '<i class="fa-regular fa-user me-1" aria-hidden="true"></i> No members assigned yet';
            bodyInner.appendChild(empty);
        } else {
            const heading = document.createElement('div');
            heading.className = 'roster-heading';
            heading.innerHTML = '<i class="fa-solid fa-address-book" aria-hidden="true"></i> Member roster';
            bodyInner.appendChild(heading);

            assignment.members.forEach(member => {
                bodyInner.appendChild(createMemberRow(member));
            });
        }

        body.appendChild(bodyInner);
        card.append(toggle, body);
        column.appendChild(card);

        toggle.addEventListener('click', () => {
            setAssignmentExpanded(toggle, body, !body.classList.contains('is-open'));
        });

        return column;
    }

    function createMemberRow(member) {
        const row = document.createElement('div');
        row.className = 'member-row';

        const avatar = document.createElement('div');
        avatar.className = 'member-avatar';
        avatar.setAttribute('aria-hidden', 'true');
        avatar.textContent = getInitials(member.name);

        const details = document.createElement('div');
        details.className = 'member-details';

        const name = document.createElement('div');
        name.className = 'member-name';
        name.textContent = member.name || 'Unnamed Member';

        const position = document.createElement('div');
        position.className = 'member-position';
        position.textContent = member.position || 'Position not specified';

        const normalizedPosition = String(member.position || '').toLowerCase();

        if (
            normalizedPosition.includes('chairman') ||
            normalizedPosition.includes('chairperson') ||
            normalizedPosition === 'chair'
        ) {
            const badge = document.createElement('span');
            badge.className = 'position-badge';
            badge.textContent = 'Chair';
            name.appendChild(badge);
        }

        details.append(name, position);
        row.append(avatar, details);

        return row;
    }

    function getInitials(name) {
        const words = String(name || '').trim().split(/\s+/).filter(Boolean);

        if (!words.length) return '—';
        if (words.length === 1) return words[0].slice(0, 2).toUpperCase();

        return (words[0][0] + words[words.length - 1][0]).toUpperCase();
    }

    function setAssignmentExpanded(toggle, body, expanded) {
        toggle.setAttribute('aria-expanded', String(expanded));
        body.classList.toggle('is-open', expanded);
        body.setAttribute('aria-hidden', String(!expanded));
    }

    function setAllAssignmentsExpanded(expanded) {
        document.querySelectorAll('#assignmentsContainer .assignment-toggle')
            .forEach(toggle => {
                const bodyId = toggle.getAttribute('aria-controls');
                const body = document.getElementById(bodyId);

                if (body) setAssignmentExpanded(toggle, body, expanded);
            });
    }

    function showLoadingState() {
        const container = document.getElementById('assignmentsContainer');
        const resultsLabel = document.getElementById('resultsLabel');

        container.replaceChildren();
        resultsLabel.textContent = 'Loading assignments...';

        const panel = document.createElement('div');
        panel.className = 'col-12';

        const state = document.createElement('div');
        state.className = 'state-panel';
        state.innerHTML = `
            <div class="loading-spinner" role="status" aria-label="Loading"></div>
            <div class="state-title">Loading assignments</div>
            <p class="state-description">Please wait while we retrieve the latest data.</p>
        `;

        panel.appendChild(state);
        container.appendChild(panel);
    }

    function showEmptyState(title, description, iconName) {
        const container = document.getElementById('assignmentsContainer');

        container.replaceChildren();

        const panel = document.createElement('div');
        panel.className = 'col-12';

        const state = document.createElement('div');
        state.className = 'state-panel';

        const icon = document.createElement('div');
        icon.className = 'state-icon';

        const iconElement = document.createElement('i');
        iconElement.className = `fa-solid ${iconName}`;
        iconElement.setAttribute('aria-hidden', 'true');
        icon.appendChild(iconElement);

        const heading = document.createElement('div');
        heading.className = 'state-title';
        heading.textContent = title;

        const message = document.createElement('p');
        message.className = 'state-description';
        message.textContent = description;

        state.append(icon, heading, message);
        panel.appendChild(state);
        container.appendChild(panel);
    }

    function showErrorState() {
        const container = document.getElementById('assignmentsContainer');
        const resultsLabel = document.getElementById('resultsLabel');

        container.replaceChildren();
        resultsLabel.textContent = 'Unable to load assignments';

        const panel = document.createElement('div');
        panel.className = 'col-12';

        const state = document.createElement('div');
        state.className = 'state-panel';

        const icon = document.createElement('div');
        icon.className = 'state-icon';
        icon.innerHTML = '<i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>';

        const heading = document.createElement('div');
        heading.className = 'state-title';
        heading.textContent = 'Something went wrong';

        const message = document.createElement('p');
        message.className = 'state-description';
        message.textContent = 'We could not retrieve the district assignments. Check your connection and try again.';

        const retry = document.createElement('button');
        retry.type = 'button';
        retry.className = 'state-action';
        retry.innerHTML = '<i class="fa-solid fa-rotate me-1" aria-hidden="true"></i> Try again';
        retry.addEventListener('click', loadAssignments);

        state.append(icon, heading, message, retry);
        panel.appendChild(state);
        container.appendChild(panel);
    }
</script>
