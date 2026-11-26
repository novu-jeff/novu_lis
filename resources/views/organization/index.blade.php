@extends('layouts.app')

@section('content')
<style>
.org-page{--org-primary:#315ee8;--org-ink:#172033;--org-muted:#748096;padding:clamp(1rem,2.5vw,2rem)}
.org-header{display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;margin-bottom:1.5rem;flex-wrap:wrap}
.org-eyebrow{display:inline-flex;align-items:center;gap:.45rem;color:var(--org-primary);font-size:.74rem;font-weight:800;letter-spacing:.12em;text-transform:uppercase;margin-bottom:.45rem}
.org-title{color:var(--org-ink);font-size:clamp(1.6rem,2.5vw,2.2rem);font-weight:800;letter-spacing:-.04em;margin:0}
.org-subtitle{color:var(--org-muted);margin:.45rem 0 0;max-width:680px}
.org-toolbar{display:flex;align-items:center;gap:.5rem;flex-wrap:wrap}
.org-action{display:inline-flex;align-items:center;justify-content:center;gap:.5rem;border:1px solid #dfe5ef;border-radius:11px;background:#fff;color:#344054;padding:.65rem .9rem;font-size:.875rem;font-weight:700;transition:.2s ease}
.org-action:hover{background:#f7f9fc;border-color:#cbd5e1}.org-action-primary{color:#fff;background:var(--org-primary);border-color:var(--org-primary)}.org-action-primary:hover{color:#fff;background:#254bc5;border-color:#254bc5}
.org-summary{display:flex;align-items:center;gap:.75rem;background:#fff;border:1px solid #e8edf5;border-radius:15px;padding:.9rem 1rem;margin-bottom:1rem}
.org-summary-icon{display:grid;place-items:center;width:42px;height:42px;flex:0 0 42px;border-radius:12px;color:var(--org-primary);background:#eef3ff;font-size:1.1rem}.org-summary-label{color:var(--org-muted);font-size:.78rem;margin:0 0 .1rem}.org-summary-value{color:var(--org-ink);font-weight:800;font-size:1.1rem;margin:0}
.org-chart-card{overflow:hidden;border:1px solid #e6ebf3;border-radius:20px;background:#fff;box-shadow:0 10px 32px rgba(22,34,58,.055)}
.org-chart-topbar{display:flex;justify-content:space-between;align-items:center;gap:.75rem;padding:1rem 1.2rem;border-bottom:1px solid #edf0f5;flex-wrap:wrap}.org-chart-topbar h2{margin:0;color:var(--org-ink);font-size:1rem;font-weight:800}.org-chart-topbar p{margin:.25rem 0 0;color:var(--org-muted);font-size:.83rem}
.org-chart-status{display:inline-flex;align-items:center;gap:.45rem;color:#667085;font-size:.8rem;font-weight:700}.org-status-dot{width:7px;height:7px;border-radius:50%;background:#98a2b3}.org-status-dot.is-ready{background:#12b76a}
#orgchart-container{width:100%;height:min(72vh,760px);min-height:480px;background:radial-gradient(circle at 1px 1px,#e7ebf3 1px,transparent 0);background-size:22px 22px;position:relative}
.org-state{display:flex;min-height:400px;padding:2rem;align-items:center;justify-content:center;text-align:center;color:var(--org-muted)}.org-state-inner{max-width:360px}.org-state-icon{display:grid;place-items:center;width:56px;height:56px;margin:0 auto 1rem;border-radius:16px;color:var(--org-primary);background:#eef3ff;font-size:1.4rem}.org-state h3{color:var(--org-ink);font-size:1.05rem;font-weight:800}.org-state p{margin-bottom:1rem}
.org-chart-footer{display:flex;align-items:center;justify-content:space-between;gap:.75rem;flex-wrap:wrap;padding:.85rem 1.2rem;border-top:1px solid #edf0f5;color:var(--org-muted);font-size:.8rem}
@media(max-width:767.98px){.org-page{padding:1rem .75rem}.org-header{display:block}.org-toolbar{margin-top:1rem}.org-action{flex:1}#orgchart-container{min-height:420px;height:62vh}.org-chart-topbar,.org-chart-footer{padding:.85rem}}
</style>

<div class="container-fluid org-page">
    <header class="org-header">
        <div>
            <div class="org-eyebrow"><i class="fa-solid fa-sitemap"></i> Organization</div>
            <h1 class="org-title">Organizational Chart</h1>
            <p class="org-subtitle">Explore the organization structure, reporting relationships, and positions across the team.</p>
        </div>
        <div class="org-toolbar">
            <button type="button" class="org-action" id="org-fit-btn"><i class="fa-solid fa-up-right-and-down-left-from-center"></i> Fit chart</button>
            <button type="button" class="org-action" id="org-refresh-btn"><i class="fa-solid fa-rotate"></i> Refresh</button>
            <button type="button" class="org-action org-action-primary" id="org-fullscreen-btn"><i class="fa-solid fa-expand"></i> Full screen</button>
        </div>
    </header>

    <div class="org-summary">
        <div class="org-summary-icon"><i class="fa-solid fa-people-group"></i></div>
        <div><p class="org-summary-label">Organization members</p><p class="org-summary-value" id="org-member-count">—</p></div>
    </div>

    <section class="org-chart-card" aria-label="Organizational chart">
        <div class="org-chart-topbar">
            <div><h2>Organization structure</h2><p>Use the chart controls to explore reporting relationships.</p></div>
            <span class="org-chart-status"><span id="org-status-dot" class="org-status-dot"></span><span id="org-status-text">Loading chart…</span></span>
        </div>
        <div id="orgchart-container">
            <div class="org-state"><div class="org-state-inner"><div class="org-state-icon"><i class="fa-solid fa-spinner fa-spin"></i></div><h3>Loading organizational chart</h3><p>Please wait while we retrieve the latest organization data.</p></div></div>
        </div>
        <div class="org-chart-footer"><span><i class="fa-regular fa-lightbulb me-1"></i> Select a node to view its details.</span><span id="org-last-updated">Data is loaded from the organization API.</span></div>
    </section>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.balkan.app/orgchart.js"></script>
<script>
(() => {
    'use strict';
    const BASE_URL = @json($api);
    const container = document.getElementById('orgchart-container');
    if (!container) return;
    const defaultImage = 'https://cdn.balkan.app/shared/2.jpg';
    let chart = null;

    const escapeHtml = value => String(value ?? '').replace(/[&<>"']/g, char => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[char]));
    function setStatus(text, ready = false) {
        const statusText = document.getElementById('org-status-text');
        const dot = document.getElementById('org-status-dot');
        if (statusText) statusText.textContent = text;
        if (dot) dot.classList.toggle('is-ready', ready);
    }
    function showState(type, message = '') {
        const states = {
            loading: ['fa-spinner fa-spin','Loading organizational chart','Please wait while we retrieve the latest organization data.'],
            empty: ['fa-sitemap','No organization data available','Add organization members in the CMS to display the chart here.'],
            error: ['fa-circle-exclamation','Unable to load organizational chart',message || 'Please check your connection and try again.']
        };
        const state = states[type];
        container.innerHTML = `<div class="org-state"><div class="org-state-inner"><div class="org-state-icon"><i class="fa-solid ${state[0]}"></i></div><h3>${escapeHtml(state[1])}</h3><p>${escapeHtml(state[2])}</p>${type === 'error' ? '<button type="button" class="org-action org-action-primary" id="org-state-retry"><i class="fa-solid fa-rotate"></i> Try again</button>' : ''}</div></div>`;
        if (type === 'error') document.getElementById('org-state-retry')?.addEventListener('click', loadChart);
        document.getElementById('org-member-count').textContent = '—';
        setStatus(type === 'loading' ? 'Loading chart…' : type === 'empty' ? 'No data' : 'Load failed');
    }
    async function loadChart() {
        showState('loading');
        try {
            const response = await axios.get(`${String(BASE_URL).replace(/\/$/, '')}/api/organization`, {headers:{Accept:'application/json'}});
            const orgData = Array.isArray(response.data?.data) ? response.data.data : [];
            if (!orgData.length) { showState('empty'); return; }
            const nodes = orgData.map(item => {
                const image = item.image_path ? `${String(BASE_URL).replace(/\/$/, '')}/storage/${String(item.image_path).replace(/^\/+/, '')}` : defaultImage;
                return {id:item.id, pid:item.parent_id ?? undefined, name:item.name || 'Unnamed member', position:item.position || '', img:image, valImg:image, valName:item.name || 'Unnamed member', valPos:item.position || 'Position not specified'};
            });
            container.innerHTML = '';
            if (window.OrgChart?.templates?.olivia) {
                OrgChart.templates.olivia.tooltip = "<div style='padding:12px;max-width:260px;background:#fff;border:1px solid #e5eaf2;border-radius:14px;box-shadow:0 12px 30px rgba(15,23,42,.15);'><div style='display:flex;align-items:center;gap:10px;'><img src='{valImg}' style='width:48px;height:48px;border-radius:50%;object-fit:cover;border:2px solid #eef2ff;' /><div><div style='font-weight:800;color:#172033;'>{valName}</div><div style='font-size:12px;color:#667085;margin-top:3px;'>{valPos}</div></div></div></div>";
            }
            chart = new OrgChart(container, {
                template:'olivia', enableDragDrop:false, scaleInitial:OrgChart.match.boundary,
                mouseScrool:OrgChart.action.zoom,
                nodeBinding:{field_0:'name',field_1:'position',img_0:'img',tooltip:'tooltip',valImg:'valImg',valName:'valName',valPos:'valPos'},
                nodes, nodeMenu:null, nodeMouseClick:OrgChart.action.none
            });
            document.getElementById('org-member-count').textContent = String(orgData.length);
            document.getElementById('org-last-updated').textContent = `Loaded ${new Date().toLocaleString()}`;
            setStatus('Chart loaded', true);
        } catch (error) {
            console.error('Failed to load organizational chart data:', error);
            showState('error','We could not connect to the organization API. Please try again.');
        }
    }
    document.getElementById('org-refresh-btn')?.addEventListener('click', loadChart);
    document.getElementById('org-fit-btn')?.addEventListener('click', () => {
        if (chart && typeof chart.fit === 'function') chart.fit();
        else if (chart && typeof chart.center === 'function') chart.center();
    });
    document.getElementById('org-fullscreen-btn')?.addEventListener('click', async () => {
        const card = document.querySelector('.org-chart-card');
        if (!card) return;
        try {
            if (!document.fullscreenElement) await card.requestFullscreen();
            else await document.exitFullscreen();
            setTimeout(() => { if (chart && typeof chart.fit === 'function') chart.fit(); }, 150);
        } catch (error) { console.warn('Fullscreen is unavailable:', error); }
    });
    loadChart();
})();
</script>
@endsection
