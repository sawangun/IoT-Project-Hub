@extends('layouts.app')

@section('title', ($project->title ?? $project->name ?? 'Detail Proyek') . ' - IoT Project Hub')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/guest.css') }}">
    <link rel="stylesheet" href="{{ asset('css/project-detail.css') }}">
@endpush

@section('content')
@php
    use Illuminate\Support\Facades\Route;

    // Normalisasi variabel $project dari database
    $projId = $project->id ?? 1;
    $projTitle = $project->title ?? $project->name ?? 'Sistem Monitoring & Otomasi IoT Kampus';
    $projCategory = $project->category ?? 'IoT System & Automation';
    $projDifficulty = $project->difficulty ?? $project->level ?? 'Menengah';
    $projMcu = $project->microcontroller ?? $project->board ?? 'ESP32 DevKit V1';
    $projProtocol = $project->protocol ?? $project->network_protocol ?? 'MQTT / HTTP REST';
    $projRating = number_format((float) ($project->rating ?? 5.0), 1);
    $projReviews = (int) ($project->reviews_count ?? 12);
    $projViews = (int) ($project->views_count ?? 148);
    $projLocker = $project->locker_name ?? $project->location ?? 'Smart Locker Lab IoT Terpadu (Loker A-02)';
    $isReady = (bool) ($project->is_available ?? ($project->stock ?? 1) > 0);
    $projStock = (int) ($project->stock ?? 2);

    // Deskripsi & Latar Belakang dari database
    $projSummary = $project->summary ?? $project->description ?? 'Prototipe sistem Internet of Things berbasis mikrokontroler yang dirancang untuk pemantauan sensor secara real-time, otomasi aktuator, serta integrasi dashboard cloud yang mudah direplikasi oleh mahasiswa.';
    $projFullDescription = $project->full_description ?? $project->description ?? "Proyek ini memecahkan permasalahan pemantauan dan kendali perangkat secara manual melalui arsitektur Internet of Things (IoT) terpadu. Data dari modul sensor dibaca oleh mikrokontroler secara berkala, diproses dengan filter pembacaan untuk mengurangi noise, lalu dikirimkan ke server/cloud menggunakan protokol komunikasi ringan sehingga dapat dipantau dari jarak jauh.\n\nSeluruh paket hardware pada proyek ini telah dirakit, diuji kestabilan catu dayanya, dan dikemas dalam satu kotak kit di Smart Locker Lab agar mahasiswa dapat langsung meminjamnya untuk praktikum, penelitian, maupun pengembangan tugas akhir.";

    // URL Gambar Utama & Galeri
    $rawMainImg = trim((string) ($project->thumbnail_url ?? $project->image_url ?? ''));
    $mainImage = ($rawMainImg !== '' && !preg_match('/^https?:\/\//i', $rawMainImg))
        ? asset(ltrim($rawMainImg, '/'))
        : $rawMainImg;

    // URL GitHub & Dokumentasi
    $githubUrl = $project->github_url ?? $project->repository_url ?? 'https://github.com/iot-project-hub';

    // URL Aksi Aman
    $loginUrl = Route::has('login') ? route('login') : url('/login');
    $borrowBaseUrl = Route::has('borrow.application')
        ? route('borrow.application', ['project_id' => $projId])
        : (Route::has('borrow.index') ? route('borrow.index') . '?project_id=' . $projId : url('/peminjaman?project_id=' . $projId));
    $aiBaseUrl = Route::has('ai.index')
        ? route('ai.index', ['prompt' => 'Bantu jelaskan arsitektur dan cara kerja proyek: ' . $projTitle])
        : url('/asisten-ai?prompt=' . urlencode('Bantu jelaskan arsitektur dan cara kerja proyek: ' . $projTitle));

    $savedIds = collect($savedProjectIds ?? [])->map(fn ($id) => (string) $id)->all();
    $isSaved = in_array((string) $projId, $savedIds, true);

    // Data Metrik Utama
    $metrics = [
        [
            'value' => $project->response_time ?? '< 120 ms',
            'label' => 'Latensi Pengiriman Data',
            'desc'  => 'Waktu rata-rata pembacaan sensor hingga tampil pada antarmuka monitoring.'
        ],
        [
            'value' => $project->power_spec ?? '5V / 3.3V DC',
            'label' => 'Tegangan Operasional',
            'desc'  => 'Dapat ditenagai adaptor USB 5V standar atau baterai Li-Ion dengan step-down.'
        ],
        [
            'value' => $project->accuracy_spec ?? '98.5%',
            'label' => 'Akurasi Pembacaan Lab',
            'desc'  => 'Telah dikalibrasi menggunakan alat ukur standar di Laboratorium IoT.'
        ],
    ];

    // Daftar Komponen (BOM)
    $bomItems = collect($project->components ?? $components ?? []);
    if ($bomItems->isEmpty()) {
        $bomItems = collect([
            (object)['name' => $projMcu, 'spec' => 'Wi-Fi + Bluetooth Dual Core, 3.3V Logic', 'qty' => '1 Unit', 'pin' => 'GPIO21, GPIO22, D4', 'status' => 'Tersedia'],
            (object)['name' => 'Modul Sensor Utama', 'spec' => 'Sensor Presisi Tinggi (Teruji Lab)', 'qty' => '1 Unit', 'pin' => 'GPIO34 / ADC1', 'status' => 'Tersedia'],
            (object)['name' => 'Modul Relay / Aktuator', 'spec' => '5V Optocoupler 1-Channel / Servo SG90', 'qty' => '1 Unit', 'pin' => 'GPIO26 (PWM/Digital)', 'status' => 'Tersedia'],
            (object)['name' => 'OLED Display 0.96" I2C', 'spec' => '128x64 Pixel SSD1306', 'qty' => '1 Unit', 'pin' => 'SDA (21), SCL (22)', 'status' => 'Tersedia'],
            (object)['name' => 'Breadboard & Kabel Jumper', 'spec' => '400 Tie-Points + Male-to-Female 20cm', 'qty' => '1 Set', 'pin' => 'Power Rail 3.3V/5V/GND', 'status' => 'Tersedia'],
        ]);
    }

    // Langkah-Langkah Pengerjaan
    $buildSteps = is_array($project->steps ?? null) ? $project->steps : [
        [
            'step' => '01',
            'title' => 'Persiapan Hardware & Pengecekan Pinout',
            'duration' => '15 Menit',
            'desc' => 'Keluarkan seluruh komponen dari kotak kit loker. Pastikan tegangan kerja sensor (3.3V atau 5V) sesuai dengan spesifikasi pin mikrokontroler ' . $projMcu . ' sebelum menghubungkan catu daya.'
        ],
        [
            'step' => '02',
            'title' => 'Perakitan Rangkaian Sensor & Aktuator',
            'duration' => '30 Menit',
            'desc' => 'Pasang mikrokontroler pada breadboard, hubungkan jalur VCC dan GND secara terpusat, kemudian sambungkan pin data sensor dan aktuator sesuai tabel Daftar Komponen (BOM) di atas.'
        ],
        [
            'step' => '03',
            'title' => 'Clone Repositori GitHub & Konfigurasi Firmware',
            'duration' => '20 Menit',
            'desc' => 'Unduh atau clone source code dari tautan GitHub proyek. Buka menggunakan Arduino IDE atau PlatformIO, install library yang tercantum di README, lalu sesuaikan kredensial Wi-Fi dan endpoint server.'
        ],
        [
            'step' => '04',
            'title' => 'Upload Program, Kalibrasi & Uji Coba Real-Time',
            'duration' => '25 Menit',
            'desc' => 'Upload firmware ke board, pantau keluaran Serial Monitor (115200 baud) untuk memastikan koneksi jaringan berhasil, dan uji respons aktuator terhadap perubahan nilai sensor.'
        ],
    ];

    // =========================================================
    // PEMBUAT / TIM PERAKIT PROYEK (DARI DATABASE PROYEK)
    // =========================================================
    $teamMembers = collect();

    // 1. Cek jika ada relasi / array JSON team_members atau members dari database
    $rawMembers = $project->team_members ?? $project->members ?? $teamMembersFromDb ?? null;
    if (is_string($rawMembers) && trim($rawMembers) !== '') {
        $decoded = json_decode($rawMembers, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            $rawMembers = $decoded;
        }
    }

    if (is_iterable($rawMembers) && count($rawMembers) > 0) {
        foreach ($rawMembers as $m) {
            $mObj = is_array($m) ? (object) $m : $m;
            $teamMembers->push((object)[
                'name'       => $mObj->name ?? $mObj->nama ?? 'Mahasiswa Periset',
                'role'       => $mObj->role ?? $mObj->peran ?? 'Perakit Proyek IoT',
                'nim_or_div' => $mObj->nim_or_div ?? $mObj->prodi ?? ($project->department ?? 'Mahasiswa Periset UNSAP'),
                'task'       => $mObj->task ?? $mObj->tugas ?? 'Perancangan rangkaian sensor, pemrograman mikrokontroler, dan pengujian alat.',
                'github'     => $mObj->github ?? $githubUrl,
            ]);
        }
    } else {
        // 2. Jika tidak ada tabel/JSON anggota, baca dari kolom pembuat proyek (author_name / creator / author)
        $authorRaw = trim((string) ($project->author_name ?? $project->creator ?? $project->author ?? ($project->user->name ?? '')));
        if ($authorRaw !== '') {
            // Pisahkan jika di database ditulis beberapa nama dengan koma atau "&"
            $authorNames = preg_split('/\s*(?:,|&|\bdan\b)\s*/i', $authorRaw);
            foreach ($authorNames as $idx => $aName) {
                $cleanName = trim($aName);
                if ($cleanName === '') continue;

                $teamMembers->push((object)[
                    'name'       => $cleanName,
                    'role'       => $idx === 0 ? 'Ketua Perakit Proyek IoT' : 'Anggota Perakit Hardware & Firmware',
                    'nim_or_div' => $project->affiliation ?? 'Mahasiswa Periset UNSAP',
                    'task'       => $idx === 0
                        ? 'Perancangan arsitektur sistem IoT, integrasi sensor & mikrokontroler ' . $projMcu . ', serta validasi alat.'
                        : 'Perakitan sirkuit perangkat keras, kalibrasi sensor, dan pengujian koneksi protokol ' . $projProtocol . '.',
                    'github'     => $githubUrl,
                ]);
            }
        }
    }

    // 3. Fallback umum jika kolom pembuat proyek di database kosong
    if ($teamMembers->isEmpty()) {
        $teamMembers->push((object)[
            'name'       => 'Tim Riset Laboratorium IoT UNSAP',
            'role'       => 'Perakit & Pengembang Prototipe',
            'nim_or_div' => 'Laboratorium IoT • Fakultas Teknologi Informasi',
            'task'       => 'Perakitan perangkat keras, pemrograman firmware ' . $projMcu . ', dan pengujian kelayakan kit.',
            'github'     => $githubUrl,
        ]);
    }

    // Proyek Terkait dari database
    $relatedProjectsList = collect($relatedProjects ?? []);
@endphp

<div class="proj-detail-wrapper">
    {{-- 1. HERO HEADER SECTION --}}
    <section class="proj-detail-hero">
        <div class="container">
            {{-- Breadcrumb --}}
            <nav class="detail-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ url('/') }}">Beranda</a>
                <span>/</span>
                <a href="{{ url('/projects') }}">Jelajahi Project</a>
                <span>/</span>
                <span class="current">{{ \Illuminate\Support\Str::limit($projTitle, 45) }}</span>
            </nav>

            {{-- Top Badges --}}
            <div class="detail-top-meta">
                <span class="badge-cat-solid">{{ strtoupper($projCategory) }}</span>
                <span class="badge-status-pill {{ $isReady ? 'ready' : 'busy' }}">
                    <span class="pulse-dot"></span>
                    {{ $isReady ? 'Tersedia di Smart Locker Lab' : 'Sedang Dipinjam' }}
                </span>
                <span class="badge-diff-pill">Tingkat: {{ $projDifficulty }}</span>
            </div>

            {{-- Title & Quick Actions Row --}}
            <div class="detail-title-row">
                <div class="detail-title-block">
                    <h1>{{ $projTitle }}</h1>
                    <div class="detail-sub-stats">
                        <span><strong>{{ $projMcu }}</strong></span>
                        <span>•</span>
                        <span>Protokol: <strong>{{ $projProtocol }}</strong></span>
                        <span>•</span>
                        <span><span class="star-gold">★</span> <strong>{{ $projRating }}</strong> ({{ $projReviews }} ulasan)</span>
                        <span>•</span>
                        <span>{{ $projViews }}x dilihat</span>
                    </div>
                </div>

                <div class="detail-header-actions">
                    <a href="{{ $githubUrl }}" target="_blank" rel="noopener noreferrer" class="btn-outline-github">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0 0 24 12c0-6.63-5.37-12-12-12z"/>
                        </svg>
                        Source Code GitHub
                    </a>

                    @auth
                        <form action="{{ Route::has('projects.toggle-save') ? route('projects.toggle-save', $projId) : url('/projects/' . $projId . '/save') }}" method="POST" style="margin:0;">
                            @csrf
                            <button type="submit" class="btn-outline-action {{ $isSaved ? 'saved' : '' }}">
                                {{ $isSaved ? '♥ Tersimpan' : '♡ Simpan' }}
                            </button>
                        </form>
                    @else
                        <a href="{{ $loginUrl }}" class="btn-outline-action">♡ Simpan</a>
                    @endauth

                    <button type="button" class="btn-outline-action" onclick="copyProjectLink(this)">
                        Bagikan Link
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. MAIN 2-COLUMN CONTENT GRID --}}
    <section class="proj-detail-main">
        <div class="container">
            <div class="detail-two-col-grid">
                {{-- KOLOM KIRI: MEDIA, TABS, DESKRIPSI, BOM, LANGKAH, GITHUB, PEMBUAT PROYEK --}}
                <div class="detail-left-column">
                    {{-- Showcase Frame --}}
                    <div class="showcase-media-card">
                        <div class="showcase-stage">
                            @if($mainImage !== '')
                                <img src="{{ $mainImage }}"
                                     alt="{{ $projTitle }}"
                                     id="mainShowcaseImg"
                                     onerror="this.style.display='none'; document.getElementById('showcaseFallback').style.display='flex';">
                            @endif

                            <div class="showcase-diagram-fallback" id="showcaseFallback" style="{{ $mainImage !== '' ? 'display: none;' : 'display: flex;' }}">
                                <div class="diagram-badge">ARSITEKTUR PROTOTIPE IOT</div>
                                <div class="diagram-flow">
                                    <div class="diag-node">
                                        <span class="diag-title">Sensor & Input</span>
                                        <small>Akuisisi Data Real-Time</small>
                                    </div>
                                    <div class="diag-arrow">⟶</div>
                                    <div class="diag-node active">
                                        <span class="diag-title">{{ $projMcu }}</span>
                                        <small>Pemrosesan & Logika Kendali</small>
                                    </div>
                                    <div class="diag-arrow">⟶</div>
                                    <div class="diag-node">
                                        <span class="diag-title">{{ $projProtocol }}</span>
                                        <small>Dashboard & Aktuator</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Strip Info Singkat di Bawah Preview --}}
                        <div class="showcase-bottom-strip">
                            <div class="strip-item">
                                <span class="strip-lbl">BOARD UTAMA</span>
                                <strong>{{ $projMcu }}</strong>
                            </div>
                            <div class="strip-item">
                                <span class="strip-lbl">KOMUNIKASI</span>
                                <strong>{{ $projProtocol }}</strong>
                            </div>
                            <div class="strip-item">
                                <span class="strip-lbl">LOKASI KIT</span>
                                <strong>{{ \Illuminate\Support\Str::limit($projLocker, 26) }}</strong>
                            </div>
                            <div class="strip-item">
                                <span class="strip-lbl">REPOSITORI</span>
                                <a href="{{ $githubUrl }}" target="_blank" rel="noopener noreferrer">Buka GitHub ↗</a>
                            </div>
                        </div>
                    </div>

                    {{-- Navigation Anchor Pills --}}
                    <div class="detail-section-nav">
                        <a href="#deskripsi-proyek" class="sec-pill active">Deskripsi Proyek</a>
                        <a href="#daftar-komponen" class="sec-pill">Komponen & Pinout</a>
                        <a href="#langkah-pengerjaan" class="sec-pill">Langkah Pengerjaan</a>
                        <a href="#kode-github" class="sec-pill">Codingan & GitHub</a>
                        <a href="#tim-perakit" class="sec-pill">Pembuat Proyek ({{ $teamMembers->count() }})</a>
                    </div>

                    {{-- SECTION A: DESKRIPSI & SPESIFIKASI PERFORMA --}}
                    <div class="detail-content-card" id="deskripsi-proyek">
                        <span class="section-kicker">RINGKASAN & ARSITEKTUR SISTEM</span>
                        <h2>Deskripsi Proyek & Cara Kerja</h2>
                        <div class="prose-description">
                            {!! nl2br(e($projFullDescription)) !!}
                        </div>

                        {{-- 3 Metric Cards --}}
                        <div class="metrics-three-grid">
                            @foreach($metrics as $m)
                                <div class="metric-box-card">
                                    <div class="metric-val">{{ $m['value'] }}</div>
                                    <div class="metric-title">{{ $m['label'] }}</div>
                                    <p>{{ $m['desc'] }}</p>
                                </div>
                            @endforeach
                        </div>

                        {{-- Highlight Callout --}}
                        <div class="lab-verified-callout">
                            <div class="callout-icon">✓</div>
                            <div>
                                <strong>Teruji & Terdokumentasi di Laboratorium IoT</strong>
                                <p>Seluruh jalur kabel, pembagi tegangan, dan library firmware telah diuji oleh tim perakit proyek sehingga aman untuk direplikasi maupun dipinjam langsung.</p>
                            </div>
                        </div>
                    </div>

                    {{-- SECTION B: DAFTAR KOMPONEN & PINOUT (BOM) --}}
                    <div class="detail-content-card" id="daftar-komponen">
                        <div class="card-header-flex">
                            <div>
                                <span class="section-kicker">BILL OF MATERIALS (BOM)</span>
                                <h2>Daftar Komponen & Konfigurasi Pin</h2>
                            </div>
                            <span class="total-bom-badge">{{ $bomItems->count() }} Modul Utama</span>
                        </div>

                        <div class="bom-table-wrapper">
                            <table class="bom-clean-table">
                                <thead>
                                    <tr>
                                        <th>Komponen / Modul</th>
                                        <th>Spesifikasi Teknis</th>
                                        <th>Koneksi Pin</th>
                                        <th>Jumlah</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bomItems as $comp)
                                        <tr>
                                            <td><strong>{{ $comp->name ?? 'Modul Komponen' }}</strong></td>
                                            <td>{{ $comp->spec ?? $comp->description ?? 'Standar Lab IoT' }}</td>
                                            <td><code>{{ $comp->pin ?? 'GPIO / I2C' }}</code></td>
                                            <td>{{ $comp->qty ?? '1 Unit' }}</td>
                                            <td>
                                                <span class="status-chip-ok">{{ $comp->status ?? 'Tersedia' }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- SECTION C: LANGKAH-LANGKAH PENGERJAAN --}}
                    <div class="detail-content-card" id="langkah-pengerjaan">
                        <span class="section-kicker">PANDUAN PERAKITAN & IMPLEMENTASI</span>
                        <h2>Langkah-Langkah Pengerjaan Proyek</h2>
                        <p class="section-lead">Ikuti tahapan berikut mulai dari perakitan perangkat keras hingga pengujian kode di board mikrokontroler.</p>

                        <div class="steps-timeline-list">
                            @foreach($buildSteps as $st)
                                <div class="timeline-step-item">
                                    <div class="step-badge-num">{{ $st['step'] ?? $loop->iteration }}</div>
                                    <div class="step-item-content">
                                        <div class="step-item-head">
                                            <h3>{{ $st['title'] }}</h3>
                                            @if(!empty($st['duration']))
                                                <span class="step-duration-tag">⏱ {{ $st['duration'] }}</span>
                                            @endif
                                        </div>
                                        <p>{{ $st['desc'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- SECTION D: CODINGAN & REPOSITORI GITHUB --}}
                    <div class="detail-content-card" id="kode-github">
                        <div class="card-header-flex">
                            <div>
                                <span class="section-kicker">SOURCE CODE & FIRMWARE</span>
                                <h2>Codingan & Repositori GitHub</h2>
                            </div>
                            <a href="{{ $githubUrl }}" target="_blank" rel="noopener noreferrer" class="btn-github-solid">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0 0 24 12c0-6.63-5.37-12-12-12z"/>
                                </svg>
                                Buka Repositori di GitHub ↗
                            </a>
                        </div>

                        <p class="section-lead">
                            Seluruh kode program (firmware mikrokontroler, skema wiring, dan konfigurasi dashboard) tersimpan rapi di GitHub agar mudah di-clone dan dikembangkan lebih lanjut.
                        </p>

                        <div class="github-repo-box">
                            <div class="repo-box-top">
                                <div class="repo-dots">
                                    <span></span><span></span><span></span>
                                </div>
                                <span class="repo-path">{{ str_replace(['https://', 'http://'], '', $githubUrl) }}</span>
                                <button type="button" class="btn-copy-clone" onclick="copyCloneCommand(this, 'git clone {{ $githubUrl }}.git')">
                                    Salin git clone
                                </button>
                            </div>
                            <pre class="repo-code-preview"><code>// Struktur Repositori & Inisialisasi Utama ({{ $projMcu }})
#include &lt;WiFi.h&gt;

const char* WIFI_SSID     = "LAB_IOT_UNSAP";
const char* WIFI_PASSWORD = "********";
const char* PROJECT_TOPIC = "unsap/iot/{{ \Illuminate\Support\Str::slug($projTitle) }}";

void setup() {
  Serial.begin(115200);
  // Inisialisasi sensor, aktuator & koneksi jaringan ({{ $projProtocol }})
  // Source code lengkap tersedia pada tautan GitHub di atas
}</code></pre>
                        </div>
                    </div>

                    {{-- SECTION E: PEMBUAT / TIM PERAKIT PROYEK (DARI DATABASE PROYEK) --}}
                    <div class="detail-content-card" id="tim-perakit">
                        <span class="section-kicker">PERAKIT & PENELITI PROYEK</span>
                        <h2>Pembuat / Anggota Perakit Proyek</h2>
                        <p class="section-lead">Prototipe proyek IoT ini dirancang, dirakit, dan diuji oleh:</p>

                        <div class="team-members-grid" style="{{ $teamMembers->count() === 1 ? 'grid-template-columns: 1fr;' : '' }}">
                            @foreach($teamMembers as $member)
                                @php
                                    $mName = $member->name ?? 'Perakit Proyek';
                                    $initials = collect(explode(' ', $mName))
                                        ->filter()
                                        ->take(2)
                                        ->map(fn ($w) => strtoupper(substr($w, 0, 1)))
                                        ->implode('');
                                @endphp
                                <div class="team-member-card">
                                    <div class="member-card-top">
                                        <div class="member-avatar">{{ $initials }}</div>
                                        <div>
                                            <h4>{{ $mName }}</h4>
                                            <span class="member-role-badge">{{ $member->role ?? 'Perakit Proyek IoT' }}</span>
                                        </div>
                                    </div>
                                    <p class="member-task">{{ $member->task ?? 'Perakitan sistem hardware dan pengujian integrasi IoT.' }}</p>
                                    <div class="member-card-foot">
                                        <span>{{ $member->nim_or_div ?? 'Mahasiswa Periset UNSAP' }}</span>
                                        @if(!empty($member->github))
                                            <a href="{{ $member->github }}" target="_blank" rel="noopener noreferrer">GitHub ↗</a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- KOLOM KANAN (STICKY SIDEBAR): KARTU PEMINJAMAN HARDWARE TANPA QR DINAMIS --}}
                <aside class="detail-right-sidebar">
                    <div class="sticky-borrow-card">
                        <div class="borrow-card-banner">
                            <div class="banner-top-row">
                                <span class="banner-eyebrow">PAKET HARDWARE LAB</span>
                                <span class="banner-stock-pill">{{ $isReady ? $projStock . ' Kit Ready' : 'Dipinjam' }}</span>
                            </div>
                            <h3>Pinjam Kit Hardware Proyek</h3>
                            <p>Ambil langsung di Smart Locker Lab melalui verifikasi QR statis petugas.</p>
                        </div>

                        <div class="borrow-card-body">
                            {{-- Pilihan Durasi Pinjam --}}
                            <div class="borrow-field">
                                <label>DURASI PEMINJAMAN</label>
                                <div class="duration-pills-grid" id="durationSelector">
                                    <button type="button" class="dur-btn" data-days="3" onclick="selectDuration(this, 3)">3 Hari</button>
                                    <button type="button" class="dur-btn active" data-days="7" onclick="selectDuration(this, 7)">7 Hari</button>
                                    <button type="button" class="dur-btn" data-days="14" onclick="selectDuration(this, 14)">14 Hari</button>
                                </div>
                            </div>

                            {{-- Lokasi Loker --}}
                            <div class="borrow-field">
                                <label>LOKASI SMART LOCKER</label>
                                <div class="locker-info-box">
                                    <span class="locker-pin-icon">📍</span>
                                    <div>
                                        <strong>{{ $projLocker }}</strong>
                                        <small>Jam Layanan Lab: 08.00 – 16.30 WIB</small>
                                    </div>
                                </div>
                            </div>

                            {{-- Info Alur QR Statis Petugas --}}
                            <div class="static-qr-notice-box">
                                <div class="notice-head">
                                    <span class="notice-icon">🪪</span>
                                    <strong>Verifikasi QR Statis Petugas Lab</strong>
                                </div>
                                <p>
                                    Pengambilan dan pengembalian kit dilakukan dengan memindai <strong>QR Statis yang tersedia di meja/loker petugas lab</strong> setelah pengajuan disetujui.
                                </p>
                            </div>

                            {{-- Tombol Aksi Utama --}}
                            <div class="borrow-cta-stack">
                                @auth
                                    @if($isReady)
                                        <a href="{{ $borrowBaseUrl }}&duration=7" id="btnProceedBorrow" class="btn-borrow-primary">
                                            Ajukan Peminjaman Kit →
                                        </a>
                                    @else
                                        <button type="button" class="btn-borrow-disabled" disabled>
                                            Kit Sedang Dipinjam
                                        </button>
                                    @endif
                                @else
                                    <a href="{{ $loginUrl }}" class="btn-borrow-primary">
                                        Masuk untuk Pinjam Kit →
                                    </a>
                                @endauth

                                <a href="{{ $githubUrl }}" target="_blank" rel="noopener noreferrer" class="btn-borrow-secondary">
                                    Lihat Kode di GitHub ↗
                                </a>

                                <a href="{{ $aiBaseUrl }}" class="btn-borrow-ai-link">
                                    ✨ Tanya Asisten AI tentang Proyek Ini
                                </a>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    {{-- 3. PROYEK TERKAIT LAINNYA --}}
    @if($relatedProjectsList->count() > 0)
        <section class="related-projects-section">
            <div class="container">
                <div class="related-header-row">
                    <div>
                        <span class="section-kicker">EKSPLORASI REFERENSI LAIN</span>
                        <h2>Proyek Terkait Lainnya</h2>
                    </div>
                    <a href="{{ url('/projects') }}" class="view-all-link">Lihat Semua Proyek →</a>
                </div>

                <div class="related-three-grid">
                    @foreach($relatedProjectsList->take(3) as $rel)
                        @php
                            $relSlug = $rel->slug ?? $rel->id;
                            $relUrl = Route::has('projects.show') ? route('projects.show', $relSlug) : url('/projects/' . $relSlug);
                            $relRawImg = trim((string) ($rel->thumbnail_url ?? $rel->image_url ?? ''));
                            $relImg = ($relRawImg !== '' && !preg_match('/^https?:\/\//i', $relRawImg))
                                ? asset(ltrim($relRawImg, '/'))
                                : $relRawImg;
                        @endphp
                        <a href="{{ $relUrl }}" class="related-card">
                            <div class="related-thumb">
                                @if($relImg !== '')
                                    <img src="{{ $relImg }}" alt="{{ $rel->title ?? $rel->name }}" onerror="this.style.display='none';">
                                @endif
                                <span class="rel-cat-tag">{{ strtoupper($rel->category ?? 'IOT PROJECT') }}</span>
                            </div>
                            <div class="related-body">
                                <h4>{{ $rel->title ?? $rel->name }}</h4>
                                <p>{{ \Illuminate\Support\Str::limit($rel->description ?? $rel->summary ?? '', 85) }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</div>

<script>
    function selectDuration(btn, days) {
        document.querySelectorAll('#durationSelector .dur-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const borrowLink = document.getElementById('btnProceedBorrow');
        if (borrowLink) {
            const url = new URL(borrowLink.href, window.location.origin);
            url.searchParams.set('duration', days);
            borrowLink.href = url.toString();
        }
    }

    function copyProjectLink(btn) {
        navigator.clipboard.writeText(window.location.href).then(() => {
            const orig = btn.innerText;
            btn.innerText = '✓ Link Tersalin';
            setTimeout(() => { btn.innerText = orig; }, 2000);
        });
    }

    function copyCloneCommand(btn, cmd) {
        navigator.clipboard.writeText(cmd).then(() => {
            const orig = btn.innerText;
            btn.innerText = '✓ Tersalin';
            setTimeout(() => { btn.innerText = orig; }, 2000);
        });
    }

    document.querySelectorAll('.detail-section-nav .sec-pill').forEach(pill => {
        pill.addEventListener('click', function () {
            document.querySelectorAll('.detail-section-nav .sec-pill').forEach(p => p.classList.remove('active'));
            this.classList.add('active');
        });
    });
</script>
@endsection