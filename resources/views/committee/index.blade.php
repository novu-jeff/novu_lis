@extends('layouts.app')

<style>
    .committees-page {
        --primary: #3457d5;
        --primary-light: #eef2ff;
        --border: #e8ecf3;
        --muted: #697586;
        padding-top: 2rem;
        padding-bottom: 3rem;
        color: #172033;
    }

    .committees-page .page-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        color: var(--primary);
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .1em;
        text-transform: uppercase;
        margin-bottom: .6rem;
    }

    .committees-page .page-title {
        font-size: clamp(1.65rem, 3vw, 2.2rem);
        font-weight: 750;
        letter-spacing: -.045em;
        margin-bottom: .5rem;
    }

    .committees-page .page-description {
        color: var(--muted);
        font-size: .95rem;
        margin-bottom: 0;
    }

    .committees-page .summary-card {
        display: flex;
        align-items: center;
        gap: 1rem;
        height: 100%;
        padding: 1.1rem 1.25rem;
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 16px;
        box-shadow: 0 3px 12px rgba(24, 39, 75, .035);
    }

    .committees-page .summary-icon {
        display: grid;
        place-items: center;
        width: 46px;
        height: 46px;
        flex: 0 0 46px;
        border-radius: 13px;
        background: var(--primary-light);
        color: var(--primary);
        font-size: 1.15rem;
    }

    .committees-page .summary-label {
        color: var(--muted);
        font-size: .8rem;
        margin-bottom: .2rem;
    }

    .committees-page .summary-value {
        color: #172033;
        font-size: 1.5rem;
        font-weight: 750;
        line-height: 1.2;
        margin: 0;
    }

    .committees-page .toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin: 1.75rem 0 1.15rem;
    }

    .committees-page .search-wrap {
        position: relative;
        flex: 1 1 280px;
        max-width: 470px;
    }

    .committees-page .search-wrap > i {
        position: absolute;
        top: 50%;
        left: 15px;
        color: #8a94a6;
        transform: translateY(-50%);
        pointer-events: none;
    }

    .committees-page .search-input {
        width: 100%;
        min-height: 45px;
        padding: .7rem 1rem .7rem 2.7rem;
        border: 1px solid var(--border);
        border-radius: 11px;
        background: #fff;
        color: #172033;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .committees-page .search-input:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(52, 87, 213, .1);
    }

    .committees-page .toolbar-actions {
        display: flex;
        flex-wrap: wrap;
        gap: .55rem;
    }

    .committees-page .toolbar-btn {
        min-height: 41px;
        padding: .6rem .85rem;
        border: 1px solid var(--border);
        border-radius: 10px;
        background: #fff;
        color: #344054;
        font-size: .84rem;
        font-weight: 600;
        transition: all .2s;
    }

    .committees-page .toolbar-btn:hover {
        background: #f8faff;
        border-color: #cbd5e1;
        color: var(--primary);
    }

    .committees-page .results-label {
        color: var(--muted);
        font-size: .83rem;
        margin-bottom: 1rem;
    }

    .committees-page .committee-card {
        height: 100%;
        overflow: hidden;
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(24, 39, 75, .035);
        transition: border-color .2s, box-shadow .2s, transform .2s;
    }

    .committees-page .committee-card:hover {
        border-color: #d5dcf0;
        box-shadow: 0 8px 25px rgba(24, 39, 75, .07);
        transform: translateY(-2px);
    }

    .committees-page .committee-card.is-open {
        border-color: #bfccf8;
    }

    .committees-page .committee-toggle {
        display: flex;
        align-items: center;
        gap: .9rem;
        width: 100%;
        min-height: 98px;
        padding: 1.15rem;
        border: 0;
        background: transparent;
        color: inherit;
        text-align: left;
        cursor: pointer;
    }

    .committees-page .committee-toggle:hover {
        background: #fcfdff;
    }

    .committees-page .committee-toggle:focus-visible {
        outline: 3px solid rgba(52, 87, 213, .25);
        outline-offset: -3px;
    }

    .committees-page .committee-icon {
        display: grid;
        place-items: center;
        width: 46px;
        height: 46px;
        flex: 0 0 46px;
        border-radius: 13px;
        background: var(--primary-light);
        color: var(--primary);
        font-size: 1.1rem;
    }

    .committees-page .committee-info {
        min-width: 0;
        flex: 1;
    }

    .committees-page .committee-name {
        color: #1d2939;
        font-size: .98rem;
        line-height: 1.45;
        font-weight: 700;
        margin: 0 0 .35rem;
        overflow-wrap: anywhere;
    }

    .committees-page .committee-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: .4rem;
        color: var(--muted);
        font-size: .78rem;
    }

    .committees-page .member-count {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        padding: .22rem .55rem;
        border-radius: 7px;
        background: #f2f4f7;
        color: #475467;
        font-weight: 600;
    }

    .committees-page .committee-chevron {
        display: grid;
        place-items: center;
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        border: 1px solid #edf1f6;
        border-radius: 10px;
        background: #f8fafc;
        color: #7b8798;
        transition: transform .25s, background .2s;
    }

    .committees-page .committee-card.is-open .committee-chevron {
        transform: rotate(180deg);
        background: var(--primary-light);
        color: var(--primary);
    }

    .committees-page .committee-collapse {
        display: grid;
        grid-template-rows: 0fr;
        border-top: 0 solid var(--border);
        transition: grid-template-rows .28s ease;
    }

    .committees-page .committee-collapse.is-open {
        grid-template-rows: 1fr;
        border-top-width: 1px;
    }

    .committees-page .committee-collapse-inner {
        min-height: 0;
        overflow: hidden;
    }

    .committees-page .roster-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .5rem;
        padding: .85rem 1rem;
        background: #fafbfc;
        border-bottom: 1px solid var(--border);
        color: #667085;
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
    }

    .committees-page .member-row {
        display: flex;
        align-items: center;
        gap: .75rem;
        padding: .85rem 1rem;
        border-bottom: 1px solid #f0f2f5;
    }

    .committees-page .member-row:last-child {
        border-bottom: 0;
    }

    .committees-page .member-avatar {
        display: grid;
        place-items: center;
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        border: 1px solid #e2e8f0;
        border-radius: 50%;
        background: #eef2ff;
        color: #3457d5;
        font-size: .78rem;
        font-weight: 750;
    }

    .committees-page .member-avatar.is-chair {
        background: #fef3c7;
        border-color: #fde68a;
        color: #92400e;
    }

    .committees-page .member-info {
        flex: 1;
        min-width: 0;
    }

    .committees-page .member-name {
        color: #344054;
        font-size: .87rem;
        font-weight: 650;
        line-height: 1.4;
        overflow-wrap: anywhere;
        margin-bottom: .2rem;
    }

    .committees-page .member-position {
        color: var(--muted);
        font-size: .77rem;
        overflow-wrap: anywhere;
    }

    .committees-page .chair-badge {
        display: inline-flex;
        align-items: center;
        gap: .3rem;
        padding: .22rem .45rem;
        border: 1px solid #fde68a;
        border-radius: 6px;
        background: #fffbeb;
        color: #92400e;
        font-size: .66rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .committees-page .no-members {
        padding: 1.5rem 1rem;
        text-align: center;
        color: var(--muted);
        font-size: .85rem;
    }

    .committees-page .state-panel {
        padding: 3rem 1.25rem;
        text-align: center;
        background: #fff;
        border: 1px dashed #d8dee9;
        border-radius: 16px;
    }

    .committees-page .state-icon {
        display: grid;
        place-items: center;
        width: 56px;
        height: 56px;
        margin: 0 auto 1rem;
        border-radius: 16px;
        background: #f2f4f7;
        color: #667085;
        font-size: 1.35rem;
    }

    .committees-page .state-title {
        color: #1d2939;
        font-size: 1rem;
        font-weight: 700;
        margin-bottom: .4rem;
    }

    .committees-page .state-description {
        color: var(--muted);
        font-size: .87rem;
        margin-bottom: 0;
    }

    .committees-page .state-action {
        margin-top: 1rem;
        padding: .65rem 1rem;
        border: 0;
        border-radius: 9px;
        background: var(--primary);
        color: #fff;
        font-size: .85rem;
        font-weight: 600;
    }

    .committees-page .state-action:hover {
        background: #2946b7;
    }

    .committees-page .loading-spinner {
        width: 30px;
        height: 30px;
        margin: 0 auto 1rem;
        border: 3px solid #e4e9f7;
        border-top-color: var(--primary);
        border-radius: 50%;
        animation: committee-spin .7s linear infinite;
    }

    @keyframes committee-spin {
        to { transform: rotate(360deg); }
    }

    @media (max-width: 767.98px) {
        .committees-page .toolbar {
            align-items: stretch;
        }

        .committees-page .search-wrap {
            max-width: none;
        }

        .committees-page .toolbar-actions {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 575.98px) {
        .committees-page {
            padding-top: 1.25rem;
        }

        .committees-page .committee-toggle {
            padding: 1rem;
        }

        .committees-page .chair-badge {
            font-size: .62rem;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .committees-page *,
        .committees-page *::before,
        .committees-page *::after {
            animation-duration: .01ms !important;
            transition-duration: .01ms !important;
        }
    }
</style>

@section('content')
<div class="container committees-page">

    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <div class="page-eyebrow">
                <i class="fa-solid fa-landmark"></i>
                Legislative Information System
            </div>
            <h1 class="page-title">Committees &amp; Members</h1>
            <p class="page-description">
                Explore legislative committees, their members, and assigned positions.
            </p>
        </div>

        <div class="text-muted small">
            <i class="fa-solid fa-people-group me-1"></i>
            Committee directory
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="summary-card">
                <div class="summary-icon">
                    <i class="fa-solid fa-users-rectangle"></i>
                </div>
                <div>
                    <div class="summary-label">Total Committees</div>
                    <p class="summary-value" id="totalCommittees">—</p>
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
                id="committeeSearch"
                class="search-input"
                placeholder="Search committees, members, or positions..."
                aria-label="Search committees, members, or positions"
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

            <button type="button" class="toolbar-btn" id="refreshCommitteesBtn">
                <i class="fa-solid fa-rotate me-1"></i>
                Refresh
            </button>
        </div>
    </div>

    <div class="results-label" id="resultsLabel" aria-live="polite">
        Loading committees...
    </div>

    <div id="committeesLoading" class="state-panel">
        <div class="loading-spinner" role="status" aria-label="Loading"></div>
        <div class="state-title">Loading committees</div>
        <p class="state-description">Please wait while we retrieve the committee records.</p>
    </div>

    <div id="assignmentsContainer" class="row g-3"></div>

    <div id="noDataMessage" class="state-panel mt-3" style="display:none;">
        <div class="state-icon">
            <i class="fa-solid fa-people-group" id="emptyIcon"></i>
        </div>
        <div class="state-title" id="emptyTitle">No Committees Available</div>
        <p class="state-description" id="emptyDescription">
            There are currently no committee records to display.
        </p>
        <button type="button" id="retryCommittees" class="state-action" style="display:none;">
            <i class="fa-solid fa-rotate-right me-1"></i>
            Try again
        </button>
    </div>

</div>
@endsection

<script>
    const BASE_URL = @json(rtrim($api, '/'));

    let allCommittees = [];
    let isLoadingCommittees = false;

    document.addEventListener('DOMContentLoaded', () => {
        document.getElementById('committeeSearch')
            .addEventListener('input', filterCommittees);

        document.getElementById('expandAllBtn')
            .addEventListener('click', () => setAllCommittees(true));

        document.getElementById('collapseAllBtn')
            .addEventListener('click', () => setAllCommittees(false));

        document.getElementById('refreshCommitteesBtn')
            .addEventListener('click', loadCommittees);

        document.getElementById('retryCommittees')
            .addEventListener('click', loadCommittees);

        loadCommittees();
    });

    async function loadCommittees() {
        if (isLoadingCommittees) return;

        isLoadingCommittees = true;
        showLoadingState();

        try {
            const response = await axios.get(`${BASE_URL}/api/standing-committee`);
            const data = response.data?.data;

            if (!Array.isArray(data)) {
                throw new Error('Unexpected API response format.');
            }

            allCommittees = data.map((committee, index) => ({
                ...committee,
                _key: String(committee.id ?? `committee-${index}`),
                members: sortMembers(
                    (Array.isArray(committee.members) ? committee.members : [])
                        .filter(member => Number(member.isActive) === 1)
                )
            }));

            updateSummary();
            renderCommittees();
        } catch (error) {
            console.error('Failed to load committees:', error);
            showErrorState();
        } finally {
            isLoadingCommittees = false;
        }
    }

    function sortMembers(members) {
        const rank = position => {
            const value = String(position || '').trim().toLowerCase();

            if (
                value === 'chairman' ||
                value === 'chairperson' ||
                value === 'chair'
            ) return 0;

            if (
                value.includes('vice chairman') ||
                value.includes('vice-chairman') ||
                value.includes('vice chairperson') ||
                value.includes('vice-chairperson')
            ) return 1;

            return 2;
        };

        return [...members].sort((a, b) =>
            rank(a.position) - rank(b.position) ||
            String(a.name || '').localeCompare(String(b.name || ''))
        );
    }

    function updateSummary() {
        document.getElementById('totalCommittees').textContent =
            allCommittees.length;

        const totalMembers = allCommittees.reduce(
            (total, committee) => total + committee.members.length,
            0
        );

        document.getElementById('totalMembers').textContent = totalMembers;
    }

    function filterCommittees() {
        renderCommittees();
    }

    
    function renderCommittees() {
        const container = document.getElementById('assignmentsContainer');
        const query = document.getElementById('committeeSearch')
            .value.trim().toLowerCase();

        // Hide the loading panel once rendering begins
        hideLoadingState();

        container.replaceChildren();
        hideEmptyState();

        const filtered = allCommittees.filter(committee => {
            const name = String(committee.name || '').toLowerCase();

            return !query ||
                name.includes(query) ||
                committee.members.some(member =>
                    String(member.name || '').toLowerCase().includes(query) ||
                    String(member.position || '').toLowerCase().includes(query)
                );
        });

        document.getElementById('resultsLabel').textContent = query
            ? `${filtered.length} of ${allCommittees.length} committees found`
            : `${allCommittees.length} committee${allCommittees.length === 1 ? '' : 's'} available`;

        if (allCommittees.length === 0) {
            showEmptyState(
                'No committees available',
                'There are currently no committee records to display.',
                'fa-folder-open',
                false
            );
            return;
        }

        if (filtered.length === 0) {
            showEmptyState(
                'No matching committees',
                'Try another committee name, member name, or position.',
                'fa-magnifying-glass',
                false
            );
            return;
        }

        filtered.forEach((committee, index) => {
            container.appendChild(createCommitteeCard(committee, index));
        });
    }


    function createCommitteeCard(committee, index) {
        const members = committee.members || [];
        const column = document.createElement('div');
        column.className = 'col-12 col-lg-6';

        const card = document.createElement('article');
        card.className = 'committee-card';

        const toggle = document.createElement('button');
        toggle.type = 'button';
        toggle.className = 'committee-toggle';
        toggle.setAttribute('aria-expanded', 'false');

        const collapseId = `committee-members-${index}`;
        toggle.setAttribute('aria-controls', collapseId);

        const icon = document.createElement('span');
        icon.className = 'committee-icon';
        icon.innerHTML = '<i class="fa-solid fa-users-rectangle" aria-hidden="true"></i>';

        const info = document.createElement('div');
        info.className = 'committee-info';

        const name = document.createElement('h2');
        name.className = 'committee-name';
        name.textContent = committee.name || 'Unnamed Committee';

        const meta = document.createElement('div');
        meta.className = 'committee-meta';

        const count = document.createElement('span');
        count.className = 'member-count';
        count.innerHTML = '<i class="fa-solid fa-user-group" aria-hidden="true"></i>';

        const countText = document.createElement('span');
        countText.textContent =
            `${members.length} member${members.length === 1 ? '' : 's'}`;

        count.appendChild(countText);
        meta.appendChild(count);
        info.append(name, meta);

        const chevron = document.createElement('span');
        chevron.className = 'committee-chevron';
        chevron.innerHTML = '<i class="fa-solid fa-chevron-down" aria-hidden="true"></i>';

        toggle.append(icon, info, chevron);

        const collapse = document.createElement('div');
        collapse.className = 'committee-collapse';
        collapse.id = collapseId;
        collapse.setAttribute('aria-hidden', 'true');

        const inner = document.createElement('div');
        inner.className = 'committee-collapse-inner';

        if (members.length === 0) {
            const empty = document.createElement('div');
            empty.className = 'no-members';

            const emptyIcon = document.createElement('i');
            emptyIcon.className = 'fa-regular fa-folder-open me-1';
            emptyIcon.setAttribute('aria-hidden', 'true');

            empty.append(
                emptyIcon,
                document.createTextNode(' No members assigned to this committee yet.')
            );

            inner.appendChild(empty);
        } else {
            const heading = document.createElement('div');
            heading.className = 'roster-heading';

            const headingLabel = document.createElement('span');
            headingLabel.textContent = 'Committee roster';

            const headingCount = document.createElement('span');
            headingCount.textContent = `${members.length} listed`;

            heading.append(headingLabel, headingCount);
            inner.appendChild(heading);

            members.forEach(member => {
                inner.appendChild(createMemberRow(member));
            });
        }

        collapse.appendChild(inner);
        card.append(toggle, collapse);
        column.appendChild(card);

        toggle.addEventListener('click', () => {
            setCommitteeOpen(
                card,
                toggle,
                collapse,
                !collapse.classList.contains('is-open')
            );
        });

        return column;
    }

    function createMemberRow(member) {
        const row = document.createElement('div');
        row.className = 'member-row';

        const position = String(member.position || '').trim();
        const normalizedPosition = position.toLowerCase();

        const isChair = [
            'chairman',
            'chairperson',
            'chair'
        ].includes(normalizedPosition);

        const avatar = document.createElement('div');
        avatar.className = `member-avatar${isChair ? ' is-chair' : ''}`;
        avatar.setAttribute('aria-hidden', 'true');
        avatar.textContent = getInitials(member.name);

        const info = document.createElement('div');
        info.className = 'member-info';

        const name = document.createElement('div');
        name.className = 'member-name';
        name.textContent = member.name || 'Unnamed Member';

        const memberPosition = document.createElement('div');
        memberPosition.className = 'member-position';
        memberPosition.textContent = position || 'Position not specified';

        info.append(name, memberPosition);
        row.append(avatar, info);

        if (isChair) {
            const badge = document.createElement('span');
            badge.className = 'chair-badge';
            badge.innerHTML = '<i class="fa-solid fa-star" aria-hidden="true"></i> Chair';
            row.appendChild(badge);
        }

        return row;
    }

    function getInitials(name) {
        const parts = String(name || '').trim().split(/\s+/).filter(Boolean);

        if (!parts.length) return '—';
        if (parts.length === 1) return parts[0].slice(0, 2).toUpperCase();

        return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase();
    }

    function setCommitteeOpen(card, toggle, collapse, isOpen) {
        card.classList.toggle('is-open', isOpen);
        collapse.classList.toggle('is-open', isOpen);
        toggle.setAttribute('aria-expanded', String(isOpen));
        collapse.setAttribute('aria-hidden', String(!isOpen));
    }

    function setAllCommittees(isOpen) {
        document.querySelectorAll('#assignmentsContainer .committee-card')
            .forEach(card => {
                const toggle = card.querySelector('.committee-toggle');
                const collapse = card.querySelector('.committee-collapse');

                setCommitteeOpen(card, toggle, collapse, isOpen);
            });
    }

    function showLoadingState() {
        document.getElementById('committeesLoading').style.display = 'block';
        document.getElementById('assignmentsContainer').replaceChildren();
        document.getElementById('resultsLabel').textContent = 'Loading committees...';
        hideEmptyState();
    }

    function hideLoadingState() {
        document.getElementById('committeesLoading').style.display = 'none';
    }

    function showEmptyState(title, description, iconName, showRetry) {
        const empty = document.getElementById('noDataMessage');
        const icon = document.getElementById('emptyIcon');
        const retry = document.getElementById('retryCommittees');

        document.getElementById('emptyTitle').textContent = title;
        document.getElementById('emptyDescription').textContent = description;
        icon.className = `fa-solid ${iconName}`;
        retry.style.display = showRetry ? 'inline-block' : 'none';

        empty.style.display = 'block';
    }

    function hideEmptyState() {
        document.getElementById('noDataMessage').style.display = 'none';
    }

    function showErrorState() {
        hideLoadingState();

        document.getElementById('resultsLabel').textContent =
            'Unable to load committees';

        showEmptyState(
            'Something went wrong',
            'We could not retrieve the committee records. Check your connection and try again.',
            'fa-triangle-exclamation',
            true
        );
    }
</script>
