@extends('layouts.app')

@section('title', 'Jelajahi Project - IoT Project Hub')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/guest.css') }}">
    <link rel="stylesheet" href="{{ asset('css/projects.css') }}">
    <style>
        /* ================= ORGANIC & MODERN EXPLORE PROJECTS OVERRIDE ================= */
        .projects-page-wrapper {
            --pj-primary: #2563EB;
            --pj-primary-dark: #1D4ED8;
            --pj-accent: #0EA5E9;
            --pj-ink: #0F172A;
            --pj-muted: #64748B;
            --pj-border: #E2E8F0;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #F8FAFC;
            color: var(--pj-ink);
        }

        .projects-page-wrapper .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* 1. HERO & FILTER SECTION */
        .projects-hero {
            position: relative;
            overflow: visible;
            padding: 36px 0 42px;
            background:
                radial-gradient(circle at 86% 12%, rgba(37, 99, 235, 0.13), transparent 44%),
                radial-gradient(circle at 10% 70%, rgba(14, 165, 233, 0.09), transparent 40%),
                linear-gradient(180deg, #F1F6FF 0%, #F8FAFC 100%);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            z-index: 15;
        }

        .projects-hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(37, 99, 235, 0.1) 1.2px, transparent 1.2px);
            background-size: 22px 22px;
            mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.55) 0%, transparent 92%);
            -webkit-mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.55) 0%, transparent 92%);
            pointer-events: none;
        }

        .projects-hero .container {
            position: relative;
            z-index: 2;
        }

        .projects-breadcrumb {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--pj-muted);
            margin-bottom: 18px;
        }

        .projects-breadcrumb a:hover {
            color: var(--pj-primary);
        }

        .projects-breadcrumb .current {
            color: var(--pj-primary);
            font-weight: 700;
        }

        .projects-hero-header {
            max-width: 760px;
            margin-bottom: 28px;
        }

        .projects-badges-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 14px;
        }

        .hero-pill-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid #DBEAFE;
            font-size: 11.5px;
            font-weight: 700;
            color: #1E293B;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
        }

        .hero-pill-badge.blue {
            background: #EFF6FF;
            color: var(--pj-primary);
            border-color: #BFDBFE;
        }

        .dot-green {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #10B981;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.2);
        }

        .projects-hero-title {
            font-size: clamp(2rem, 3.6vw, 2.75rem);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.025em;
            color: var(--pj-ink);
            margin: 0 0 12px;
        }

        .projects-hero-title .text-gradient {
            background: linear-gradient(115deg, #2563EB 0%, #0EA5E9 35%, #6366F1 70%, #10B981 100%);
            background-size: 260% 260%;
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: pjGradientFlow 5.5s ease-in-out infinite;
        }

        @keyframes pjGradientFlow {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .projects-hero-subtitle {
            font-size: 15px;
            line-height: 1.65;
            color: var(--pj-muted);
            margin: 0;
        }

        /* SEARCH BAR */
        .projects-search-box {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #FFFFFF;
            border: 1px solid #CBD5E1;
            border-radius: 20px;
            padding: 8px 10px 8px 18px;
            box-shadow: 0 14px 32px -12px rgba(15, 23, 42, 0.08);
            transition: all 0.25s ease;
            margin-bottom: 20px;
        }

        .projects-search-box:focus-within {
            border-color: var(--pj-primary);
            box-shadow: 0 16px 36px -10px rgba(37, 99, 235, 0.2), 0 0 0 4px rgba(37, 99, 235, 0.1);
        }

        .projects-search-box .search-icon {
            color: #94A3B8;
            flex-shrink: 0;
        }

        .projects-search-input {
            flex: 1;
            border: none;
            outline: none;
            background: transparent;
            font-family: inherit;
            font-size: 14px;
            color: var(--pj-ink);
            min-width: 0;
        }

        .projects-search-input::placeholder {
            color: #94A3B8;
        }

        .search-clear-btn {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #F1F5F9;
            color: #64748B;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            transition: 0.2s;
        }

        .search-clear-btn:hover {
            background: #E2E8F0;
            color: #0F172A;
        }

        .projects-search-submit {
            background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
            color: #FFFFFF;
            border: none;
            border-radius: 14px;
            padding: 12px 24px;
            font-family: inherit;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
            box-shadow: 0 8px 20px -6px rgba(37, 99, 235, 0.5);
            transition: all 0.22s ease;
        }

        .projects-search-submit:hover {
            background: linear-gradient(135deg, #1D4ED8 0%, #0EA5E9 100%);
            transform: translateY(-1px);
        }

        .project-results { min-width: 0; }
        .project-results-count { margin: 0 0 14px; color: var(--pj-muted); font-size: 14px; }
        .projects-hero .projects-search-box { margin-bottom: 0; }
        #efProjectsLayout .projects-cards-grid {
            grid-template-columns: repeat(auto-fit, minmax(min(250px, 100%), 1fr));
            gap: 16px;
        }
        @media (min-width: 993px) {
            #efProjectsLayout .ef-sidebar {
                top: calc(var(--gh-nav-height, 64px) + 62px);
                max-height: calc(100vh - var(--gh-nav-height, 64px) - 78px);
                overflow-y: auto;
            }
            #efProjectsLayout .projects-cards-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }
        @media (min-width: 993px) and (max-width: 1140px) {
            #efProjectsLayout:not(.is-collapsed) .projects-cards-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        /* 2. PROJECTS CARDS GRID (3x3 ORGANIC CARDS) */
        .projects-main-content {
            position: relative;
            z-index: 1;
            padding: 38px 0 84px;
        }

        .projects-cards-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .project-item-card {
            background: #FFFFFF;
            border: 1px solid var(--pj-border);
            border-radius: 24px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 8px 24px -10px rgba(15, 23, 42, 0.05);
            transition: all 0.28s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .project-item-card:hover {
            transform: translateY(-7px);
            border-color: #93C5FD;
            box-shadow: 0 24px 44px -14px rgba(37, 99, 235, 0.18);
        }

        .project-card-media {
            position: relative;
            display: block;
            height: 196px;
            background: linear-gradient(135deg, #0F172A 0%, #1E3A8A 100%);
            overflow: hidden;
        }

        .project-card-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .project-item-card:hover .project-card-media img {
            transform: scale(1.07);
        }

        .project-placeholder-art {
            width: 100%;
            height: 100%;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            color: #93C5FD;
            font-size: 11.5px;
            font-weight: 800;
            letter-spacing: 0.06em;
            background-image: radial-gradient(rgba(96, 165, 250, 0.2) 1px, transparent 1px);
            background-size: 14px 14px;
        }

        .project-card-badges {
            position: absolute;
            top: 12px;
            left: 12px;
            right: 12px;
            z-index: 2;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
        }

        .badge-proj-cat {
            background: rgba(15, 23, 42, 0.78);
            backdrop-filter: blur(6px);
            color: #FFFFFF;
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 0.04em;
            padding: 5px 11px;
            border-radius: 999px;
        }

        .badge-proj-status {
            font-size: 10.5px;
            font-weight: 800;
            padding: 5px 11px;
            border-radius: 999px;
            backdrop-filter: blur(6px);
        }

        .badge-proj-status.ready {
            background: rgba(236, 253, 245, 0.94);
            color: #059669;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }

        .badge-proj-status.busy {
            background: rgba(254, 242, 242, 0.94);
            color: #DC2626;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .project-card-body {
            padding: 20px 22px 14px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .project-author-line {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 600;
            color: var(--pj-muted);
            margin-bottom: 6px;
        }

        .author-dot {
            color: var(--pj-primary);
            font-weight: 900;
        }

        .project-title {
            font-size: 17px;
            font-weight: 800;
            line-height: 1.35;
            margin: 0 0 8px;
            color: var(--pj-ink);
        }

        .project-title a:hover {
            color: var(--pj-primary);
        }

        .project-desc {
            font-size: 13px;
            line-height: 1.6;
            color: var(--pj-muted);
            margin: 0 0 14px;
        }

        /* Spec chips inside card */
        .project-specs-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: auto;
        }

        .spec-chip {
            font-size: 11px;
            font-weight: 700;
            color: #334155;
            background: #F1F5F9;
            padding: 4px 10px;
            border-radius: 8px;
        }

        .spec-chip.mcu {
            background: #EFF6FF;
            color: #1D4ED8;
        }

        .project-card-footer {
            padding: 14px 22px 18px;
            border-top: 1px solid #F1F5F9;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .project-rating-box {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 13px;
        }

        .project-rating-box .star-icon {
            color: #F59E0B;
            font-size: 15px;
        }

        .project-rating-box strong {
            font-weight: 800;
            color: var(--pj-ink);
        }

        .project-rating-box .rating-count {
            font-size: 12px;
            color: var(--pj-muted);
        }

        .project-actions-group {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .inline-save-form {
            margin: 0;
        }

        .btn-save-heart {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            border: 1px solid var(--pj-border);
            background: #F8FAFC;
            color: #64748B;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-save-heart:hover {
            border-color: #FDA4AF;
            background: #FFF1F2;
            color: #E11D48;
            transform: scale(1.06);
        }

        .btn-save-heart.saved {
            background: #FFF1F2;
            border-color: #FECDD3;
            color: #E11D48;
        }

        .btn-borrow-project {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 18px;
            border-radius: 12px;
            background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 700;
            box-shadow: 0 8px 18px -6px rgba(37, 99, 235, 0.45);
            transition: all 0.22s ease;
        }

        .btn-borrow-project:hover {
            background: linear-gradient(135deg, #1D4ED8 0%, #0EA5E9 100%);
            transform: translateY(-2px);
        }

        /* 3. PAGINATION BAR */
        .projects-pagination-bar {
            margin-top: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .page-numbers-list {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .page-nav-btn,
        .page-num-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 40px;
            padding: 0 16px;
            border-radius: 12px;
            background: #FFFFFF;
            border: 1px solid var(--pj-border);
            font-size: 13px;
            font-weight: 700;
            color: var(--pj-ink);
            transition: all 0.2s ease;
        }

        .page-num-pill {
            width: 40px;
            padding: 0;
        }

        .page-nav-btn:hover:not(.disabled),
        .page-num-pill:hover:not(.active) {
            border-color: #93C5FD;
            color: var(--pj-primary);
            background: #EFF6FF;
        }

        .page-num-pill.active {
            background: var(--pj-primary);
            border-color: var(--pj-primary);
            color: #FFFFFF;
            box-shadow: 0 8px 18px -6px rgba(37, 99, 235, 0.5);
        }

        .page-nav-btn.disabled {
            opacity: 0.45;
            pointer-events: none;
        }

        /* EMPTY STATE */
        .empty-projects-state {
            background: #FFFFFF;
            border: 1px dashed #CBD5E1;
            border-radius: 26px;
            padding: 56px 24px;
            text-align: center;
        }

        .empty-icon {
            font-size: 40px;
            margin-bottom: 12px;
        }

        .empty-projects-state h3 {
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .empty-projects-state p {
            font-size: 14px;
            color: var(--pj-muted);
            margin-bottom: 20px;
        }

        .btn-reset-empty {
            display: inline-flex;
            padding: 11px 22px;
            border-radius: 13px;
            background: var(--pj-primary);
            color: #FFFFFF;
            font-size: 13.5px;
            font-weight: 700;
        }

</style>
@endpush

@section('content')
@php
    use Illuminate\Support\Facades\Route;

    $rawProjects = $allDbProjects ?? $projects ?? collect();
    if ($rawProjects instanceof \Illuminate\Pagination\AbstractPaginator) {
        $projectsCollection = collect($rawProjects->items());
    } else {
        $projectsCollection = collect($rawProjects);
    }

    $lockersCollection = collect($lockers ?? []);
    $savedIds = collect($savedIds ?? [])->map(function ($id) {
        return (string) $id;
    })->all();

    $activeCategory = (string) (request('category') ?? '');
    $searchQuery = (string) (request('q') ?? '');
    $activeLockerStatus = (string) (request('locker_status') ?? '');
    $activeMcu = (string) (request('mcu') ?? '');
    $activeProtocol = (string) (request('protocol') ?? '');
    $activeDifficulty = (string) (request('difficulty') ?? '');
    $activeLockerLocation = (string) (request('locker') ?? '');
    $activeSort = (string) (request('sort') ?? 'popular');

    $loginUrl = Route::has('login') ? route('login') : url('/login');
    $borrowBaseUrl = Route::has('borrow.index') ? route('borrow.index') : url('/peminjaman');
    $aiBaseUrl = Route::has('ai.index') ? route('ai.index') : url('/asisten-ai');

    $categoriesFromDb = $projectsCollection->pluck('category')->filter()->unique()->values();
    // Tabel proyek tidak punya kolom board/protokol, jadi dibaca dari teks hardware, judul, dan deskripsi.
    $detect = function ($project, array $patterns) {
        $text = implode(' ', [$project->hardware ?? '', $project->title ?? '', $project->description ?? '', $project->wiring_guide ?? '']);
        return array_keys(array_filter($patterns, fn ($pattern) => preg_match($pattern, $text) === 1));
    };
    $mcuPatterns = [
        'ESP32' => '/esp[\s-]?32/i', 'ESP8266' => '/esp[\s-]?8266|nodemcu|wemos/i',
        'Arduino' => '/arduino/i', 'Raspberry Pi' => '/raspberry/i', 'STM32' => '/stm32/i',
    ];
    $protocolPatterns = [
        'MQTT' => '/mqtt/i', 'HTTP' => '/\bhttp\b(?!:)|rest ?api/i', 'WiFi' => '/wi-?fi/i',
        'LoRa' => '/\blora(wan)?\b/i', 'Bluetooth' => '/bluetooth|\bble\b/i', 'Blynk' => '/blynk/i', 'Zigbee' => '/zigbee/i',
    ];
    $projectsCollection = $projectsCollection->map(function ($project) use ($detect, $mcuPatterns, $protocolPatterns) {
        $project->mcu_tags = $detect($project, $mcuPatterns);
        $project->protocol_tags = $detect($project, $protocolPatterns);
        return $project;
    });
    $mcusFromDb = $projectsCollection->pluck('mcu_tags')->flatten()->unique()->sort()->values();
    $protocolsFromDb = $projectsCollection->pluck('protocol_tags')->flatten()->unique()->sort()->values();
    $lockerCodes = $projectsCollection->pluck('locker')->filter()->unique()->sort()->values();
    $difficultiesFromDb = $projectsCollection->pluck('difficulty')->filter()->unique()->values();

    $filteredProjects = $projectsCollection->filter(function ($project) use (
        $activeCategory,
        $searchQuery,
        $activeLockerStatus,
        $activeMcu,
        $activeProtocol,
        $activeDifficulty,
        $activeLockerLocation
    ) {
        $cat = (string) ($project->category ?? '');
        $title = (string) ($project->title ?? $project->name ?? '');
        $desc = (string) ($project->description ?? $project->summary ?? '');
        $mcu = implode(' ', $project->mcu_tags);
        $diff = (string) ($project->difficulty ?? $project->level ?? '');
        $hardware = (string) ($project->hardware ?? '');
        $isReady = (bool) ($project->available_count > 0);

        if ($activeCategory !== '' && strtolower($cat) !== strtolower($activeCategory)) {
            return false;
        }

        if ($searchQuery !== '') {
            $q = strtolower($searchQuery);
            if (
                strpos(strtolower($title), $q) === false &&
                strpos(strtolower($desc), $q) === false &&
                strpos(strtolower($cat), $q) === false &&
                strpos(strtolower($mcu), $q) === false &&
                strpos(strtolower($hardware), $q) === false
            ) {
                return false;
            }
        }

        if ($activeLockerStatus === 'ready' && !$isReady) {
            return false;
        }
        if ($activeLockerStatus === 'borrowed' && $isReady) {
            return false;
        }

        if ($activeMcu !== '' && ! in_array($activeMcu, $project->mcu_tags, true)) {
            return false;
        }

        if ($activeProtocol !== '' && ! in_array($activeProtocol, $project->protocol_tags, true)) {
            return false;
        }

        if ($activeDifficulty !== '' && strtolower($diff) !== strtolower($activeDifficulty)) {
            return false;
        }

        if ($activeLockerLocation !== '' && (string) ($project->locker ?? '') !== $activeLockerLocation) {
            return false;
        }

        return true;
    });

    switch ($activeSort) {
        case 'newest':
            $filteredProjects = $filteredProjects->sortByDesc('id')->values();
            break;
        case 'saved':
            $filteredProjects = $filteredProjects->sortByDesc(fn ($p) => (int) ($p->saves_count ?? 0))->values();
            break;
        case 'viewed':
            $filteredProjects = $filteredProjects->sortByDesc(fn ($p) => (int) ($p->views_count ?? 0))->values();
            break;
        case 'title_asc':
            $filteredProjects = $filteredProjects->sortBy(function ($p) {
                return strtolower((string) ($p->title ?? $p->name ?? ''));
            })->values();
            break;
        default:
            $filteredProjects = $filteredProjects->sortBy([
                fn ($a, $b) => (int) ($b->borrow_count ?? 0) <=> (int) ($a->borrow_count ?? 0),
                fn ($a, $b) => (int) ($b->saves_count ?? 0) <=> (int) ($a->saves_count ?? 0),
                fn ($a, $b) => (int) ($b->views_count ?? 0) <=> (int) ($a->views_count ?? 0),
            ])->values();
            break;
    }

    $choices = static fn ($values, $all) => ['' => $all] + $values->mapWithKeys(
        static fn ($value) => [(string) $value => (string) $value]
    )->all();
    $projectFilters = [
        'sort' => ['Urutkan', $activeSort, [
            'popular' => 'Terpopuler & sering dipinjam', 'newest' => 'Terbaru ditambahkan',
            'saved' => 'Paling banyak disimpan', 'viewed' => 'Paling banyak dilihat', 'title_asc' => 'Nama proyek (A–Z)',
        ]],
        'locker_status' => ['Status perangkat', $activeLockerStatus, [
            '' => 'Semua status', 'ready' => 'Siap di Smart Locker', 'borrowed' => 'Unit tidak tersedia',
        ]],
        'category' => ['Kategori', $activeCategory, $choices($categoriesFromDb, 'Semua kategori')],
        'mcu' => ['Mikrokontroler & SBC', $activeMcu, $choices($mcusFromDb, 'Semua board')],
        'protocol' => ['Protokol jaringan', $activeProtocol, $choices($protocolsFromDb, 'Semua protokol')],
        'difficulty' => ['Tingkat kerumitan', $activeDifficulty, $choices($difficultiesFromDb, 'Semua tingkat')],
        'locker' => ['Loker proyek', $activeLockerLocation, $choices($lockerCodes, 'Semua loker')],
    ];
    $filterCount = 0;
    foreach ($projectFilters as [$label, $selected, $options]) {
        if ($selected !== (string) array_key_first($options)) {
            $filterCount++;
        }
    }
    $filteredCount = $filteredProjects->count();

    $perPage = 9;
    $currentPage = max(1, (int) request('page', 1));
    $paginatedProjects = new \Illuminate\Pagination\LengthAwarePaginator(
        $filteredProjects->forPage($currentPage, $perPage)->values(),
        $filteredCount,
        $perPage,
        $currentPage,
        ['path' => request()->url(), 'query' => request()->query()]
    );
@endphp

<div class="projects-page-wrapper">
    <div class="sw-filter-subnav" data-sw-filter-subnav>
        <div class="sw-subnav-inner">
            <button type="button" class="sw-subnav-filter-btn" data-ef-toggle="efProjectsLayout" aria-controls="projectSidebar" aria-expanded="true">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                    <line x1="4" y1="6" x2="20" y2="6"/><line x1="7" y1="12" x2="17" y2="12"/><line x1="10" y1="18" x2="14" y2="18"/>
                </svg>
                <span data-ef-toggle-label>Filter</span>
                @if($filterCount > 0)
                    <span class="ef-badge-count">{{ $filterCount }}</span>
                @endif
            </button>
            <div class="sw-subnav-pills">
                <a class="sw-subnav-pill {{ $activeCategory === '' ? 'is-active' : '' }}"
                   href="{{ request()->fullUrlWithoutQuery(['category', 'page']) }}">Semua</a>
                @foreach($categoriesFromDb as $category)
                    <a class="sw-subnav-pill {{ $activeCategory === (string) $category ? 'is-active' : '' }}"
                       href="{{ request()->fullUrlWithQuery(['category' => $category, 'page' => 1]) }}">{{ $category }}</a>
                @endforeach
            </div>
        </div>
    </div>
    <section class="projects-hero">
        <div class="container">
            <nav class="projects-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ url('/') }}">Beranda</a>
                <span>/</span>
                <span class="current">Jelajahi Project</span>
            </nav>

            <div class="projects-hero-header">
                <div class="projects-badges-row">
                    <span class="hero-pill-badge">
                        <span class="dot-green"></span>
                        Repositori Riset &amp; Prototipe Mahasiswa
                    </span>
                    <span class="hero-pill-badge blue">
                        Hardware Siap Pinjam di Smart Locker
                    </span>
                </div>

                <h1 class="projects-hero-title">
                    Jelajahi <span class="text-gradient">Project IoT</span> Kampus
                </h1>
                <p class="projects-hero-subtitle">
                    Cari referensi proyek, cek ketersediaan perangkat, dan pinjam langsung dari loker lab.
                </p>
            </div>

            <div class="projects-search-box sw-pill-search" role="search">
                <input form="projectOptions" type="search" name="q" value="{{ $searchQuery }}"
                       class="projects-search-input" aria-label="Cari proyek" placeholder="Cari proyek, topik, atau board">
                @if($searchQuery !== '')
                    <a href="{{ request()->fullUrlWithoutQuery(['q', 'page']) }}" class="search-clear-btn" aria-label="Hapus pencarian">✕</a>
                @endif
                <button type="submit" form="projectOptions" class="sw-pill-search-btn" aria-label="Cari proyek">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/>
                    </svg>
                </button>
            </div>
        </div>
    </section>

    <section class="projects-main-content">
        <div class="container">
            <div class="ef-layout" id="efProjectsLayout" data-ef-layout>
                <div class="ef-backdrop" aria-hidden="true"></div>
                <aside class="ef-sidebar" id="projectSidebar" aria-label="Filter proyek">
                    <form action="{{ url()->current() }}" method="GET" id="projectOptions">
                        <div class="ef-sidebar-head">
                            <h3 class="ef-sidebar-title">Filter Proyek</h3>
                            <div class="ef-sidebar-head-actions">
                                <a href="{{ url()->current() }}" class="ef-reset-link">Reset</a>
                                <button type="button" class="ef-sidebar-close" data-ef-close aria-label="Tutup filter">✕</button>
                            </div>
                        </div>
                        @foreach($projectFilters as $field => [$label, $selected, $options])
                            @php
                                $expanded = $loop->index < 2 || $selected !== (string) array_key_first($options);
                            @endphp
                            <div class="ef-group {{ $expanded ? 'is-open' : '' }}">
                                <button type="button" class="ef-group-trigger" aria-expanded="{{ $expanded ? 'true' : 'false' }}">
                                    {{ $label }}
                                    <svg class="ef-group-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="m6 9 6 6 6-6"/>
                                    </svg>
                                </button>
                                <div class="ef-group-body">
                                    @foreach($options as $value => $option)
                                        <label class="ef-option">
                                            <span class="ef-option-left">
                                                <input type="radio" name="{{ $field }}" value="{{ $value }}" @checked($selected === (string) $value)>
                                                {{ $field === 'difficulty' ? ucfirst($option) : $option }}
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                        <div class="ef-sidebar-foot">
                            <button type="submit" class="ef-apply-btn">Terapkan Filter</button>
                        </div>
                    </form>
                </aside>
                <div class="project-results">
                    <p class="project-results-count">Menampilkan <strong>{{ $paginatedProjects->count() }}</strong> dari <strong>{{ $filteredCount }}</strong> proyek</p>
                    @if($paginatedProjects->count() > 0)
                        <div class="projects-cards-grid">
                            @foreach($paginatedProjects as $project)
                                @php
                                    $projId = $project->id ?? null;
                                    $projSlug = $project->slug ?? $projId;
                                    $projTitle = $project->title ?? $project->name ?? 'Proyek IoT Kampus';
                                    $projDesc = $project->description ?? $project->summary ?? 'Prototipe sistem Internet of Things terintegrasi sensor dan mikrokontroler.';
                                    $projCategory = strtoupper((string) ($project->category ?? 'IOT SYSTEM'));
                                    $projAuthor = $project->author_name ?? $project->creator ?? 'Mahasiswa Periset UNSAP';
                                    $projSaves = (int) ($project->saves_count ?? 0);
                                    $projViews = (int) ($project->views_count ?? 0);
                                    $projMcu = $project->mcu_tags[0] ?? null;
                                    $projProto = $project->protocol_tags[0] ?? null;
                                    $rawImg = trim((string) ($project->thumbnail_url ?? $project->image_url ?? ''));
                                    if ($rawImg !== '' && !preg_match('/^https?:\/\//i', $rawImg)) {
                                        $projImage = asset(ltrim($rawImg, '/'));
                                    } else {
                                        $projImage = $rawImg;
                                    }
                                    $isReady = (bool) ($project->available_count > 0);
                                    $isSaved = in_array((string) $projId, $savedIds, true);

                                    $detailUrl = Route::has('projects.show')
                                        ? route('projects.show', $projSlug)
                                        : url('/projects/' . $projSlug);

                                    $borrowProjectUrl = route('borrow.create', $projId);
                                @endphp

                                <article class="project-item-card">
                                    <a href="{{ $detailUrl }}" class="project-card-media">
                                        <div class="project-card-badges">
                                            <span class="badge-proj-cat">{{ \Illuminate\Support\Str::limit($projCategory, 18) }}</span>
                                            @if($isReady)
                                                <span class="badge-proj-status ready">● Siap di Loker</span>
                                            @else
                                                <span class="badge-proj-status busy">Unit tidak tersedia</span>
                                            @endif
                                        </div>

                                        @if($projImage !== '')
                                            <img src="{{ $projImage }}"
                                                 alt="{{ $projTitle }}"
                                                 loading="lazy"
                                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        @endif
                                        <div class="project-placeholder-art" style="{{ $projImage !== '' ? 'display: none;' : 'display: flex;' }}">
                                            <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="#93c5fd" stroke-width="1.6">
                                                <rect x="4" y="4" width="16" height="16" rx="2"></rect>
                                                <rect x="9" y="9" width="6" height="6"></rect>
                                                <line x1="9" y1="1" x2="9" y2="4"></line>
                                                <line x1="15" y1="1" x2="15" y2="4"></line>
                                                <line x1="9" y1="20" x2="9" y2="23"></line>
                                                <line x1="15" y1="20" x2="15" y2="23"></line>
                                                <line x1="20" y1="9" x2="23" y2="9"></line>
                                                <line x1="20" y1="14" x2="23" y2="14"></line>
                                                <line x1="1" y1="9" x2="4" y2="9"></line>
                                                <line x1="1" y1="14" x2="4" y2="14"></line>
                                            </svg>
                                            <span>{{ $projCategory }}</span>
                                        </div>
                                    </a>

                                    <div class="project-card-body">
                                        <div class="project-author-line">
                                            <span class="author-dot">●</span>
                                            <span>{{ $projAuthor }}</span>
                                        </div>

                                        <h3 class="project-title">
                                            <a href="{{ $detailUrl }}">{{ $projTitle }}</a>
                                        </h3>

                                        <p class="project-desc">{{ \Illuminate\Support\Str::limit($projDesc, 105) }}</p>

                                        <div class="project-specs-chips">
                                            @if($projMcu)<span class="spec-chip mcu">{{ $projMcu }}</span>@endif
                                            @if($projProto)<span class="spec-chip">{{ $projProto }}</span>@endif
                                        </div>
                                    </div>

                                    <div class="project-card-footer">
                                        <div class="hs-stat-row">
                                            @include('partials.stat-chip', ['type' => 'save', 'value' => $projSaves, 'id' => $projId])
                                            @include('partials.stat-chip', ['type' => 'view', 'value' => $projViews])
                                        </div>

                                        <div class="project-actions-group">
                                            @auth
                                                <form action="{{ route('projects.like', $projId) }}"
                                                      method="POST"
                                                      class="inline-save-form"
                                                      data-save-form data-project-id="{{ $projId }}">
                                                    @csrf
                                                    <button type="submit"
                                                            data-save-btn aria-pressed="{{ $isSaved ? 'true' : 'false' }}"
                                                            class="btn-save-heart {{ $isSaved ? 'saved is-saved' : '' }}"
                                                            title="{{ $isSaved ? 'Hapus dari simpanan' : 'Simpan proyek' }}">
                                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="{{ $isSaved ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2">
                                                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                                        </svg>
                                                    </button>
                                                </form>

                                                <a href="{{ $borrowProjectUrl }}" class="btn-borrow-project">
                                                    Pinjam
                                                </a>
                                            @else
                                                <a href="{{ $loginUrl }}" class="btn-save-heart" title="Login untuk menyimpan">
                                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                                    </svg>
                                                </a>
                                                <a href="{{ $detailUrl }}" class="btn-borrow-project">
                                                    Pinjam
                                                </a>
                                            @endauth
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        {{-- 3. PAGINATION BAR --}}
                        @if($paginatedProjects->hasPages())
                            <nav class="projects-pagination-bar" role="navigation" aria-label="Pagination Navigation">
                                @if($paginatedProjects->onFirstPage())
                                    <span class="page-nav-btn disabled">Sebelumnya</span>
                                @else
                                    <a href="{{ $paginatedProjects->previousPageUrl() }}" class="page-nav-btn">Sebelumnya</a>
                                @endif

                                <div class="page-numbers-list">
                                    @for($page = 1; $page <= $paginatedProjects->lastPage(); $page++)
                                        <a href="{{ $paginatedProjects->url($page) }}"
                                           class="page-num-pill {{ $page === $paginatedProjects->currentPage() ? 'active' : '' }}">
                                            {{ $page }}
                                        </a>
                                    @endfor
                                </div>

                                @if($paginatedProjects->hasMorePages())
                                    <a href="{{ $paginatedProjects->nextPageUrl() }}" class="page-nav-btn">Selanjutnya</a>
                                @else
                                    <span class="page-nav-btn disabled">Selanjutnya</span>
                                @endif
                            </nav>
                        @endif
                    @else
                        <div class="empty-projects-state">
                            <div class="empty-icon">🔍</div>
                            <h3>Proyek IoT Tidak Ditemukan</h3>
                            <p>Coba ubah kata kunci pencarian atau reset filter untuk melihat seluruh proyek riset kampus.</p>
                            <a href="{{ url()->current() }}" class="btn-reset-empty">Tampilkan Semua Proyek</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
