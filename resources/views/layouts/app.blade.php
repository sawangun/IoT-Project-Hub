<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Jelajahi proyek IoT dan perangkat riset kampus.">
    <title>@yield('title', 'IoT Project Hub')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo/logo-iot-hub-loker.svg') }}">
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
    <link rel="stylesheet" href="{{ asset('css/sawangun-design-system.css') }}?v=5">
    <link rel="stylesheet" href="{{ asset('css/sawangun-theme.css') }}?v=5">
    <link rel="stylesheet" href="{{ asset('css/hub-motion.css') }}?v=1">
    <script defer src="{{ asset('js/hub-motion.js') }}?v=1"></script>
</head>
<body>
    @include('partials.hub-motion')
    @unless(request()->routeIs('login', 'register', 'password.request', 'password.email', 'password.reset'))
        @include('partials.navbar')
    @else
    @endunless

    <main>@yield('content')</main>

    @unless(request()->routeIs('login', 'register', 'password.request', 'password.email', 'password.reset'))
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
    <script src="{{ asset('js/ui-polish.js') }}?v=5" defer></script>
    @include('partials.ui-dialog')
    <link rel="stylesheet" href="{{ asset('css/sawangun-mobile-compact.css') }}?v=5">
<link rel="stylesheet" href="{{ asset('css/hub-ui.css') }}?v=3">
</body>
</html>