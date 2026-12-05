<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ auth()->check() ? 'Dashboard' : 'Beranda' }} — IoT Project Hub</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/guest.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body>

{{-- NAVBAR SERAGAM --}}
@include('partials.navbar')

<main>
    {{-- HERO SECTION --}}
    <section class="gh-hero">
        <div class="gh-container gh-hero-grid">
            <div class="gh-hero-left">
                <div class="gh-pill-badge">
                    <span class="gh-dot-pulse"></span>
                    EKOSISTEM IOT KAMPUS TERPADU • SMART LOCKER 24/7
                </div>

                <h1>Eksplorasi Proyek IoT, Pinjam Hardware Mandiri & Bangun Portofolio Riset Kampus</h1>

                <p class="gh-hero-desc">
                    Akses ribuan modul mikrokontroler, sensor terkalibrasi, dan repository skematik open-hardware. Buka kabinet loker otomatis menggunakan QR Code tanpa antrean birokrasi manual.
                </p>

                <div class="gh-hero-cta">
                    <a href="{{ Route::has('projects.index') ? route('projects.index') : url('/projects') }}" class="gh-btn-primary gh-btn-lg">
                        Mulai Eksplorasi Proyek
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
                    <a href="#cara-kerja" class="gh-btn-outline gh-btn-lg">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/><polygon points="10 8 16 12 10 16 10 8"/>
                        </svg>
                        Lihat Cara Kerja Smart Locker
                    </a>
                </div>

                @php
                    $statProjects = $stats['projects'] ?? (\Illuminate\Support\Facades\Schema::hasTable('projects') ? \Illuminate\Support\Facades\DB::table('projects')->where('status', 'published')->count() : 0);
                    $statKits = $stats['components'] ?? (\Illuminate\Support\Facades\Schema::hasTable('kits') ? \Illuminate\Support\Facades\DB::table('kits')->count() : 0);
                    $statUsers = $stats['borrowings'] ?? (\Illuminate\Support\Facades\Schema::hasTable('users') ? \Illuminate\Support\Facades\DB::table('users')->count() : 0);
                @endphp

                <div class="gh-hero-stats">
                    <div class="gh-stat-item">
                        <strong>{{ $statProjects }}</strong>
                        <span>Lab & Proyek Teruji</span>
                    </div>
                    <div class="gh-stat-item">
                        <strong>{{ $statKits }} Kit</strong>
                        <span>Loker Pintar Aktif</span>
                    </div>
                    <div class="gh-stat-item">
                        <strong>{{ $statUsers }}</strong>
                        <span>Mahasiswa Periset</span>
                    </div>
                    <div class="gh-stat-item">
                        <strong>24/7</strong>
                        <span>Akses Otomatis</span>
                    </div>
                </div>
            </div>

            <div class="gh-hero-right">
                <div class="gh-hero-card">
                    <div class="gh-hero-card-top">
                        <span class="gh-live-tag">● LIVE • LOKER RAK #A4</span>
                        <div class="gh-qr-badge">
                            <span class="gh-qr-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2563EB" stroke-width="2">
                                    <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                                    <rect x="3" y="14" width="7" height="7"/><path d="M14 14h3v3h-3zM18 18h3v3h-3zM14 20h2"/>
                                </svg>
                            </span>
                            <div>
                                <strong>Dynamic QR Pass</strong>
                                <small>Akses Tanpa Kunci Fisik</small>
                            </div>
                        </div>
                    </div>

                    <div class="gh-locker-showcase">
                        <img src="{{ asset('screenshots/01-landing-hero.png') }}" alt="Smart Locker IoT Project Hub" onerror="this.style.display='none'">
                        <div class="gh-locker-overlay-text">
                            <small>SISTEM KONTROL AKSES KABINET</small>
                            <span>ESP32-S3 + Solenoid Lock + Loadcell</span>
                        </div>
                    </div>

                    <div class="gh-loadcell-badge">
                        <span class="gh-lc-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2563EB" stroke-width="2">
                                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                            </svg>
                        </span>
                        <div>
                            <strong>Loadcell Sensor</strong>
                            <small>Terdeteksi: ESP32, 3x Sensor</small>
                            <span class="gh-lc-ok">✓ Auto-Verified</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- MENGAPA MEMILIH IOT PROJECT HUB --}}
    <section class="gh-section">
        <div class="gh-container">
            <div class="gh-section-head center">
                <span class="gh-eyebrow">EKOSISTEM LAB MODERN & OTOMATIS</span>
                <h2>Mengapa Memilih IoT Project Hub?</h2>
                <p>Kami menghilangkan hambatan peminjaman peralatan praktikum konvensional dengan integrasi IoT Smart Locker untuk mempercepat inovasi prototipe mahasiswa.</p>
            </div>

            <div class="gh-features-grid">
                <div class="gh-feature-card">
                    <div class="gh-feat-icon blue">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                        </svg>
                    </div>
                    <h3>Peminjaman Mandiri 24/7</h3>
                    <p>Ambil dan kembalikan modul kapan saja tanpa menunggu jadwal buka gudang atau tanda tangan surat peminjaman manual.</p>
                </div>

                <div class="gh-feature-card">
                    <div class="gh-feat-icon indigo">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>
                        </svg>
                    </div>
                    <h3>Kit Terkalibrasi & Teruji</h3>
                    <p>Setiap mikrokontroler dan sensor melewati pengecekan fungsi berkala sebelum masuk loker untuk meminimalkan error komponen.</p>
                </div>

                <div class="gh-feature-card">
                    <div class="gh-feat-icon cyan">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/>
                        </svg>
                    </div>
                    <h3>Repositori Open-Hardware</h3>
                    <p>Akses diagram wiring, kode sumber Arduino/ESP-IDF, serta dokumentasi BOM lengkap untuk setiap proyek referensi kampus.</p>
                </div>

                <div class="gh-feature-card">
                    <div class="gh-feat-icon sky">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>
                        </svg>
                    </div>
                    <h3>Sensor Beban Loadcell</h3>
                    <p>Sistem loker dilengkapi timbangan presisi yang memverifikasi kelengkapan komponen secara otomatis saat pengembalian.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- KATALOG PROYEK & MODUL UNGGULAN (AMBIL LANGSUNG DARI DATABASE PROJECTS) --}}
    <section class="gh-section gh-section-alt">
        <div class="gh-container">
            <div class="gh-section-row">
                <div>
                    <span class="gh-eyebrow">PROJECT REPOSITORY & <span class="gh-pill-inline">HARDWARE BUNDLES</span></span>
                    <h2>Katalog Proyek & Modul Unggulan</h2>
                </div>
                <a href="{{ Route::has('projects.index') ? route('projects.index') : url('/projects') }}" class="gh-link-more">
                    Lihat Semua Proyek Penelitian
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>

            @php
                if (isset($projects) && count($projects) > 0) {
                    $dbProjects = $projects instanceof \Illuminate\Contracts\Pagination\Paginator
                        ? collect($projects->items())->take(4)
                        : collect($projects)->take(4);
                } else {
                    $dbProjects = \Illuminate\Support\Facades\Schema::hasTable('projects')
                        ? \Illuminate\Support\Facades\DB::table('projects')
                            ->where('status', 'published')
                            ->orderByDesc('created_at')
                            ->limit(4)
                            ->get()
                        : collect();
                }
            @endphp

            @if($dbProjects->isEmpty())
                <div style="background:#fff; border:1px solid #E2E8F0; border-radius:16px; padding:32px; text-align:center; color:#64748B;">
                    Belum ada proyek berstatus published di database.
                </div>
            @else
                <div class="gh-projects-grid">
                    @foreach($dbProjects as $project)
                        @php
                            if (is_array($project)) {
                                $project = (object) $project;
                            }
                            if (!is_object($project)) {
                                continue;
                            }

                            $projTitle = $project->title ?? $project->name ?? 'Proyek IoT';
                            $projDesc  = $project->description ?? $project->summary ?? '';
                            $projCat   = $project->category ?? $project->type ?? 'IoT System';
                            $locker    = $project->locker_code ?? $project->locker_number ?? (isset($project->stock) ? 'Stok: ' . $project->stock : 'Tersedia di Loker');

                            $rawImg = $project->image_url
                                ?? $project->image
                                ?? $project->thumbnail
                                ?? $project->photo
                                ?? $project->gambar
                                ?? $project->cover_image
                                ?? null;

                            $imgSrc = null;
                            if (!empty($rawImg)) {
                                if (\Illuminate\Support\Str::startsWith($rawImg, ['http://', 'https://'])) {
                                    $imgSrc = $rawImg;
                                } elseif (file_exists(public_path($rawImg))) {
                                    $imgSrc = asset($rawImg);
                                } else {
                                    $imgSrc = asset('storage/' . ltrim($rawImg, '/'));
                                }
                            }

                            $rawTags = $project->tags ?? $project->components ?? $project->sensors ?? [];
                            if (is_string($rawTags)) {
                                $decoded = json_decode($rawTags, true);
                                $projectTags = is_array($decoded) ? $decoded : array_filter(array_map('trim', explode(',', $rawTags)));
                            } elseif (is_array($rawTags)) {
                                $projectTags = $rawTags;
                            } else {
                                $projectTags = [];
                            }
                        @endphp

                        <article class="gh-project-card">
                            <div class="gh-proj-thumb">
                                @if($imgSrc)
                                    <img src="{{ $imgSrc }}"
                                         alt="{{ $projTitle }}"
                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="gh-proj-placeholder" style="display:none;">
                                        <span>{{ $projCat }}</span>
                                    </div>
                                @else
                                    <div class="gh-proj-placeholder">
                                        <span>{{ $projCat }}</span>
                                    </div>
                                @endif
                                <span class="gh-locker-chip">● {{ $locker }}</span>
                                <span class="gh-cat-tag">{{ $projCat }}</span>
                            </div>

                            <div class="gh-proj-body">
                                <div class="gh-proj-meta">
                                    ★ {{ $project->rating ?? '5.0' }} <span>({{ $project->reviews ?? $project->borrow_count ?? '0' }} peminjaman)</span>
                                </div>
                                <h3>{{ $projTitle }}</h3>
                                <p>{{ \Illuminate\Support\Str::limit($projDesc, 95) }}</p>

                                @if(count($projectTags) > 0)
                                    <div class="gh-proj-tags">
                                        @foreach(array_slice($projectTags, 0, 4) as $tag)
                                            <span>{{ $tag }}</span>
                                        @endforeach
                                    </div>
                                @endif

                                <a href="{{ Route::has('projects.show') ? route('projects.show', $project->id) : (Route::has('projects.index') ? route('projects.index') : url('/projects')) }}" class="gh-btn-primary gh-btn-block">
                                    Pinjam Kit Proyek
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- 4 LANGKAH MUDAH MEMINJAM MANDIRI --}}
    <section id="cara-kerja" class="gh-section">
        <div class="gh-container">
            <div class="gh-steps-wrapper">
                <div class="gh-steps-header">
                    <div>
                        <span class="gh-eyebrow">WORKFLOW SMART LOCKER</span>
                        <h2>4 Langkah Mudah Meminjam Mandiri</h2>
                    </div>
                    <p>Sistem terintegrasi penuh dengan akun mahasiswa. Tidak perlu formulir kertas atau antre tanda tangan admin lab kampus.</p>
                </div>

                <div class="gh-steps-grid">
                    <div class="gh-step-card">
                        <div class="gh-step-top">
                            <span class="gh-step-num">01</span>
                            <span class="gh-step-ico">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                                    <rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
                                </svg>
                            </span>
                        </div>
                        <h3>Pilih Proyek / Kit</h3>
                        <p>Tentukan kebutuhan proyek melalui katalog atau gunakan Asisten AI untuk mengecek ketersediaan komponen di loker.</p>
                        <div class="gh-step-foot">● Estimasi: 1–2 Menit</div>
                    </div>

                    <div class="gh-step-card">
                        <div class="gh-step-top">
                            <span class="gh-step-num">02</span>
                            <span class="gh-step-ico">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="3" width="18" height="18" rx="2"/><path d="M7 7h3v3H7zM14 7h3v3h-3zM7 14h3v3H7z"/>
                                </svg>
                            </span>
                        </div>
                        <h3>QR Pass Dinamis</h3>
                        <p>Dapatkan tiket QR Code terenkripsi langsung di dashboard setelah pengajuan peminjaman disetujui sistem.</p>
                        <div class="gh-step-foot">● Berlaku 24 Jam</div>
                    </div>

                    <div class="gh-step-card">
                        <div class="gh-step-top">
                            <span class="gh-step-num">03</span>
                            <span class="gh-step-ico">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/>
                                    <line x1="7" y1="12" x2="17" y2="12"/>
                                </svg>
                            </span>
                        </div>
                        <h3>Scan di Smart Locker</h3>
                        <p>Arahkan QR Code ke pemindai optik pada kabinet loker yang ditunjuk untuk membuka kunci solenoid otomatis.</p>
                        <div class="gh-step-foot">● Responsif: &lt; 1 Detik</div>
                    </div>

                    <div class="gh-step-card">
                        <div class="gh-step-top">
                            <span class="gh-step-num">04</span>
                            <span class="gh-step-ico">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
                                </svg>
                            </span>
                        </div>
                        <h3>Pintu Terbuka & Riset</h3>
                        <p>Ambil paket kit lengkap, mulai bangun prototipe, dan kembalikan ke loker yang sama setelah riset selesai.</p>
                        <div class="gh-step-foot">● Auto-Verify Loadcell</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- KISAH SUKSES MAHASISWA PERISET --}}
    <section class="gh-section">
        <div class="gh-container">
            <div class="gh-section-head center">
                <span class="gh-eyebrow">TESTIMONI MAHASISWA & RISET</span>
                <h2>Kisah Sukses Mahasiswa Periset</h2>
                <p>Bagaimana mahasiswa berbagai angkatan mempercepat penyelesaian tugas akhir dan kompetisi inovasi menggunakan IoT Project Hub.</p>
            </div>

            <div class="gh-testimonials-grid">
                <div class="gh-testi-card">
                    <div class="gh-stars">★★★★★</div>
                    <p>"Sangat membantu saat mengerjakan prototipe sistem hidroponik untuk lomba. Tidak perlu bingung beli sensor satu per satu karena satu kit sudah teruji dan tinggal scan QR di loker."</p>
                    <div class="gh-author">
                        <span class="gh-avatar blue">R</span>
                        <div>
                            <strong>Riza Pratama</strong>
                            <small>Informatika • Semester 7</small>
                        </div>
                    </div>
                </div>

                <div class="gh-testi-card">
                    <div class="gh-stars">★★★★★</div>
                    <p>"Fitur Asisten AI dan repositori skematiknya mempermudah tim kami saat mencari pinout ESP32 dan sensor LoRa. Proses peminjaman malam hari pun tetap jalan 24 jam."</p>
                    <div class="gh-author">
                        <span class="gh-avatar indigo">A</span>
                        <div>
                            <strong>Andika Fauzi</strong>
                            <small>Teknik Elektro • Semester 5</small>
                        </div>
                    </div>
                </div>

                <div class="gh-testi-card">
                    <div class="gh-stars">★★★★★</div>
                    <p>"Transparansi stok real-time bikin kami tahu persis modul mana yang tersedia sebelum ke lab. Proses pengembalian dengan verifikasi loker juga cepat dan terdata rapi."</p>
                    <div class="gh-author">
                        <span class="gh-avatar cyan">F</span>
                        <div>
                            <strong>Farhan Maulana</strong>
                            <small>Sistem Informasi • Semester 6</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA BANNER --}}
    <section class="gh-cta-section">
        <div class="gh-container">
            <div class="gh-cta-banner">
                @auth
                    <span class="gh-cta-pill">AKSES PENUH MAHASISWA TERVERIFIKASI</span>
                    <h2>Butuh Rekomendasi Rangkaian atau Cek Komponen untuk Prototipe?</h2>
                    <p>Gunakan Asisten AI IoT Project Hub untuk merancang skematik, mengecek ketersediaan sensor di loker, atau langsung ajukan peminjaman hardware sekarang.</p>
                    <div class="gh-cta-actions">
                        <a href="{{ Route::has('ai.index') ? route('ai.index') : url('/asisten-ai') }}" class="gh-btn-white">
                            Tanya Asisten AI Sekarang
                        </a>
                        <a href="{{ Route::has('borrow.index') ? route('borrow.index') : url('/peminjaman') }}" class="gh-btn-glass">
                            Ajukan Peminjaman
                        </a>
                    </div>
                @else
                    <span class="gh-cta-pill">AKSES GRATIS KHUSUS MAHASISWA</span>
                    <h2>Punya Ide Riset IoT atau Butuh Hardware untuk Tugas Akhir?</h2>
                    <p>Daftarkan akun mahasiswa Anda sekarang menggunakan email kampus dan nikmati akses langsung ke ekosistem lab maupun smart locker tanpa biaya tambahan.</p>
                    <div class="gh-cta-actions">
                        <a href="{{ Route::has('register') ? route('register') : url('/register') }}" class="gh-btn-white">
                            Daftar Akun Mahasiswa Gratis
                        </a>
                        <a href="{{ Route::has('projects.index') ? route('projects.index') : url('/projects') }}" class="gh-btn-glass">
                            Eksplorasi Riset
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </section>
</main>

{{-- FOOTER --}}
<footer class="gh-footer">
    <div class="gh-container gh-footer-grid">
        <div class="gh-footer-brand">
            <div class="gh-brand">
                <span class="gh-brand-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <rect x="4" y="4" width="16" height="16" rx="3"/>
                        <rect x="9" y="9" width="6" height="6" rx="1"/>
                    </svg>
                </span>
                <span class="gh-brand-text">
                    <strong>IoT Project Hub</strong>
                </span>
            </div>
            <p>Pusat kolaborasi riset, repositori open-hardware, dan peminjaman kit IoT mandiri berbasis smart locker untuk mendukung inovasi teknologi mahasiswa kampus.</p>
            <div class="gh-footer-loc">
                <strong>IoT Smart Locker System Online</strong>
                <small>Gedung FTI UNSAP • Sumedang, Jawa Barat</small>
            </div>
        </div>

        <div class="gh-footer-col">
            <h4>Navigasi Utama</h4>
            <a href="{{ auth()->check() && Route::has('dashboard') ? route('dashboard') : url('/') }}">Beranda Utama</a>
            <a href="{{ Route::has('projects.index') ? route('projects.index') : url('/projects') }}">Jelajahi Project</a>
            <a href="{{ Route::has('catalog.index') ? route('catalog.index') : url('/kits-komponen') }}">Kit & Komponen</a>
            @auth
                <a href="{{ Route::has('ai.index') ? route('ai.index') : url('/asisten-ai') }}">Asisten AI</a>
            @endauth
            <a href="{{ Route::has('about') ? route('about') : url('/tentang-kami') }}">Tentang Sawangun Lab</a>
        </div>

        <div class="gh-footer-col">
            <h4>Kategori IoT</h4>
            <a href="{{ Route::has('projects.index') ? route('projects.index', ['category' => 'Smart Agriculture']) : url('/projects?category=Smart+Agriculture') }}">Smart Agriculture</a>
            <a href="{{ Route::has('projects.index') ? route('projects.index', ['category' => 'Smart Home']) : url('/projects?category=Smart+Home') }}">Otomasi Rumah & Gedung</a>
            <a href="{{ Route::has('projects.index') ? route('projects.index', ['category' => 'Computer Vision']) : url('/projects?category=Computer+Vision') }}">Edge AI & Computer Vision</a>
            <a href="{{ Route::has('projects.index') ? route('projects.index', ['category' => 'Biomedical']) : url('/projects?category=Biomedical') }}">Biomedical & Wearable</a>
            <a href="{{ Route::has('projects.index') ? route('projects.index', ['category' => 'Telemetry']) : url('/projects?category=Telemetry') }}">LoRaWAN & Telemetri</a>
        </div>

        <div class="gh-footer-col">
            <h4>Layanan Peminjaman</h4>
            <a href="{{ Route::has('borrow.index') ? route('borrow.index') : url('/peminjaman') }}">Peminjaman Berlangsung</a>
            <a href="{{ Route::has('user.history') ? route('user.history') : url('/riwayat-transaksi') }}">Riwayat Peminjaman</a>
            <a href="#cara-kerja">Panduan Peminjaman</a>
            <a href="{{ route('borrow.index', ['tab' => 'tersedia']) }}">Cari Perangkat</a>
        </div>
    </div>

    <div class="gh-container gh-footer-bottom">
        <span>© {{ date('Y') }} IoT Project Hub — Sawangun Digital. Dikembangkan untuk Ekosistem Riset Kampus.</span>
        <div>
            <a href="{{ route('service.info') }}#data">Penggunaan Data</a>
            <a href="{{ route('service.info') }}#peminjaman">Ketentuan Peminjaman</a>
            <a href="{{ url('/up') }}">Status Aplikasi</a>
        </div>
    </div>
</footer>

</body>
</html>