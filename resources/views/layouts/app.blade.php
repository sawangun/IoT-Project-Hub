<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Jelajahi proyek IoT dan perangkat riset kampus.">
    <title>@yield('title', 'IoT Project Hub')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo/logo-iot-hub-loker.svg') }}">
    <script>
        try { if (localStorage.getItem('sawangunTheme') === 'dark') document.documentElement.setAttribute('data-theme', 'dark'); } catch (e) {}
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/guest.css') }}?v=4">
    @if (request()->routeIs('dashboard'))
        <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}?v=2">
    @endif
    <link rel="stylesheet" href="{{ asset('css/user-pages.css') }}?v=1">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link rel="stylesheet" href="{{ asset('css/signup.css') }}">
    @if (request()->routeIs('projects.*'))
        <link rel="stylesheet" href="{{ asset('css/projects.css') }}?v=2">
    @endif
    @if (request()->routeIs('dashboard', 'projects.*', 'catalog.*', 'borrow.*', 'user.history', 'checkout.*', 'about', 'ai.*'))
        <link rel="stylesheet" href="{{ asset('css/user-portal.css') }}?v=4">
    @endif
    <link rel="stylesheet" href="{{ asset('css/unified.css') }}?v=2">
    <link rel="stylesheet" href="{{ asset('css/stats.css') }}?v=2">
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('css/user-responsive.css') }}?v=2">
    <link rel="stylesheet" href="{{ asset('css/sawangun.css') }}?v=5">
    @include('partials.sawangun-responsive-ui')
    <link rel="stylesheet" href="{{ asset('css/sawangun-design-system.css') }}?v=3">
    <link rel="stylesheet" href="{{ asset('css/sawangun-theme.css') }}?v=1">
</head>
<body>
    @unless(request()->routeIs('login', 'register'))
        @include('partials.navbar')
    @else
        <button type="button" class="sw-theme-toggle sw-auth-theme-float" data-theme-toggle aria-label="Ganti ke Mode Gelap" title="Ganti ke Mode Gelap" aria-pressed="false">
                    <svg class="sw-ico-moon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                    <svg class="sw-ico-sun" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
                </button>
    @endunless

    <main>@yield('content')</main>

    @unless(request()->routeIs('login', 'register'))
        @include('partials.footer')
    @endunless
    <!-- <script>
      document.addEventListener('DOMContentLoaded', () => {
          const toggle = document.querySelector('.nav-toggle');
          const menu = document.querySelector('.nav-menu');
          if (!toggle || !menu) return;
          toggle.addEventListener('click', () => {
              const open = menu.classList.toggle('is-open');
              toggle.setAttribute('aria-expanded', String(open));
          });
          menu.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
              menu.classList.remove('is-open');
              toggle.setAttribute('aria-expanded', 'false');
          }));
      });
    </script> -->

    @auth
        <script src="{{ asset('js/project-save.js') }}?v=1" defer></script>
    @endauth

    {{-- Interaksi navbar (menu, dropdown, klik di luar, Escape, dan Ctrl/Cmd+K)
         ditangani satu kali di partials/navbar.blade.php. --}}
    <script src="{{ asset('js/ui-polish.js') }}?v=3" defer></script>
    @include('partials.ui-dialog')
</body>
</html>