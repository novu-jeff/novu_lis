@extends('layouts.app')

@section('content')
<div class="members-page container-fluid px-3 px-lg-4 py-4 py-lg-5">

    {{-- Page Header --}}
    <div class="members-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <div class="members-eyebrow">
                <i class="fa-solid fa-landmark me-2"></i>
                LEGISLATIVE INFORMATION SYSTEM
            </div>
            <h1 class="members-title mb-2">Members</h1>
            <p class="members-subtitle mb-0">
                View the members of the legislative body and their respective positions.
            </p>
        </div>

        <div class="members-count d-none" id="membersCount">
            <div class="members-count-icon">
                <i class="fa-solid fa-users"></i>
            </div>
            <div>
                <span class="members-count-number" id="membersCountNumber">0</span>
                <span class="members-count-label">Total Members</span>
            </div>
        </div>
    </div>

    {{-- Members Grid --}}
    <div class="members-grid row g-4" id="membersContainer"></div>

    {{-- Loading State --}}
    <div id="membersLoading" class="members-state">
        <div class="spinner-border text-primary mb-3" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <h5 class="mb-1">Loading members</h5>
        <p class="text-muted mb-0">Please wait while we retrieve the records.</p>
    </div>

    {{-- Empty State --}}
    <div id="noDataMessage" class="members-state" style="display: none;">
        <div class="members-state-icon">
            <i class="fa-solid fa-users"></i>
        </div>
        <h5 class="mb-2">No Members Available</h5>
        <p class="text-muted mb-0">
            There are currently no member records to display.
        </p>
    </div>

    {{-- Error State --}}
    <div id="membersError" class="members-state" style="display: none;">
        <div class="members-state-icon members-error-icon">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <h5 class="mb-2">Unable to Load Members</h5>
        <p class="text-muted mb-3">
            We couldn't retrieve the member records. Please try again.
        </p>
        <button type="button" class="btn btn-primary rounded-pill px-4" id="retryMembers">
            <i class="fa-solid fa-rotate-right me-2"></i>Try Again
        </button>
    </div>

</div>
@endsection


<style>
    .members-page {
        min-height: calc(100vh - 100px);
        color: #1e293b;
    }

    .members-header {
        padding-bottom: 1.5rem;
        border-bottom: 1px solid #e8edf3;
    }

    .members-eyebrow {
        color: #64748b;
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .11em;
        margin-bottom: .65rem;
    }

    .members-title {
        color: #172554;
        font-size: clamp(1.8rem, 3vw, 2.35rem);
        font-weight: 750;
        letter-spacing: -.045em;
    }

    .members-subtitle {
        color: #64748b;
        font-size: .95rem;
        line-height: 1.7;
    }

    .members-count {
        display: flex;
        align-items: center;
        gap: .85rem;
        padding: .8rem 1.1rem;
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 14px;
        box-shadow: 0 4px 15px rgba(15, 23, 42, .035);
    }

    .members-count-icon {
        display: grid;
        place-items: center;
        width: 44px;
        height: 44px;
        color: #1d4ed8;
        background: #eff6ff;
        border-radius: 12px;
        font-size: 1.1rem;
    }

    .members-count-number,
    .members-count-label {
        display: block;
    }

    .members-count-number {
        color: #172554;
        font-size: 1.3rem;
        font-weight: 750;
        line-height: 1.2;
    }

    .members-count-label {
        color: #64748b;
        font-size: .75rem;
        margin-top: .2rem;
    }

    .member-column {
        display: flex;
    }

    .member-card {
        position: relative;
        display: flex;
        flex-direction: column;
        width: 100%;
        height: 100%;
        overflow: hidden;
        color: inherit;
        text-decoration: none;
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 18px;
        box-shadow: 0 5px 20px rgba(15, 23, 42, .045);
        transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
    }

    .member-card:hover {
        color: inherit;
        border-color: #cbdaf5;
        box-shadow: 0 14px 32px rgba(15, 23, 42, .10);
        transform: translateY(-5px);
    }

    .member-photo-wrap {
        position: relative;
        overflow: hidden;
        aspect-ratio: 4 / 4.2;
        background: #f1f5f9;
    }

    .member-photo {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
        transition: transform .35s ease;
    }

    .member-card:hover .member-photo {
        transform: scale(1.035);
    }

    .member-photo-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        color: #94a3b8;
        font-size: 4rem;
        background: linear-gradient(145deg, #f1f5f9, #e2e8f0);
    }

    .member-card-body {
        display: flex;
        flex-direction: column;
        flex: 1;
        padding: 1.15rem 1rem 1.25rem;
        text-align: center;
    }

    .member-name {
        margin-bottom: .45rem;
        color: #172554;
        font-size: 1rem;
        font-weight: 700;
        line-height: 1.45;
        overflow-wrap: anywhere;
    }

    .member-position {
        margin: 0;
        color: #64748b;
        font-size: .83rem;
        line-height: 1.5;
    }

    .member-card-footer {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: .4rem;
        margin-top: auto;
        padding-top: .9rem;
        color: #2563eb;
        font-size: .78rem;
        font-weight: 650;
    }

    .members-state {
        padding: 4rem 1rem;
        text-align: center;
    }

    .members-state-icon {
        display: grid;
        place-items: center;
        width: 72px;
        height: 72px;
        margin: 0 auto 1.25rem;
        color: #64748b;
        background: #f1f5f9;
        border-radius: 22px;
        font-size: 1.8rem;
    }

    .members-error-icon {
        color: #b45309;
        background: #fffbeb;
    }

    .members-state h5 {
        color: #1e293b;
        font-weight: 700;
    }

    @media (min-width: 1200px) {
        .member-column {
            flex: 0 0 25%;
            max-width: 25%;
        }
    }

    @media (min-width: 768px) and (max-width: 1199.98px) {
        .member-column {
            flex: 0 0 33.333333%;
            max-width: 33.333333%;
        }
    }

    @media (min-width: 576px) and (max-width: 767.98px) {
        .member-column {
            flex: 0 0 50%;
            max-width: 50%;
        }
    }

    @media (max-width: 575.98px) {
        .members-page {
            padding-top: 1.5rem !important;
        }

        .member-column {
            flex: 0 0 50%;
            max-width: 50%;
            padding-left: .45rem;
            padding-right: .45rem;
        }

        .members-grid {
            --bs-gutter-x: .9rem;
            --bs-gutter-y: 1rem;
        }

        .member-card {
            border-radius: 13px;
        }

        .member-card-body {
            padding: .85rem .6rem 1rem;
        }

        .member-name {
            font-size: .88rem;
        }

        .member-position {
            font-size: .75rem;
        }

        .member-card-footer {
            font-size: .72rem;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .member-card,
        .member-photo {
            transition: none;
        }
    }
</style>


<script>
    const BASE_URL = @json(rtrim($api, '/'));
    const APP_URL = @json(rtrim($appUrl ?? config('app.url'), '/'));

    document.addEventListener('DOMContentLoaded', function () {
        loadMembers();

        document.getElementById('retryMembers')
            ?.addEventListener('click', loadMembers);
    });

    async function loadMembers() {
        const container = document.getElementById('membersContainer');
        const loading = document.getElementById('membersLoading');
        const noData = document.getElementById('noDataMessage');
        const errorState = document.getElementById('membersError');
        const countBox = document.getElementById('membersCount');
        const countNumber = document.getElementById('membersCountNumber');

        container.innerHTML = '';
        loading.style.display = 'block';
        noData.style.display = 'none';
        errorState.style.display = 'none';
        countBox.classList.add('d-none');

        try {
            const response = await axios.get(`${BASE_URL}/api/members`);
            const members = response.data?.data;

            loading.style.display = 'none';

            if (!Array.isArray(members) || members.length === 0) {
                noData.style.display = 'block';
                return;
            }

            countNumber.textContent = members.length;
            countBox.classList.remove('d-none');

            members.forEach(member => {
                const column = document.createElement('div');
                column.className = 'member-column col-6 col-md-4 col-xl-3';

                const link = document.createElement('a');
                link.className = 'member-card';
                link.href = `${APP_URL}/members/${encodeURIComponent(member.id)}`;

                const photoWrap = document.createElement('div');
                photoWrap.className = 'member-photo-wrap';

                if (member.image_path) {
                    const image = document.createElement('img');
                    image.className = 'member-photo';
                    image.alt = member.name
                        ? `Photo of ${member.name}`
                        : 'Member photo';
                    image.loading = 'lazy';
                    image.src = `${BASE_URL}/storage/${String(member.image_path).replace(/^\/+/, '')}`;

                    image.onerror = function () {
                        const placeholder = document.createElement('div');
                        placeholder.className = 'member-photo-placeholder';
                        placeholder.innerHTML = '<i class="fa-solid fa-user"></i>';
                        image.replaceWith(placeholder);
                    };

                    photoWrap.appendChild(image);
                } else {
                    const placeholder = document.createElement('div');
                    placeholder.className = 'member-photo-placeholder';
                    placeholder.innerHTML = '<i class="fa-solid fa-user"></i>';
                    photoWrap.appendChild(placeholder);
                }

                const body = document.createElement('div');
                body.className = 'member-card-body';

                const name = document.createElement('h5');
                name.className = 'member-name';
                name.textContent = member.name || 'Unnamed Member';

                const position = document.createElement('p');
                position.className = 'member-position';
                position.textContent = member.position || 'Member';

                const footer = document.createElement('div');
                footer.className = 'member-card-footer';
                footer.innerHTML = 'View profile <i class="fa-solid fa-arrow-right"></i>';

                body.append(name, position, footer);
                link.append(photoWrap, body);
                column.appendChild(link);
                container.appendChild(column);
            });
        } catch (error) {
            console.error('Failed to load members:', error);
            loading.style.display = 'none';
            errorState.style.display = 'block';
        }
    }
</script>

