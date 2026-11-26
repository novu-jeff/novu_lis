<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    {{-- Dynamic Organization Favicon --}}
    @php
        $faviconUrl = !empty($organization['logo_url'])
            ? $organization['logo_url']
            : asset('default/' . config('app.logo'));
    @endphp

    <link rel="icon" type="image/png" href="{{ $faviconUrl }}">
    <link rel="shortcut icon" href="{{ $faviconUrl }}">

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">

    <!-- ✅ DataTables 1.13.6 Bootstrap 5 CSS (compatible with jQuery and Bootstrap 5) -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.0/dist/fancybox/fancybox.css"
        />

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>


    @yield('styles')

    @vite(['resources/sass/app.scss', 'resources/js/app.js', 'resources/sass/style.scss'])
</head>
<body>
    <div id="app">
        <div class="loading d-none" id="isLoading">
            <div class="d-flex justify-content-center">
                <div class="spinner-border text-light" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
        </div>

        @include('components.sidebar')

        <main>
            @include('components.navbar')
            @yield('content')
        </main>
    </div>

    <!-- jQuery 3.6 -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Axios -->
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

       <!-- slick-carousel JS -->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

    <!-- Select2 -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Bootstrap Bundle JS (only include once) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- ✅ DataTables 1.13.6 core + Bootstrap 5 integration (compatible with jQuery) -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.0/dist/fancybox/fancybox.umd.js"></script>

<script>

document.addEventListener('DOMContentLoaded', function () {
    const body = document.body;
    const toggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('lisSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');

    if (!toggle || !sidebar || !backdrop) {
        console.error('Sidebar elements not found. Check sidebarToggle, lisSidebar and sidebarBackdrop IDs.');
        return;
    }

    const storageKey = 'lis-sidebar-collapsed';
    const mobileQuery = window.matchMedia('(max-width: 991.98px)');

    function updateState() {
        const mobile = mobileQuery.matches;
        const collapsed = body.classList.contains('sidebar-collapsed');
        const mobileOpen = body.classList.contains('mobile-sidebar-open');

        toggle.setAttribute(
            'aria-expanded',
            String(mobile ? mobileOpen : !collapsed)
        );

        toggle.title = mobile
            ? (mobileOpen ? 'Close sidebar' : 'Open sidebar')
            : (collapsed ? 'Expand sidebar' : 'Collapse sidebar');
    }

    function closeMobile() {
        body.classList.remove('mobile-sidebar-open');
        updateState();
    }

    // Restore saved desktop preference
    try {
        if (localStorage.getItem(storageKey) === 'true') {
            body.classList.add('sidebar-collapsed');
        }
    } catch (error) {}

    toggle.addEventListener('click', function (event) {
        event.preventDefault();

        if (mobileQuery.matches) {
            body.classList.toggle('mobile-sidebar-open');
        } else {
            body.classList.toggle('sidebar-collapsed');

            try {
                localStorage.setItem(
                    storageKey,
                    body.classList.contains('sidebar-collapsed') ? 'true' : 'false'
                );
            } catch (error) {}
        }

        updateState();
    });

    backdrop.addEventListener('click', closeMobile);

    sidebar.querySelectorAll('.sidebar-link').forEach(function (link) {
        link.addEventListener('click', function () {
            if (mobileQuery.matches) closeMobile();
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeMobile();
    });

    mobileQuery.addEventListener('change', function () {
        closeMobile();
    });

    updateState();
});


</script>
    @yield('scripts')
    @stack('scripts')
</body>
</html>
