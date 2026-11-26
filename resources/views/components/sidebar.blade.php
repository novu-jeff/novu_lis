<aside class="sidebar shadow-lg" id="lisSidebar">
    <div class="sidebar-title">
        <div class="sidebar-brand">
            @if(!empty($organization['logo_url']))
                <img src="{{ $organization['logo_url'] }}" alt="Organization Logos">
            @else
                <img src="{{ asset('default/' . config('app.logo')) }}" alt="Organization Logo">
            @endif
        </div>

        <p class="sidebar-org-name">
            {{ $organization['organization_name'] ?? config('app.client') }}
        </p>
    </div>

    <ul class="sidebar-list">
        <li class="sidebar-item {{ request()->routeIs('home.index') ? 'active' : '' }}">
            <a class="sidebar-link"
               href="{{ route('home.index') }}"
               title="Home">
                <i class="fa-solid fa-house"></i>
                <span class="sidebar-label">Home</span>
            </a>
        </li>

        <li class="sidebar-item {{ request()->routeIs('members.index') ? 'active' : '' }}">
            <a class="sidebar-link" href="{{ route('members.index') }}" title="Members">
                <i class="fa-solid fa-users"></i>
                <span class="sidebar-label">Members</span>
            </a>
        </li>

        <li class="sidebar-item {{ request()->is('standing-committee*') ? 'active' : '' }}">
            <a class="sidebar-link" href="{{ route('standing-committee.index') }}" title="Standing Committee">
                <i class="fa-solid fa-people-group"></i>
                <span class="sidebar-label">Standing Committee</span>
            </a>
        </li>

        <li class="sidebar-item {{ request()->is('district-assignments*') ? 'active' : '' }}">
            <a class="sidebar-link" href="{{ route('district-assignments.index') }}" title="District Assignment">
                <i class="fa-solid fa-location-dot"></i>
                <span class="sidebar-label">District Assignment</span>
            </a>
        </li>

        <li class="sidebar-item {{ request()->routeIs('committee-reports.index') ? 'active' : '' }}">
            <a class="sidebar-link" href="{{ route('committee-reports.index') }}" title="Committee Report">
                <i class="fa-solid fa-file-lines"></i>
                <span class="sidebar-label">Committee Report</span>
            </a>
        </li>

        <li class="sidebar-item {{ request()->is('resolution*') ? 'active' : '' }}">
            <a class="sidebar-link" href="{{ route('resolution.index') }}" title="Resolution">
                <i class="fa-solid fa-scroll"></i>
                <span class="sidebar-label">Resolution</span>
            </a>
        </li>

        <li class="sidebar-item {{ request()->is('ordinance*') ? 'active' : '' }}">
            <a class="sidebar-link" href="{{ route('ordinance.index') }}" title="Ordinance">
                <i class="fa-solid fa-scale-balanced"></i>
                <span class="sidebar-label">Ordinance</span>
            </a>
        </li>

        @auth('member')
            <li class="sidebar-item {{ request()->routeIs('sessions.*') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('sessions.index') }}" title="Upcoming Sessions">
                    <i class="fa-solid fa-handshake"></i>
                    <span class="sidebar-label">Upcoming Sessions</span>
                </a>
            </li>

            <li class="sidebar-item {{ request()->routeIs('member.voting.*') ? 'active' : '' }}">
                <a class="sidebar-link" href="{{ route('member.voting.index') }}" title="Voting">
                    <i class="fa-solid fa-check-to-slot"></i>
                    <span class="sidebar-label">Voting</span>
                </a>
            </li>
        @endauth

        <li class="sidebar-item {{ request()->routeIs('live*') ? 'active' : '' }}">
            <a class="sidebar-link" href="{{ route('live.index') }}" title="Live Sessions">
                <i class="fa-solid fa-video"></i>
                <span class="sidebar-label">Live Sessions</span>
                @if(!empty($hasLiveStream) && $hasLiveStream)
                    <span class="badge bg-danger sidebar-live-badge">LIVE</span>
                @endif
            </a>
        </li>

        <li class="sidebar-item {{ request()->is('session-meeting*') ? 'active' : '' }}">
            <a class="sidebar-link" href="{{ route('session-meeting.index') }}" title="Session Meeting">
                <i class="fa-solid fa-handshake"></i>
                <span class="sidebar-label">Session Meeting</span>
            </a>
        </li>

        <li class="sidebar-item {{ request()->is('executive-order*') ? 'active' : '' }}">
            <a class="sidebar-link" href="{{ route('executive-order.index') }}" title="Executive Order">
                <i class="fa-solid fa-gavel"></i>
                <span class="sidebar-label">Executive Order</span>
            </a>
        </li>

        <li class="sidebar-item {{ request()->is('photo-journals*') ? 'active' : '' }}">
            <a class="sidebar-link" href="{{ route('photo-journals.index') }}" title="Photo Journal">
                <i class="fa-solid fa-camera"></i>
                <span class="sidebar-label">Photo Journal</span>
            </a>
        </li>

        <li class="sidebar-item {{ request()->is('organization*') ? 'active' : '' }}">
            <a class="sidebar-link" href="{{ route('organization.index') }}" title="Organizational Chart">
                <i class="fa-solid fa-sitemap"></i>
                <span class="sidebar-label">Organizational Chart</span>
            </a>
        </li>

        <li class="sidebar-item {{ request()->is('calendar-event*') ? 'active' : '' }}">
            <a class="sidebar-link" href="{{ route('calendar-event.index') }}" title="Calendar Events">
                <i class="fa-solid fa-calendar-days"></i>
                <span class="sidebar-label">Calendar Events</span>
            </a>
        </li>

        <li class="sidebar-item {{ request()->is('barangay-officials*') ? 'active' : '' }}">
            <a class="sidebar-link" href="{{ route('barangay-officials.index') }}" title="Barangay Officials">
                <i class="fa-solid fa-user-tie"></i>
                <span class="sidebar-label">Barangay Officials</span>
            </a>
        </li>
    </ul>
</aside>

<div class="sidebar-backdrop" id="sidebarBackdrop"></div>
