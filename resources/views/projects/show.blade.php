@extends('layouts.app')

@section('title', ($project->title ?? $project->name ?? 'Detail Proyek') . ' — IoT Project Hub')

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
    $projViews = (int) ($project->views_count ?? 0);
    $projSaves = (int) ($likeCount ?? 0);
    // Batang popularitas: dilihat dibanding proyek yang paling banyak dilihat.
    $viewPct = ($maxViews ?? 0) > 0 ? max(4, min(100, (int) round($projViews / $maxViews * 100))) : 0;
    $projLocker = $project->locker_name ?? $project->location ?? 'Lokasi tersedia pada tiket yang disetujui';
    $projStock = isset($units) ? $units->where('status', 'available')->count() : (int) ($project->stock ?? 1);
    $isReady = $projStock > 0;
    $isSaved = $isSaved ?? false;

    // Deskripsi & Latar Belakang dari database
    $projSummary = $project->summary ?? $project->description ?? 'Prototipe sistem Internet of Things berbasis mikrokontroler yang dirancang untuk pemantauan sensor secara real-time, otomasi aktuator, serta integrasi dashboard cloud yang mudah direplikasi oleh mahasiswa.';
    $projFullDescription = $project->full_description ?? $project->description ?? "Proyek ini memecahkan permasalahan pemantauan dan kendali perangkat secara manual melalui arsitektur Internet of Things (IoT) terpadu. Data dari modul sensor dibaca oleh mikrokontroler secara berkala, diproses dengan filter pembacaan untuk mengurangi noise, lalu dikirimkan ke server/cloud menggunakan protokol komunikasi ringan sehingga dapat dipantau dari jarak jauh.\n\nSeluruh paket hardware pada proyek ini telah dirakit, diuji kestabilan catu dayanya, dan dikemas dalam satu kotak kit di Smart Locker Lab agar mahasiswa dapat langsung meminjamnya untuk praktikum, penelitian, maupun pengembangan tugas akhir.";

    // URL Gambar Utama
    $rawMainImg = trim((string) ($project->thumbnail_url ?? $project->image_url ?? ''));
    $mainImage = ($rawMainImg !== '' && !preg_match('/^https?:\/\//i', $rawMainImg))
        ? asset(ltrim($rawMainImg, '/'))
        : $rawMainImg;

    // URL GitHub & Dokumentasi
    $githubUrl = $project->repo_url ?? $project->github_url ?? $project->repository_url ?? 'https://github.com/iot-project-hub';

    // URL Aksi Aman
    $loginUrl = Route::has('login') ? route('login') : url('/login');
    $borrowBaseUrl = Route::has('borrow.create')
        ? route('borrow.create', ['project' => $projId, 'duration' => 7])
        : url('/peminjaman/ajukan?project=' . $projId . '&duration=7');
    $aiBaseUrl = Route::has('ai.index')
        ? route('ai.index', ['prompt' => 'Bantu jelaskan arsitektur dan cara kerja proyek: ' . $projTitle])
        : url('/asisten-ai?prompt=' . urlencode('Bantu jelaskan arsitektur dan cara kerja proyek: ' . $projTitle));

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

    // Pembuat / Tim Perakit Proyek
    $teamMembers = collect();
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
        $authorRaw = trim((string) ($project->author_name ?? $project->creator ?? $project->author ?? ($project->user->name ?? '')));
        if ($authorRaw !== '') {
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

    if ($teamMembers->isEmpty()) {
        $teamMembers->push((object)[
            'name'       => 'Tim Riset Laboratorium IoT UNSAP',
            'role'       => 'Perakit & Pengembang Prototipe',
            'nim_or_div' => 'Laboratorium IoT • Fakultas Teknologi Informasi',
            'task'       => 'Perakitan perangkat keras, pemrograman firmware ' . $projMcu . ', dan pengujian kelayakan kit.',
            'github'     => $githubUrl,
        ]);
    }

    $relatedProjectsList = collect($relatedProjects ?? []);
@endphp

<style>
    /* ================= MODERN & UNIFIED PROJECT DETAIL PAGE ================= */
    .pdt-shell {
        --pd-primary: #2563EB;
        --pd-primary-dark: #1D4ED8;
        --pd-accent: #0EA5E9;
        --pd-ink: #0F172A;
        --pd-muted: #64748B;
        --pd-border: #E2E8F0;
        --pd-bg: #F8FAFC;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        background:
            radial-gradient(circle at 12% 8%, rgba(37, 99, 235, 0.08), transparent 38%),
            radial-gradient(circle at 88% 85%, rgba(14, 165, 233, 0.08), transparent 42%),
            var(--pd-bg);
        color: var(--pd-ink);
        padding-top: 28px;
        min-height: calc(100vh - 72px);
    }

    .pdt-wrap {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
    }

    /* Breadcrumb di luar banner (identik dengan Checkout) */
    .pdt-breadcrumb {
        display: inline-flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--pd-muted);
        margin-bottom: 18px;
    }

    .pdt-breadcrumb a {
        color: var(--pd-muted);
        text-decoration: none;
        transition: color 0.18s ease;
    }

    .pdt-breadcrumb a:hover {
        color: var(--pd-primary);
    }

    .pdt-breadcrumb .current {
        color: var(--pd-primary);
        font-weight: 700;
    }

    /* 1. HERO HEADER CARD ROUNDED (identik dengan .chk-hero) */
    .pdt-hero-card {
        position: relative;
        overflow: hidden;
        background: linear-gradient(145deg, #091126 0%, #132554 58%, #1E3A8A 100%);
        border-radius: 28px;
        padding: 34px 38px;
        color: #FFFFFF;
        margin-bottom: 26px;
        box-shadow: 0 22px 52px -18px rgba(15, 23, 42, 0.26);
    }

    .pdt-hero-card::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(147, 197, 253, 0.16) 1.2px, transparent 1.2px);
        background-size: 22px 22px;
        pointer-events: none;
    }

    .pdt-hero-card::after {
        content: "";
        position: absolute;
        width: 320px;
        height: 320px;
        right: -70px;
        bottom: -90px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(14, 165, 233, 0.28), transparent 70%);
        pointer-events: none;
    }

    .pdt-hero-inner {
        position: relative;
        z-index: 2;
    }

    /* Top Badges */
    .pdt-badges {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
    }

    .pdt-badge-cat {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 5px 13px;
        border-radius: 999px;
        background: rgba(56, 189, 248, 0.16);
        border: 1px solid rgba(56, 189, 248, 0.35);
        color: #7DD3FC;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.05em;
    }

    .pdt-badge-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 5px 13px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
    }

    .pdt-badge-status.ready {
        background: rgba(16, 185, 129, 0.18);
        border: 1px solid rgba(52, 211, 153, 0.4);
        color: #6EE7B7;
    }

    .pdt-badge-status.busy {
        background: rgba(245, 158, 11, 0.18);
        border: 1px solid rgba(251, 191, 36, 0.4);
        color: #FCD34D;
    }

    .pdt-pulse {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
        animation: pdtPulse 2s infinite;
    }

    @keyframes pdtPulse {
        0%, 100% { transform: scale(0.95); opacity: 0.9; }
        50% { transform: scale(1.22); opacity: 1; }
    }

    .pdt-badge-diff {
        display: inline-flex;
        align-items: center;
        padding: 5px 12px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.15);
        color: #CBD5E1;
        font-size: 11.5px;
        font-weight: 700;
    }

    /* Title & Actions Row */
    .pdt-title-row {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: flex-end;
        gap: 20px;
    }

    .pdt-title-block {
        max-width: 720px;
    }

    .pdt-title-block h1 {
        font-size: clamp(1.65rem, 2.9vw, 2.25rem);
        font-weight: 800;
        letter-spacing: -0.025em;
        line-height: 1.18;
        color: #FFFFFF;
        margin: 0 0 10px;
    }

    .pdt-sub-stats {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        font-size: 13.5px;
        color: #CBD5E1;
    }

    .pdt-sub-stats strong {
        color: #FFFFFF;
        font-weight: 700;
    }

    .pdt-statstrip { display: flex; flex-wrap: wrap; gap: 4px 18px; margin-top: 12px; }
    .pdt-stat { display: flex; align-items: center; gap: 6px; color: #94A3B8; }
    .pdt-stat-ico { display: grid; place-items: center; }
    .pdt-stat-ico svg { width: 15px; height: 15px; }
    .pdt-stat-txt { display: flex; align-items: baseline; gap: 5px; }
    .pdt-stat-txt strong { font-size: 14px; font-weight: 700; color: #E2E8F0; font-variant-numeric: tabular-nums; }
    .pdt-stat-txt small { font-size: 13px; color: #94A3B8; font-weight: 500; }
    .pdt-meter { display: none; }

    .pdt-header-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }

    .pdt-btn-gh {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        height: 41px;
        padding: 0 16px;
        border-radius: 12px;
        background: #FFFFFF;
        color: #0F172A;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 8px 20px -6px rgba(0, 0, 0, 0.25);
        transition: all 0.2s ease;
    }

    .pdt-btn-gh:hover {
        background: #EFF6FF;
        color: var(--pd-primary);
        transform: translateY(-1px);
    }

    .pdt-btn-glass {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        height: 41px;
        padding: 0 15px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.18);
        color: #F8FAFC;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .pdt-btn-glass:hover {
        background: rgba(255, 255, 255, 0.16);
        border-color: rgba(255, 255, 255, 0.35);
    }

    .pdt-btn-glass.saved {
        background: rgba(244, 63, 94, 0.18);
        border-color: rgba(251, 113, 133, 0.45);
        color: #FDA4AF;
    }

    /* 2. MAIN 2-COLUMN BODY */
    .pdt-main {
        padding: 0 0 64px;
    }

    .pdt-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.62fr) 365px;
        gap: 28px;
        align-items: start;
    }

    .pdt-left-col {
        display: grid;
        gap: 22px;
        min-width: 0;
    }

    /* Showcase Media Card */
    .pdt-showcase {
        background: #FFFFFF;
        border: 1px solid var(--pd-border);
        border-radius: 26px;
        overflow: hidden;
        box-shadow: 0 14px 36px -18px rgba(15, 23, 42, 0.1);
    }

    .pdt-stage {
        position: relative;
        min-height: 330px;
        max-height: 430px;
        background: linear-gradient(145deg, #091126 0%, #132554 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .pdt-stage img {
        width: 100%;
        height: 390px;
        object-fit: cover;
        display: block;
    }

    .pdt-diagram-fallback {
        width: 100%;
        padding: 48px 28px;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: #FFFFFF;
        background-image: radial-gradient(rgba(147, 197, 253, 0.16) 1.2px, transparent 1.2px);
        background-size: 20px 20px;
    }

    .pdt-diag-badge {
        padding: 5px 13px;
        border-radius: 999px;
        background: rgba(56, 189, 248, 0.16);
        border: 1px solid rgba(56, 189, 248, 0.35);
        color: #7DD3FC;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.06em;
        margin-bottom: 24px;
    }

    .pdt-diag-flow {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 14px;
    }

    .pdt-diag-node {
        padding: 16px 20px;
        border-radius: 16px;
        background: rgba(255, 255, 255, 0.07);
        border: 1px solid rgba(255, 255, 255, 0.15);
        min-width: 165px;
    }

    .pdt-diag-node.active {
        background: rgba(37, 99, 235, 0.28);
        border-color: #60A5FA;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
    }

    .pdt-diag-title {
        display: block;
        font-size: 14px;
        font-weight: 800;
        color: #FFFFFF;
        margin-bottom: 3px;
    }

    .pdt-diag-node small {
        font-size: 11.5px;
        color: #94A3B8;
    }

    .pdt-diag-arrow {
        color: #38BDF8;
        font-size: 18px;
        font-weight: 800;
    }

    .pdt-strip {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        border-top: 1px solid var(--pd-border);
        background: #FFFFFF;
    }

    .pdt-strip-item {
        padding: 15px 18px;
        border-right: 1px solid #F1F5F9;
    }

    .pdt-strip-item:last-child {
        border-right: none;
    }

    .pdt-strip-lbl {
        display: block;
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: 0.06em;
        color: var(--pd-muted);
        margin-bottom: 4px;
    }

    .pdt-strip-item strong {
        font-size: 13px;
        font-weight: 800;
        color: var(--pd-ink);
    }

    .pdt-strip-item a {
        font-size: 13px;
        font-weight: 700;
        color: var(--pd-primary);
        text-decoration: none;
    }

    .pdt-strip-item a:hover {
        text-decoration: underline;
    }

    /* Section Anchor Navigation Pills */
    .pdt-nav-pills {
        position: sticky;
        top: 76px;
        z-index: 15;
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        padding: 10px 12px;
        background: rgba(255, 255, 255, 0.92);
        backdrop-filter: blur(10px);
        border: 1px solid var(--pd-border);
        border-radius: 18px;
        box-shadow: 0 8px 24px -14px rgba(15, 23, 42, 0.08);
    }

    .pdt-pill {
        padding: 8px 14px;
        border-radius: 11px;
        font-size: 12.5px;
        font-weight: 700;
        color: var(--pd-muted);
        text-decoration: none;
        transition: all 0.18s ease;
    }

    .pdt-pill:hover {
        color: var(--pd-primary);
        background: #EFF6FF;
    }

    .pdt-pill.active {
        background: var(--pd-primary);
        color: #FFFFFF;
        box-shadow: 0 6px 14px -4px rgba(37, 99, 235, 0.45);
    }

    /* Content Cards */
    .pdt-card {
        background: #FFFFFF;
        border: 1px solid var(--pd-border);
        border-radius: 26px;
        padding: 30px 32px;
        box-shadow: 0 10px 28px -16px rgba(15, 23, 42, 0.06);
        scroll-margin-top: 140px;
    }

    .pdt-kicker {
        display: inline-block;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.07em;
        text-transform: uppercase;
        color: var(--pd-primary);
        margin-bottom: 6px;
    }

    .pdt-card h2 {
        font-size: 1.4rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--pd-ink);
        margin: 0 0 14px;
    }

    .pdt-lead {
        font-size: 14px;
        line-height: 1.65;
        color: var(--pd-muted);
        margin: 0 0 20px;
    }

    .pdt-card-head-flex {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 16px;
    }

    .pdt-card-head-flex h2 {
        margin-bottom: 0;
    }

    /* Prose */
    .pdt-prose {
        font-size: 14.5px;
        line-height: 1.75;
        color: #334155;
        margin-bottom: 24px;
    }

    /* Metrics Grid */
    .pdt-metrics {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
        margin-bottom: 22px;
    }

    .pdt-metric-box {
        background: #F8FAFC;
        border: 1px solid var(--pd-border);
        border-radius: 18px;
        padding: 18px;
    }

    .pdt-metric-val {
        font-size: 1.35rem;
        font-weight: 800;
        color: var(--pd-primary);
        margin-bottom: 4px;
    }

    .pdt-metric-title {
        font-size: 13px;
        font-weight: 800;
        color: var(--pd-ink);
        margin-bottom: 5px;
    }

    .pdt-metric-box p {
        font-size: 12px;
        line-height: 1.55;
        color: var(--pd-muted);
        margin: 0;
    }

    /* Callout */
    .pdt-callout {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 16px 18px;
        border-radius: 16px;
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        color: #065F46;
    }

    .pdt-callout-ico {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        background: #10B981;
        color: #FFFFFF;
        font-weight: 800;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .pdt-callout strong {
        display: block;
        font-size: 13.5px;
        font-weight: 800;
        margin-bottom: 3px;
    }

    .pdt-callout p {
        font-size: 12.8px;
        line-height: 1.55;
        margin: 0;
        color: #047857;
    }

    /* BOM Table */
    .pdt-bom-badge {
        padding: 6px 13px;
        border-radius: 999px;
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        color: var(--pd-primary);
        font-size: 12px;
        font-weight: 800;
    }

    .pdt-table-wrap {
        overflow-x: auto;
        border: 1px solid var(--pd-border);
        border-radius: 16px;
    }

    .pdt-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        text-align: left;
    }

    .pdt-table thead {
        background: #F8FAFC;
        border-bottom: 1px solid var(--pd-border);
    }

    .pdt-table th {
        padding: 13px 16px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: var(--pd-muted);
    }

    .pdt-table td {
        padding: 14px 16px;
        border-bottom: 1px solid #F1F5F9;
        color: #334155;
        vertical-align: middle;
    }

    .pdt-table tr:last-child td {
        border-bottom: none;
    }

    .pdt-table strong {
        color: var(--pd-ink);
        font-weight: 700;
    }

    .pdt-table code {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 11.5px;
        background: #F1F5F9;
        border: 1px solid #E2E8F0;
        padding: 3px 8px;
        border-radius: 6px;
        color: #0F172A;
    }

    .pdt-chip-ok {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 999px;
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        color: #059669;
        font-size: 11.5px;
        font-weight: 700;
    }

    /* Steps Timeline */
    .pdt-steps {
        display: grid;
        gap: 16px;
    }

    .pdt-step-item {
        display: grid;
        grid-template-columns: 42px 1fr;
        gap: 16px;
        padding: 18px 20px;
        border-radius: 18px;
        background: #F8FAFC;
        border: 1px solid var(--pd-border);
    }

    .pdt-step-num {
        width: 42px;
        height: 42px;
        border-radius: 13px;
        background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
        color: #FFFFFF;
        font-size: 13.5px;
        font-weight: 800;
        display: grid;
        place-items: center;
    }

    .pdt-step-head {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-bottom: 6px;
    }

    .pdt-step-head h3 {
        font-size: 15px;
        font-weight: 800;
        color: var(--pd-ink);
        margin: 0;
    }

    .pdt-step-dur {
        font-size: 11.5px;
        font-weight: 700;
        color: var(--pd-primary);
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        padding: 3px 10px;
        border-radius: 999px;
    }

    .pdt-step-item p {
        font-size: 13.5px;
        line-height: 1.6;
        color: #475569;
        margin: 0;
    }

    /* GitHub Repo Box */
    .pdt-btn-gh-dark {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        height: 40px;
        padding: 0 16px;
        border-radius: 11px;
        background: #0F172A;
        color: #FFFFFF;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .pdt-btn-gh-dark:hover {
        background: var(--pd-primary);
    }

    .pdt-repo-box {
        border-radius: 18px;
        overflow: hidden;
        background: #0B1222;
        border: 1px solid #1E293B;
    }

    .pdt-repo-top {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 12px 16px;
        background: #111B33;
        border-bottom: 1px solid #1E293B;
    }

    .pdt-repo-dots {
        display: inline-flex;
        gap: 6px;
    }

    .pdt-repo-dots span {
        width: 10px;
        height: 10px;
        border-radius: 50%;
    }

    .pdt-repo-dots span:nth-child(1) { background: #EF4444; }
    .pdt-repo-dots span:nth-child(2) { background: #F59E0B; }
    .pdt-repo-dots span:nth-child(3) { background: #10B981; }

    .pdt-repo-path {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 12px;
        color: #94A3B8;
        word-break: break-all;
    }

    .pdt-copy-clone {
        padding: 6px 12px;
        border-radius: 8px;
        border: 1px solid #334155;
        background: rgba(255, 255, 255, 0.06);
        color: #E2E8F0;
        font-family: inherit;
        font-size: 11.5px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.18s ease;
    }

    .pdt-copy-clone:hover {
        background: var(--pd-primary);
        border-color: var(--pd-primary);
        color: #FFFFFF;
    }

    .pdt-code-pre {
        margin: 0;
        padding: 20px;
        overflow-x: auto;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 12.5px;
        line-height: 1.65;
        color: #E2E8F0;
    }

    /* Team Members Grid */
    .pdt-team-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }

    .pdt-member-card {
        padding: 20px;
        border-radius: 18px;
        background: #F8FAFC;
        border: 1px solid var(--pd-border);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .pdt-member-top {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-bottom: 12px;
    }

    .pdt-avatar {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        background: linear-gradient(135deg, #2563EB 0%, #0EA5E9 100%);
        color: #FFFFFF;
        font-size: 15px;
        font-weight: 800;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .pdt-member-top h4 {
        font-size: 15px;
        font-weight: 800;
        color: var(--pd-ink);
        margin: 0 0 3px;
    }

    .pdt-member-role {
        display: inline-block;
        font-size: 11.5px;
        font-weight: 700;
        color: var(--pd-primary);
        background: #EFF6FF;
        padding: 2px 9px;
        border-radius: 6px;
    }

    .pdt-member-task {
        font-size: 13px;
        line-height: 1.55;
        color: #475569;
        margin: 0 0 14px;
    }

    .pdt-member-foot {
        padding-top: 12px;
        border-top: 1px solid #E2E8F0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 12px;
        font-weight: 600;
        color: var(--pd-muted);
    }

    .pdt-member-foot a {
        color: var(--pd-primary);
        font-weight: 700;
        text-decoration: none;
    }

    /* 3. STICKY SIDEBAR BORROW CARD */
    .pdt-sidebar {
        position: sticky;
        top: 84px;
    }

    .pdt-borrow-card {
        background: #FFFFFF;
        border: 1px solid var(--pd-border);
        border-radius: 26px;
        overflow: hidden;
        box-shadow: 0 22px 50px -18px rgba(15, 23, 42, 0.14);
    }

    .pdt-borrow-banner {
        position: relative;
        overflow: hidden;
        background: linear-gradient(145deg, #091126 0%, #132554 58%, #1E3A8A 100%);
        padding: 24px 24px 22px;
        color: #FFFFFF;
    }

    .pdt-borrow-banner::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(147, 197, 253, 0.16) 1.2px, transparent 1.2px);
        background-size: 18px 18px;
        pointer-events: none;
    }

    .pdt-banner-top {
        position: relative;
        z-index: 2;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
    }

    .pdt-banner-eyebrow {
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: 0.07em;
        color: #7DD3FC;
    }

    .pdt-stock-pill {
        padding: 4px 10px;
        border-radius: 999px;
        background: rgba(16, 185, 129, 0.2);
        border: 1px solid rgba(52, 211, 153, 0.4);
        color: #6EE7B7;
        font-size: 11px;
        font-weight: 800;
    }

    .pdt-stock-pill.empty {
        background: rgba(245, 158, 11, 0.2);
        border-color: rgba(251, 191, 36, 0.4);
        color: #FCD34D;
    }

    .pdt-borrow-banner h3 {
        position: relative;
        z-index: 2;
        font-size: 1.25rem;
        font-weight: 800;
        margin: 0 0 5px;
        color: #FFFFFF;
    }

    .pdt-borrow-banner p {
        position: relative;
        z-index: 2;
        font-size: 12.5px;
        color: #CBD5E1;
        margin: 0;
    }

    .pdt-borrow-body {
        padding: 22px 24px 24px;
    }

    .pdt-field {
        margin-bottom: 18px;
    }

    .pdt-field label {
        display: block;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.06em;
        color: var(--pd-muted);
        margin-bottom: 8px;
    }

    .pdt-dur-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
    }

    .pdt-dur-btn {
        height: 40px;
        border-radius: 11px;
        border: 1.5px solid var(--pd-border);
        background: #F8FAFC;
        color: var(--pd-ink);
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.18s ease;
    }

    .pdt-dur-btn:hover {
        border-color: #93C5FD;
        background: #EFF6FF;
    }

    .pdt-dur-btn.active {
        border-color: var(--pd-primary);
        background: #EFF6FF;
        color: var(--pd-primary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .pdt-locker-box {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 13px 14px;
        border-radius: 14px;
        background: #F8FAFC;
        border: 1px solid var(--pd-border);
    }

    .pdt-locker-ico {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: #EFF6FF;
        color: var(--pd-primary);
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .pdt-locker-box strong {
        display: block;
        font-size: 13px;
        font-weight: 800;
        color: var(--pd-ink);
        margin-bottom: 2px;
    }

    .pdt-locker-box small {
        display: block;
        font-size: 11.5px;
        color: var(--pd-muted);
    }

    .pdt-qr-notice {
        padding: 14px 15px;
        border-radius: 15px;
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        margin-bottom: 20px;
    }

    .pdt-qr-notice-head {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #1E40AF;
        font-size: 13px;
        font-weight: 800;
        margin-bottom: 4px;
    }

    .pdt-qr-notice p {
        font-size: 12.2px;
        line-height: 1.55;
        color: #1E3A8A;
        margin: 0;
    }

    .pdt-cta-stack {
        display: grid;
        gap: 10px;
    }

    .pdt-btn-primary {
        width: 100%;
        height: 47px;
        border: none;
        border-radius: 13px;
        background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
        color: #FFFFFF;
        font-family: inherit;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 12px 24px -6px rgba(37, 99, 235, 0.45);
        transition: all 0.2s ease;
    }

    .pdt-btn-primary:hover {
        background: linear-gradient(135deg, #1D4ED8 0%, #0EA5E9 100%);
        transform: translateY(-2px);
    }

    .pdt-btn-disabled {
        width: 100%;
        height: 47px;
        border: none;
        border-radius: 13px;
        background: #E2E8F0;
        color: #64748B;
        font-family: inherit;
        font-size: 13.5px;
        font-weight: 700;
        cursor: not-allowed;
    }

    .pdt-btn-secondary {
        width: 100%;
        height: 43px;
        border-radius: 12px;
        background: #FFFFFF;
        border: 1px solid #CBD5E1;
        color: var(--pd-ink);
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        transition: all 0.18s ease;
    }

    .pdt-btn-secondary:hover {
        border-color: #93C5FD;
        color: var(--pd-primary);
        background: #EFF6FF;
    }

    .pdt-btn-ai {
        width: 100%;
        height: 42px;
        border-radius: 12px;
        background: linear-gradient(135deg, #F0F9FF 0%, #E0F2FE 100%);
        border: 1px solid #BAE6FD;
        color: #0369A1;
        font-size: 12.8px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: all 0.18s ease;
    }

    .pdt-btn-ai:hover {
        border-color: #38BDF8;
        background: #E0F2FE;
    }

    /* 4. RELATED PROJECTS */
    .pdt-related {
        padding: 44px 0 68px;
        border-top: 1px solid var(--pd-border);
        background: #FFFFFF;
    }

    .pdt-related-head {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: flex-end;
        gap: 12px;
        margin-bottom: 24px;
    }

    .pdt-related-head h2 {
        font-size: 1.55rem;
        font-weight: 800;
        margin: 4px 0 0;
    }

    .pdt-view-all {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--pd-primary);
        text-decoration: none;
    }

    .pdt-view-all:hover {
        text-decoration: underline;
    }

    .pdt-related-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .pdt-rel-card {
        display: flex;
        flex-direction: column;
        border: 1px solid var(--pd-border);
        border-radius: 20px;
        overflow: hidden;
        background: #FFFFFF;
        text-decoration: none;
        transition: all 0.22s ease;
    }

    .pdt-rel-card:hover {
        transform: translateY(-4px);
        border-color: #93C5FD;
        box-shadow: 0 18px 36px -16px rgba(37, 99, 235, 0.18);
    }

    .pdt-rel-thumb {
        position: relative;
        height: 165px;
        background: linear-gradient(135deg, #0F172A, #1E3A8A);
    }

    .pdt-rel-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .pdt-rel-cat {
        position: absolute;
        top: 11px;
        left: 11px;
        padding: 4px 10px;
        border-radius: 7px;
        background: rgba(9, 17, 38, 0.78);
        color: #7DD3FC;
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: 0.05em;
    }

    .pdt-rel-body {
        padding: 18px 20px;
    }

    .pdt-rel-body h4 {
        font-size: 15.5px;
        font-weight: 800;
        color: var(--pd-ink);
        margin: 0 0 6px;
    }

    .pdt-rel-body p {
        font-size: 13px;
        line-height: 1.55;
        color: var(--pd-muted);
        margin: 0;
    }

    /* Responsive */
    @media (max-width: 980px) {
        .pdt-grid {
            grid-template-columns: 1fr;
        }

        .pdt-sidebar {
            position: static;
        }
    }

    @media (max-width: 680px) {
        .pdt-hero-card {
            padding: 26px 22px;
            border-radius: 22px;
        }

        .pdt-strip {
            grid-template-columns: repeat(2, 1fr);
        }

        .pdt-strip-item:nth-child(2) {
            border-right: none;
        }

        .pdt-strip-item:nth-child(1),
        .pdt-strip-item:nth-child(2) {
            border-bottom: 1px solid #F1F5F9;
        }

        .pdt-metrics,
        .pdt-team-grid,
        .pdt-related-grid {
            grid-template-columns: 1fr;
        }

        .pdt-card {
            padding: 24px 20px;
            border-radius: 22px;
        }
    }

    /* Sawangun Responsive Polish */
    @media (max-width: 640px) {
        .pdt-actions, .pdt-hero-actions, .pdt-cta-group { flex-direction: column !important; align-items: stretch !important; }
        .pdt-actions > a, .pdt-actions > button, .pdt-hero-actions > a, .pdt-hero-actions > button { width: 100% !important; justify-content: center !important; }
    }

</style>

<div class="pdt-shell">
    {{-- 1. BREADCRUMB + HERO CARD ROUNDED --}}
    <div class="pdt-wrap">
        <nav class="pdt-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ url('/') }}">Beranda</a>
            <span>/</span>
            <a href="{{ url('/projects') }}">Jelajahi Project</a>
            <span>/</span>
            <span class="current">{{ \Illuminate\Support\Str::limit($projTitle, 45) }}</span>
        </nav>

        <header class="pdt-hero-card">
            <div class="pdt-hero-inner">
                <div class="pdt-badges">
                    <span class="pdt-badge-cat">{{ strtoupper($projCategory) }}</span>
                    <span class="pdt-badge-status {{ $isReady ? 'ready' : 'busy' }}">
                        <span class="pdt-pulse"></span>
                        <span>{{ $isReady ? 'Tersedia di Smart Locker Lab' : 'Sedang Dipinjam' }}</span>
                    </span>
                    <span class="pdt-badge-diff">Tingkat: {{ $projDifficulty }}</span>
                </div>

                <div class="pdt-title-row">
                    <div class="pdt-title-block">
                        <h1>{{ $projTitle }}</h1>
                        <div class="pdt-sub-stats">
                            <span><strong>{{ $projMcu }}</strong></span>
                            <span>•</span>
                            <span>Protokol: <strong>{{ $projProtocol }}</strong></span>
                        </div>

                        <div class="pdt-statstrip">
                            <div class="pdt-stat pdt-stat--save">
                                <span class="pdt-stat-ico"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg></span>
                                <span class="pdt-stat-txt"><strong data-save-count="{{ $projId }}">{{ number_format($projSaves, 0, ',', '.') }}</strong><small>Disimpan</small></span>
                            </div>
                            <div class="pdt-stat pdt-stat--view">
                                <span class="pdt-stat-ico"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg></span>
                                <span class="pdt-stat-txt">
                                    <strong>{{ number_format($projViews, 0, ',', '.') }}</strong><small>Dilihat</small>
                                    <span class="pdt-meter" title="Popularitas dibanding proyek lain"><i style="width: {{ $viewPct }}%"></i></span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="pdt-header-actions">
                        <a href="{{ $githubUrl }}" target="_blank" rel="noopener noreferrer" class="pdt-btn-gh">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0 0 24 12c0-6.63-5.37-12-12-12z"/>
                            </svg>
                            <span>Source Code GitHub</span>
                        </a>

                        @auth
                            <form action="{{ route('projects.like', $projId) }}" method="POST" style="margin:0;" data-save-form data-project-id="{{ $projId }}">
                                @csrf
                                <button type="submit" data-save-btn aria-pressed="{{ $isSaved ? 'true' : 'false' }}" class="pdt-btn-glass {{ $isSaved ? 'saved is-saved' : '' }}">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                                    <span data-save-label>{{ $isSaved ? 'Tersimpan' : 'Simpan' }}</span>
                                </button>
                            </form>
                        @else
                            <a href="{{ $loginUrl }}" class="pdt-btn-glass">♡ Simpan</a>
                        @endauth

                        <button type="button" class="pdt-btn-glass" onclick="copyProjectLink(this)">
                            Bagikan Link
                        </button>
                    </div>
                </div>
            </div>
        </header>
    </div>

    {{-- 2. MAIN 2-COLUMN CONTENT GRID --}}
    <section class="pdt-main">
        <div class="pdt-wrap">
            <div class="pdt-grid">
                {{-- KOLOM KIRI --}}
                <div class="pdt-left-col">
                    {{-- Showcase Frame --}}
                    <div class="pdt-showcase">
                        <div class="pdt-stage">
                            @if($mainImage !== '')
                                <img src="{{ $mainImage }}"
                                     alt="{{ $projTitle }}"
                                     id="mainShowcaseImg"
                                     onerror="this.style.display='none'; document.getElementById('showcaseFallback').style.display='flex';">
                            @endif

                            <div class="pdt-diagram-fallback" id="showcaseFallback" style="{{ $mainImage !== '' ? 'display: none;' : 'display: flex;' }}">
                                <div class="pdt-diag-badge">ARSITEKTUR PROTOTIPE IOT</div>
                                <div class="pdt-diag-flow">
                                    <div class="pdt-diag-node">
                                        <span class="pdt-diag-title">Sensor &amp; Input</span>
                                        <small>Akuisisi Data Real-Time</small>
                                    </div>
                                    <div class="pdt-diag-arrow">⟶</div>
                                    <div class="pdt-diag-node active">
                                        <span class="pdt-diag-title">{{ $projMcu }}</span>
                                        <small>Pemrosesan &amp; Logika Kendali</small>
                                    </div>
                                    <div class="pdt-diag-arrow">⟶</div>
                                    <div class="pdt-diag-node">
                                        <span class="pdt-diag-title">{{ $projProtocol }}</span>
                                        <small>Dashboard &amp; Aktuator</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="pdt-strip">
                            <div class="pdt-strip-item">
                                <span class="pdt-strip-lbl">BOARD UTAMA</span>
                                <strong>{{ $projMcu }}</strong>
                            </div>
                            <div class="pdt-strip-item">
                                <span class="pdt-strip-lbl">KOMUNIKASI</span>
                                <strong>{{ $projProtocol }}</strong>
                            </div>
                            <div class="pdt-strip-item">
                                <span class="pdt-strip-lbl">LOKASI KIT</span>
                                <strong>{{ \Illuminate\Support\Str::limit($projLocker, 26) }}</strong>
                            </div>
                            <div class="pdt-strip-item">
                                <span class="pdt-strip-lbl">REPOSITORI</span>
                                <a class="sw-ico-link" href="{{ $githubUrl }}" target="_blank" rel="noopener noreferrer"><span>Buka GitHub</span><svg class="sw-ico-inline" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg></a>
                            </div>
                        </div>
                    </div>

                    {{-- Navigation Anchor Pills --}}
                    <nav class="pdt-nav-pills" aria-label="Navigasi Bagian Proyek">
                        <a href="#deskripsi-proyek" class="pdt-pill active">Deskripsi Proyek</a>
                        <a href="#daftar-komponen" class="pdt-pill">Komponen &amp; Pinout</a>
                        <a href="#langkah-pengerjaan" class="pdt-pill">Langkah Pengerjaan</a>
                        <a href="#kode-github" class="pdt-pill">Codingan &amp; GitHub</a>
                        <a href="#tim-perakit" class="pdt-pill">Pembuat Proyek ({{ $teamMembers->count() }})</a>
                    </nav>

                    {{-- SECTION A: DESKRIPSI --}}
                    <div class="pdt-card" id="deskripsi-proyek">
                        <span class="pdt-kicker">RINGKASAN &amp; ARSITEKTUR SISTEM</span>
                        <h2>Deskripsi Proyek &amp; Cara Kerja</h2>
                        <div class="pdt-prose">
                            {!! nl2br(e($projFullDescription)) !!}
                        </div>

                        <div class="pdt-metrics">
                            @foreach($metrics as $m)
                                <div class="pdt-metric-box">
                                    <div class="pdt-metric-val">{{ $m['value'] }}</div>
                                    <div class="pdt-metric-title">{{ $m['label'] }}</div>
                                    <p>{{ $m['desc'] }}</p>
                                </div>
                            @endforeach
                        </div>

                        <div class="pdt-callout">
                            <div class="pdt-callout-ico">✓</div>
                            <div>
                                <strong>Teruji &amp; Terdokumentasi di Laboratorium IoT</strong>
                                <p>Seluruh jalur kabel, pembagi tegangan, dan library firmware telah diuji oleh tim perakit proyek sehingga aman untuk direplikasi maupun dipinjam langsung.</p>
                            </div>
                        </div>
                    </div>

                    {{-- SECTION B: BOM --}}
                    <div class="pdt-card" id="daftar-komponen">
                        <div class="pdt-card-head-flex">
                            <div>
                                <span class="pdt-kicker">BILL OF MATERIALS (BOM)</span>
                                <h2>Daftar Komponen &amp; Konfigurasi Pin</h2>
                            </div>
                            <span class="pdt-bom-badge">{{ $bomItems->count() }} Modul Utama</span>
                        </div>

                        <div class="pdt-table-wrap">
                            <table class="pdt-table">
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
                                            <td><span class="pdt-chip-ok">{{ $comp->status ?? 'Tersedia' }}</span></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- SECTION C: LANGKAH PENGERJAAN --}}
                    <div class="pdt-card" id="langkah-pengerjaan">
                        <span class="pdt-kicker">PANDUAN PERAKITAN &amp; IMPLEMENTASI</span>
                        <h2>Langkah-Langkah Pengerjaan Proyek</h2>
                        <p class="pdt-lead">Ikuti tahapan berikut mulai dari perakitan perangkat keras hingga pengujian kode di board mikrokontroler.</p>

                        <div class="pdt-steps">
                            @foreach($buildSteps as $st)
                                <div class="pdt-step-item">
                                    <div class="pdt-step-num">{{ $st['step'] ?? str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
                                    <div>
                                        <div class="pdt-step-head">
                                            <h3>{{ $st['title'] }}</h3>
                                            @if(!empty($st['duration']))
                                                <span class="pdt-step-dur">⏱ {{ $st['duration'] }}</span>
                                            @endif
                                        </div>
                                        <p>{{ $st['desc'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- SECTION D: GITHUB --}}
                    <div class="pdt-card" id="kode-github">
                        <div class="pdt-card-head-flex">
                            <div>
                                <span class="pdt-kicker">SOURCE CODE &amp; FIRMWARE</span>
                                <h2>Codingan &amp; Repositori GitHub</h2>
                            </div>
                            <a href="{{ $githubUrl }}" target="_blank" rel="noopener noreferrer" class="pdt-btn-gh-dark">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0 0 24 12c0-6.63-5.37-12-12-12z"/>
                                </svg>
                                <span>Buka Repositori di GitHub</span>
                            </a>
                        </div>

                        <p class="pdt-lead">
                            Seluruh kode program (firmware mikrokontroler, skema wiring, dan konfigurasi dashboard) tersimpan rapi di GitHub agar mudah di-clone dan dikembangkan lebih lanjut.
                        </p>

                        <div class="pdt-repo-box">
                            <div class="pdt-repo-top">
                                <div class="pdt-repo-dots">
                                    <span></span><span></span><span></span>
                                </div>
                                <span class="pdt-repo-path">{{ str_replace(['https://', 'http://'], '', $githubUrl) }}</span>
                                <button type="button" class="pdt-copy-clone" onclick="copyCloneCommand(this, 'git clone {{ $githubUrl }}.git')">
                                    Salin git clone
                                </button>
                            </div>
                            <pre class="pdt-code-pre"><code>// Struktur Repositori &amp; Inisialisasi Utama ({{ $projMcu }})
#include &lt;WiFi.h&gt;

const char* WIFI_SSID     = "LAB_IOT_UNSAP";
const char* WIFI_PASSWORD = "********";
const char* PROJECT_TOPIC = "unsap/iot/{{ \Illuminate\Support\Str::slug($projTitle) }}";

void setup() {
  Serial.begin(115200);
  // Inisialisasi sensor, aktuator &amp; koneksi jaringan ({{ $projProtocol }})
  // Source code lengkap tersedia pada tautan GitHub di atas
}</code></pre>
                        </div>
                    </div>

                    {{-- SECTION E: PEMBUAT PROYEK --}}
                    <div class="pdt-card" id="tim-perakit">
                        <span class="pdt-kicker">PERAKIT &amp; PENELITI PROYEK</span>
                        <h2>Pembuat / Anggota Perakit Proyek</h2>
                        <p class="pdt-lead">Prototipe proyek IoT ini dirancang, dirakit, dan diuji oleh:</p>

                        <div class="pdt-team-grid" style="{{ $teamMembers->count() === 1 ? 'grid-template-columns: 1fr;' : '' }}">
                            @foreach($teamMembers as $member)
                                @php
                                    $mName = $member->name ?? 'Perakit Proyek';
                                    $initials = collect(explode(' ', $mName))
                                        ->filter()
                                        ->take(2)
                                        ->map(fn ($w) => strtoupper(substr($w, 0, 1)))
                                        ->implode('');
                                @endphp
                                <div class="pdt-member-card">
                                    <div>
                                        <div class="pdt-member-top">
                                            <div class="pdt-avatar">{{ $initials }}</div>
                                            <div>
                                                <h4>{{ $mName }}</h4>
                                                <span class="pdt-member-role">{{ $member->role ?? 'Perakit Proyek IoT' }}</span>
                                            </div>
                                        </div>
                                        <p class="pdt-member-task">{{ $member->task ?? 'Perakitan sistem hardware dan pengujian integrasi IoT.' }}</p>
                                    </div>
                                    <div class="pdt-member-foot">
                                        <span>{{ $member->nim_or_div ?? 'Mahasiswa Periset UNSAP' }}</span>
                                        @if(!empty($member->github))
                                            <a class="sw-ico-link" href="{{ $member->github }}" target="_blank" rel="noopener noreferrer"><span>GitHub</span><svg class="sw-ico-inline" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg></a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- KOLOM KANAN (STICKY SIDEBAR) --}}
                <aside class="pdt-sidebar">
                    <div class="pdt-borrow-card">
                        <div class="pdt-borrow-banner">
                            <div class="pdt-banner-top">
                                <span class="pdt-banner-eyebrow">PAKET HARDWARE LAB</span>
                                <span class="pdt-stock-pill {{ $isReady ? '' : 'empty' }}">
                                    {{ $isReady ? $projStock . ' Kit Ready' : 'Dipinjam' }}
                                </span>
                            </div>
                            <h3>Pinjam Kit Hardware Proyek</h3>
                            <p>Tunjukkan tiket QR kepada admin saat mengambil perangkat.</p>
                        </div>

                        <div class="pdt-borrow-body">
                            <div class="pdt-field">
                                <label>DURASI PEMINJAMAN</label>
                                <div class="pdt-dur-grid" id="durationSelector">
                                    <button type="button" class="pdt-dur-btn" data-days="3" onclick="selectDuration(this, 3)">3 Hari</button>
                                    <button type="button" class="pdt-dur-btn active" data-days="7" onclick="selectDuration(this, 7)">7 Hari</button>
                                    <button type="button" class="pdt-dur-btn" data-days="14" onclick="selectDuration(this, 14)">14 Hari</button>
                                </div>
                            </div>

                            <div class="pdt-field">
                                <label>LOKASI SMART LOCKER</label>
                                <div class="pdt-locker-box">
                                    <div class="pdt-locker-ico" aria-hidden="true">
                                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                    </div>
                                    <div>
                                        <strong>{{ $projLocker }}</strong>
                                        <small>Periksa lokasi sebelum mengambil perangkat</small>
                                    </div>
                                </div>
                            </div>

                            <div class="pdt-qr-notice">
                                <div class="pdt-qr-notice-head">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><path d="M14 14h3v3h-3zM18 18h3v3h-3z"/></svg>
                                    <span>Tiket Pengambilan</span>
                                </div>
                                <p>
                                    Setelah pengajuan disetujui, buka tiket QR dari halaman Peminjaman Saya. Admin akan memindainya saat serah terima.
                                </p>
                            </div>

                            <div class="pdt-cta-stack">
                                @auth
                                    @if(auth()->user()->role === 'umum')
                                        <p>Peminjaman saat ini khusus mahasiswa dan dosen UNSAP.</p>
                                        <a class="pdt-btn-primary" href="{{ route('catalog.index') }}">Lihat kit dan komponen</a>
                                    @elseif($isReady)
                                        <a href="{{ $borrowBaseUrl }}" id="btnProceedBorrow" class="pdt-btn-primary">
                                            <span>Ajukan Peminjaman Kit</span>
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                        </a>
                                    @else
                                        <button type="button" class="pdt-btn-disabled" disabled>
                                            Belum ada unit tersedia
                                        </button>
                                        @if(in_array(auth()->user()->role, ['mahasiswa','dosen','admin'], true) && $units->isNotEmpty() && \App\Support\Waitlist::ready() && ! \App\Support\Waitlist::hasAvailableUnit((int) $project->id))
                                            @include('partials.waitlist-form', ['projectId' => (int) $project->id])
                                        @endif
                                    @endif
                                @else
                                    <a href="{{ $loginUrl }}" class="pdt-btn-primary">
                                        <span>Masuk untuk Pinjam Kit</span>
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                    </a>
                                @endauth

                                <a href="{{ $githubUrl }}" target="_blank" rel="noopener noreferrer" class="pdt-btn-secondary">
                                    <span>Lihat Kode di GitHub</span>
                                </a>

                                <a href="{{ $aiBaseUrl }}" class="pdt-btn-ai">
                                    <span>✨ Tanya Asisten AI tentang Proyek Ini</span>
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
        <section class="pdt-related">
            <div class="pdt-wrap">
                <div class="pdt-related-head">
                    <div>
                        <span class="pdt-kicker">EKSPLORASI REFERENSI LAIN</span>
                        <h2>Proyek Terkait Lainnya</h2>
                    </div>
                    <a href="{{ url('/projects') }}" class="pdt-view-all sw-ico-link"><svg class="sw-ico-inline" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg><span>Lihat Semua Proyek</span></a>
                </div>

                <div class="pdt-related-grid">
                    @foreach($relatedProjectsList->take(3) as $rel)
                        @php
                            $relSlug = $rel->slug ?? $rel->id;
                            $relUrl = Route::has('projects.show') ? route('projects.show', $relSlug) : url('/projects/' . $relSlug);
                            $relRawImg = trim((string) ($rel->thumbnail_url ?? $rel->image_url ?? ''));
                            $relImg = ($relRawImg !== '' && !preg_match('/^https?:\/\//i', $relRawImg))
                                ? asset(ltrim($relRawImg, '/'))
                                : $relRawImg;
                        @endphp
                        <a href="{{ $relUrl }}" class="pdt-rel-card">
                            <div class="pdt-rel-thumb">
                                @if($relImg !== '')
                                    <img src="{{ $relImg }}" alt="{{ $rel->title ?? $rel->name }}" onerror="this.style.display='none';">
                                @endif
                                <span class="pdt-rel-cat">{{ strtoupper($rel->category ?? 'IOT PROJECT') }}</span>
                            </div>
                            <div class="pdt-rel-body">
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
        document.querySelectorAll('#durationSelector .pdt-dur-btn').forEach(b => b.classList.remove('active'));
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

    document.querySelectorAll('.pdt-nav-pills .pdt-pill').forEach(pill => {
        pill.addEventListener('click', function () {
            document.querySelectorAll('.pdt-nav-pills .pdt-pill').forEach(p => p.classList.remove('active'));
            this.classList.add('active');
        });
    });
</script>
@endsection