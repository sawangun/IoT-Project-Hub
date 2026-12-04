@extends('layouts.app')

@section('title', 'Jelajahi Project - IoT Project Hub')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/guest.css') }}">
    <link rel="stylesheet" href="{{ asset('css/projects.css') }}">
@endpush

@section('content')
@php
    use Illuminate\Support\Facades\Route;

    // Normalisasi data dari Controller agar aman & sesuai database Supabase
    $rawProjects = $allDbProjects ?? $projects ?? collect();
    if ($rawProjects instanceof \Illuminate\Pagination\AbstractPaginator) {
        $projectsCollection = collect($rawProjects->items());
    } else {
        $projectsCollection = collect($rawProjects);
    }

    $lockersCollection = collect($lockers ?? []);
    $savedIds = collect($savedProjectIds ?? [])->map(function ($id) {
        return (string) $id;
    })->all();

    $activeCategory = request('category', '');
    $searchQuery = request('q', '');
    $activeLockerStatus = request('locker_status', '');
    $activeMcu = request('mcu', '');
    $activeProtocol = request('protocol', '');
    $activeDifficulty = request('difficulty', '');
    $activeLockerLocation = request('locker', '');
    $activeSort = request('sort', 'popular');

    // URL aman agar tidak terkena RouteNotFoundException
    $loginUrl = Route::has('login') ? route('login') : url('/login');
    $borrowBaseUrl = Route::has('borrow.index') ? route('borrow.index') : url('/peminjaman');
    $aiBaseUrl = Route::has('ai.index') ? route('ai.index') : url('/asisten-ai');

    // Ambil opsi filter unik dari isi database proyek
    $categoriesFromDb = $projectsCollection->pluck('category')->filter()->unique()->values();
    $mcusFromDb = $projectsCollection->pluck('microcontroller')->filter()->unique()->values();
    $protocolsFromDb = $projectsCollection->pluck('protocol')->filter()->unique()->values();
    $difficultiesFromDb = $projectsCollection->pluck('difficulty')->filter()->unique()->values();

    // Filter Data Proyek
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
        $mcu = (string) ($project->microcontroller ?? $project->board ?? '');
        $proto = (string) ($project->protocol ?? $project->network_protocol ?? '');
        $diff = (string) ($project->difficulty ?? $project->level ?? '');
        $lockerName = (string) ($project->locker_name ?? $project->location ?? 'Lab IoT Terpadu');
        $isReady = (bool) ($project->is_available ?? ($project->stock ?? 1) > 0);

        if ($activeCategory !== '' && strtolower($cat) !== strtolower($activeCategory)) {
            return false;
        }

        if ($searchQuery !== '') {
            $q = strtolower($searchQuery);
            if (
                strpos(strtolower($title), $q) === false &&
                strpos(strtolower($desc), $q) === false &&
                strpos(strtolower($cat), $q) === false &&
                strpos(strtolower($mcu), $q) === false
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

        if ($activeMcu !== '' && strpos(strtolower($mcu), strtolower($activeMcu)) === false) {
            return false;
        }

        if ($activeProtocol !== '' && strpos(strtolower($proto), strtolower($activeProtocol)) === false) {
            return false;
        }

        if ($activeDifficulty !== '' && strtolower($diff) !== strtolower($activeDifficulty)) {
            return false;
        }

        if ($activeLockerLocation !== '' && strpos(strtolower($lockerName), strtolower($activeLockerLocation)) === false) {
            return false;
        }

        return true;
    });

    // Terapkan Sorting
    switch ($activeSort) {
        case 'newest':
            $filteredProjects = $filteredProjects->sortByDesc('id')->values();
            break;
        case 'rating':
            $filteredProjects = $filteredProjects->sortByDesc(function ($p) {
                return (float) ($p->rating ?? 5.0);
            })->values();
            break;
        case 'title_asc':
            $filteredProjects = $filteredProjects->sortBy(function ($p) {
                return strtolower((string) ($p->title ?? $p->name ?? ''));
            })->values();
            break;
        default:
            $filteredProjects = $filteredProjects->values();
            break;
    }

    $totalProjectsCount = $projectsCollection->count();
    $filteredCount = $filteredProjects->count();

    // Paginasi 9 item per halaman (Grid 3x3)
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
    {{-- 1. HERO & FILTER HEADER --}}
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
                        Repositori Riset & Prototipe Mahasiswa
                    </span>
                    <span class="hero-pill-badge blue">
                        Hardware Siap Pinjam di Smart Locker
                    </span>
                </div>

                <h1 class="projects-hero-title">
                    Jelajahi <span class="text-gradient">Project IoT</span> Kampus
                </h1>
                <p class="projects-hero-subtitle">
                    Temukan referensi sistem Internet of Things lengkap dengan skema rangkaian, mikrokontroler,
                    protokol komunikasi, serta ketersediaan paket hardware yang bisa langsung kamu pinjam di loker lab.
                </p>
            </div>

            {{-- FORM PENCARIAN & FILTER --}}
            <form action="{{ url()->current() }}" method="GET" class="projects-filter-form" id="projectsFilterForm">
                <input type="hidden" name="category" value="{{ $activeCategory }}">

                {{-- SEARCH BAR --}}
                <div class="projects-search-box">
                    <svg class="search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input
                        type="text"
                        name="q"
                        value="{{ $searchQuery }}"
                        placeholder="Cari judul proyek, topik riset, mikrokontroler (misal: ESP32, Smart Farming, MQTT, Banjir)..."
                        class="projects-search-input"
                    >
                    @if($searchQuery !== '')
                        <a href="{{ url()->current() }}" class="search-clear-btn" title="Hapus pencarian">✕</a>
                    @endif
                    <button type="submit" class="projects-search-submit">Cari Project</button>
                </div>

                {{-- CATEGORY PILLS BAR --}}
                <div class="category-pills-wrapper">
                    <a href="{{ request()->fullUrlWithQuery(['category' => '', 'page' => 1]) }}"
                       class="cat-pill {{ $activeCategory === '' ? 'active' : '' }}">
                        Semua <span class="pill-count">{{ $totalProjectsCount }}</span>
                    </a>

                    @foreach($categoriesFromDb as $catName)
                        @php
                            $catCount = $projectsCollection->filter(function ($p) use ($catName) {
                                return strtolower((string) ($p->category ?? '')) === strtolower((string) $catName);
                            })->count();
                        @endphp
                        <a href="{{ request()->fullUrlWithQuery(['category' => $catName, 'page' => 1]) }}"
                           class="cat-pill {{ strtolower($activeCategory) === strtolower((string) $catName) ? 'active' : '' }}">
                            {{ $catName }} <span class="pill-count">{{ $catCount }}</span>
                        </a>
                    @endforeach
                </div>

                {{-- BARIS URUTKAN (KIRI) & MENAMPILKAN JUMLAH PROYEK (KANAN) --}}
                <div class="sort-and-summary-row">
                    <div class="sort-control-inline">
                        <label for="sortSelect">Urutkan:</label>
                        <select name="sort" id="sortSelect" class="sort-dropdown-inline" onchange="document.getElementById('projectsFilterForm').submit()">
                            <option value="popular" {{ $activeSort === 'popular' ? 'selected' : '' }}>Terpopuler & Sering Dipinjam</option>
                            <option value="newest" {{ $activeSort === 'newest' ? 'selected' : '' }}>Terbaru Ditambahkan</option>
                            <option value="rating" {{ $activeSort === 'rating' ? 'selected' : '' }}>Rating Tertinggi</option>
                            <option value="title_asc" {{ $activeSort === 'title_asc' ? 'selected' : '' }}>Nama Proyek (A–Z)</option>
                        </select>
                    </div>

                    <div class="results-counter-text">
                        Menampilkan <strong>{{ $paginatedProjects->count() }}</strong> dari <strong>{{ $filteredCount }}</strong> proyek IoT kampus
                    </div>
                </div>

                {{-- HORIZONTAL FILTER CARD --}}
                <div class="horizontal-filter-card">
                    <div class="filter-card-header">
                        <div class="filter-card-title">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#1d4ed8" stroke-width="2.2">
                                <line x1="4" y1="21" x2="4" y2="14"></line>
                                <line x1="4" y1="10" x2="4" y2="3"></line>
                                <line x1="12" y1="21" x2="12" y2="12"></line>
                                <line x1="12" y1="8" x2="12" y2="3"></line>
                                <line x1="20" y1="21" x2="20" y2="16"></line>
                                <line x1="20" y1="12" x2="20" y2="3"></line>
                                <line x1="1" y1="14" x2="7" y2="14"></line>
                                <line x1="9" y1="8" x2="15" y2="8"></line>
                                <line x1="17" y1="16" x2="23" y2="16"></line>
                            </svg>
                            <span>Filter Proyek</span>
                            <a href="{{ url()->current() }}" class="reset-filter-link">Reset Semua</a>
                        </div>

                        <button type="submit" class="btn-apply-filter-pill">
                            Terapkan Filter ({{ $filteredCount }} Proyek)
                        </button>
                    </div>

                    <div class="filter-dropdowns-grid">
                        {{-- 1. Status Loker Hardware --}}
                        <div class="filter-field-group">
                            <label for="filterLockerStatus">STATUS LOKER HARDWARE</label>
                            <select name="locker_status" id="filterLockerStatus" class="filter-select-box">
                                <option value="" {{ $activeLockerStatus === '' ? 'selected' : '' }}>Semua Status</option>
                                <option value="ready" {{ $activeLockerStatus === 'ready' ? 'selected' : '' }}>Siap di Smart Locker</option>
                                <option value="borrowed" {{ $activeLockerStatus === 'borrowed' ? 'selected' : '' }}>Sedang Dipinjam</option>
                            </select>
                        </div>

                        {{-- 2. Mikrokontroler & SBC --}}
                        <div class="filter-field-group">
                            <label for="filterMcu">MIKROKONTROLER & SBC</label>
                            <select name="mcu" id="filterMcu" class="filter-select-box">
                                <option value="">Semua Board</option>
                                @forelse($mcusFromDb as $mcuName)
                                    <option value="{{ $mcuName }}" {{ strtolower($activeMcu) === strtolower((string) $mcuName) ? 'selected' : '' }}>
                                        {{ $mcuName }}
                                    </option>
                                @empty
                                    <option value="ESP32" {{ $activeMcu === 'ESP32' ? 'selected' : '' }}>ESP32 DevKit / S3</option>
                                    <option value="Arduino" {{ $activeMcu === 'Arduino' ? 'selected' : '' }}>Arduino Uno / Nano</option>
                                    <option value="Wemos" {{ $activeMcu === 'Wemos' ? 'selected' : '' }}>Wemos D1 Mini</option>
                                @endforelse
                            </select>
                        </div>

                        {{-- 3. Protokol Jaringan --}}
                        <div class="filter-field-group">
                            <label for="filterProtocol">PROTOKOL JARINGAN</label>
                            <select name="protocol" id="filterProtocol" class="filter-select-box">
                                <option value="">Semua Protokol</option>
                                @forelse($protocolsFromDb as $protoName)
                                    <option value="{{ $protoName }}" {{ strtolower($activeProtocol) === strtolower((string) $protoName) ? 'selected' : '' }}>
                                        {{ $protoName }}
                                    </option>
                                @empty
                                    <option value="MQTT" {{ $activeProtocol === 'MQTT' ? 'selected' : '' }}>MQTT</option>
                                    <option value="HTTP" {{ $activeProtocol === 'HTTP' ? 'selected' : '' }}>HTTP / REST API</option>
                                    <option value="Blynk" {{ $activeProtocol === 'Blynk' ? 'selected' : '' }}>Blynk Cloud</option>
                                    <option value="LoRa" {{ $activeProtocol === 'LoRa' ? 'selected' : '' }}>LoRa</option>
                                @endforelse
                            </select>
                        </div>

                        {{-- 4. Tingkat Kerumitan --}}
                        <div class="filter-field-group">
                            <label for="filterDifficulty">TINGKAT KERUMITAN</label>
                            <select name="difficulty" id="filterDifficulty" class="filter-select-box">
                                <option value="">Semua Tingkat</option>
                                @forelse($difficultiesFromDb as $diffName)
                                    <option value="{{ $diffName }}" {{ strtolower($activeDifficulty) === strtolower((string) $diffName) ? 'selected' : '' }}>
                                        {{ $diffName }}
                                    </option>
                                @empty
                                    <option value="Pemula" {{ $activeDifficulty === 'Pemula' ? 'selected' : '' }}>Pemula</option>
                                    <option value="Menengah" {{ $activeDifficulty === 'Menengah' ? 'selected' : '' }}>Menengah</option>
                                    <option value="Lanjutan" {{ $activeDifficulty === 'Lanjutan' ? 'selected' : '' }}>Lanjutan</option>
                                @endforelse
                            </select>
                        </div>

                        {{-- 5. Lokasi Locker Lab --}}
                        <div class="filter-field-group">
                            <label for="filterLockerLocation">LOKASI LOCKER LAB</label>
                            <select name="locker" id="filterLockerLocation" class="filter-select-box">
                                <option value="">Semua Lokasi Loker</option>
                                @forelse($lockersCollection as $locker)
                                    @php $lName = $locker->name ?? $locker->location ?? 'Lab IoT Terpadu'; @endphp
                                    <option value="{{ $lName }}" {{ $activeLockerLocation === $lName ? 'selected' : '' }}>
                                        {{ $lName }}
                                    </option>
                                @empty
                                    <option value="Lab IoT Terpadu" {{ $activeLockerLocation === 'Lab IoT Terpadu' ? 'selected' : '' }}>
                                        Lab IoT Terpadu Lt. 2
                                    </option>
                                @endforelse
                            </select>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

    {{-- 2. GRID DAFTAR PROYEK --}}
    <section class="projects-main-content">
        <div class="container">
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
                            $projRating = number_format((float) ($project->rating ?? 5.0), 1);
                            $projReviews = (int) ($project->reviews_count ?? 0);
                            $rawImg = trim((string) ($project->thumbnail_url ?? $project->image_url ?? ''));
                            if ($rawImg !== '' && !preg_match('/^https?:\/\//i', $rawImg)) {
                                $projImage = asset(ltrim($rawImg, '/'));
                            } else {
                                $projImage = $rawImg;
                            }
                            $isReady = (bool) ($project->is_available ?? ($project->stock ?? 1) > 0);
                            $isSaved = in_array((string) $projId, $savedIds, true);

                            $detailUrl = Route::has('projects.show')
                                ? route('projects.show', $projSlug)
                                : url('/projects/' . $projSlug);

                            $borrowProjectUrl = Route::has('borrow.application')
                                ? route('borrow.application', ['project_id' => $projId])
                                : ($borrowBaseUrl . '?project_id=' . $projId);
                        @endphp

                        <article class="project-item-card">
                            <a href="{{ $detailUrl }}" class="project-card-media">
                                <div class="project-card-badges">
                                    <span class="badge-proj-cat">{{ \Illuminate\Support\Str::limit($projCategory, 18) }}</span>
                                    @if($isReady)
                                        <span class="badge-proj-status ready">• Siap di Loker</span>
                                    @else
                                        <span class="badge-proj-status busy">• Dipinjam</span>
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
                                    <span class="author-dot">•</span>
                                    <span>{{ $projAuthor }}</span>
                                </div>

                                <h3 class="project-title">
                                    <a href="{{ $detailUrl }}">{{ $projTitle }}</a>
                                </h3>

                                <p class="project-desc">{{ \Illuminate\Support\Str::limit($projDesc, 105) }}</p>
                            </div>

                            <div class="project-card-footer">
                                <div class="project-rating-box">
                                    <span class="star-icon">★</span>
                                    <strong>{{ $projRating }}</strong>
                                    <span class="rating-count">({{ $projReviews }})</span>
                                </div>

                                <div class="project-actions-group">
                                    @auth
                                        <form action="{{ Route::has('projects.toggle-save') ? route('projects.toggle-save', $projId) : url('/projects/' . $projId . '/save') }}"
                                              method="POST"
                                              class="inline-save-form">
                                            @csrf
                                            <button type="submit"
                                                    class="btn-save-heart {{ $isSaved ? 'saved' : '' }}"
                                                    title="{{ $isSaved ? 'Hapus dari Proyek Disukai' : 'Simpan Proyek' }}">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="{{ $isSaved ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2">
                                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                                </svg>
                                            </button>
                                        </form>

                                        <a href="{{ $borrowProjectUrl }}" class="btn-borrow-project">
                                            Pinjam ↗
                                        </a>
                                    @else
                                        <a href="{{ $loginUrl }}" class="btn-save-heart" title="Login untuk menyimpan">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                            </svg>
                                        </a>
                                        <a href="{{ $detailUrl }}" class="btn-borrow-project">
                                            Pinjam ↗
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
                            <span class="page-nav-btn disabled">← Sebelumnya</span>
                        @else
                            <a href="{{ $paginatedProjects->previousPageUrl() }}" class="page-nav-btn">← Sebelumnya</a>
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
                            <a href="{{ $paginatedProjects->nextPageUrl() }}" class="page-nav-btn">Selanjutnya →</a>
                        @else
                            <span class="page-nav-btn disabled">Selanjutnya →</span>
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
    </section>
</div>
@endsection