@extends('layouts.app')

@section('styles')
<style>
    .photo-journal-page { --pj-primary:#315ee8; --pj-ink:#172033; --pj-muted:#748096; padding:clamp(1.25rem,3vw,2.5rem); }
    .pj-header { margin-bottom:1.75rem; }
    .pj-eyebrow { display:inline-flex; align-items:center; gap:.5rem; margin-bottom:.45rem; color:var(--pj-primary); font-size:.75rem; font-weight:800; letter-spacing:.12em; text-transform:uppercase; }
    .pj-title { color:var(--pj-ink); font-size:clamp(1.65rem,2.4vw,2.15rem); font-weight:800; letter-spacing:-.04em; margin:0; }
    .pj-subtitle { color:var(--pj-muted); margin:.45rem 0 0; }
    .pj-library { background:#fff; border:1px solid #e8edf5; border-radius:20px; padding:1.35rem; box-shadow:0 8px 28px rgba(22,34,58,.045); }
    .pj-library-heading { display:flex; justify-content:space-between; align-items:center; gap:1rem; margin-bottom:1.25rem; }
    .pj-library-heading h2 { margin:0; color:var(--pj-ink); font-size:1rem; font-weight:800; }
    .pj-library-heading p { margin:.3rem 0 0; color:var(--pj-muted); font-size:.875rem; }
    .pj-album-count { display:inline-flex; align-items:center; gap:.4rem; border-radius:999px; background:#f1f5ff; color:#3155c9; padding:.4rem .7rem; font-size:.78rem; font-weight:800; white-space:nowrap; }
    .pj-album-card { height:100%; min-width:0; overflow:hidden; border:1px solid #e8edf5; border-radius:16px; background:#fff; cursor:pointer; transition:transform .2s ease,box-shadow .2s ease,border-color .2s ease; }
    .pj-album-card:hover,.pj-album-card:focus { transform:translateY(-3px); border-color:#d6e0ff; box-shadow:0 14px 30px rgba(27,44,82,.10); outline:none; }
    .pj-album-cover { display:flex; align-items:center; justify-content:center; overflow:hidden; aspect-ratio:4/3; background:linear-gradient(135deg,#eef3ff,#f7f9fc); color:#8292b5; font-size:2.5rem; }
    .pj-album-cover img { width:100%; height:100%; object-fit:cover; }
    .pj-album-info { padding:.85rem .9rem; }
    .pj-album-name { margin:0; color:var(--pj-ink); font-size:.95rem; font-weight:750; line-height:1.4; overflow-wrap:anywhere; }
    .pj-album-meta { color:var(--pj-muted); font-size:.8rem; margin:.3rem 0 0; }
    .pj-state { padding:3rem 1rem; text-align:center; border:1px dashed #d8e0ed; border-radius:16px; background:#fafcff; color:var(--pj-muted); }
    .pj-state i { display:block; margin-bottom:.8rem; color:var(--pj-primary); font-size:2rem; }
    .pj-state h3 { color:var(--pj-ink); font-size:1.05rem; font-weight:800; }
    .pj-gallery-header { display:flex; align-items:center; justify-content:space-between; gap:1rem; margin:1.5rem 0 1rem; }
    .pj-back { border:1px solid #dfe5ef; background:#fff; border-radius:10px; padding:.55rem .85rem; color:var(--pj-ink); font-weight:700; }
    .pj-back:hover { background:#f6f8fc; }
    .pj-photo { display:block; width:100%; aspect-ratio:4/3; object-fit:cover; border-radius:13px; border:1px solid #e8edf5; background:#f4f6fb; }
    .pj-photo-link { display:block; cursor:zoom-in; border:0; padding:0; background:transparent; width:100%; text-align:inherit; }
    .pj-photo-lightbox { position:fixed; inset:0; z-index:20000; display:flex; align-items:center; justify-content:center; padding:clamp(1rem,4vw,3rem); background:rgba(8,13,25,.9); backdrop-filter:blur(5px); }
    .pj-photo-lightbox[hidden] { display:none !important; }
    .pj-lightbox-content { position:relative; display:flex; align-items:center; justify-content:center; width:100%; height:100%; }
    .pj-lightbox-image { display:block; max-width:100%; max-height:calc(100vh - 5rem); object-fit:contain; border-radius:8px; box-shadow:0 18px 70px rgba(0,0,0,.35); }
    .pj-lightbox-close { position:absolute; top:0; right:0; z-index:2; display:flex; align-items:center; justify-content:center; width:44px; height:44px; border:1px solid rgba(255,255,255,.3); border-radius:50%; background:rgba(0,0,0,.45); color:#fff; font-size:1.5rem; cursor:pointer; }
    .pj-lightbox-close:hover { background:rgba(255,255,255,.2); }
    .pj-lightbox-caption { position:absolute; bottom:0; left:0; right:0; padding:.75rem 3.5rem .25rem .25rem; color:#fff; text-align:center; font-size:.95rem; text-shadow:0 1px 4px rgba(0,0,0,.8); }
    body.pj-lightbox-open { overflow:hidden; }
    @media(max-width:767.98px) { .photo-journal-page{padding:1rem}.pj-library{padding:.9rem;border-radius:15px}.pj-library-heading{align-items:flex-start}.pj-album-info{padding:.7rem}.pj-album-name{font-size:.88rem}.pj-gallery-header{align-items:flex-start;flex-direction:column} }
</style>
@endsection

@section('content')
<div class="container-fluid photo-journal-page">
    <header class="pj-header">
        <div class="pj-eyebrow"><i class="fa-solid fa-images"></i> Community Highlights</div>
        <h1 class="pj-title">Photo Journal</h1>
        <p class="pj-subtitle">Browse photos from recent events, activities, and community programs.</p>
    </header>

    <section class="pj-library">
        <div class="pj-library-heading">
            <div><h2 id="pj-section-title">Photo Albums</h2><p id="pj-section-subtitle">Select an album to view its photos.</p></div>
            <span class="pj-album-count"><i class="fa-regular fa-folder-open"></i> <span id="pj-album-count">— albums</span></span>
        </div>

        <div id="pj-albums-loading" class="pj-state"><i class="fa-solid fa-spinner fa-spin"></i><h3>Loading photo albums</h3><p>Please wait while we retrieve the latest albums.</p></div>
        <div id="pj-albums-error" class="pj-state d-none"><i class="fa-solid fa-circle-exclamation"></i><h3>Unable to load albums</h3><p id="pj-albums-error-message">Please try again in a moment.</p><button class="pj-back" id="pj-retry-albums" type="button">Try again</button></div>
        <div id="pj-albums-empty" class="pj-state d-none"><i class="fa-regular fa-images"></i><h3>No photo albums available</h3><p>Albums will appear here when they are published in the CMS.</p></div>
        <div id="pj-albums" class="row g-3 g-lg-4"></div>
        <nav id="pj-pagination" class="d-flex justify-content-center flex-wrap gap-2 mt-4" aria-label="Photo album pages"></nav>

        <section id="pj-gallery-section" class="d-none" aria-live="polite">
            <div class="pj-gallery-header">
                <div><h2 class="pj-title" style="font-size:1.35rem" id="pj-gallery-title">Album</h2><p class="pj-subtitle" id="pj-gallery-subtitle"></p></div>
                <button type="button" class="pj-back" id="pj-back-to-albums"><i class="fa-solid fa-arrow-left me-1"></i> All albums</button>
            </div>
            <div id="pj-photos-loading" class="pj-state d-none"><i class="fa-solid fa-spinner fa-spin"></i><h3>Loading photos</h3><p>Please wait while we load this album.</p></div>
            <div id="pj-photos-error" class="pj-state d-none"><i class="fa-solid fa-circle-exclamation"></i><h3>Unable to load photos</h3><p id="pj-photos-error-message">Please try again.</p><button class="pj-back" id="pj-retry-photos" type="button">Try again</button></div>
            <div id="pj-photos-empty" class="pj-state d-none"><i class="fa-regular fa-images"></i><h3>No photos in this album</h3><p>There are currently no published photos in this album.</p></div>
            <div id="pj-photos" class="row g-3 g-lg-4"></div>
        </section>
    </section>
</div>

<div id="pj-photo-lightbox" class="pj-photo-lightbox" role="dialog" aria-modal="true" aria-label="Enlarged photo" hidden>
    <div class="pj-lightbox-content">
        <button type="button" id="pj-lightbox-close" class="pj-lightbox-close" aria-label="Close enlarged photo">&times;</button>
        <img id="pj-lightbox-image" class="pj-lightbox-image" src="" alt="Enlarged photo">
        <div id="pj-lightbox-caption" class="pj-lightbox-caption"></div>
    </div>
</div>
@endsection

@section('scripts')
<script>
(() => {
    'use strict';

    const API_BASE = 'https://cms-staging-app.novulutions.com/api';
    const CMS_ORIGIN = 'https://cms-staging-app.novulutions.com';
    const PER_PAGE = 20;
    let currentPage = 1;
    let selectedAlbum = null;

    const byId = id => document.getElementById(id);
    const show = (id, visible = true) => byId(id)?.classList.toggle('d-none', !visible);
    const setText = (id, value) => { if (byId(id)) byId(id).textContent = value ?? ''; };

    function imageUrl(path) {
        if (!path) return '';
        if (/^https?:\/\//i.test(path)) return path;
        // CMS stores relative paths such as assignments/photo.jpg.
        return `${CMS_ORIGIN}/storage/${String(path).replace(/^\/+/, '')}`;
    }

    async function getJson(url) {
        const response = await fetch(url, { headers: { 'Accept': 'application/json' } });
        if (!response.ok) throw new Error(`Request failed (${response.status})`);
        return response.json();
    }

    function makeStateVisible(state) {
        ['pj-albums-loading','pj-albums-error','pj-albums-empty'].forEach(id => show(id, id === state));
    }

    function renderAlbums(items) {
        const container = byId('pj-albums');
        container.replaceChildren();
        items.forEach(album => {
            const col = document.createElement('div');
            col.className = 'col-6 col-md-4 col-lg-3 col-xl-2';
            const card = document.createElement('button');
            card.type = 'button';
            card.className = 'pj-album-card text-start w-100 p-0';
            card.setAttribute('aria-label', `View album ${album.name || ''}`);

            const cover = document.createElement('div');
            cover.className = 'pj-album-cover';
            if (album.image_path) {
                const img = document.createElement('img');
                img.src = imageUrl(album.image_path);
                img.alt = `${album.name || 'Photo album'} cover`;
                img.loading = 'lazy';
                img.onerror = () => { cover.replaceChildren(); const icon = document.createElement('i'); icon.className = 'fa-regular fa-images'; cover.append(icon); };
                cover.append(img);
            } else {
                const icon = document.createElement('i'); icon.className = 'fa-regular fa-images'; cover.append(icon);
            }
            const info = document.createElement('div'); info.className = 'pj-album-info';
            const title = document.createElement('h3'); title.className = 'pj-album-name'; title.textContent = album.name || 'Untitled album';
            const meta = document.createElement('p'); meta.className = 'pj-album-meta'; meta.textContent = 'View photos';
            info.append(title, meta); card.append(cover, info);
            card.addEventListener('click', () => loadPhotos(album));
            col.append(card); container.append(col);
        });
    }

    function renderPagination(pagination) {
        const nav = byId('pj-pagination'); nav.replaceChildren();
        const current = Number(pagination?.current_page || 1);
        const last = Number(pagination?.last_page || 1);
        if (last <= 1) return;
        const addButton = (label, page, disabled, active = false) => {
            const button = document.createElement('button'); button.type = 'button';
            button.className = `btn btn-sm ${active ? 'btn-primary' : 'btn-outline-primary'}`;
            button.textContent = label; button.disabled = disabled;
            if (active) button.setAttribute('aria-current', 'page');
            button.addEventListener('click', () => loadAlbums(page)); nav.append(button);
        };
        addButton('Previous', current - 1, current <= 1);
        for (let page = 1; page <= last; page++) addButton(String(page), page, false, page === current);
        addButton('Next', current + 1, current >= last);
    }

    async function loadAlbums(page = 1) {
        currentPage = page;
        show('pj-albums', false); show('pj-pagination', false); makeStateVisible('pj-albums-loading');
        try {
            const result = await getJson(`${API_BASE}/photo-journals?page=${page}&per_page=${PER_PAGE}`);
            const paginator = result?.data;
            const albums = Array.isArray(paginator?.data) ? paginator.data : [];
            show('pj-albums-loading', false); show('pj-albums-error', false);
            setText('pj-album-count', `${paginator?.total ?? albums.length} ${Number(paginator?.total ?? albums.length) === 1 ? 'album' : 'albums'}`);
            if (!albums.length) {
                show('pj-albums-empty', true); show('pj-albums', false); show('pj-pagination', false); return;
            }
            show('pj-albums-empty', false); renderAlbums(albums); show('pj-albums', true);
            renderPagination(paginator); show('pj-pagination', Number(paginator?.last_page || 1) > 1);
        } catch (error) {
            makeStateVisible('pj-albums-error'); setText('pj-albums-error-message', 'Could not connect to the CMS photo journal. Please try again.');
            console.error('Photo Journal albums:', error);
        }
    }

    function showPhotoState(state) {
        ['pj-photos-loading','pj-photos-error','pj-photos-empty'].forEach(id => show(id, id === state));
        show('pj-photos', false);
    }

    function renderPhotos(photos) {
        const container = byId('pj-photos'); container.replaceChildren();
        photos.forEach(photo => {
            const col = document.createElement('div'); col.className = 'col-6 col-md-4 col-lg-3';
            const link = document.createElement('button'); link.type = 'button'; link.className = 'pj-photo-link';
            const img = document.createElement('img'); img.className = 'pj-photo'; img.src = imageUrl(photo.image_path); img.alt = selectedAlbum?.name ? `${selectedAlbum.name} photo` : 'Photo journal image'; img.loading = 'lazy';
            link.setAttribute('aria-label', `Enlarge ${img.alt}`);
            link.addEventListener('click', () => openLightbox(img.src, img.alt));
            img.onerror = () => { col.remove(); };
            link.append(img); col.append(link); container.append(col);
        });
    }

    async function loadPhotos(album) {
        selectedAlbum = album;
        setText('pj-gallery-title', album.name || 'Photo album'); setText('pj-gallery-subtitle', 'Photos from this album');
        show('pj-gallery-section', true); show('pj-albums', false); show('pj-pagination', false);
        showPhotoState('pj-photos-loading');
        byId('pj-gallery-section').scrollIntoView({ behavior: 'smooth', block: 'start' });
        try {
            const result = await getJson(`${API_BASE}/photo-journals/photos/${encodeURIComponent(album.id)}`);
            const photos = Array.isArray(result?.data) ? result.data : (Array.isArray(result?.data?.data) ? result.data.data : []);
            show('pj-photos-loading', false); show('pj-photos-error', false);
            if (!photos.length) { show('pj-photos-empty', true); return; }
            show('pj-photos-empty', false); renderPhotos(photos); show('pj-photos', true);
        } catch (error) {
            showPhotoState('pj-photos-error'); setText('pj-photos-error-message', 'Could not load photos from this album. Please try again.');
            console.error('Photo Journal photos:', error);
        }
    }


    function openLightbox(src, caption = '') {
        const lightbox = byId('pj-photo-lightbox');
        const image = byId('pj-lightbox-image');
        if (!lightbox || !image || !src) return;
        image.src = src;
        image.alt = caption || 'Enlarged photo';
        setText('pj-lightbox-caption', caption || '');
        lightbox.hidden = false;
        document.body.classList.add('pj-lightbox-open');
        byId('pj-lightbox-close')?.focus();
    }

    function closeLightbox() {
        const lightbox = byId('pj-photo-lightbox');
        if (!lightbox) return;
        lightbox.hidden = true;
        const image = byId('pj-lightbox-image');
        if (image) image.src = '';
        document.body.classList.remove('pj-lightbox-open');
    }

    function backToAlbums() {
        selectedAlbum = null; show('pj-gallery-section', false); show('pj-albums', true);
        show('pj-pagination', true); loadAlbums(currentPage);
    }

    // Bind only when the corresponding element exists. This avoids a null
    // addEventListener error if the layout or a cached view omits an element.
    byId('pj-retry-albums')?.addEventListener('click', () => loadAlbums(currentPage));
    byId('pj-retry-photos')?.addEventListener('click', () => { if (selectedAlbum) loadPhotos(selectedAlbum); });
    byId('pj-back-to-albums')?.addEventListener('click', backToAlbums);
    byId('pj-lightbox-close')?.addEventListener('click', closeLightbox);
    byId('pj-photo-lightbox')?.addEventListener('click', event => {
        if (event.target === byId('pj-photo-lightbox')) closeLightbox();
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && byId('pj-photo-lightbox') && !byId('pj-photo-lightbox').hidden) closeLightbox();
    });

    // Stop safely if this script is included on a page without the Photo Journal markup.
    if (byId('pj-albums') && byId('pj-albums-loading')) {
        loadAlbums(1);
    }
})();
</script>
@endsection
