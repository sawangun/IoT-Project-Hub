<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ auth()->check() ? 'Dashboard' : 'Beranda' }} — IoT Project Hub</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo/logo-iot-hub-loker.svg') }}">
    <script>
        try { if (localStorage.getItem('sawangunTheme') === 'dark') document.documentElement.setAttribute('data-theme', 'dark'); } catch (e) {}
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/guest.css') }}">
    <link rel="stylesheet" href="{{ asset('css/stats.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('css/user-responsive.css') }}?v=1">
    <link rel="stylesheet" href="{{ asset('css/sawangun.css') }}?v=4">
    @include('partials.sawangun-responsive-ui')
    <link rel="stylesheet" href="{{ asset('css/sawangun-design-system.css') }}?v=1">
    <link rel="stylesheet" href="{{ asset('css/sawangun-theme.css') }}?v=1">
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
                    EKOSISTEM IOT KAMPUS • SMART LOCKER & ASISTEN AI
                </div>

                <h1>
                    Eksplorasi Proyek IoT, <span class="gh-highlight">Pinjam Kit Terjadwal</span> & Bangun Portofolio Riset
                </h1>

                <p class="gh-hero-desc">
                    Temukan referensi proyek lengkap dengan skematik dan kode program, konsultasikan kebutuhan komponen dengan Asisten AI, lalu ambil kit di Smart Locker kampus melalui verifikasi QR petugas lab.
                </p>

                <div class="gh-hero-cta">
                    <a href="{{ auth()->check() ? (Route::has('projects.index') ? route('projects.index') : url('/projects')) : route('register') }}" class="gh-btn-primary gh-btn-lg">
                        {{ auth()->check() ? 'Mulai Eksplorasi Proyek' : 'Daftar Akun Gratis' }}
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </a>
                    <a href="#cara-kerja" class="gh-btn-outline gh-btn-lg">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/><polygon points="10 8 16 12 10 16 10 8"/>
                        </svg>
                        Lihat Alur Peminjaman
                    </a>
                </div>

                @php
                    $statProjects = $stats['projects'] ?? (\Illuminate\Support\Facades\Schema::hasTable('projects') ? \Illuminate\Support\Facades\DB::table('projects')->where('status', 'published')->count() : 0);
                    $statKits = $stats['components'] ?? (\Illuminate\Support\Facades\Schema::hasTable('kits') ? \Illuminate\Support\Facades\DB::table('kits')->count() : 0);
                    $rawUsers = $stats['borrowings'] ?? (\Illuminate\Support\Facades\Schema::hasTable('users') ? \Illuminate\Support\Facades\DB::table('users')->count() : 0);
                    $statUsers = $rawUsers > 0 ? $rawUsers : '25+';
                @endphp

                <div class="gh-hero-stats">
                    <div class="gh-stat-item">
                        <strong>{{ $statProjects > 0 ? $statProjects : '11+' }}</strong>
                        <span>Proyek Referensi</span>
                    </div>
                    <div class="gh-stat-item">
                        <strong>{{ $statKits > 0 ? $statKits . ' Kit' : '15 Kit' }}</strong>
                        <span>Siap Pinjam di Loker</span>
                    </div>
                    <div class="gh-stat-item">
                        <strong>{{ $statUsers }}</strong>
                        <span>Mahasiswa Periset</span>
                    </div>
                    <div class="gh-stat-item">
                        <strong>QR Scan</strong>
                        <span>Validasi Cepat Lab</span>
                    </div>
                </div>
            </div>

            <div class="gh-hero-right">
                <div class="gh-hero-card">
                    <div class="gh-hero-card-top">
                        <span class="gh-live-tag">● TERSEDIA • KABINET LOKER #A4</span>
                        <div class="gh-qr-badge">
                            <span class="gh-qr-icon">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2563EB" stroke-width="2">
                                    <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                                    <rect x="3" y="14" width="7" height="7"/><path d="M14 14h3v3h-3zM18 18h3v3h-3zM14 20h2"/>
                                </svg>
                            </span>
                            <div>
                                <strong>QR Loker Statis</strong>
                                <small>Scan Verifikasi Petugas</small>
                            </div>
                        </div>
                    </div>

                    <div class="gh-locker-showcase">
                        <div class="gh-locker-body-grid">
                            {{-- Kiri: Foto Hardware Mikrokontroler & Modul Elektronik --}}
                            <div class="gh-iot-photo-card">
                                <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=600&q=80"
                                     alt="Modul Mikrokontroler ESP32 & Servo Lock"
                                     loading="lazy">
                                <div class="gh-iot-photo-overlay">
                                    <span class="gh-board-label">ESP32-S3</span>
                                    <span class="gh-board-status">● WiFi & Servo Lock</span>
                                </div>
                            </div>

                            {{-- Kanan: Daftar Kompartemen --}}
                            <div class="gh-slots-column">
                                <div class="gh-slot-preview is-active">
                                    <div class="gh-slot-preview-top">
                                        <span class="gh-slot-code">KOMPARTEMEN 01</span>
                                        <span class="gh-slot-ready">● Kit Lengkap</span>
                                    </div>
                                    <div class="gh-slot-title">Starter Kit ESP32 + Sensor Lingkungan</div>
                                    <div class="gh-slot-meta">Kabel jumper, breadboard & panduan wiring</div>
                                </div>

                                <div class="gh-slot-preview">
                                    <div class="gh-slot-preview-top">
                                        <span class="gh-slot-code">KOMPARTEMEN 02</span>
                                        <span class="gh-slot-ready">● Kit Lengkap</span>
                                    </div>
                                    <div class="gh-slot-title">Modul Smart Home & Aktuator Relay</div>
                                    <div class="gh-slot-meta">Siap diambil sesuai tiket pengajuan dashboard</div>
                                </div>
                            </div>
                        </div>

                        <div class="gh-locker-overlay-text">
                            <small>KONTROL & INVENTARIS</small>
                            <span>ESP32-S3 + Kunci Servo + QR</span>
                        </div>
                    </div>

                    <div class="gh-loadcell-badge">
                        <span class="gh-lc-icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#2563EB" stroke-width="2">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
                            </svg>
                        </span>
                        <div>
                            <strong>Validasi Serah Terima</strong>
                            <small>Cek fisik & QR terintegrasi</small>
                            <span class="gh-lc-ok">✓ Tercatat Real-Time</span>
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
                <span class="gh-eyebrow">EKOSISTEM LAB MODERN & TERINTEGRASI</span>
                <h2>Mengapa Memilih IoT Project Hub?</h2>
                <p>Kami menyederhanakan proses peminjaman peralatan praktikum dari pengajuan daring hingga serah terima di loker lab agar riset mahasiswa berjalan lebih cepat.</p>
            </div>

            <div class="gh-features-grid">
                <div class="gh-feature-card">
                    <div class="gh-feat-icon blue">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                        </svg>
                    </div>
                    <h3>Pengajuan Online Praktis</h3>
                    <p>Cek ketersediaan stok secara real-time dan ajukan peminjaman kit dari mana saja tanpa perlu mengisi formulir kertas manual.</p>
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
                    <h3>Repositori & Asisten AI</h3>
                    <p>Akses diagram wiring, kode sumber Arduino/ESP32, serta bantuan Asisten AI untuk rekomendasi rangkaian dan daftar BOM proyek.</p>
                </div>

                <div class="gh-feature-card">
                    <div class="gh-feat-icon sky">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                            <rect x="3" y="14" width="7" height="7"/><path d="M14 14h3v3h-3zM18 18h3v3h-3z"/>
                        </svg>
                    </div>
                    <h3>Verifikasi QR Smart Locker</h3>
                    <p>Setiap pintu loker dilengkapi QR statis yang dipindai petugas untuk menggerakkan kunci modifikasi servo dan mencatat serah terima.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ASISTEN AI (INFO UNTUK PENGUNJUNG: TERSEDIA SETELAH LOGIN) --}}
    <section id="asisten-ai" class="gh-section gh-ai-section">
        <style>
            .gh-ai-section { scroll-margin-top: 84px; background: linear-gradient(180deg, #F8FAFC 0%, #EFF6FF 100%); }
            .gh-ai-grid { display: grid; grid-template-columns: 1.05fr 0.95fr; gap: 44px; align-items: center; }
            .gh-ai-badge { display: inline-flex; align-items: center; gap: 8px; padding: 6px 14px; border-radius: 999px; background: #FFFFFF; border: 1px solid #BFDBFE; color: #1D4ED8; font-size: 11px; font-weight: 800; letter-spacing: .06em; margin-bottom: 14px; }
            .gh-ai-copy h2 { font-size: clamp(1.6rem, 2.8vw, 2.2rem); line-height: 1.2; letter-spacing: -0.02em; font-weight: 800; color: #0F172A; margin: 0 0 12px; }
            .gh-ai-copy > p { font-size: 15px; line-height: 1.7; color: #475569; margin: 0 0 20px; }
            .gh-ai-list { list-style: none; margin: 0 0 24px; padding: 0; display: grid; gap: 12px; }
            .gh-ai-list li { display: flex; gap: 12px; align-items: flex-start; padding: 13px 15px; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; }
            .gh-ai-list .gh-ai-ico { width: 34px; height: 34px; border-radius: 10px; background: #EFF6FF; color: #2563EB; display: grid; place-items: center; flex-shrink: 0; }
            .gh-ai-list strong { display: block; font-size: 14px; font-weight: 700; color: #0F172A; margin-bottom: 2px; }
            .gh-ai-list span.gh-ai-desc { display: block; font-size: 13px; line-height: 1.55; color: #64748B; }
            .gh-ai-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 14px; }
            .gh-ai-note { font-size: 12px; line-height: 1.6; color: #64748B; margin: 0; }
            .gh-ai-chat { background: #FFFFFF; border: 1px solid #DBEAFE; border-radius: 22px; box-shadow: 0 24px 50px -20px rgba(37, 99, 235, .28); overflow: hidden; }
            .gh-ai-chat-bar { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 13px 18px; background: linear-gradient(135deg, #1E3A8A, #2563EB); color: #FFFFFF; font-size: 13px; font-weight: 700; }
            .gh-ai-chat-bar small { font-size: 11px; font-weight: 600; opacity: .85; }
            .gh-ai-chat-body { padding: 18px; display: grid; gap: 12px; background: #F8FAFC; }
            .gh-ai-msg { max-width: 88%; padding: 11px 14px; border-radius: 14px; font-size: 13px; line-height: 1.6; }
            .gh-ai-msg.user { justify-self: end; background: #2563EB; color: #FFFFFF; border-bottom-right-radius: 4px; }
            .gh-ai-msg.bot { justify-self: start; background: #FFFFFF; color: #1E293B; border: 1px solid #E2E8F0; border-bottom-left-radius: 4px; }
            .gh-ai-chat-foot { display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; padding: 12px 18px; border-top: 1px solid #E2E8F0; font-size: 12px; color: #64748B; background: #FFFFFF; }
            .gh-ai-lock { display: inline-flex; align-items: center; gap: 6px; font-weight: 700; color: #1D4ED8; }
            @media (max-width: 900px) { .gh-ai-grid { grid-template-columns: 1fr; gap: 28px; } }
        
    /* Sawangun Responsive Polish */
    @media (max-width: 640px) {
        .gh-hero-actions, .gh-actions { flex-direction: column !important; align-items: stretch !important; }
        .gh-hero-actions > a, .gh-actions > a { width: 100% !important; justify-content: center !important; }
    }

</style>
        <div class="gh-container">
            <div class="gh-ai-grid">
                <div class="gh-ai-copy">
                    <span class="gh-ai-badge">ASISTEN AI · TERSEDIA SETELAH MASUK</span>
                    <h2>Ada Asisten AI yang Siap Membantu Rancang Prototipe Anda</h2>
                    <p>Setelah masuk ke akun, Anda bisa mengobrol langsung dengan Asisten AI IoT Hub di dalam portal. Ia membaca katalog proyek, kit, dan stok komponen yang ada, sehingga sarannya sesuai dengan yang benar-benar tersedia di lab.</p>

                    <ul class="gh-ai-list">
                        <li>
                            <span class="gh-ai-ico"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg></span>
                            <div><strong>Rekomendasi rangkaian &amp; daftar komponen</strong><span class="gh-ai-desc">Ceritakan ide proyek Anda, lalu dapatkan saran sensor, board, dan wiring.</span></div>
                        </li>
                        <li>
                            <span class="gh-ai-ico"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/></svg></span>
                            <div><strong>Cek kit &amp; komponen yang tersedia</strong><span class="gh-ai-desc">Jawaban mengacu pada katalog terbaru, lengkap dengan harga dan stok.</span></div>
                        </li>
                        <li>
                            <span class="gh-ai-ico"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></span>
                            <div><strong>Riwayat obrolan tersimpan di akun</strong><span class="gh-ai-desc">Lanjutkan percakapan kapan saja dan sematkan obrolan yang penting.</span></div>
                        </li>
                    </ul>

                    <div class="gh-ai-actions">
                        <a href="{{ route('login') }}" class="gh-btn-primary gh-btn-lg">Masuk untuk Memakai Asisten AI</a>
                    </div>
                    <p class="gh-ai-note">Jawaban AI berupa saran awal. Periksa kembali sebelum merangkai atau membeli komponen.</p>
                </div>

                <div class="gh-ai-chat" aria-label="Contoh tampilan Asisten AI">
                    <div class="gh-ai-chat-bar"><span>Asisten AI IoT Hub</span><small>Contoh tampilan</small></div>
                    <div class="gh-ai-chat-body">
                        <div class="gh-ai-msg user">Saya mau buat monitoring suhu ruangan pakai ESP32. Butuh komponen apa saja?</div>
                        <div class="gh-ai-msg bot">Untuk monitoring suhu dasar, Anda butuh ESP32 DevKit, sensor suhu DHT22, resistor pull-up 10 kΩ, dan breadboard. Mau saya cek kit yang tersedia di katalog?</div>
                        <div class="gh-ai-msg user">Boleh, sekalian wiring-nya.</div>
                    </div>
                    <div class="gh-ai-chat-foot">
                        <span class="gh-ai-lock"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>Masuk untuk mulai mengobrol</span>
                        <span>Ilustrasi, bukan percakapan nyata</span>
                    </div>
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
                @auth
                <a href="{{ Route::has('projects.index') ? route('projects.index') : url('/projects') }}" class="gh-link-more">
                    Lihat Semua Proyek Penelitian
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </a>
                @endauth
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
                                <h3>{{ $projTitle }}</h3>
                                <p>{{ \Illuminate\Support\Str::limit($projDesc, 95) }}</p>

                                @if(count($projectTags) > 0)
                                    <div class="gh-proj-tags">
                                        @foreach(array_slice($projectTags, 0, 4) as $tag)
                                            <span>{{ $tag }}</span>
                                        @endforeach
                                    </div>
                                @endif

                                <a href="{{ auth()->check() ? (Route::has('projects.show') ? route('projects.show', $project->id) : url('/projects')) : route('login') }}" class="gh-btn-primary gh-btn-block">
                                    {{ auth()->check() ? 'Pinjam Kit Proyek' : 'Masuk untuk Lihat Detail' }}
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- 4 LANGKAH MUDAH MEMINJAM KIT --}}
    <section id="cara-kerja" class="gh-section">
        <div class="gh-container">
            <div class="gh-steps-wrapper">
                <div class="gh-steps-header">
                    <div>
                        <span class="gh-eyebrow">ALUR PEMINJAMAN SMART LOCKER</span>
                        <h2>4 Langkah Mudah Meminjam Kit</h2>
                    </div>
                    <p>Terintegrasi penuh dengan akun mahasiswa. Ajukan kebutuhan perangkat dari dashboard, lalu lakukan validasi QR bersama petugas di lokasi loker.</p>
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
                        <p>Tentukan kebutuhan perangkat melalui katalog atau gunakan Asisten AI untuk mengecek ketersediaan komponen di loker.</p>
                        <div class="gh-step-foot">● Estimasi: 1–2 Menit</div>
                    </div>

                    <div class="gh-step-card">
                        <div class="gh-step-top">
                            <span class="gh-step-num">02</span>
                            <span class="gh-step-ico">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>
                                </svg>
                            </span>
                        </div>
                        <h3>Ajukan & Tunggu Persetujuan</h3>
                        <p>Kirim pengajuan peminjaman dari akun mahasiswa dan dapatkan nomor kabinet loker beserta tiket pengambilan di dashboard.</p>
                        <div class="gh-step-foot">● Notifikasi Dashboard</div>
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
                        <h3>Validasi QR oleh Petugas</h3>
                        <p>Datang ke lokasi Smart Locker, petugas memindai QR statis pada kabinet untuk verifikasi tiket dan membuka kunci servo.</p>
                        <div class="gh-step-foot">● Verifikasi Akurat</div>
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
                        <h3>Ambil Kit & Kembalikan</h3>
                        <p>Gunakan paket kit untuk membangun prototipe risetmu, lalu kembalikan ke loker dengan konfirmasi QR petugas setelah selesai.</p>
                        <div class="gh-step-foot">● Riwayat Tercatat</div>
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
                <p>Bagaimana mahasiswa berbagai angkatan mempercepat penyelesaian tugas akhir dan praktikum menggunakan IoT Project Hub.</p>
            </div>

            <div class="gh-testimonials-grid">
                <div class="gh-testi-card">
                    <div class="gh-stars">★★★★★</div>
                    <p>"Sangat membantu saat mengerjakan prototipe sistem monitoring untuk mata kuliah IoT. Tidak perlu bingung beli sensor satu per satu karena satu kit sudah lengkap dan siap pakai."</p>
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
                    <p>"Fitur Asisten AI dan repositori skematiknya mempermudah tim kami saat mencari pinout ESP32 dan referensi sensor. Pengajuan online-nya juga praktis sebelum ke lab."</p>
                    <div class="gh-author">
                        <span class="gh-avatar indigo">A</span>
                        <div>
                            <strong>Andika Fauzi</strong>
                            <small>Teknik Informatika • Semester 5</small>
                        </div>
                    </div>
                </div>

                <div class="gh-testi-card">
                    <div class="gh-stars">★★★★★</div>
                    <p>"Transparansi stok real-time bikin kami tahu persis modul mana yang tersedia di loker sebelum datang ke kampus. Proses serah terima dan pengembaliannya terdata rapi."</p>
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
                        @if(auth()->user()->role === 'mahasiswa')
                        <a href="{{ Route::has('borrow.index') ? route('borrow.index') : url('/peminjaman') }}" class="gh-btn-glass">
                            Ajukan Peminjaman
                        </a>
                        @endif
                    </div>
                @else
                    <span class="gh-cta-pill">AKSES GRATIS UNTUK CIVITAS UNSAP</span>
                    <h2>Punya Ide Riset IoT atau Butuh Hardware untuk Tugas Akhir?</h2>
                    <p>Mahasiswa dan dosen UNSAP cukup masuk dengan Google memakai email kampus untuk mengakses lab, smart locker, dan Asisten AI tanpa biaya tambahan. Masyarakat umum juga bisa mendaftar untuk melihat proyek dan membeli komponen.</p>
                    <div class="gh-cta-actions">
                        <a href="{{ Route::has('login') ? route('login') : url('/login') }}" class="gh-btn-white">
                            Masuk ke Akun
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </section>
</main>

{{-- FOOTER SERAGAM --}}
@include('partials.footer')

<script src="{{ asset('js/ui-polish.js') }}?v=3" defer></script>
@include('partials.ui-dialog')
</body>
</html>