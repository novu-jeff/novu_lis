@extends('layouts.app')

@section('content')
<style>
    .officials-page {
        --officials-ink: #172033;
        --officials-muted: #687386;
        --officials-line: #e7ebf2;
        --officials-primary: #3157a4;
        color: var(--officials-ink);
        padding-top: 2.25rem;
        padding-bottom: 3rem;
    }
    .officials-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1.75rem;
    }
    .officials-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        color: var(--officials-primary);
        font-size: .75rem;
        font-weight: 800;
        letter-spacing: .11em;
        text-transform: uppercase;
        margin-bottom: .65rem;
    }
    .officials-eyebrow::before {
        content: '';
        display: inline-block;
        width: 1.5rem;
        height: 2px;
        background: currentColor;
    }
    .officials-title {
        font-size: clamp(1.8rem, 3vw, 2.5rem);
        font-weight: 800;
        letter-spacing: -.04em;
        margin: 0 0 .45rem;
    }
    .officials-subtitle { color: var(--officials-muted); margin: 0; line-height: 1.6; }
    .officials-count {
        flex: 0 0 auto;
        display: inline-flex;
        align-items: center;
        gap: .55rem;
        border: 1px solid var(--officials-line);
        border-radius: 999px;
        background: #fff;
        padding: .65rem .95rem;
        color: var(--officials-muted);
        font-size: .875rem;
        font-weight: 600;
        box-shadow: 0 5px 18px rgba(24, 39, 75, .04);
    }
    .officials-count strong { color: var(--officials-ink); font-size: 1rem; }
    .officials-stats { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:1rem; margin:0 0 1.5rem; }
    .officials-stat-card { min-width:0; display:flex; align-items:center; gap:.9rem; padding:1rem 1.15rem; border:1px solid var(--officials-line); border-radius:16px; background:#fff; box-shadow:0 5px 18px rgba(24,39,75,.04); }
    .officials-stat-icon { flex:0 0 2.7rem; width:2.7rem; height:2.7rem; display:flex; align-items:center; justify-content:center; border-radius:13px; background:#edf2fc; color:var(--officials-primary); font-size:1.4rem; }
    .officials-stat-card > div { min-width:0; display:flex; flex-direction:column; gap:.15rem; }
    .officials-stat-label { color:var(--officials-muted); font-size:.85rem; }
    .officials-stat-card strong { color:var(--officials-ink); font-size:1.55rem; line-height:1.2; overflow-wrap:anywhere; }
    .officials-toolbar { display: flex; align-items: center; gap: .85rem; flex-wrap: wrap; margin-bottom: 1.5rem; }
    .officials-search-wrap { position: relative; flex: 1 1 320px; max-width: 520px; }
    .officials-filter-wrap { flex: 0 1 280px; min-width: 220px; }
    .officials-filter { width: 100%; border: 1px solid var(--officials-line); border-radius: 12px; background: #fff; padding: .8rem 2.5rem .8rem .95rem; color: var(--officials-ink); outline: none; }
    .officials-filter:focus { border-color: #9db4e7; box-shadow: 0 0 0 4px rgba(49, 87, 164, .1); }
    .barangay-section { margin: 1.75rem 0 2.25rem; }
    .barangay-section-heading { display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding-bottom: .85rem; margin-bottom: 1rem; border-bottom: 1px solid var(--officials-line); }
    .barangay-section-title { margin: 0; font-size: 1.25rem; font-weight: 800; letter-spacing: -.02em; }
    .barangay-section-count { flex: 0 0 auto; color: var(--officials-muted); background: #f2f5fa; border-radius: 999px; padding: .35rem .7rem; font-size: .78rem; font-weight: 700; }
    .officials-search-icon {
        position: absolute; left: .95rem; top: 50%; transform: translateY(-50%);
        color: #8a94a6; pointer-events: none;
    }
    .officials-search {
        width: 100%; border: 1px solid var(--officials-line); border-radius: 12px;
        background: #fff; padding: .8rem 1rem .8rem 2.65rem; color: var(--officials-ink);
        outline: none; transition: border-color .2s, box-shadow .2s;
    }
    .officials-search:focus { border-color: #9db4e7; box-shadow: 0 0 0 4px rgba(49, 87, 164, .1); }
    .officials-grid { row-gap: 1.25rem; }
    .official-card {
        height: 100%; overflow: hidden; border: 1px solid var(--officials-line); border-radius: 18px;
        background: #fff; box-shadow: 0 8px 26px rgba(24, 39, 75, .055);
        transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
    }
    .official-card:hover { transform: translateY(-4px); border-color: #d5deef; box-shadow: 0 16px 34px rgba(24, 39, 75, .11); }
    .official-photo-wrap { position: relative; aspect-ratio: 4 / 4.15; overflow: hidden; background: #edf1f7; }
    .official-photo {
        display: block; width: 100%; height: 100%; object-fit: cover; object-position: center top;
        transition: transform .4s ease;
    }
    .official-card:hover .official-photo { transform: scale(1.035); }
    .official-photo-placeholder {
        width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;
        color: #8b97ab; font-size: 3rem; font-weight: 800;
        background: linear-gradient(145deg, #f0f3f8, #e3e9f3);
    }
    .official-info { padding: 1.1rem 1.1rem 1.2rem; text-align: center; }
    .official-name { margin: 0 0 .45rem; font-size: 1.05rem; line-height: 1.35; font-weight: 750; overflow-wrap: anywhere; }
    .official-position {
        display: inline-block; max-width: 100%; border-radius: 999px; background: #edf2fc; color: #3157a4;
        padding: .38rem .75rem; font-size: .78rem; line-height: 1.35; font-weight: 700; overflow-wrap: anywhere;
    }
    .officials-state {
        padding: 3rem 1.25rem; text-align: center; border: 1px dashed #d9e0eb;
        border-radius: 18px; background: rgba(255,255,255,.72); color: var(--officials-muted);
    }
    .officials-state-icon {
        display: inline-flex; align-items: center; justify-content: center; width: 3.25rem; height: 3.25rem;
        border-radius: 16px; background: #edf2fc; color: var(--officials-primary); font-size: 1.4rem; margin-bottom: 1rem;
    }
    .officials-state h3 { color: var(--officials-ink); font-size: 1.05rem; font-weight: 750; margin-bottom: .4rem; }
    .officials-state p { margin: 0; }
    .officials-retry { margin-top: 1rem; border: 0; border-radius: 10px; padding: .65rem 1rem; background: var(--officials-primary); color: #fff; font-weight: 700; }
    .officials-retry:hover { background: #264788; }
    @media (max-width: 575.98px) {
        .officials-page { padding-top: 1.25rem; }
        .officials-heading { align-items: flex-start; flex-direction: column; }
        .officials-stats { grid-template-columns:1fr; gap:.65rem; }
        .officials-stat-card { padding:.8rem .95rem; }
        .officials-toolbar { align-items: stretch; }
        .officials-search-wrap, .officials-filter-wrap { flex: 1 1 100%; max-width: none; min-width: 0; }
        .barangay-section-heading { align-items: flex-start; }
        .official-info { padding: .9rem .65rem 1rem; }
        .official-name { font-size: .95rem; }
        .official-position { font-size: .72rem; }
    }
</style>

<div class="container officials-page">
    <div class="officials-heading">
        <div>
            <div class="officials-eyebrow">Community leadership</div>
            <h1 class="officials-title">Barangay Officials</h1>
            <p class="officials-subtitle">Meet the officials serving and representing your barangay.</p>
        </div>
    </div>

    <div class="officials-stats" aria-live="polite">
        <div class="officials-stat-card"><span class="officials-stat-icon">⌂</span><div><span class="officials-stat-label">Barangays</span><strong id="barangaysCount">—</strong></div></div>
        <div class="officials-stat-card"><span class="officials-stat-icon">♙</span><div><span class="officials-stat-label">Officials</span><strong id="officialsCount">—</strong></div></div>
        <div class="officials-stat-card"><span class="officials-stat-icon">◉</span><div><span class="officials-stat-label">Showing</span><strong id="officialsShowing">All</strong></div></div>
    </div>

    <div class="officials-toolbar">
        <div class="officials-search-wrap">
            <span class="officials-search-icon" aria-hidden="true">⌕</span>
            <input type="search" id="officialsSearch" class="officials-search" placeholder="Search name, position, or barangay..." aria-label="Search by name, position, or barangay" autocomplete="off">
        </div>
        <div class="officials-filter-wrap">
            <select id="barangayFilter" class="officials-filter" aria-label="Filter by barangay">
                <option value="">All Barangays</option>
            </select>
        </div>
    </div>

    <div class="row officials-grid" id="membersContainer" aria-live="polite"></div>

    <div id="officialsLoading" class="officials-state">
        <div class="officials-state-icon" aria-hidden="true">⟳</div>
        <h3>Loading barangay officials</h3>
        <p>Please wait while we retrieve the latest information.</p>
    </div>

    <div id="noDataMessage" class="officials-state" style="display:none;">
        <div class="officials-state-icon" aria-hidden="true">👤</div>
        <h3 id="emptyTitle">No officials available</h3>
        <p id="emptyDescription">There are no barangay officials to display right now.</p>
        <button type="button" id="officialsRetry" class="officials-retry">Try again</button>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const BASE_URL = @json($api);
    let allOfficials = [];

    $(document).ready(function () {
        loadData();
        $('#officialsSearch').on('input', function () {
            renderOfficials();
        });
        $('#barangayFilter').on('change', function () {
            renderOfficials();
        });
        $('#officialsRetry').on('click', loadData);
    });

    function assetUrl(path) {
        const base = String(BASE_URL || '').replace(/\/$/, '');
        const imagePath = String(path || '').trim();
        if (!imagePath) return '';
        if (/^https?:\/\//i.test(imagePath)) return imagePath;
        if (imagePath.startsWith('/')) return `${base}${imagePath}`;
        if (imagePath.startsWith('storage/')) return `${base}/${imagePath}`;
        return `${base}/storage/${imagePath.replace(/^\//, '')}`;
    }

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (character) {
            return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' })[character];
        });
    }

    function showState(title, description, isError = false) {
        $('#membersContainer').empty().hide();
        $('#officialsLoading').hide();
        $('#noDataMessage').show();
        $('#emptyTitle').text(title);
        $('#emptyDescription').text(description);
        $('#officialsRetry').toggle(isError);
    }

    function loadData() {
        $('#membersContainer').empty().show();
        $('#noDataMessage').hide();
        $('#officialsLoading').show();
        $('#officialsCount').text('—');
        $('#barangaysCount').text('—');
        $('#officialsShowing').text('—');

        const base = String(BASE_URL || '').replace(/\/$/, '');
        const endpoint = `${base}/api/barangay-officials`;
        console.info('Loading barangay officials from:', endpoint);
        axios.get(endpoint, {
            params: { _ts: Date.now() }
        })
            .then(response => {
                const payload = response.data;
                allOfficials = Array.isArray(payload) ? payload : (Array.isArray(payload?.data) ? payload.data : []);
                $('#officialsLoading').hide();
                $('#officialsCount').text(allOfficials.length);
                $('#barangaysCount').text(new Set(allOfficials.map(getBarangayName).filter(name => name !== 'Unassigned Barangay')).size);
                $('#officialsShowing').text('All');

                if (!allOfficials.length) {
                    showState('No officials available', 'There are no barangay officials to display right now.');
                    return;
                }
                populateBarangayFilter();
                renderOfficials();
            })
            .catch(error => {
                console.error('Failed to load barangay officials from ' + `${String(BASE_URL || '').replace(/\/$/, '')}/api/barangay-officials`, error);
                showState('Unable to load officials', 'The API request failed. Check the API base URL, browser Network/Console errors, and CORS settings.', true);
            });
    }

    function normalizeSearch(value) {
        return String(value ?? '').normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
    }

    function getBarangayName(member) {
        const candidates = [
            member.barangay_name,
            member.barangay?.name,
            member.designated_barangay_name,
            member.designated_barangay,
            member.designatedBarangayName,
            member.designatedBarangay,
            member.assigned_barangay_name,
            member.assigned_barangay,
            member.barangayName,
            typeof member.barangay === 'string' ? member.barangay : null
        ];
        const found = candidates.find(value => String(value ?? '').trim() !== '');
        return String(found || 'Unassigned Barangay').trim();
    }

    function populateBarangayFilter() {
        const select = document.getElementById('barangayFilter');
        const currentValue = select.value;
        const names = [...new Set(allOfficials.map(getBarangayName))]
            .sort((a, b) => a.localeCompare(b, undefined, { sensitivity: 'base' }));

        select.innerHTML = '<option value="">All Barangays</option>';
        names.forEach(name => {
            const option = document.createElement('option');
            option.value = name;
            option.textContent = name;
            select.appendChild(option);
        });
        if (names.includes(currentValue)) select.value = currentValue;
    }

    function renderOfficials() {
        const container = document.getElementById('membersContainer');
        const term = normalizeSearch($('#officialsSearch').val());
        const selectedBarangay = $('#barangayFilter').val();

        const filtered = allOfficials.filter(member => {
            const name = normalizeSearch(member.name);
            const position = normalizeSearch(member.position);
            const barangay = getBarangayName(member);
            const matchesSearch = !term || name.includes(term) || position.includes(term) || normalizeSearch(barangay).includes(term);
            const matchesBarangay = !selectedBarangay || barangay === selectedBarangay;
            return matchesSearch && matchesBarangay;
        });

        container.innerHTML = '';
        $('#officialsLoading').hide();

        $('#officialsShowing').text(selectedBarangay ? selectedBarangay : (term ? filtered.length : 'All'));
        if (!filtered.length) {
            showState(term || selectedBarangay ? 'No matching officials' : 'No officials available', 'Try another name, position, or barangay, or choose All Barangays.');
            return;
        }

        $('#noDataMessage').hide();
        $(container).show();

        // Group officials by designated barangay so the page remains organized when there are many barangays.
        const grouped = filtered.reduce((groups, member) => {
            const barangay = getBarangayName(member);
            if (!groups[barangay]) groups[barangay] = [];
            groups[barangay].push(member);
            return groups;
        }, {});

        Object.keys(grouped).sort((a, b) => a.localeCompare(b, undefined, { sensitivity: 'base' })).forEach(barangayName => {
            const members = grouped[barangayName];
            const section = document.createElement('section');
            section.className = 'barangay-section';
            section.innerHTML = `
                <div class="barangay-section-heading">
                    <h2 class="barangay-section-title">${escapeHtml(barangayName)}</h2>
                    <span class="barangay-section-count">${members.length} ${members.length === 1 ? 'official' : 'officials'}</span>
                </div>
                <div class="row officials-grid"></div>`;
            const grid = section.querySelector('.officials-grid');

            members.forEach(member => {
                const name = String(member.name || 'Name not provided');
                const position = String(member.position || 'Barangay Official');
                const image = assetUrl(member.image_path);
                const initials = name.trim().split(/\s+/).slice(0, 2).map(part => part.charAt(0)).join('').toUpperCase() || '?';
                const safeName = escapeHtml(name);
                const safePosition = escapeHtml(position);
                const safeImage = escapeHtml(image);
                const imageMarkup = image
                    ? `<img src="${safeImage}" alt="Photo of ${safeName}" class="official-photo" loading="lazy" onerror="this.outerHTML='<div class=&quot;official-photo-placeholder&quot; aria-label=&quot;No photo available&quot;>${escapeHtml(initials)}</div>'">`
                    : `<div class="official-photo-placeholder" aria-label="No photo available">${escapeHtml(initials)}</div>`;

                const column = document.createElement('div');
                column.className = 'col-6 col-sm-6 col-md-4 col-lg-3';
                column.innerHTML = `
                    <article class="official-card">
                        <div class="official-photo-wrap">${imageMarkup}</div>
                        <div class="official-info">
                            <h3 class="official-name">${safeName}</h3>
                            <span class="official-position">${safePosition}</span>
                        </div>
                    </article>`;
                grid.appendChild(column);
            });
            container.appendChild(section);
        });
    }

</script>
@endsection
