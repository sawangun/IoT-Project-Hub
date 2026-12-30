<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Admin dashboard Sawangun IoT Project Hub">
    <title>@yield('title', 'Admin Dashboard | Sawangun IoT Hub')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo/logo-iot-hub-loker.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}?v=1">
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-responsive.css') }}?v=2">
    <link rel="stylesheet" href="{{ asset('css/admin-polish.css') }}?v=2">
    <link rel="stylesheet" href="{{ asset('css/admin-refresh.css') }}?v=5">
    <link rel="stylesheet" href="{{ asset('css/admin-nav.css') }}?v=1">
    <script>
        try { if (localStorage.getItem('adminSidebarCollapsed') === '1') document.documentElement.classList.add('sidebar-collapsed'); } catch (e) {}
    </script>
    <link rel="stylesheet" href="{{ asset('css/sawangun-admin.css') }}?v=5">
    @include('partials.admin.responsive-ui')
    <link rel="stylesheet" href="{{ asset('css/sawangun-design-system.css') }}?v=5">
    <link rel="stylesheet" href="{{ asset('css/sawangun-theme.css') }}?v=5">
    <link rel="stylesheet" href="{{ asset('css/hub-motion.css') }}?v=1">
    <script defer src="{{ asset('js/hub-motion.js') }}?v=1"></script>
</head>
<body class="admin-body">
    @include('partials.hub-motion')
    <div class="admin-shell">
        @include('partials.admin.sidebar')
        <div class="admin-backdrop"></div>
        <div class="admin-main">
            <main class="admin-content">
                @include('partials.admin.topbar')
                @yield('content')
            </main>
            @include('partials.admin.footer')
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('adminSidebar');
            const toggle = document.querySelector('.menu-toggle');
            const backdrop = document.querySelector('.admin-backdrop');
            const root = document.documentElement;
            const mobile = window.matchMedia('(max-width: 900px)');

            function sync() {
                const open = mobile.matches ? sidebar.classList.contains('sidebar-open') : !root.classList.contains('sidebar-collapsed');
                toggle?.setAttribute('aria-expanded', open ? 'true' : 'false');
            }
            function setDrawer(open) {
                sidebar.classList.toggle('sidebar-open', open);
                backdrop.classList.toggle('is-visible', open);
                document.body.classList.toggle('drawer-open', open);
                sync();
            }
            toggle?.addEventListener('click', function () {
                if (mobile.matches) {
                    setDrawer(!sidebar.classList.contains('sidebar-open'));
                    return;
                }
                const collapsed = root.classList.toggle('sidebar-collapsed');
                try { localStorage.setItem('adminSidebarCollapsed', collapsed ? '1' : '0'); } catch (e) {}
                sync();
            });
            backdrop.addEventListener('click', function () { setDrawer(false); });
            sidebar.querySelector('.sidebar-close')?.addEventListener('click', function () { setDrawer(false); });
            sidebar.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', function () { setDrawer(false); });
            });
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') setDrawer(false);
            });
            mobile.addEventListener('change', function () { setDrawer(false); });
            sync();

            document.addEventListener('keydown', function (event) {
                const search = document.querySelector('.admin-global-search input');
                if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k' && search?.offsetWidth) {
                    event.preventDefault();
                    search.focus();
                }
            });
            document.querySelectorAll('[data-admin-profile-menu]').forEach(function (menu) {
                const trigger = menu.querySelector('.admin-profile-trigger');
                trigger?.addEventListener('click', function (event) {
                    event.stopPropagation();
                    const open = menu.classList.toggle('is-open');
                    trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
                });
            });
            document.addEventListener('click', function () {
                document.querySelectorAll('[data-admin-profile-menu].is-open').forEach(function (menu) {
                    menu.classList.remove('is-open');
                    menu.querySelector('.admin-profile-trigger')?.setAttribute('aria-expanded', 'false');
                });
            });
        });
    </script>
    <script src="{{ asset('js/ui-polish.js') }}?v=3" defer></script>
    @include('partials.ui-dialog')
    @stack('scripts')
    <link rel="stylesheet" href="{{ asset('css/sawangun-mobile-compact.css') }}?v=3">
</body>
</html>
