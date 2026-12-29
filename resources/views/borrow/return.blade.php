@extends('layouts.app')

@section('title', 'Form Pengembalian & Inspeksi Hardware | IoT Project Hub')

@section('content')
<style>
    /* ================= MODERN & UNIFIED RETURN INSPECTION PAGE ================= */
    .ret-shell {
        --rt-primary: #2563EB;
        --rt-primary-dark: #1D4ED8;
        --rt-accent: #0EA5E9;
        --rt-ink: #0F172A;
        --rt-muted: #64748B;
        --rt-border: #E2E8F0;
        --rt-bg: #F8FAFC;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        background:
            radial-gradient(circle at 12% 10%, rgba(37, 99, 235, 0.08), transparent 38%),
            radial-gradient(circle at 88% 85%, rgba(14, 165, 233, 0.08), transparent 42%),
            var(--rt-bg);
        padding: 28px 0 64px;
        min-height: calc(100vh - 72px);
        color: var(--rt-ink);
    }

    .ret-wrap {
        max-width: 1180px;
        margin: 0 auto;
        padding: 0 24px;
    }

    /* Breadcrumb */
    .ret-breadcrumb {
        display: inline-flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--rt-muted);
        margin-bottom: 18px;
    }

    .ret-breadcrumb a {
        color: var(--rt-muted);
        text-decoration: none;
        transition: color 0.18s ease;
    }

    .ret-breadcrumb a:hover {
        color: var(--rt-primary);
    }

    .ret-breadcrumb .current {
        color: var(--rt-primary);
        font-weight: 700;
    }

    /* Hero Header */
    .ret-hero {
        position: relative;
        overflow: hidden;
        background: linear-gradient(145deg, #091126 0%, #132554 58%, #1E3A8A 100%);
        border-radius: 26px;
        padding: 32px 36px;
        color: #FFFFFF;
        margin-bottom: 22px;
        box-shadow: 0 20px 48px -18px rgba(15, 23, 42, 0.25);
    }

    .ret-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(147, 197, 253, 0.16) 1.2px, transparent 1.2px);
        background-size: 22px 22px;
        pointer-events: none;
    }

    .ret-hero-inner {
        position: relative;
        z-index: 2;
    }

    .ret-kicker {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 5px 13px;
        border-radius: 999px;
        background: rgba(56, 189, 248, 0.16);
        border: 1px solid rgba(56, 189, 248, 0.35);
        color: #7DD3FC;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.06em;
        margin-bottom: 12px;
    }

    .ret-hero h1 {
        font-size: clamp(1.65rem, 2.8vw, 2.2rem);
        font-weight: 800;
        letter-spacing: -0.025em;
        line-height: 1.2;
        margin: 0 0 8px;
        color: #FFFFFF;
    }

    .ret-hero p {
        font-size: 14px;
        line-height: 1.6;
        color: #CBD5E1;
        max-width: 720px;
        margin: 0 0 20px;
    }

    .ret-meta-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .ret-meta-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 13px;
        border-radius: 11px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.14);
        font-size: 12.5px;
        font-weight: 600;
        color: #F1F5F9;
    }

    .ret-meta-pill strong {
        color: #7DD3FC;
        font-weight: 700;
    }

    /* Alert */
    .ret-alert {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 14px 18px;
        border-radius: 15px;
        margin-bottom: 20px;
        background: #FEF2F2;
        border: 1px solid #FECACA;
        color: #991B1B;
        font-size: 13.5px;
        font-weight: 600;
    }

    /* Grid Layout */
    .ret-grid {
        display: grid;
        grid-template-columns: 330px minmax(0, 1fr);
        gap: 24px;
        align-items: start;
    }

    /* Cards */
    .ret-card {
        background: #FFFFFF;
        border: 1px solid var(--rt-border);
        border-radius: 24px;
        padding: 26px 28px;
        box-shadow: 0 10px 28px -14px rgba(15, 23, 42, 0.06);
    }

    .ret-sidebar {
        position: sticky;
        top: 88px;
    }

    .ret-card-head {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 10px;
    }

    .ret-card-ico {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: #EFF6FF;
        color: var(--rt-primary);
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .ret-card h2 {
        font-size: 1.15rem;
        font-weight: 800;
        color: var(--rt-ink);
        margin: 0;
    }

    .ret-sub {
        font-size: 13.2px;
        line-height: 1.6;
        color: var(--rt-muted);
        margin: 0 0 20px;
    }

    /* Sidebar Steps */
    .ret-steps {
        display: grid;
        gap: 14px;
    }

    .ret-step {
        display: grid;
        grid-template-columns: 30px 1fr;
        gap: 12px;
        align-items: start;
    }

    .ret-step-num {
        width: 30px;
        height: 30px;
        border-radius: 10px;
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        color: var(--rt-primary);
        display: grid;
        place-items: center;
        font-size: 12px;
        font-weight: 800;
    }

    .ret-step strong {
        display: block;
        font-size: 13.5px;
        font-weight: 800;
        color: var(--rt-ink);
        margin-bottom: 3px;
    }

    .ret-step p {
        font-size: 12.5px;
        line-height: 1.55;
        color: var(--rt-muted);
        margin: 0;
    }

    .ret-warning-box {
        margin-top: 20px;
        background: #FFFBEB;
        border: 1px solid #FDE68A;
        color: #92400E;
        border-radius: 15px;
        padding: 14px 15px;
        font-size: 12.2px;
        line-height: 1.6;
    }

    .ret-warning-box strong {
        display: block;
        font-weight: 800;
        margin-bottom: 3px;
        color: #78350F;
    }

    /* Main Column Stack */
    .ret-stack {
        display: grid;
        gap: 22px;
    }

    /* Camera Box */
    .ret-cam-frame {
        position: relative;
        background: linear-gradient(145deg, #091126, #111E3D);
        border: 1.5px dashed #334155;
        border-radius: 18px;
        overflow: hidden;
        min-height: 290px;
        aspect-ratio: 16 / 9;
        display: grid;
        place-items: center;
    }

    .ret-cam-frame video,
    .ret-cam-frame canvas {
        width: 100%;
        height: 100%;
        object-fit: cover;
        position: absolute;
        inset: 0;
    }

    .ret-cam-placeholder {
        position: relative;
        z-index: 1;
        text-align: center;
        padding: 28px;
        color: #E2E8F0;
    }

    .ret-cam-badge-ico {
        width: 56px;
        height: 56px;
        border-radius: 16px;
        background: rgba(56, 189, 248, 0.16);
        border: 1px solid rgba(56, 189, 248, 0.35);
        color: #7DD3FC;
        display: grid;
        place-items: center;
        margin: 0 auto 12px;
    }

    .ret-cam-placeholder strong {
        display: block;
        font-size: 14.5px;
        font-weight: 800;
        margin-bottom: 4px;
    }

    .ret-cam-placeholder p {
        font-size: 12.5px;
        color: #94A3B8;
        margin: 0;
    }

    .ret-cam-stamp {
        position: absolute;
        left: 14px;
        bottom: 14px;
        z-index: 2;
        background: rgba(9, 17, 38, 0.82);
        backdrop-filter: blur(6px);
        border: 1px solid rgba(255, 255, 255, 0.16);
        color: #FFFFFF;
        padding: 7px 12px;
        border-radius: 9px;
        font: 600 11.5px ui-monospace, SFMono-Regular, Menlo, monospace;
        display: none;
    }

    .ret-cam-controls {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 15px;
    }

    .ret-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 43px;
        padding: 0 18px;
        border: none;
        border-radius: 12px;
        font-family: inherit;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .ret-btn-primary {
        background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
        color: #FFFFFF;
        box-shadow: 0 8px 18px -6px rgba(37, 99, 235, 0.45);
    }

    .ret-btn-primary:hover:not(:disabled) {
        background: linear-gradient(135deg, #1D4ED8 0%, #0EA5E9 100%);
        transform: translateY(-1px);
    }

    .ret-btn-emerald {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        color: #FFFFFF;
        box-shadow: 0 8px 18px -6px rgba(5, 150, 105, 0.4);
    }

    .ret-btn-emerald:hover:not(:disabled) {
        transform: translateY(-1px);
    }

    .ret-btn-secondary {
        background: #F1F5F9;
        border: 1px solid #CBD5E1;
        color: var(--rt-ink);
    }

    .ret-btn-secondary:hover:not(:disabled) {
        background: #EFF6FF;
        border-color: #93C5FD;
        color: var(--rt-primary);
    }

    .ret-btn:disabled {
        opacity: 0.45;
        cursor: not-allowed;
        box-shadow: none;
    }

    .ret-cam-status {
        font-size: 12.5px;
        color: var(--rt-muted);
        margin-top: 11px;
    }

    .ret-cam-preview {
        display: none;
        margin-top: 13px;
        border: 1px solid #A7F3D0;
        border-radius: 13px;
        padding: 11px 14px;
        color: #065F46;
        background: #ECFDF5;
        font-size: 12.5px;
        font-weight: 700;
    }

    /* Form Controls */
    .ret-label {
        display: block;
        font-size: 13.5px;
        font-weight: 800;
        color: var(--rt-ink);
        margin: 20px 0 10px;
    }

    .ret-label:first-of-type {
        margin-top: 4px;
    }

    .ret-label span {
        color: #EF4444;
    }

    .ret-options {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 11px;
    }

    .ret-option {
        position: relative;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 13px 14px;
        border-radius: 14px;
        border: 1.5px solid var(--rt-border);
        background: #F8FAFC;
        font-size: 12.8px;
        font-weight: 700;
        color: #334155;
        cursor: pointer;
        transition: all 0.18s ease;
    }

    .ret-option:hover {
        border-color: #93C5FD;
        background: #EFF6FF;
    }

    .ret-option input {
        accent-color: var(--rt-primary);
        margin-top: 2px;
        flex-shrink: 0;
    }

    .ret-option:has(input:checked) {
        border-color: var(--rt-primary);
        background: #EFF6FF;
        color: var(--rt-primary);
    }

    .ret-checks {
        display: grid;
        gap: 10px;
    }

    .ret-check {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 13px 15px;
        border-radius: 14px;
        background: #F8FAFC;
        border: 1px solid var(--rt-border);
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        cursor: pointer;
        transition: all 0.18s ease;
    }

    .ret-check:hover {
        border-color: #BFDBFE;
        background: #F1F6FF;
    }

    .ret-check input {
        width: 16px;
        height: 16px;
        accent-color: var(--rt-primary);
        margin-top: 2px;
        flex-shrink: 0;
        cursor: pointer;
    }

    .ret-check:has(input:checked) {
        background: #EFF6FF;
        border-color: #93C5FD;
        color: var(--rt-ink);
    }

    .ret-notes {
        width: 100%;
        min-height: 96px;
        border: 1.5px solid #CBD5E1;
        border-radius: 14px;
        background: #F8FAFC;
        padding: 13px 15px;
        font-family: inherit;
        font-size: 13.5px;
        color: var(--rt-ink);
        resize: vertical;
        outline: none;
        transition: all 0.2s ease;
    }

    .ret-notes:focus {
        background: #FFFFFF;
        border-color: var(--rt-primary);
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
    }

    /* Timestamp & Footer Actions */
    .ret-time-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .ret-time-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 14px;
        border-radius: 12px;
        background: #F1F5FF;
        border: 1px solid #DBEAFE;
        font-size: 12.5px;
        font-weight: 600;
        color: #334155;
    }

    .ret-time-pill strong {
        color: var(--rt-primary);
        font-weight: 800;
    }

    .ret-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-top: 22px;
        padding-top: 20px;
        border-top: 1px solid #F1F5F9;
    }

    .ret-back-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 46px;
        padding: 0 18px;
        border-radius: 13px;
        background: #FFFFFF;
        border: 1px solid #CBD5E1;
        color: var(--rt-ink);
        text-decoration: none;
        font-size: 13.5px;
        font-weight: 700;
        transition: all 0.2s ease;
    }

    .ret-back-link:hover {
        border-color: #93C5FD;
        color: var(--rt-primary);
        background: #EFF6FF;
    }

    .ret-submit-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        height: 46px;
        padding: 0 24px;
        border: none;
        border-radius: 13px;
        background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
        color: #FFFFFF;
        font-family: inherit;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 12px 24px -6px rgba(37, 99, 235, 0.45);
        transition: all 0.22s ease;
    }

    .ret-submit-btn:hover:not(:disabled) {
        background: linear-gradient(135deg, #1D4ED8 0%, #0EA5E9 100%);
        transform: translateY(-2px);
    }

    .ret-submit-btn:disabled {
        opacity: 0.45;
        cursor: not-allowed;
        box-shadow: none;
    }

    .ret-footnote {
        font-size: 11.8px;
        color: var(--rt-muted);
        text-align: center;
        margin: 14px 0 0;
        line-height: 1.55;
    }

    .ret-grid > *,
    .ret-stack,
    .ret-card,
    .ret-cam-frame {
        min-width: 0;
        max-width: 100%;
    }

    .ret-cam-frame {
        width: 100%;
        box-sizing: border-box;
    }

    .ret-cam-frame video,
    .ret-cam-frame img {
        max-width: 100%;
        max-height: 100%;
    }

    /* Responsive */
    @media (max-width: 920px) {
        .ret-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .ret-sidebar {
            position: static;
        }
    }

    @media (max-width: 640px) {
        .ret-shell {
            padding: 18px 14px 56px;
        }

        .ret-hero {
            padding: 22px 18px;
            border-radius: 20px;
        }

        .ret-card {
            padding: 20px 16px;
            border-radius: 18px;
        }

        .ret-options {
            grid-template-columns: minmax(0, 1fr);
        }

        .ret-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .ret-actions .ret-btn,
        .ret-cam-controls .ret-btn {
            width: 100%;
            justify-content: center;
        }

        .ret-cam-frame {
            width: 100%;
            min-height: 0;
            aspect-ratio: 4 / 3;
            border-radius: 14px;
        }

        .ret-cam-placeholder {
            padding: 18px 14px;
        }
    }
</style>

<div class="ret-shell">
    <div class="ret-wrap">
        {{-- BREADCRUMB --}}
        <nav class="ret-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('dashboard') }}">Beranda</a>
            <span>/</span>
            <a href="{{ route('borrow.index') }}">Peminjaman</a>
            <span>/</span>
            <span class="current">Pengembalian Hardware</span>
        </nav>

        {{-- HERO HEADER --}}
        <header class="ret-hero">
            <div class="ret-hero-inner">
                <span class="ret-kicker">VERIFIKASI PENGEMBALIAN &amp; TITIK PENYIMPANAN</span>
                <h1>Form Pengembalian &amp; Inspeksi Hardware IoT</h1>
                <p>Pastikan perangkat sudah ditata kembali di kompartemen Smart Locker sesuai posisi semula. Ambil foto langsung dari kamera sebagai bukti sebelum mengirim laporan pengembalian.</p>

                <div class="ret-meta-pills">
                    <span class="ret-meta-pill">Proyek: <strong>{{ $loan->project_title }}</strong></span>
                    <span class="ret-meta-pill">Unit: <strong>{{ $loan->serial_code }}</strong></span>
                    <span class="ret-meta-pill">Loker: <strong>{{ $loan->locker_code ?: 'Belum ditentukan' }}</strong></span>
                    <span class="ret-meta-pill">Jatuh Tempo: <strong>{{ \Illuminate\Support\Carbon::parse($loan->due_date)->format('d M Y') }}</strong></span>
                </div>
            </div>
        </header>

        @if(session('error'))
            <div class="ret-alert" role="alert">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="ret-alert" role="alert">{{ $errors->first() }}</div>
        @endif

        @if($loan->locker_id)
            @php $doorOpen = ($loan->door_status ?? 'closed') === 'open'; @endphp
            <section class="ret-card ret-door" aria-labelledby="ret-door-title" style="margin-bottom:20px">
                <strong id="ret-door-title" style="display:block;font-size:15px">Langkah 1 · Minta petugas membuka loker {{ $loan->locker_code }}</strong>
                <p style="margin:4px 0 0;font-size:13.5px;line-height:1.55;color:#64748B">
                    @if($doorOpen)
                        Petugas sudah membuka pintu loker. Letakkan perangkat di dalam, ambil foto, lalu kirim bukti pengembalian. Pintu dikunci otomatis setelah pengembalian tercatat.
                    @else
                        Pintu loker dibuka oleh petugas laboratorium. Temui petugas, lalu letakkan perangkat di dalam kompartemen setelah pintu terbuka.
                    @endif
                </p>
            </section>
        @endif

        <form id="returnForm" method="POST" action="{{ route('borrow.return', $loan->id) }}" enctype="multipart/form-data">
            @csrf

            <div class="ret-grid">
                {{-- LEFT SIDEBAR: PANDUAN PENATAAN --}}
                <aside class="ret-card ret-sidebar">
                    <div class="ret-card-head">
                        <div class="ret-card-ico" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                        </div>
                        <h2>Panduan Penataan Loker</h2>
                    </div>
                    <details class="ret-guide" open>
                        <summary>4 langkah sebelum memotret</summary>
                        <div class="ret-steps">
                            <div class="ret-step">
                                <span class="ret-step-num">01</span>
                                <div>
                                    <strong>Posisikan unit di titik tengah</strong>
                                    <p>Letakkan hardware pada slot atau alas yang sudah ditentukan di dalam kompartemen loker.</p>
                                </div>
                            </div>

                            <div class="ret-step">
                                <span class="ret-step-num">02</span>
                                <div>
                                    <strong>Gulung kabel dengan rapi</strong>
                                    <p>Pastikan kabel jumper, USB, dan adaptor tidak kusut serta tidak menutupi modul utama.</p>
                                </div>
                            </div>

                            <div class="ret-step">
                                <span class="ret-step-num">03</span>
                                <div>
                                    <strong>Pastikan komponen lengkap</strong>
                                    <p>Periksa kembali mikrokontroler, sensor, aktuator, dan aksesori sesuai paket peminjaman.</p>
                                </div>
                            </div>

                            <div class="ret-step">
                                <span class="ret-step-num">04</span>
                                <div>
                                    <strong>Pastikan kondisi aman</strong>
                                    <p>Putuskan sumber daya (baterai/adaptor) dan pastikan tidak ada kabel terkelupas atau panas.</p>
                                </div>
                            </div>
                        </div>
                    </details>
                    <div class="ret-warning-box">
                        <strong>Perhatian Sebelum Memotret</strong>
                        Putuskan sumber daya dan pastikan kabel aman. Setelah perangkat tertata, foto seluruh isi kompartemen loker.
                    </div>
                </aside>

                <script>
                    if (window.matchMedia('(max-width: 768px)').matches) {
                        document.querySelector('.ret-guide').open = false;
                    }
                </script>
                {{-- RIGHT COLUMN: CAMERA & FORM --}}
                <div class="ret-stack">
                    {{-- 1. KAMERA BUKTI --}}
                    <section class="ret-card">
                        <div class="ret-card-head">
                            <div class="ret-card-ico" aria-hidden="true">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                            </div>
                            <h2>Foto Bukti Penataan Locker</h2>
                        </div>
                        <p class="ret-sub">Wajib mengambil foto langsung menggunakan kamera perangkat untuk keaslian bukti. Unggah dari galeri tidak tersedia.</p>

                        <div class="ret-cam-frame" id="cameraFrame">
                            <video id="cameraVideo" autoplay playsinline muted></video>
                            <canvas id="captureCanvas" hidden></canvas>

                            <div class="ret-cam-placeholder" id="cameraPlaceholder">
                                <div class="ret-cam-badge-ico" aria-hidden="true">
                                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                                </div>
                                <strong>Kamera belum diaktifkan</strong>
                                <p>Tekan tombol Buka Kamera di bawah untuk memulai pengambilan bukti.</p>
                            </div>

                            <div class="ret-cam-stamp" id="cameraStamp"></div>
                        </div>

                        <div class="ret-cam-controls">
                            <button type="button" class="ret-btn ret-btn-primary" id="startCamera">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                                <span>Buka Kamera</span>
                            </button>
                            <button type="button" class="ret-btn ret-btn-emerald" id="takePhoto" disabled>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="4"/></svg>
                                <span>Ambil Foto</span>
                            </button>
                            <button type="button" class="ret-btn ret-btn-secondary" id="retakePhoto" hidden>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg>
                                <span>Foto Ulang</span>
                            </button>
                        </div>

                        <input type="file" id="returnPhoto" name="return_photo" accept="image/jpeg,image/png" hidden>
                        <input type="hidden" name="camera_captured" id="cameraCaptured" value="">

                        <div class="ret-cam-status" id="cameraStatus">Kamera membutuhkan izin akses browser. Gunakan HTTPS atau localhost agar kamera dapat diakses.</div>
                        <div class="ret-cam-preview" id="cameraPreview">✓ Foto berhasil diambil dari kamera dan siap dilampirkan. Cap waktu (timestamp) telah disematkan pada foto.</div>
                    </section>

                    {{-- 2. KONDISI & CHECKLIST --}}
                    <section class="ret-card">
                        <div class="ret-card-head">
                            <div class="ret-card-ico" aria-hidden="true">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                            </div>
                            <h2>Catatan Operasional &amp; Kondisi Fungsional</h2>
                        </div>
                        <p class="ret-sub">Laporkan kondisi aktual perangkat keras saat dikembalikan ke Smart Locker.</p>

                        <label class="ret-label">Status fungsional alat saat dikembalikan <span>*</span></label>
                        <div class="ret-options">
                            <label class="ret-option">
                                <input type="radio" name="return_condition" value="baik" required @checked(old('return_condition', 'baik') === 'baik')>
                                <span>Normal &amp; berfungsi penuh</span>
                            </label>
                            <label class="ret-option">
                                <input type="radio" name="return_condition" value="perlu_perbaikan" required @checked(old('return_condition') === 'perlu_perbaikan')>
                                <span>Kabel longgar / perlu perbaikan</span>
                            </label>
                            <label class="ret-option">
                                <input type="radio" name="return_condition" value="rusak" required @checked(old('return_condition') === 'rusak')>
                                <span>Komponen rusak / hilang</span>
                            </label>
                        </div>

                        <label class="ret-label">Pengecekan fungsional cepat (wajib centang semua) <span>*</span></label>
                        <div class="ret-checks">
                            <label class="ret-check">
                                <input type="checkbox" name="return_checklist[locker_placed]" value="1" required @checked(old('return_checklist.locker_placed'))>
                                <span>Perangkat sudah diletakkan kembali di dalam kompartemen locker yang ditentukan.</span>
                            </label>
                            <label class="ret-check">
                                <input type="checkbox" name="return_checklist[cables_arranged]" value="1" required @checked(old('return_checklist.cables_arranged'))>
                                <span>Kabel, adaptor, dan selang sudah digulung serta ditata dengan rapi.</span>
                            </label>
                            <label class="ret-check">
                                <input type="checkbox" name="return_checklist[components_complete]" value="1" required @checked(old('return_checklist.components_complete'))>
                                <span>Semua komponen, modul sensor, dan aksesori sudah lengkap sesuai daftar.</span>
                            </label>
                            <label class="ret-check">
                                <input type="checkbox" name="return_checklist[power_safe]" value="1" required @checked(old('return_checklist.power_safe'))>
                                <span>Sumber daya sudah dimatikan dan perangkat dalam keadaan aman disimpan.</span>
                            </label>
                        </div>

                        <label class="ret-label" for="returnNotes">Keterangan &amp; pengalaman penggunaan (opsional)</label>
                        <textarea class="ret-notes" id="returnNotes" name="return_notes" maxlength="1000" placeholder="Contoh: Modul ESP32 dan sensor DHT22 digunakan selama 4 hari untuk uji coba prototipe. Semua komponen berfungsi normal...">{{ old('return_notes') }}</textarea>
                    </section>

                    {{-- 3. TIMESTAMP & SUBMIT --}}
                    <section class="ret-card">
                        <div class="ret-card-head">
                            <div class="ret-card-ico" aria-hidden="true">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            </div>
                            <h2>Timestamp &amp; Verifikasi Pengembalian</h2>
                        </div>
                        <p class="ret-sub">Foto diberi cap waktu otomatis saat diambil. Sistem juga mencatat waktu penerimaan berdasarkan jam server sebagai bukti resmi pengembalian.</p>

                        <div class="ret-time-pills">
                            <span class="ret-time-pill">Waktu perangkat: <strong id="deviceTime">Menunggu kamera</strong></span>
                            <span class="ret-time-pill">Waktu server: <strong>Dicatat otomatis saat dikirim</strong></span>
                        </div>

                        <div class="ret-actions">
                            <a class="ret-back-link" href="{{ route('borrow.index') }}">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                                <span>Batal / Kembali</span>
                            </a>
                            <button class="ret-submit-btn" id="submitReturn" type="submit" disabled>
                                <span>Kirim Bukti Pengembalian</span>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                            </button>
                        </div>

                        <p class="ret-footnote">Dengan mengirim formulir ini, Anda menyatakan perangkat telah ditata kembali dan foto yang dilampirkan merupakan bukti aktual. Jika kondisi tidak normal, unit akan otomatis ditandai untuk pemeliharaan laboratorium.</p>
                    </section>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
(() => {
    const video = document.getElementById('cameraVideo');
    const canvas = document.getElementById('captureCanvas');
    const photoInput = document.getElementById('returnPhoto');
    const captured = document.getElementById('cameraCaptured');
    const startBtn = document.getElementById('startCamera');
    const takeBtn = document.getElementById('takePhoto');
    const retakeBtn = document.getElementById('retakePhoto');
    const submitBtn = document.getElementById('submitReturn');
    const placeholder = document.getElementById('cameraPlaceholder');
    const stamp = document.getElementById('cameraStamp');
    const status = document.getElementById('cameraStatus');
    const preview = document.getElementById('cameraPreview');
    const deviceTime = document.getElementById('deviceTime');
    let stream = null;
    let hasCapture = false;
    const formatTime = date => new Intl.DateTimeFormat('id-ID', {dateStyle:'medium', timeStyle:'medium', hour12:false}).format(date);

    async function startCamera() {
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            status.textContent = 'Browser tidak mendukung akses kamera. Buka halaman melalui HTTPS atau browser terbaru.';
            return;
        }
        try {
            if (stream) stream.getTracks().forEach(track => track.stop());
            stream = await navigator.mediaDevices.getUserMedia({video:{facingMode:{ideal:'environment'}, width:{ideal:1920}, height:{ideal:1080}}, audio:false});
            video.srcObject = stream;
            await video.play();
            video.hidden = false; canvas.hidden = true; placeholder.hidden = true;
            takeBtn.disabled = false; startBtn.querySelector('span').textContent = 'Ganti Kamera';
            status.textContent = 'Kamera aktif. Arahkan ke dalam kompartemen locker dan seluruh perangkat, lalu ambil foto.';
            deviceTime.textContent = formatTime(new Date());
            hasCapture = false; captured.value = ''; photoInput.value = ''; submitBtn.disabled = true;
            preview.style.display = 'none'; stamp.style.display = 'none'; retakeBtn.hidden = true;
        } catch (err) {
            status.textContent = err.name === 'NotAllowedError'
                ? 'Izin kamera ditolak. Aktifkan izin kamera pada pengaturan browser Anda.'
                : 'Kamera tidak dapat dibuka. Pastikan kamera tidak sedang digunakan aplikasi lain.';
        }
    }

    function takePhoto() {
        if (!stream || !video.videoWidth) return;
        const width = video.videoWidth, height = video.videoHeight;
        canvas.width = width; canvas.height = height;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(video, 0, 0, width, height);
        const now = new Date();
        const line = 'IoT Project Hub  |  ' + formatTime(now);
        const pad = Math.max(14, Math.round(width * .012));
        const fontSize = Math.max(18, Math.round(width * .022));
        ctx.font = `600 ${fontSize}px monospace`;
        const boxH = fontSize + pad * 1.5;
        ctx.fillStyle = 'rgba(4,14,25,.78)';
        ctx.fillRect(pad, height - boxH - pad, Math.min(width - pad * 2, ctx.measureText(line).width + pad * 1.5), boxH);
        ctx.fillStyle = '#ffffff';
        ctx.fillText(line, pad * 1.7, height - pad * 1.65);

        canvas.toBlob(blob => {
            if (!blob) {
                status.textContent = 'Foto gagal diproses. Silakan coba lagi.';
                return;
            }
            const file = new File([blob], `return-${Date.now()}.jpg`, {type:'image/jpeg'});
            const transfer = new DataTransfer();
            transfer.items.add(file);
            photoInput.files = transfer.files;
            captured.value = '1';
            hasCapture = true;
            video.hidden = true;
            canvas.hidden = false;
            stamp.textContent = line;
            stamp.style.display = 'block';
            status.textContent = 'Foto diambil pada ' + formatTime(now) + '.';
            deviceTime.textContent = formatTime(now);
            preview.style.display = 'block';
            takeBtn.disabled = true;
            retakeBtn.hidden = false;
            submitBtn.disabled = false;
            if (stream) stream.getTracks().forEach(track => track.stop());
            stream = null;
        }, 'image/jpeg', .9);
    }

    startBtn.addEventListener('click', startCamera);
    takeBtn.addEventListener('click', takePhoto);
    retakeBtn.addEventListener('click', startCamera);
    document.getElementById('returnForm').addEventListener('submit', event => {
        if (!hasCapture || !photoInput.files.length || captured.value !== '1') {
            event.preventDefault();
            status.textContent = 'Foto kamera wajib diambil sebelum mengirim formulir.';
            return;
        }
        submitBtn.disabled = true;
        submitBtn.querySelector('span').textContent = 'Mengirim bukti...';
    });
    window.addEventListener('pagehide', () => {
        if (stream) stream.getTracks().forEach(track => track.stop());
    });
})();
</script>
@endsection