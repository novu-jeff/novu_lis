@extends('layouts.app')

@section('content')
<div class="member-profile-page container-fluid px-3 px-lg-4 py-4 py-lg-5">

    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb member-breadcrumb mb-0">
            <li class="breadcrumb-item">
                <a href="{{ route('home.index') }}">
                    <i class="fa-solid fa-house me-1"></i> Home
                </a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('members.index') }}">Members</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
                Profile
            </li>
        </ol>
    </nav>

    {{-- Profile Header --}}
    <section class="profile-hero mb-4">
        <div class="profile-hero-accent"></div>

        <div class="profile-hero-content">
            <div class="profile-heading">
                <div class="profile-avatar-small">
                    <i class="fa-solid fa-landmark"></i>
                </div>

                <div>
                    <span class="profile-eyebrow">LEGISLATIVE INFORMATION SYSTEM</span>
                    <h1 class="profile-page-title">Member Profile</h1>
                    <p class="profile-page-subtitle mb-0">
                        Official profile and public information
                    </p>
                </div>
            </div>

            <a href="{{ route('members.index') }}" class="btn btn-back-members">
                <i class="fa-solid fa-arrow-left me-2"></i>
                Back to Members
            </a>
        </div>
    </section>

    <div class="row g-4">

        {{-- Left Column: Profile Card --}}
        <div class="col-lg-4 col-xl-3">
            <div class="profile-card">
                @php
                    $imageUrl = $member->image_path
                        ? rtrim(config('app.api_url'), '/') . '/storage/' . ltrim($member->image_path, '/')
                        : null;
                @endphp

                <div class="profile-photo-wrap">
                    @if($imageUrl)
                        <img
                            src="{{ $imageUrl }}"
                            alt="Photo of {{ $member->name ?? 'Member' }}"
                            class="profile-photo"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                        >
                        <div class="profile-photo-placeholder" style="display:none;">
                            <i class="fa-solid fa-user"></i>
                        </div>
                    @else
                        <div class="profile-photo-placeholder">
                            <i class="fa-solid fa-user"></i>
                        </div>
                    @endif
                </div>

                <div class="profile-card-body">
                    <span class="profile-status">
                        <span class="status-dot"></span>
                        Legislative Member
                    </span>

                    <h2 class="profile-member-name">
                        {{ $member->name ?? 'Member Name' }}
                    </h2>

                    <p class="profile-member-position">
                        {{ $member->position ?? 'Position not specified' }}
                    </p>

                    <div class="profile-card-divider"></div>

                    @if($member->description)
                        <div class="profile-description">
                            {{ $member->description }}
                        </div>
                    @else
                        <p class="profile-description text-muted">
                            No biography is currently available.
                        </p>
                    @endif

                    @if($member->social_facebook || $member->social_twitter || $member->social_instagram)
                        <div class="profile-socials">
                            <span class="profile-socials-label">Connect</span>

                            <div class="d-flex justify-content-center gap-2 mt-2">
                                @if($member->social_facebook)
                                    <a href="{{ $member->social_facebook }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="social-link social-facebook"
                                       aria-label="Facebook profile">
                                        <i class="fa-brands fa-facebook-f"></i>
                                    </a>
                                @endif

                                @if($member->social_twitter)
                                    <a href="{{ $member->social_twitter }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="social-link social-twitter"
                                       aria-label="Twitter profile">
                                        <i class="fa-brands fa-x-twitter"></i>
                                    </a>
                                @endif

                                @if($member->social_instagram)
                                    <a href="{{ $member->social_instagram }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="social-link social-instagram"
                                       aria-label="Instagram profile">
                                        <i class="fa-brands fa-instagram"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Right Column: Member Information --}}
        <div class="col-lg-8 col-xl-9">

            {{-- Contact Information --}}
            <section class="profile-section mb-4">
                <div class="section-heading">
                    <div class="section-icon">
                        <i class="fa-solid fa-address-card"></i>
                    </div>
                    <div>
                        <h3>Contact Information</h3>
                        <p>Public contact details</p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="detail-item">
                            <div class="detail-icon">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <div class="detail-content">
                                <span class="detail-label">Email Address</span>
                                <span class="detail-value">
                                    @if($member->email)
                                        <a href="mailto:{{ $member->email }}">
                                            {{ $member->email }}
                                        </a>
                                    @else
                                        Not available
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="detail-item">
                            <div class="detail-icon">
                                <i class="fa-solid fa-phone"></i>
                            </div>
                            <div class="detail-content">
                                <span class="detail-label">Contact Number</span>
                                <span class="detail-value">
                                    @if($member->contact_number)
                                        <a href="tel:{{ $member->contact_number }}">
                                            {{ $member->contact_number }}
                                        </a>
                                    @else
                                        Not available
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="detail-item">
                            <div class="detail-icon">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <div class="detail-content">
                                <span class="detail-label">Address</span>
                                <span class="detail-value">
                                    {{ $member->address ?: 'Not available' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Term Duration --}}
            <section class="profile-section mb-4">
                <div class="section-heading">
                    <div class="section-icon section-icon-green">
                        <i class="fa-solid fa-calendar-days"></i>
                    </div>
                    <div>
                        <h3>Term Duration</h3>
                        <p>Official term information</p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="term-card">
                            <span class="term-label">
                                <i class="fa-solid fa-play me-2"></i>Term Start
                            </span>
                            <div class="term-value">
                                {{ $member->term_start ?: 'Not specified' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="term-card">
                            <span class="term-label">
                                <i class="fa-solid fa-flag-checkered me-2"></i>Term End
                            </span>
                            <div class="term-value">
                                {{ $member->term_end ?: 'Not specified' }}
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Achievements --}}
            <section class="profile-section mb-4">
                <div class="section-heading">
                    <div class="section-icon section-icon-amber">
                        <i class="fa-solid fa-award"></i>
                    </div>
                    <div>
                        <h3>Achievements</h3>
                        <p>Accomplishments and contributions</p>
                    </div>
                </div>

                @php
                    $achievements = collect(preg_split('/\r\n|\r|\n/', $member->achievements ?? ''))
                        ->map(fn ($item) => trim($item))
                        ->filter();
                @endphp

                @if($achievements->isNotEmpty())
                    <div class="profile-list">
                        @foreach($achievements as $achievement)
                            <div class="profile-list-item">
                                <div class="list-check-icon">
                                    <i class="fa-solid fa-check"></i>
                                </div>
                                <div>{{ $achievement }}</div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="section-empty">
                        <i class="fa-regular fa-clipboard"></i>
                        <span>No achievements have been listed.</span>
                    </div>
                @endif
            </section>

            {{-- Priority Projects --}}
            <section class="profile-section">
                <div class="section-heading">
                    <div class="section-icon section-icon-purple">
                        <i class="fa-solid fa-bullseye"></i>
                    </div>
                    <div>
                        <h3>Priority Projects</h3>
                        <p>Key initiatives and priority areas</p>
                    </div>
                </div>

                @php
                    $projects = collect(preg_split('/\r\n|\r|\n/', $member->priority_projects ?? ''))
                        ->map(fn ($item) => trim($item))
                        ->filter();
                @endphp

                @if($projects->isNotEmpty())
                    <div class="profile-list">
                        @foreach($projects as $project)
                            <div class="profile-list-item">
                                <div class="project-icon">
                                    <i class="fa-solid fa-arrow-trend-up"></i>
                                </div>
                                <div>{{ $project }}</div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="section-empty">
                        <i class="fa-regular fa-folder-open"></i>
                        <span>No priority projects have been listed.</span>
                    </div>
                @endif
            </section>

        </div>
    </div>
</div>
@endsection


<style>
    .member-profile-page {
        min-height: calc(100vh - 100px);
        color: #1e293b;
    }

    .member-breadcrumb {
        font-size: .84rem;
    }

    .member-breadcrumb a {
        color: #64748b;
        text-decoration: none;
    }

    .member-breadcrumb a:hover {
        color: #1d4ed8;
    }

    .member-breadcrumb .active {
        color: #334155;
        font-weight: 600;
    }

    .profile-hero {
        position: relative;
        overflow: hidden;
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 18px;
        box-shadow: 0 5px 20px rgba(15, 23, 42, .035);
    }

    .profile-hero-accent {
        height: 5px;
        background: linear-gradient(90deg, #1d4ed8, #60a5fa, #93c5fd);
    }

    .profile-hero-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        padding: 1.5rem;
    }

    .profile-heading {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .profile-avatar-small {
        display: grid;
        place-items: center;
        flex: 0 0 54px;
        width: 54px;
        height: 54px;
        color: #1d4ed8;
        background: #eff6ff;
        border-radius: 15px;
        font-size: 1.4rem;
    }

    .profile-eyebrow {
        display: block;
        margin-bottom: .35rem;
        color: #64748b;
        font-size: .68rem;
        font-weight: 700;
        letter-spacing: .1em;
    }

    .profile-page-title {
        margin: 0 0 .3rem;
        color: #172554;
        font-size: clamp(1.45rem, 2.5vw, 1.9rem);
        font-weight: 750;
        letter-spacing: -.035em;
    }

    .profile-page-subtitle {
        color: #64748b;
        font-size: .88rem;
    }

    .btn-back-members {
        flex-shrink: 0;
        padding: .7rem 1rem;
        color: #334155;
        background: #fff;
        border: 1px solid #dbe3ed;
        border-radius: 10px;
        font-size: .85rem;
        font-weight: 600;
        transition: all .2s ease;
    }

    .btn-back-members:hover {
        color: #1d4ed8;
        background: #eff6ff;
        border-color: #bfdbfe;
    }

    .profile-card,
    .profile-section {
        overflow: hidden;
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 18px;
        box-shadow: 0 5px 20px rgba(15, 23, 42, .04);
    }

    .profile-card {
        position: sticky;
        top: 85px;
    }

    .profile-photo-wrap {
        position: relative;
        overflow: hidden;
        aspect-ratio: 4 / 4.3;
        background: #f1f5f9;
    }

    .profile-photo {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
    }

    .profile-photo-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        color: #94a3b8;
        background: linear-gradient(145deg, #f1f5f9, #e2e8f0);
        font-size: 5rem;
    }

    .profile-card-body {
        padding: 1.5rem;
        text-align: center;
    }

    .profile-status {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        padding: .4rem .7rem;
        color: #166534;
        background: #f0fdf4;
        border: 1px solid #dcfce7;
        border-radius: 999px;
        font-size: .7rem;
        font-weight: 650;
    }

    .status-dot {
        width: 7px;
        height: 7px;
        background: #22c55e;
        border-radius: 50%;
    }

    .profile-member-name {
        margin: 1rem 0 .4rem;
        color: #172554;
        font-size: 1.35rem;
        font-weight: 750;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .profile-member-position {
        margin-bottom: 0;
        color: #64748b;
        font-size: .9rem;
        line-height: 1.6;
    }

    .profile-card-divider {
        height: 1px;
        margin: 1.3rem 0;
        background: #e8edf3;
    }

    .profile-description {
        color: #475569;
        font-size: .88rem;
        line-height: 1.8;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .profile-socials {
        margin-top: 1.4rem;
        padding-top: 1.2rem;
        border-top: 1px solid #e8edf3;
    }

    .profile-socials-label {
        color: #64748b;
        font-size: .76rem;
        font-weight: 650;
    }

    .social-link {
        display: grid;
        place-items: center;
        width: 39px;
        height: 39px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        text-decoration: none;
        transition: all .2s ease;
    }

    .social-facebook { color: #1877f2; }
    .social-twitter { color: #0f172a; }
    .social-instagram { color: #c13584; }

    .social-link:hover {
        background: #f8fafc;
        border-color: currentColor;
        transform: translateY(-2px);
    }

    .profile-section {
        padding: 1.5rem;
    }

    .section-heading {
        display: flex;
        align-items: center;
        gap: .9rem;
        margin-bottom: 1.35rem;
    }

    .section-icon {
        display: grid;
        place-items: center;
        flex: 0 0 45px;
        width: 45px;
        height: 45px;
        color: #1d4ed8;
        background: #eff6ff;
        border-radius: 13px;
        font-size: 1.1rem;
    }

    .section-icon-green {
        color: #047857;
        background: #ecfdf5;
    }

    .section-icon-amber {
        color: #b45309;
        background: #fffbeb;
    }

    .section-icon-purple {
        color: #7e22ce;
        background: #faf5ff;
    }

    .section-heading h3 {
        margin: 0 0 .25rem;
        color: #172554;
        font-size: 1.05rem;
        font-weight: 750;
    }

    .section-heading p {
        margin: 0;
        color: #64748b;
        font-size: .8rem;
    }

    .detail-item {
        display: flex;
        align-items: flex-start;
        gap: .85rem;
        height: 100%;
        padding: 1rem;
        background: #f8fafc;
        border: 1px solid #edf1f6;
        border-radius: 13px;
    }

    .detail-icon {
        display: grid;
        place-items: center;
        flex: 0 0 38px;
        width: 38px;
        height: 38px;
        color: #64748b;
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 11px;
    }

    .detail-content {
        min-width: 0;
    }

    .detail-label,
    .detail-value {
        display: block;
    }

    .detail-label {
        margin-bottom: .35rem;
        color: #64748b;
        font-size: .75rem;
        font-weight: 550;
    }

    .detail-value {
        color: #1e293b;
        font-size: .88rem;
        font-weight: 600;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    .detail-value a {
        color: #1d4ed8;
        text-decoration: none;
    }

    .detail-value a:hover {
        text-decoration: underline;
    }

    .term-card {
        height: 100%;
        padding: 1.2rem;
        background: #f8fafc;
        border: 1px solid #edf1f6;
        border-radius: 13px;
    }

    .term-label {
        display: block;
        margin-bottom: .65rem;
        color: #64748b;
        font-size: .8rem;
        font-weight: 600;
    }

    .term-value {
        color: #172554;
        font-size: 1.05rem;
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    .profile-list {
        display: flex;
        flex-direction: column;
        gap: .7rem;
    }

    .profile-list-item {
        display: flex;
        align-items: flex-start;
        gap: .85rem;
        padding: 1rem;
        color: #334155;
        background: #f8fafc;
        border: 1px solid #edf1f6;
        border-radius: 12px;
        font-size: .88rem;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .list-check-icon,
    .project-icon {
        display: grid;
        place-items: center;
        flex: 0 0 30px;
        width: 30px;
        height: 30px;
        border-radius: 9px;
    }

    .list-check-icon {
        color: #047857;
        background: #d1fae5;
    }

    .project-icon {
        color: #7e22ce;
        background: #f3e8ff;
    }

    .section-empty {
        display: flex;
        align-items: center;
        gap: .75rem;
        padding: 1.2rem;
        color: #64748b;
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 12px;
        font-size: .85rem;
    }

    .section-empty i {
        font-size: 1.1rem;
    }

    @media (max-width: 991.98px) {
        .profile-card {
            position: static;
        }

        .profile-photo-wrap {
            max-height: 440px;
            aspect-ratio: 4 / 3;
        }
    }

    @media (max-width: 575.98px) {
        .profile-hero-content {
            align-items: flex-start;
            flex-direction: column;
            padding: 1.15rem;
        }

        .profile-heading {
            align-items: flex-start;
            gap: .75rem;
        }

        .profile-avatar-small {
            flex-basis: 44px;
            width: 44px;
            height: 44px;
            font-size: 1.15rem;
        }

        .profile-eyebrow {
            font-size: .59rem;
        }

        .profile-page-subtitle {
            font-size: .8rem;
        }

        .btn-back-members {
            width: 100%;
        }

        .profile-section {
            padding: 1.15rem;
            border-radius: 15px;
        }

        .profile-card {
            border-radius: 15px;
        }

        .profile-card-body {
            padding: 1.2rem;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .btn-back-members,
        .social-link {
            transition: none;
        }
    }
</style>


