<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm lis-navbar">
    <div class="container-fluid px-3 px-lg-4">

        <div class="d-flex align-items-center gap-3">
            
            {{-- Sidebar Toggle --}}
            <button type="button"
                    class="btn sidebar-toggle-btn"
                    id="sidebarToggle"
                    aria-label="Collapse sidebar"
                    aria-controls="lisSidebar"
                    aria-expanded="true"
                    title="Collapse sidebar">
                <i class="fa-solid fa-bars"></i>
            </button>

            {{-- System Title --}}
            <a class="navbar-brand fw-bold text-white mb-0"
               href="{{ route('home.index') }}">
                Legislative Information System
            </a>
        </div>

        <div class="d-flex align-items-center gap-2">
            @auth('member')
                <div class="dropdown">
                    <button class="btn member-menu-btn dropdown-toggle"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">
                        <span class="member-avatar">
                            <i class="fa-solid fa-user"></i>
                        </span>
                        <span class="d-none d-sm-inline">
                            {{ auth('member')->user()->member->name ?? 'Member' }}
                        </span>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                        <li>
                            <a class="dropdown-item py-2"
                               href="{{ route('members.dashboard') }}">
                                <i class="fa-solid fa-gauge-high me-2"></i> Dashboard
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item py-2"
                               href="{{ route('members.account') }}">
                                <i class="fa-solid fa-user-gear me-2"></i> Update Account
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('members.logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item py-2 text-danger">
                                    <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            @else
                <a href="{{ route('members.login') }}"
                   class="btn btn-light text-primary fw-semibold px-3 px-md-4 rounded-pill shadow-sm">
                    <i class="fa-solid fa-user-lock me-1"></i>
                    <span class="d-none d-sm-inline">SB Member Login</span>
                    <span class="d-sm-none">Login</span>
                </a>
            @endauth
        </div>

    </div>
</nav>
