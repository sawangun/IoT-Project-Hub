@extends('layouts.app')

@section('title', 'Kit & Komponen - IoT Project Hub')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/guest.css') }}">
    <link rel="stylesheet" href="{{ asset('css/catalog.css') }}">
@endpush

@section('content')
@php
    use Illuminate\Support\Facades\Route;

    $kitsCollection = collect($kits ?? []);
    $componentsCollection = collect($components ?? []);
    $lockersCollection = collect($lockers ?? []);

    $activeTab = request('type', 'all');
    $activeCategory = request('category', '');
    $searchQuery = request('q', '');
    $activeLocker = request('locker', '');
    $activeStock = request('stock', '');
    $activePriceRange = request('price_range', '');
    $activeSort = request('sort', 'popular');

    // URL aman agar tidak error RouteNotFoundException
    $lockersUrl = Route::has('lockers.index') ? route('lockers.index') : url('/lockers');
    $checkoutBaseUrl = Route::has('user.checkout') ? route('user.checkout') : url('/checkout');
    $aiBaseUrl = Route::has('ai.index') ? route('ai.index') : url('/asisten-ai');
    $borrowUrl = Route::has('borrow.index') ? route('borrow.index') : url('/peminjaman');
    $loginUrl = Route::has('login') ? route('login') : url('/login');

    // Ambil kategori unik dari database
    $categoriesFromDb = $componentsCollection
        ->pluck('category')
        ->merge($kitsCollection->pluck('category'))
        ->filter()
        ->unique()
        ->values();

    // Gabungkan data Kits & Components dari database
    $allItems = collect();
    foreach ($kitsCollection as $k) {
        $rawKImg = trim((string) ($k->image_url ?? $k->thumbnail_url ?? ''));
        $resolvedKImg = ($rawKImg !== '' && !preg_match('/^https?:\/\//i', $rawKImg))
            ? asset(ltrim($rawKImg, '/'))
            : $rawKImg;

        $allItems->push((object)[
            'id' => $k->id ?? null,
            'item_type' => 'kit',
            'name' => $k->name ?? 'Bundle Kit IoT',
            'sku' => $k->code ?? ('KIT-' . str_pad($k->id ?? 1, 3, '0', STR_PAD_LEFT)),
            'category' => $k->category ?? 'Bundle Kit Project',
            'description' => $k->description ?? 'Paket komponen IoT siap rakit lengkap untuk prototipe dan tugas akhir mahasiswa.',
            'price' => (float) ($k->price ?? $k->price_daily ?? 0),
            'stock' => (int) ($k->stock ?? $k->available_stock ?? 0),
            'rating' => $k->rating ?? '4.9',
            'reviews_count' => $k->reviews_count ?? 18,
            'image_url' => $resolvedKImg,
            'locker_name' => $k->locker_name ?? ($lockersCollection->first()->name ?? 'Smart Locker Lab IoT'),
        ]);
    }

    foreach ($componentsCollection as $c) {
        $rawCImg = trim((string) ($c->image_url ?? $c->thumbnail_url ?? ''));
        $resolvedCImg = ($rawCImg !== '' && !preg_match('/^https?:\/\//i', $rawCImg))
            ? asset(ltrim($rawCImg, '/'))
            : $rawCImg;

        $allItems->push((object)[
            'id' => $c->id ?? null,
            'item_type' => 'component',
            'name' => $c->name ?? 'Komponen IoT',
            'sku' => $c->sku ?? ('CMP-' . str_pad($c->id ?? 1, 3, '0', STR_PAD_LEFT)),
            'category' => $c->category ?? 'Sensor & Modul',
            'description' => $c->description ?? 'Modul komponen elektronik teruji untuk integrasi mikrokontroler IoT.',
            'price' => (float) ($c->price ?? 0),
            'stock' => (int) ($c->stock ?? 0),
            'rating' => $c->rating ?? '4.8',
            'reviews_count' => $c->reviews_count ?? 24,
            'image_url' => $resolvedCImg,
            'locker_name' => $c->locker_name ?? ($lockersCollection->first()->name ?? 'Smart Locker Lab IoT'),
        ]);
    }

    $featuredKit = $allItems->firstWhere('item_type', 'kit');

    // Filter Data
    $filteredItems = $allItems->filter(function ($item) use ($activeTab, $activeCategory, $searchQuery, $activeLocker, $activeStock, $activePriceRange) {
        if ($activeTab === 'kit' && $item->item_type !== 'kit') return false;
        if ($activeTab === 'component' && $item->item_type !== 'component') return false;
        if ($activeCategory !== '' && strtolower($item->category) !== strtolower($activeCategory)) return false;

        if ($searchQuery !== '') {
            $q = strtolower($searchQuery);
            if (
                strpos(strtolower($item->name), $q) === false &&
                strpos(strtolower($item->sku), $q) === false &&
                strpos(strtolower($item->description), $q) === false &&
                strpos(strtolower($item->category), $q) === false
            ) {
                return false;
            }
        }

        if ($activeLocker !== '' && strpos(strtolower($item->locker_name), strtolower($activeLocker)) === false) {
            return false;
        }

        if ($activeStock === 'ready' && $item->stock <= 0) return false;
        if ($activeStock === 'low' && ($item->stock <= 0 || $item->stock > 5)) return false;

        if ($activePriceRange === 'under_50k' && $item->price >= 50000) return false;
        if ($activePriceRange === '50k_150k' && ($item->price < 50000 || $item->price > 150000)) return false;
        if ($activePriceRange === 'above_150k' && $item->price <= 150000) return false;

        return true;
    });

    // Terapkan Sorting
    switch ($activeSort) {
        case 'price_asc':
            $filteredItems = $filteredItems->sortBy('price')->values();
            break;
        case 'price_desc':
            $filteredItems = $filteredItems->sortByDesc('price')->values();
            break;
        case 'stock_desc':
            $filteredItems = $filteredItems->sortByDesc('stock')->values();
            break;
        case 'newest':
            $filteredItems = $filteredItems->sortByDesc('id')->values();
            break;
        default:
            $filteredItems = $filteredItems->values();
            break;
    }

    $totalCatalogCount = $allItems->count();
    $filteredCount = $filteredItems->count();

    // Paginasi manual 9 item per halaman (grid 3x3)
    $perPage = 9;
    $currentPage = max(1, (int) request('page', 1));
    $paginatedItems = new \Illuminate\Pagination\LengthAwarePaginator(
        $filteredItems->forPage($currentPage, $perPage)->values(),
        $filteredCount,
        $perPage,
        $currentPage,
        ['path' => request()->url(), 'query' => request()->query()]
    );
@endphp

<div class="catalog-page-wrapper">
    {{-- 1. HERO HEADER SECTION --}}
    <section class="catalog-hero">
        <div class="container">
            <nav class="catalog-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ url('/') }}">Beranda</a>
                <span>/</span>
                <span class="current">Kit & Komponen</span>
            </nav>

            <div class="catalog-hero-grid">
                <div class="catalog-hero-left">
                    <div class="catalog-badges-row">
                        <span class="hero-pill-badge">
                            <span class="dot-green"></span>
                            Tersedia di Smart Locker Lab
                        </span>
                        <span class="hero-pill-badge blue">
                            Ambil Langsung di Kampus (QR Code)
                        </span>
                    </div>

                    <h1 class="catalog-hero-title">
                        Katalog Kit & Komponen <span class="text-gradient">IoT</span> Mahasiswa
                    </h1>
                    <p class="catalog-hero-subtitle">
                        Dapatkan modul mikrokontroler, sensor presisi, aktuator, hingga paket kit proyek siap rakit.
                        Semua komponen teruji lab dan dapat langsung diambil di loker pintar kampus atau dipesan untuk risetmu.
                    </p>
                </div>

                <div class="catalog-hero-right">
                    <div class="locker-status-card">
                        <div class="locker-status-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="3" width="18" height="18" rx="3"></rect>
                                <path d="M9 3v18M15 9h.01M15 15h.01"></path>
                            </svg>
                        </div>
                        <div class="locker-status-info">
                            <span class="status-label">Status Loker Kampus</span>
                            <strong>{{ $lockersCollection->count() > 0 ? $lockersCollection->count() . ' Unit Smart Locker Aktif' : 'Lab IoT Terpadu Aktif' }}</strong>
                        </div>
                        <a href="{{ $lockersUrl }}" class="btn-status-action">
                            Cek Loker →
                        </a>
                    </div>
                </div>
            </div>

            {{-- FORM PENCARIAN & FILTER --}}
            <form action="{{ url()->current() }}" method="GET" class="catalog-search-form" id="catalogFilterForm">
                <input type="hidden" name="type" value="{{ $activeTab }}">
                <input type="hidden" name="category" value="{{ $activeCategory }}">

                {{-- SEARCH BAR BESAR --}}
                <div class="catalog-search-box">
                    <svg class="search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input
                        type="text"
                        name="q"
                        value="{{ $searchQuery }}"
                        placeholder="Cari nama komponen, SKU, atau modul (misal: ESP32-S3, DHT22, Relay, Kit Smart Home)..."
                        class="catalog-search-input"
                    >
                    @if($searchQuery !== '')
                        <a href="{{ url()->current() }}" class="search-clear-btn" title="Hapus pencarian">✕</a>
                    @endif
                    <button type="submit" class="catalog-search-submit">Cari Katalog</button>
                </div>

                {{-- CATEGORY PILLS TEPAT DI BAWAH SEARCH BAR --}}
                <div class="category-pills-wrapper">
                    <a href="{{ request()->fullUrlWithQuery(['category' => '', 'type' => 'all', 'page' => 1]) }}"
                       class="cat-pill {{ ($activeCategory === '' && $activeTab === 'all') ? 'active' : '' }}">
                        Semua <span class="pill-count">{{ $totalCatalogCount }}</span>
                    </a>

                    <a href="{{ request()->fullUrlWithQuery(['type' => 'kit', 'category' => '', 'page' => 1]) }}"
                       class="cat-pill {{ ($activeTab === 'kit' && $activeCategory === '') ? 'active' : '' }}">
                        Bundle Kit Proyek <span class="pill-count">{{ $kitsCollection->count() }}</span>
                    </a>

                    <a href="{{ request()->fullUrlWithQuery(['type' => 'component', 'category' => '', 'page' => 1]) }}"
                       class="cat-pill {{ ($activeTab === 'component' && $activeCategory === '') ? 'active' : '' }}">
                        Komponen Satuan <span class="pill-count">{{ $componentsCollection->count() }}</span>
                    </a>

                    @foreach($categoriesFromDb as $catName)
                        @php
                            $catCount = $allItems->filter(function ($i) use ($catName) {
                                return strtolower($i->category) === strtolower($catName);
                            })->count();
                        @endphp
                        <a href="{{ request()->fullUrlWithQuery(['category' => $catName, 'type' => 'all', 'page' => 1]) }}"
                           class="cat-pill {{ strtolower($activeCategory) === strtolower($catName) ? 'active' : '' }}">
                            {{ $catName }} <span class="pill-count">{{ $catCount }}</span>
                        </a>
                    @endforeach
                </div>

                {{-- 4 KARTU KEUNGGULAN (TRUST BADGES) --}}
                <div class="catalog-features-grid">
                    <div class="feature-mini-card">
                        <div class="feature-mini-icon blue">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                <polyline points="22 4 12 14.01 9 11.01"></polyline>
                            </svg>
                        </div>
                        <div>
                            <h4>Kompatibilitas Teruji</h4>
                            <p>Semua sensor & board telah diuji pada proyek IoT mahasiswa.</p>
                        </div>
                    </div>

                    <div class="feature-mini-card">
                        <div class="feature-mini-icon indigo">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="3" width="7" height="7"></rect>
                                <rect x="14" y="3" width="7" height="7"></rect>
                                <rect x="14" y="14" width="7" height="7"></rect>
                                <rect x="3" y="14" width="7" height="7"></rect>
                            </svg>
                        </div>
                        <div>
                            <h4>Ambil Kilat Smart Locker</h4>
                            <p>Scan tiket QR di loker lab dan ambil komponen tanpa antre.</p>
                        </div>
                    </div>

                    <div class="feature-mini-card">
                        <div class="feature-mini-icon emerald">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="12" y1="1" x2="12" y2="23"></line>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                            </svg>
                        </div>
                        <div>
                            <h4>Harga Spesial Mahasiswa</h4>
                            <p>Tarif terjangkau untuk praktikum, PKM, dan tugas akhir.</p>
                        </div>
                    </div>

                    <div class="feature-mini-card">
                        <div class="feature-mini-icon amber">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                <line x1="16" y1="17" x2="8" y2="17"></line>
                            </svg>
                        </div>
                        <div>
                            <h4>Datasheet & Pinout Jelas</h4>
                            <p>Dilengkapi spesifikasi pin dan panduan koneksi tiap modul.</p>
                        </div>
                    </div>
                </div>

                {{-- 2. HORIZONTAL FILTER SECTION --}}
                <div class="explore-style-filter-section">
                    <div class="sort-and-summary-row">
                        <div class="sort-control-inline">
                            <label for="sortSelect">Urutkan:</label>
                            <select name="sort" id="sortSelect" class="sort-dropdown-inline" onchange="document.getElementById('catalogFilterForm').submit()">
                                <option value="popular" {{ $activeSort === 'popular' ? 'selected' : '' }}>Terpopuler & Sering Dipakai</option>
                                <option value="newest" {{ $activeSort === 'newest' ? 'selected' : '' }}>Terbaru Ditambahkan</option>
                                <option value="price_asc" {{ $activeSort === 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                                <option value="price_desc" {{ $activeSort === 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                                <option value="stock_desc" {{ $activeSort === 'stock_desc' ? 'selected' : '' }}>Stok Terbanyak</option>
                            </select>
                        </div>

                        <div class="results-counter-text">
                            Menampilkan <strong>{{ $paginatedItems->count() }}</strong> dari <strong>{{ $filteredCount }}</strong> kit & komponen IoT
                        </div>
                    </div>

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
                                <span>Filter Kit & Komponen</span>
                                <a href="{{ url()->current() }}" class="reset-filter-link">Reset Semua</a>
                            </div>

                            <button type="submit" class="btn-apply-filter-pill">
                                Terapkan Filter ({{ $filteredCount }} Item)
                            </button>
                        </div>

                        <div class="filter-dropdowns-grid">
                            <div class="filter-field-group">
                                <label for="filterType">JENIS KATALOG</label>
                                <select name="type" id="filterType" class="filter-select-box">
                                    <option value="all" {{ $activeTab === 'all' ? 'selected' : '' }}>Semua Kit & Komponen</option>
                                    <option value="kit" {{ $activeTab === 'kit' ? 'selected' : '' }}>Bundle Kit Proyek</option>
                                    <option value="component" {{ $activeTab === 'component' ? 'selected' : '' }}>Komponen Elektronik Satuan</option>
                                </select>
                            </div>

                            <div class="filter-field-group">
                                <label for="filterCategory">KATEGORI HARDWARE</label>
                                <select name="category" id="filterCategory" class="filter-select-box">
                                    <option value="">Semua Kategori</option>
                                    @foreach($categoriesFromDb as $catName)
                                        <option value="{{ $catName }}" {{ strtolower($activeCategory) === strtolower($catName) ? 'selected' : '' }}>
                                            {{ $catName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="filter-field-group">
                                <label for="filterStock">STATUS KETERSEDIAAN</label>
                                <select name="stock" id="filterStock" class="filter-select-box">
                                    <option value="" {{ $activeStock === '' ? 'selected' : '' }}>Semua Status Stok</option>
                                    <option value="ready" {{ $activeStock === 'ready' ? 'selected' : '' }}>Tersedia di Loker (Ready)</option>
                                    <option value="low" {{ $activeStock === 'low' ? 'selected' : '' }}>Stok Terbatas (≤ 5 Unit)</option>
                                </select>
                            </div>

                            <div class="filter-field-group">
                                <label for="filterPrice">RENTANG HARGA (RP)</label>
                                <select name="price_range" id="filterPrice" class="filter-select-box">
                                    <option value="" {{ $activePriceRange === '' ? 'selected' : '' }}>Semua Rentang Harga</option>
                                    <option value="under_50k" {{ $activePriceRange === 'under_50k' ? 'selected' : '' }}>Di bawah Rp 50.000</option>
                                    <option value="50k_150k" {{ $activePriceRange === '50k_150k' ? 'selected' : '' }}>Rp 50.000 – Rp 150.000</option>
                                    <option value="above_150k" {{ $activePriceRange === 'above_150k' ? 'selected' : '' }}>Di atas Rp 150.000</option>
                                </select>
                            </div>

                            <div class="filter-field-group">
                                <label for="filterLocker">LOKASI LOCKER LAB</label>
                                <select name="locker" id="filterLocker" class="filter-select-box">
                                    <option value="">Semua Lokasi Loker</option>
                                    @forelse($lockersCollection as $locker)
                                        @php $lName = $locker->name ?? $locker->location ?? 'Smart Locker Lab'; @endphp
                                        <option value="{{ $lName }}" {{ $activeLocker === $lName ? 'selected' : '' }}>
                                            {{ $lName }}
                                        </option>
                                    @empty
                                        <option value="Lab IoT Terpadu" {{ $activeLocker === 'Lab IoT Terpadu' ? 'selected' : '' }}>
                                            Lab IoT Terpadu (Loker Utama)
                                        </option>
                                    @endforelse
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

    {{-- 3. FEATURED BUNDLE KIT BANNER + GRID KATALOG --}}
    <section class="catalog-main-content">
        <div class="container">
            @if($featuredKit && $activeTab !== 'component' && $searchQuery === '' && $activeCategory === '' && $currentPage === 1)
                <div class="featured-kit-banner">
                    <div class="featured-kit-left">
                        <div class="featured-kit-tags">
                            <span class="tag-highlight">PAKET HEMAT MAHASISWA</span>
                            <span class="tag-code">{{ $featuredKit->sku }}</span>
                        </div>
                        <h2>{{ $featuredKit->name }}</h2>
                        <p>{{ \Illuminate\Support\Str::limit($featuredKit->description, 165) }}</p>
                        <div class="featured-kit-meta">
                            <span>📦 Stok tersedia: <strong>{{ $featuredKit->stock }} paket</strong></span>
                            <span>•</span>
                            <span>📍 {{ $featuredKit->locker_name }}</span>
                        </div>
                    </div>

                    <div class="featured-kit-right">
                        <div class="featured-price-box">
                            <span class="price-caption">Harga Paket</span>
                            <div class="price-value">Rp {{ number_format($featuredKit->price, 0, ',', '.') }}</div>
                        </div>
                        <div class="featured-kit-actions">
                            @auth
                                <a href="{{ $checkoutBaseUrl . '?kit_id=' . $featuredKit->id }}" class="btn-banner-primary">
                                    Beli Paket Lengkap
                                </a>
                            @else
                                <a href="{{ $loginUrl }}" class="btn-banner-primary">
                                    Beli Paket Lengkap
                                </a>
                            @endauth
                            <a href="{{ url('/projects') }}" class="btn-banner-secondary">
                                Lihat Proyek Terkait
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            {{-- GRID KARTU KIT & KOMPONEN --}}
            @if($paginatedItems->count() > 0)
                <div class="catalog-cards-grid">
                    @foreach($paginatedItems as $item)
                        @php
                            $itemQueryParam = ($item->item_type === 'kit' ? 'kit_id=' : 'component_id=') . $item->id;
                            $itemCheckoutUrl = $checkoutBaseUrl . '?' . $itemQueryParam;
                            $itemAiUrl = $aiBaseUrl . '?prompt=' . urlencode('Jelaskan cara pakai dan pinout untuk ' . $item->name);
                        @endphp
                        <article class="catalog-item-card">
                            <div class="item-card-media">
                                <div class="item-card-badges">
                                    @if($item->stock > 0)
                                        <span class="badge-stock ready">Tersedia</span>
                                    @else
                                        <span class="badge-stock empty">Habis</span>
                                    @endif

                                    <span class="badge-category-pill">
                                        {{ \Illuminate\Support\Str::limit($item->category, 18) }}
                                    </span>
                                </div>

                                @if($item->image_url !== '')
                                    <img src="{{ $item->image_url }}"
                                         alt="{{ $item->name }}"
                                         loading="lazy"
                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                @endif
                                <div class="item-placeholder-art" style="{{ $item->image_url !== '' ? 'display: none;' : 'display: flex;' }}">
                                    <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.5">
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
                                    <span>{{ $item->sku }}</span>
                                </div>
                            </div>

                            <div class="item-card-body">
                                <div class="item-meta-top">
                                    <span class="item-sku">{{ $item->sku }}</span>
                                    <span class="item-locker-tag">{{ \Illuminate\Support\Str::limit($item->locker_name, 22) }}</span>
                                </div>

                                <h3 class="item-title" title="{{ $item->name }}">{{ $item->name }}</h3>
                                <p class="item-desc">{{ \Illuminate\Support\Str::limit($item->description, 90) }}</p>

                                {{-- Baris Rating & Stok --}}
                                <div class="item-rating-stock-row">
                                    <span class="item-rating">
                                        <span class="star-icon">★</span> {{ $item->rating }}
                                        <span class="review-count">({{ $item->reviews_count }} ulasan)</span>
                                    </span>
                                    <span class="item-stock-dot">
                                        • Stok: <strong>{{ $item->stock }} {{ $item->item_type === 'kit' ? 'paket' : 'unit' }}</strong>
                                    </span>
                                </div>
                            </div>

                            <div class="item-card-footer">
                                {{-- Kotak Harga Abu-abu Muda di dalam Kartu --}}
                                <div class="item-price-box-grey">
                                    <span class="price-lbl">Harga Mahasiswa</span>
                                    <span class="price-amt">
                                        @if($item->price > 0)
                                            Rp {{ number_format($item->price, 0, ',', '.') }}
                                        @else
                                            Pinjam Lab
                                        @endif
                                    </span>
                                </div>

                                {{-- Tombol Utama + Ikon Keranjang --}}
                                <div class="item-action-row">
                                    @auth
                                        @if($item->stock > 0)
                                            <a href="{{ $itemCheckoutUrl }}" class="btn-item-buy">
                                                + Beli / Ambil Sekarang
                                            </a>
                                            <a href="{{ $itemAiUrl }}"
                                               class="btn-item-cart-icon"
                                               title="Tanya Asisten AI tentang komponen ini">
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <circle cx="9" cy="21" r="1"></circle>
                                                    <circle cx="20" cy="21" r="1"></circle>
                                                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                                </svg>
                                            </a>
                                        @else
                                            <button type="button" class="btn-item-disabled" disabled>Stok Habis</button>
                                        @endif
                                    @else
                                        <a href="{{ $loginUrl }}" class="btn-item-buy">
                                            + Beli / Ambil Sekarang
                                        </a>
                                        <a href="{{ $loginUrl }}" class="btn-item-cart-icon" title="Masuk untuk checkout">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <circle cx="9" cy="21" r="1"></circle>
                                                <circle cx="20" cy="21" r="1"></circle>
                                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                                            </svg>
                                        </a>
                                    @endauth
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- PAGINASI DI BAWAH GRID --}}
                @if($paginatedItems->hasPages())
                    <div class="catalog-pagination-bar">
                        @if($paginatedItems->onFirstPage())
                            <span class="page-nav-btn disabled">← Sebelumnya</span>
                        @else
                            <a href="{{ $paginatedItems->previousPageUrl() }}" class="page-nav-btn">← Sebelumnya</a>
                        @endif

                        <div class="page-numbers-list">
                            @for($page = 1; $page <= $paginatedItems->lastPage(); $page++)
                                <a href="{{ $paginatedItems->url($page) }}"
                                   class="page-num-pill {{ $page === $paginatedItems->currentPage() ? 'active' : '' }}">
                                    {{ $page }}
                                </a>
                            @endfor
                        </div>

                        @if($paginatedItems->hasMorePages())
                            <a href="{{ $paginatedItems->nextPageUrl() }}" class="page-nav-btn">Selanjutnya →</a>
                        @else
                            <span class="page-nav-btn disabled">Selanjutnya →</span>
                        @endif
                    </div>
                @endif
            @else
                <div class="empty-catalog-state">
                    <div class="empty-icon">🔍</div>
                    <h3>Kit atau Komponen Tidak Ditemukan</h3>
                    <p>Coba ubah kata kunci pencarian atau reset filter untuk melihat seluruh katalog di database.</p>
                    <a href="{{ url()->current() }}" class="btn-reset-empty">Tampilkan Semua Katalog</a>
                </div>
            @endif
        </div>
    </section>

    {{-- 4. CARA AMBIL KOMPONEN DI SMART LOCKER LAB --}}
    <section class="locker-steps-section">
        <div class="container">
            <div class="section-center-header">
                <span class="section-eyebrow">ALUR PENGAMBILAN MANDIRI</span>
                <h2>Cara Ambil Komponen di Smart Locker Lab</h2>
                <p>Tidak perlu menunggu jam operasional lab selesai. Ambil komponen kapan saja dalam hitungan menit.</p>
            </div>

            <div class="steps-three-grid">
                <div class="step-guide-card">
                    <div class="step-num">01</div>
                    <h3>1. Pilih & Bayar via QRIS Kampus</h3>
                    <p>Pilih komponen atau bundle kit yang dibutuhkan dari katalog, lalu selesaikan pengajuan pinjam atau pembayaran QRIS.</p>
                    <span class="step-foot-note">✓ Terintegrasi akun mahasiswa</span>
                </div>

                <div class="step-guide-card">
                    <div class="step-num">02</div>
                    <h3>2. Terima Token Kode & Nomor Loker</h3>
                    <p>Sistem otomatis menghasilkan Tiket QR dan nomor kompartemen Smart Locker tempat komponenmu tersimpan.</p>
                    <span class="step-foot-note">✓ Tiket tersimpan di Riwayat User</span>
                </div>

                <div class="step-guide-card">
                    <div class="step-num">03</div>
                    <h3>3. Scan di Scanner Smart Locker Lab</h3>
                    <p>Kunjungi lemari Smart Locker Lab IoT, arahkan tiket QR ke pemindai atau masukkan PIN untuk membuka pintu loker.</p>
                    <span class="step-foot-note">✓ Pintu loker terbuka otomatis</span>
                </div>
            </div>

            {{-- CTA BANNER BAWAH --}}
            <div class="request-component-banner">
                <div class="req-banner-text">
                    <span class="req-eyebrow">LAYANAN PENGADAAN LAB IOT</span>
                    <h3>Butuh Komponen Spesifik yang Belum Ada di Katalog?</h3>
                    <p>Konsultasikan kebutuhan sensor atau modul proyek tugas akhirmu dengan Asisten AI atau ajukan pengadaan ke admin lab.</p>
                </div>
                <div class="req-banner-actions">
                    @auth
                        <a href="{{ $aiBaseUrl . '?prompt=' . urlencode('Rekomendasikan komponen IoT untuk proyek saya') }}" class="btn-req-primary">
                            + Ajukan Request Komponen
                        </a>
                        <a href="{{ $borrowUrl }}" class="btn-req-secondary">
                            Tanya Asisten Lab
                        </a>
                    @else
                        <a href="{{ $loginUrl }}" class="btn-req-primary">
                            + Ajukan Request Komponen
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>
</div>
@endsection