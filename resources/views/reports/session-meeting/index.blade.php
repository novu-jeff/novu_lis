@extends('layouts.app')

@section('content')

<div class="container committee-report-page py-4 py-lg-5">

       {{-- Header --}}

       <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">

           <div>

               <div class="page-eyebrow">

                   <i class="fa-solid fa-landmark"></i>

                   Legislative Information System

               </div>

               <h1 class="page-title">Session Meeting</h1>

               <p class="page-description">

                   Search and review session meetings and related documents.

               </p>

           </div>

           <div class="text-muted small">

               <i class="fa-solid fa-file-lines me-1"></i>

               Session Meeting directory

           </div>

       </div>

       {{-- Summary cards --}}

       <div class="row g-3 mb-4">

           <div class="col-12 col-sm-6 col-lg-4">

               <div class="summary-card">

                   <div class="summary-icon">

                       <i class="fa-solid fa-folder-open"></i>

                   </div>

                   <div>

                       <div class="summary-label">Session Meetings Found</div>

                       <p class="summary-value" id="totalDocuments">—</p>

                   </div>

               </div>

           </div>

           <div class="col-12 col-sm-6 col-lg-4">

               <div class="summary-card">

                   <div class="summary-icon">

                       <i class="fa-solid fa-file-arrow-up"></i>

                   </div>

                   <div>

                       <div class="summary-label">Current Page</div>

                       <p class="summary-value" id="currentPageDisplay">—</p>

                   </div>

               </div>

           </div>

       </div>

       {{-- Filters --}}

       <div class="filter-card mb-4">

           <div class="filter-card-header">

               <div class="d-flex align-items-center gap-2">

                   <div class="filter-heading-icon">

                       <i class="fa-solid fa-sliders"></i>

                   </div>

                   <div>

                       <h2 class="filter-title">Filter Session Meetings</h2>

                       <p class="filter-description mb-0">

                           Narrow the results using the available criteria.

                       </p>

                   </div>

               </div>

           </div>

           <div class="p-3 p-lg-4">

               <form id="filterForm">

                   <div class="row g-3">

                       <div class="col-12 col-sm-6 col-xl-3">

                           <label for="tags" class="form-label">Tags</label>

                           <div class="input-icon-wrap">

                               <i class="fa-solid fa-tags"></i>

                               <input

                                   type="text"

                                   name="tags"

                                   id="tags"

                                   class="form-control modern-input"

                                   placeholder="Enter tags"

                               >

                           </div>

                       </div>

                       <div class="col-12 col-sm-6 col-xl-3">

                           <label for="year" class="form-label">Year</label>

                           <select name="year" id="year" class="form-select modern-input">

                               <option value="">All years</option>

                               @for ($year = now()->year; $year >= 1925; $year--)

                                   <option value="{{ $year }}">{{ $year }}</option>

                               @endfor

                           </select>

                       </div>

                       <div class="col-12 col-sm-6 col-xl-3">

                           <label for="month" class="form-label">Month</label>

                           <select name="month" id="month" class="form-select modern-input">

                               <option value="">All months</option>

                               @foreach (range(1, 12) as $m)

                                   <option value="{{ $m }}">

                                       {{ date('F', mktime(0, 0, 0, $m, 1)) }}

                                   </option>

                               @endforeach

                           </select>

                       </div>

                       <div class="col-12 col-sm-6 col-xl-3">

                           <label for="doc_date" class="form-label">Document Date</label>

                           <input

                               type="date"

                               name="doc_date"

                               id="doc_date"

                               class="form-control modern-input"

                           >

                       </div>

                   </div>

                   <div class="filter-actions mt-4">

                       <button type="button" id="resetButton" class="btn btn-light modern-btn">

                           <i class="fa-solid fa-rotate-left me-1"></i>

                           Reset

                       </button>

                       <button type="submit" id="filterButton" class="btn btn-primary modern-btn">

                           <i class="fa-solid fa-magnifying-glass me-1"></i>

                           Search Session Meetings

                       </button>

                   </div>

               </form>

           </div>

       </div>

       {{-- Results --}}

       <div class="results-header">

           <div>

               <h2 class="results-title">Session Meeting Records</h2>

               <p class="results-description" id="resultsLabel" aria-live="polite">

                   Loading session meetings...

               </p>

           </div>

           <button type="button" id="refreshButton" class="btn btn-light modern-btn">

               <i class="fa-solid fa-rotate me-1"></i>

               Refresh

           </button>

       </div>

       {{-- Loading state --}}

       <div id="documentsLoading" class="state-panel">

           <div class="loading-spinner" role="status" aria-label="Loading"></div>

           <div class="state-title">Loading session meetings</div>

           <p class="state-description">

               Please wait while we retrieve the session meeting records.

           </p>

       </div>

       {{-- Empty and error states --}}

       <div id="noDataMessage" class="state-panel" style="display:none;">

           <div class="state-icon">

               <i id="emptyIcon" class="fa-solid fa-folder-open"></i>

           </div>

           <div class="state-title" id="emptyTitle">No session meetings found</div>

           <p class="state-description" id="emptyDescription">

               No session meetings match your current filters.

           </p>

           <button type="button" id="retryButton"

                   class="btn btn-primary modern-btn mt-3" style="display:none;">

               <i class="fa-solid fa-rotate-right me-1"></i>

               Try Again

           </button>

       </div>

       {{-- Table --}}

       <div id="documentsTableCard" class="table-card" style="display:none;">

           <div class="table-responsive">

               <table class="table documents-table align-middle mb-0">

                   <thead>

                       <tr>

                           <th scope="col" class="text-center" style="width:70px;">#</th>

                           <th scope="col">Title</th>

                            <th scope="col">Date</th>

                           <th scope="col">Author</th>

                           <th scope="col">Files</th>

                           <th scope="col">Tags</th>

                           <th scope="col">Sections</th>

                       </tr>

                   </thead>

                   <tbody id="documentsContainer"></tbody>

               </table>

           </div>

           <div id="paginationContainer" class="pagination-footer"></div>

       </div>

</div>

@endsection

<style>

       .committee-report-page {

           \--report-primary: #3457d5;

           \--report-primary-light: #eef2ff;

           \--report-border: #e8ecf3;

           \--report-muted: #697586;

           color: #172033;

       }

       .committee-report-page .page-eyebrow {

           display: inline-flex;

           align-items: center;

           gap: .45rem;

           color: var(--report-primary);

           font-size: .72rem;

           font-weight: 700;

           letter-spacing: .1em;

           text-transform: uppercase;

           margin-bottom: .6rem;

       }

       .committee-report-page .page-title {

           font-size: clamp(1.65rem, 3vw, 2.2rem);

           font-weight: 750;

           letter-spacing: -.045em;

           margin-bottom: .5rem;

       }

       .committee-report-page .page-description {

           color: var(--report-muted);

           font-size: .95rem;

           margin: 0;

       }

       .committee-report-page .summary-card {

           display: flex;

           align-items: center;

           gap: 1rem;

           height: 100%;

           padding: 1.1rem 1.25rem;

           background: #fff;

           border: 1px solid var(--report-border);

           border-radius: 16px;

           box-shadow: 0 3px 12px rgba(24, 39, 75, .035);

       }

       .committee-report-page .summary-icon,

       .committee-report-page .filter-heading-icon {

           display: grid;

           place-items: center;

           width: 46px;

           height: 46px;

           flex: 0 0 46px;

           border-radius: 13px;

           background: var(--report-primary-light);

           color: var(--report-primary);

           font-size: 1.15rem;

       }

       .committee-report-page .summary-label {

           color: var(--report-muted);

           font-size: .8rem;

           margin-bottom: .2rem;

       }

       .committee-report-page .summary-value {

           color: #172033;

           font-size: 1.5rem;

           font-weight: 750;

           line-height: 1.2;

           margin: 0;

       }

       .committee-report-page .filter-card,

       .committee-report-page .table-card {

           overflow: hidden;

           background: #fff;

           border: 1px solid var(--report-border);

           border-radius: 16px;

           box-shadow: 0 4px 15px rgba(24, 39, 75, .035);

       }

       .committee-report-page .filter-card-header {

           padding: 1rem 1.25rem;

           border-bottom: 1px solid var(--report-border);

           background: #fcfdff;

       }

       .committee-report-page .filter-title,

       .committee-report-page .results-title {

           font-size: 1rem;

           font-weight: 750;

           color: #1d2939;

           margin: 0 0 .25rem;

       }

       .committee-report-page .filter-description,

       .committee-report-page .results-description {

           font-size: .82rem;

           color: var(--report-muted);

       }

       .committee-report-page .form-label {

           display: block;

           margin-bottom: .45rem;

           color: #344054;

           font-size: .82rem;

           font-weight: 650;

       }

       .committee-report-page .modern-input {

           min-height: 44px;

           border: 1px solid #dfe5ee;

           border-radius: 10px;

           font-size: .88rem;

           box-shadow: none;

       }

       .committee-report-page .modern-input:focus {

           border-color: var(--report-primary);

           box-shadow: 0 0 0 3px rgba(52, 87, 213, .1);

       }

       .committee-report-page .input-icon-wrap {

           position: relative;

       }

       .committee-report-page .input-icon-wrap > i {

           position: absolute;

           left: 13px;

           top: 50%;

           color: #98a2b3;

           transform: translateY(-50%);

           pointer-events: none;

       }

       .committee-report-page .input-icon-wrap .modern-input {

           padding-left: 2.4rem;

       }

       .committee-report-page .filter-actions {

           display: flex;

           justify-content: flex-end;

           flex-wrap: wrap;

           gap: .6rem;

       }

       .committee-report-page .modern-btn {

           min-height: 40px;

           padding: .6rem .95rem;

           border-radius: 9px;

           font-size: .84rem;

           font-weight: 650;

       }

       .committee-report-page .btn-primary {

           background: var(--report-primary);

           border-color: var(--report-primary);

       }

       .committee-report-page .btn-primary:hover {

           background: #2946b7;

           border-color: #2946b7;

       }

       .committee-report-page .results-header {

           display: flex;

           align-items: center;

           justify-content: space-between;

           gap: 1rem;

           margin: 1.75rem 0 1rem;

       }

       .committee-report-page .results-description {

           margin: 0;

       }

       .committee-report-page .documents-table thead th {

           padding: 1rem;

           background: #f8faff;

           border-bottom: 1px solid var(--report-border);

           color: #475467;

           font-size: .73rem;

           font-weight: 750;

           letter-spacing: .045em;

           text-transform: uppercase;

           white-space: nowrap;

       }

       .committee-report-page .documents-table tbody td {

           padding: 1rem;

           border-color: #f0f2f5;

           color: #475467;

           font-size: .85rem;

           vertical-align: top;

       }

       .committee-report-page .documents-table tbody tr:hover {

           background: #fcfdff;

       }

       .committee-report-page .document-title {

           color: #1d2939;

           font-weight: 700;

           min-width: 180px;

           overflow-wrap: anywhere;

       }

       .committee-report-page .document-author {

           min-width: 120px;

       }

       .committee-report-page .file-link {

           display: inline-flex;

           align-items: flex-start;

           gap: .4rem;

           margin-bottom: .45rem;

           color: var(--report-primary);

           text-decoration: none;

           overflow-wrap: anywhere;

       }

       .committee-report-page .file-link:hover {

           text-decoration: underline;

       }

       .committee-report-page .tag-chip {

           display: inline-block;

           margin: 0 .25rem .25rem 0;

           padding: .25rem .5rem;

           border-radius: 6px;

           background: #f2f4f7;

           color: #475467;

           font-size: .75rem;

           overflow-wrap: anywhere;

       }

       .committee-report-page .section-details {

           min-width: 190px;

           line-height: 1.8;

           font-size: .8rem;

       }

       .committee-report-page .section-label {

           color: #98a2b3;

       }

       .committee-report-page .state-panel {

           padding: 3rem 1.25rem;

           text-align: center;

           background: #fff;

           border: 1px dashed #d8dee9;

           border-radius: 16px;

       }

       .committee-report-page .state-icon {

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

       .committee-report-page .state-title {

           color: #1d2939;

           font-size: 1rem;

           font-weight: 700;

           margin-bottom: .4rem;

       }

       .committee-report-page .state-description {

           color: var(--report-muted);

           font-size: .87rem;

           margin-bottom: 0;

       }

       .committee-report-page .loading-spinner {

           width: 30px;

           height: 30px;

           margin: 0 auto 1rem;

           border: 3px solid #e4e9f7;

           border-top-color: var(--report-primary);

           border-radius: 50%;

           animation: report-spin .7s linear infinite;

       }

       @keyframes report-spin {

           to { transform: rotate(360deg); }

       }

       .committee-report-page .pagination-footer {

           padding: 1rem 1.25rem;

           border-top: 1px solid var(--report-border);

       }

       .committee-report-page .pagination-footer .form-select {

           width: auto;

           min-height: 35px;

           border-radius: 8px;

           font-size: .82rem;

       }

       .committee-report-page .page-indicator {

           color: var(--report-muted);

           font-size: .82rem;

       }

       @media (max-width: 575.98px) {

           .committee-report-page .results-header {

               align-items: flex-start;

               flex-direction: column;

           }

           .committee-report-page .pagination-footer .pagination-layout {

               align-items: flex-start !important;

               flex-direction: column;

           }

       }

       @media (prefers-reduced-motion: reduce) {

           .committee-report-page .loading-spinner {

               animation: none;

           }

       }

</style>

<script>
(() => {
    'use strict';

    let currentPage = 1;
    let lastPage = 1;
    let perPage = 10;
    let totalDocuments = 0;
    let requestController = null;

    const PER_PAGE_OPTIONS = [10, 25, 50, 100];
    const DOCUMENT_TYPE = 4;

    const BASE_URL = @json(rtrim(config('app.dms_url', ''), '/'));
    const STORAGE_URL = @json(rtrim(config('app.dms_storage_url', ''), '/'));

    function initializeOrdinancePage() {
        const elements = {
            form: document.getElementById('filterForm'),
            filterButton: document.getElementById('filterButton'),
            resetButton: document.getElementById('resetButton'),
            refreshButton: document.getElementById('refreshButton'),
            loading: document.getElementById('documentsLoading'),
            tableCard: document.getElementById('documentsTableCard'),
            tableBody: document.getElementById('documentsContainer'),
            noData: document.getElementById('noDataMessage'),
            emptyIcon: document.getElementById('emptyIcon'),
            emptyTitle: document.getElementById('emptyTitle'),
            emptyDescription: document.getElementById('emptyDescription'),
            retryButton: document.getElementById('retryButton'),
            pagination: document.getElementById('paginationContainer'),
            resultsLabel: document.getElementById('resultsLabel'),
            totalDocuments: document.getElementById('totalDocuments'),
            currentPageDisplay: document.getElementById('currentPageDisplay')
        };

        if (!elements.form || !elements.tableBody) {
            console.error('Ordinance: Required page elements were not found.');
            return;
        }

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, char => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[char]);
        }

        function getFileUrl(filePath) {
            const path = String(filePath ?? '').trim();

            if (!path) return '';
            if (/^https?:\/\//i.test(path)) return path;
            if (path.startsWith('/')) return path;

            const cleanPath = path
                .replace(/^storage\//i, '')
                .replace(/^\/+/, '');

            return `${STORAGE_URL}/storage/${cleanPath}`;
        }

        function showState(title, description, icon = 'fa-folder-open', showRetry = false) {
            elements.noData.style.display = 'block';
            elements.tableCard.style.display = 'none';
            elements.emptyTitle.textContent = title;
            elements.emptyDescription.textContent = description;
            elements.emptyIcon.className = `fa-solid ${icon}`;
            elements.retryButton.style.display = showRetry ? 'inline-block' : 'none';
        }

        function setLoading(isLoading) {
            elements.loading.style.display = isLoading ? 'block' : 'none';
            elements.filterButton.disabled = isLoading;
            elements.refreshButton.disabled = isLoading;

            elements.filterButton.innerHTML = isLoading
                ? '<i class="fa-solid fa-spinner fa-spin me-1"></i> Searching...'
                : '<i class="fa-solid fa-magnifying-glass me-1"></i> Search Ordinances';
        }

        async function loadDocuments(page = 1) {
            if (!BASE_URL) {
                showState(
                    'Configuration error',
                    'The DMS service URL is not configured.',
                    'fa-triangle-exclamation'
                );
                elements.resultsLabel.textContent = 'Unable to load ordinances.';
                return;
            }

            if (requestController) requestController.abort();

            requestController = new AbortController();
            const controller = requestController;

            const params = new URLSearchParams(new FormData(elements.form));
            params.set('type', String(DOCUMENT_TYPE));
            params.set('page', String(page));
            params.set('per_page', String(perPage));

            setLoading(true);
            elements.noData.style.display = 'none';
            elements.tableCard.style.display = 'none';
            elements.resultsLabel.textContent = 'Loading ordinances...';

            try {
                const response = await fetch(
                    `${BASE_URL}/api/getdocuments?${params.toString()}`,
                    {
                        method: 'GET',
                        headers: { 'Accept': 'application/json' },
                        signal: controller.signal
                    }
                );

                if (!response.ok) throw new Error(`HTTP ${response.status}`);

                const payload = await response.json();

                if (requestController !== controller) return;
                if (payload.status === false) {
                    throw new Error('The DMS API reported an unsuccessful request.');
                }

                const documents = Array.isArray(payload.data) ? payload.data : [];

                currentPage = Number(payload.current_page) || page;
                lastPage = Number(payload.last_page) || 1;
                totalDocuments = Number(payload.count ?? payload.total) || 0;

                elements.totalDocuments.textContent = totalDocuments.toLocaleString();
                elements.currentPageDisplay.textContent = `${currentPage} / ${lastPage}`;
                elements.resultsLabel.textContent =
                    `${totalDocuments.toLocaleString()} ordinance(s) found`;

                if (!documents.length) {
                    elements.tableBody.replaceChildren();
                    elements.pagination.replaceChildren();
                    showState(
                        'No ordinances found',
                        'No ordinances match your current filters.'
                    );
                    return;
                }

                renderDocuments(documents);
                renderPagination();

                elements.noData.style.display = 'none';
                elements.tableCard.style.display = 'block';

            } catch (error) {
                if (error.name === 'AbortError') return;

                console.error('Failed to load ordinances:', error);

                elements.tableBody.replaceChildren();
                elements.pagination.replaceChildren();

                showState(
                    'Unable to load ordinances',
                    'An error occurred while retrieving records. Check your connection and try again.',
                    'fa-triangle-exclamation',
                    true
                );

                elements.resultsLabel.textContent = 'Unable to load ordinances.';
            } finally {
                if (requestController === controller) {
                    requestController = null;
                    setLoading(false);
                }
            }
        }

        function renderDocuments(documents) {
            elements.tableBody.replaceChildren();

            documents.forEach((doc, index) => {
                const row = document.createElement('tr');

                const numberCell = document.createElement('td');
                numberCell.className = 'text-center';
                numberCell.textContent = ((currentPage - 1) * perPage) + index + 1;

                const titleCell = document.createElement('td');
                titleCell.className = 'document-title';
                titleCell.textContent = doc.title || 'Untitled';

                const dateCell = document.createElement('td');
                dateCell.className = 'document-date';
                dateCell.textContent = formatDocumentDate(doc.doc_date);

                const authorCell = document.createElement('td');
                authorCell.className = 'document-author';
                authorCell.textContent = doc.author || '-';

                const filesCell = document.createElement('td');

                if (Array.isArray(doc.files) && doc.files.length) {
                    doc.files.forEach((file, fileIndex) => {
                        const url = getFileUrl(file.file_path);
                        if (!url) return;

                        const link = document.createElement('a');
                        link.className = 'file-link';
                        link.href = url;
                        link.target = '_blank';
                        link.rel = 'noopener noreferrer';
                        link.innerHTML =
                            '<i class="fa-solid fa-paperclip mt-1"></i>' +
                            escapeHtml(file.file_name || `File ${fileIndex + 1}`);

                        filesCell.appendChild(link);
                        filesCell.appendChild(document.createElement('br'));
                    });

                    if (!filesCell.hasChildNodes()) filesCell.textContent = '-';
                } else {
                    filesCell.textContent = '-';
                }

                const tagsCell = document.createElement('td');

                if (doc.tags) {
                    String(doc.tags).split(',').forEach(tag => {
                        const value = tag.trim();
                        if (!value) return;

                        const chip = document.createElement('span');
                        chip.className = 'tag-chip';
                        chip.textContent = value;
                        tagsCell.appendChild(chip);
                    });
                }

                if (!tagsCell.hasChildNodes()) tagsCell.textContent = '-';

                const sectionsCell = document.createElement('td');
                sectionsCell.className = 'section-details';
                sectionsCell.innerHTML =
                    `<div><span class="section-label">Branch:</span> ${escapeHtml(doc.branch?.description || '-')}</div>` +
                    `<div><span class="section-label">Department:</span> ${escapeHtml(doc.department?.description || '-')}</div>` +
                    `<div><span class="section-label">Division:</span> ${escapeHtml(doc.division?.description || '-')}</div>`;

                row.append(
                    numberCell,
                    titleCell,
                    dateCell,
                    authorCell,
                    filesCell,
                    tagsCell,
                    sectionsCell
                );

                elements.tableBody.appendChild(row);
            });
        }

        function renderPagination() {
            elements.pagination.replaceChildren();

            const layout = document.createElement('div');
            layout.className =
                'pagination-layout d-flex flex-wrap align-items-center justify-content-between gap-3';

            const perPageWrapper = document.createElement('div');
            perPageWrapper.className = 'd-flex align-items-center gap-2';

            const label = document.createElement('label');
            label.className = 'text-muted small mb-0';
            label.htmlFor = 'perPageSelect';
            label.textContent = 'Show';

            const select = document.createElement('select');
            select.id = 'perPageSelect';
            select.className = 'form-select form-select-sm';

            PER_PAGE_OPTIONS.forEach(number => {
                const option = document.createElement('option');
                option.value = number;
                option.textContent = number;
                option.selected = perPage === number;
                select.appendChild(option);
            });

            select.addEventListener('change', () => {
                perPage = Number(select.value) || 10;
                loadDocuments(1);
            });

            const perPageText = document.createElement('span');
            perPageText.className = 'text-muted small';
            perPageText.textContent = 'per page';

            perPageWrapper.append(label, select, perPageText);

            const navigation = document.createElement('div');
            navigation.className = 'd-flex align-items-center gap-2';

            if (currentPage > 1) {
                const previous = document.createElement('button');
                previous.type = 'button';
                previous.className = 'btn btn-light modern-btn';
                previous.innerHTML =
                    '<i class="fa-solid fa-chevron-left me-1"></i> Previous';
                previous.addEventListener('click', () => loadDocuments(currentPage - 1));
                navigation.appendChild(previous);
            }

            const indicator = document.createElement('span');
            indicator.className = 'page-indicator px-2';
            indicator.textContent = `Page ${currentPage} of ${Math.max(lastPage, 1)}`;
            navigation.appendChild(indicator);

            if (currentPage < lastPage) {
                const next = document.createElement('button');
                next.type = 'button';
                next.className = 'btn btn-light modern-btn';
                next.innerHTML = 'Next <i class="fa-solid fa-chevron-right ms-1"></i>';
                next.addEventListener('click', () => loadDocuments(currentPage + 1));
                navigation.appendChild(next);
            }

            layout.append(perPageWrapper, navigation);
            elements.pagination.appendChild(layout);
        }

        elements.form.addEventListener('submit', event => {
            event.preventDefault();
            loadDocuments(1);
        });

        elements.resetButton.addEventListener('click', () => {
            elements.form.reset();
            loadDocuments(1);
        });

        elements.refreshButton.addEventListener('click', () => {
            loadDocuments(currentPage);
        });

        elements.retryButton.addEventListener('click', () => {
            loadDocuments(currentPage);
        });

        loadDocuments(1);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeOrdinancePage, { once: true });
    } else {
        initializeOrdinancePage();
    }

    function formatDocumentDate(value) {
        if (!value) return '-';

        const date = String(value).split(' ')[0].split('T')[0];
        const parts = date.split('-');

        if (parts.length !== 3) return '-';

        const [year, month, day] = parts;
        return `${month}/${day}/${year}`;
    }
})();
</script>

