@extends('layouts.app')
@section('title', 'Form Pengajuan Peminjaman | IoT Project Hub')

@section('content')
<style>
    /* ================= MODERN LOAN APPLICATION STYLING ================= */
    .la-wrapper {
        --la-primary: #2563EB;
        --la-primary-dark: #1D4ED8;
        --la-accent: #0EA5E9;
        --la-ink: #0F172A;
        --la-muted: #64748B;
        --la-border: #E2E8F0;
        --la-surface: #FFFFFF;
        --la-bg: #F8FAFC;
        max-width: 1180px;
        margin: 0 auto;
        padding: 28px 24px 76px;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        color: var(--la-ink);
        scroll-behavior: smooth;
    }

    /* Breadcrumb */
    .la-breadcrumb {
        display: inline-flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 600;
        color: var(--la-muted);
        margin-bottom: 14px;
    }

    .la-breadcrumb a {
        color: var(--la-primary);
        text-decoration: none;
    }

    .la-breadcrumb a:hover {
        text-decoration: underline;
    }

    /* Hero Banner */
    .la-hero-card {
        background:
            radial-gradient(circle at 92% 16%, rgba(37, 99, 235, 0.12), transparent 45%),
            radial-gradient(circle at 10% 88%, rgba(14, 165, 233, 0.08), transparent 40%),
            #FFFFFF;
        border: 1px solid var(--la-border);
        border-radius: 24px;
        padding: 32px 34px;
        margin-bottom: 20px;
        box-shadow: 0 10px 30px -12px rgba(15, 23, 42, 0.06);
    }

    .la-project-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 14px;
        border-radius: 999px;
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        color: var(--la-primary);
        font-size: 12px;
        font-weight: 800;
        text-decoration: none;
        margin-bottom: 14px;
        transition: all 0.2s ease;
    }

    .la-project-pill:hover {
        background: #DBEAFE;
        transform: translateY(-1px);
    }

    .la-hero-card h1 {
        font-size: clamp(1.65rem, 2.8vw, 2.25rem);
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -0.02em;
        color: var(--la-ink);
        margin: 0 0 10px;
    }

    .la-hero-card p {
        font-size: 0.95rem;
        line-height: 1.6;
        color: var(--la-muted);
        max-width: 680px;
        margin: 0;
    }

    /* Stepper Bar */
    .la-stepper {
        background: #FFFFFF;
        border: 1px solid var(--la-border);
        border-radius: 18px;
        padding: 12px 16px;
        margin-bottom: 24px;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
    }

    .la-step-link {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 14px;
        border-radius: 12px;
        text-decoration: none;
        font-size: 0.88rem;
        font-weight: 700;
        color: #475569;
        transition: all 0.2s ease;
    }

    .la-step-link:hover,
    .la-step-link.active {
        background: #EFF6FF;
        color: var(--la-primary);
    }

    .la-step-num {
        width: 28px;
        height: 28px;
        border-radius: 9px;
        background: #F1F5F9;
        color: #334155;
        font-size: 11.5px;
        font-weight: 800;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        transition: all 0.2s ease;
    }

    .la-step-link:hover .la-step-num,
    .la-step-link.active .la-step-num {
        background: var(--la-primary);
        color: #FFFFFF;
    }

    /* Alerts */
    .la-alert {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 14px 18px;
        border-radius: 14px;
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .la-alert.error {
        background: #FEF2F2;
        border: 1px solid #FECACA;
        color: #991B1B;
    }

    .la-alert.success {
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        color: #065F46;
    }

    /* Main 2-Column Layout */
    .la-grid {
        display: grid;
        grid-template-columns: 1.35fr 0.85fr;
        gap: 24px;
        align-items: start;
    }

    .la-main-col {
        display: grid;
        gap: 20px;
    }

    /* Section Cards */
    .la-card {
        background: #FFFFFF;
        border: 1px solid var(--la-border);
        border-radius: 22px;
        padding: 28px 30px;
        box-shadow: 0 6px 20px -10px rgba(15, 23, 42, 0.05);
        scroll-margin-top: 90px;
    }

    .la-kicker {
        display: inline-block;
        padding: 4px 11px;
        border-radius: 999px;
        background: #EFF6FF;
        border: 1px solid #DBEAFE;
        color: var(--la-primary);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .la-card h2 {
        font-size: 1.3rem;
        font-weight: 800;
        color: var(--la-ink);
        margin: 0 0 8px;
    }

    .la-project-desc {
        font-size: 0.9rem;
        line-height: 1.6;
        color: var(--la-muted);
        margin: 0 0 20px;
    }

    .la-label {
        display: block;
        font-size: 0.88rem;
        font-weight: 800;
        color: var(--la-ink);
        margin-bottom: 8px;
    }

    /* Hardware Unit Radio Cards */
    .la-unit-list {
        display: grid;
        gap: 10px;
    }

    .la-unit-option {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 15px 18px;
        border: 1.5px solid var(--la-border);
        border-radius: 16px;
        background: #F8FAFC;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .la-unit-option:hover {
        background: #FFFFFF;
        border-color: #93C5FD;
    }

    .la-unit-option:has(input:checked) {
        background: #EFF6FF;
        border-color: var(--la-primary);
        box-shadow: 0 8px 20px -10px rgba(37, 99, 235, 0.35);
    }

    .la-unit-left {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .la-unit-left input[type="radio"] {
        width: 18px;
        height: 18px;
        accent-color: var(--la-primary);
        cursor: pointer;
        flex-shrink: 0;
    }

    .la-unit-chip-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: #FFFFFF;
        border: 1px solid #DBEAFE;
        color: var(--la-primary);
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .la-unit-option b {
        display: block;
        font-size: 0.98rem;
        font-weight: 800;
        color: var(--la-ink);
    }

    .la-unit-option small {
        display: block;
        font-size: 0.8rem;
        color: var(--la-muted);
        margin-top: 2px;
    }

    .la-unit-status {
        font-size: 11px;
        font-weight: 700;
        color: #047857;
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        padding: 4px 10px;
        border-radius: 999px;
        white-space: nowrap;
    }

    /* Form Controls */
    .la-control {
        width: 100%;
        padding: 13px 15px;
        border: 1.5px solid var(--la-border);
        border-radius: 13px;
        font-family: inherit;
        font-size: 0.92rem;
        color: var(--la-ink);
        background: #F8FAFC;
        transition: all 0.2s ease;
        outline: none;
    }

    .la-control:focus {
        background: #FFFFFF;
        border-color: var(--la-primary);
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
    }

    .la-field-group {
        margin-bottom: 18px;
    }

    .la-field-group:last-child {
        margin-bottom: 0;
    }

    /* Quick Duration Presets */
    .la-duration-presets {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 12px;
    }

    .la-preset-btn {
        border: 1px solid var(--la-border);
        background: #F8FAFC;
        color: #475569;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        padding: 6px 12px;
        border-radius: 999px;
        cursor: pointer;
        transition: all 0.18s ease;
    }

    .la-preset-btn:hover {
        border-color: #93C5FD;
        color: var(--la-primary);
        background: #EFF6FF;
    }

    .la-helper-text {
        display: block;
        font-size: 0.82rem;
        color: var(--la-muted);
        margin-top: 8px;
    }

    /* Empty Unit State */
    .la-empty-unit {
        border: 1.5px dashed #CBD5E1;
        border-radius: 16px;
        padding: 28px 20px;
        text-align: center;
        background: #F8FAFC;
    }

    .la-empty-unit h3 {
        font-size: 1rem;
        font-weight: 800;
        margin: 0 0 6px;
    }

    .la-empty-unit p {
        font-size: 0.85rem;
        color: var(--la-muted);
        margin: 0;
        line-height: 1.55;
    }

    /* Sidebar Column */
    .la-aside {
        display: grid;
        gap: 18px;
        position: sticky;
        top: 88px;
        scroll-margin-top: 90px;
    }

    .la-profile-card {
        background: #FFFFFF;
        border: 1px solid var(--la-border);
        border-radius: 22px;
        padding: 24px 26px;
        box-shadow: 0 6px 20px -10px rgba(15, 23, 42, 0.05);
    }

    .la-profile-head {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 8px 0 16px;
    }

    .la-avatar {
        width: 44px;
        height: 44px;
        border-radius: 14px;
        background: linear-gradient(135deg, #2563EB, #0EA5E9);
        color: #FFFFFF;
        font-size: 1.05rem;
        font-weight: 800;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .la-profile-head h3 {
        font-size: 1.08rem;
        font-weight: 800;
        margin: 0;
    }

    .la-profile-rows {
        display: grid;
        gap: 8px;
        padding: 14px;
        background: #F8FAFC;
        border: 1px solid var(--la-border);
        border-radius: 14px;
        margin-bottom: 14px;
    }

    .la-profile-row {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 12px;
        font-size: 0.84rem;
    }

    .la-profile-row span {
        color: var(--la-muted);
        flex-shrink: 0;
        white-space: nowrap;
        overflow-wrap: normal;
        word-break: normal;
    }

    .la-profile-row strong {
        color: var(--la-ink);
        font-weight: 700;
        text-align: right;
        min-width: 0;
        overflow-wrap: break-word;
        word-break: break-word;
    }

    .la-link {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--la-primary);
        text-decoration: none;
    }

    .la-link:hover {
        text-decoration: underline;
    }

    /* Info Box */
    .la-flow-card {
        background: linear-gradient(180deg, #EFF6FF 0%, #F8FAFC 100%);
        border: 1px solid #DBEAFE;
        border-radius: 20px;
        padding: 22px 24px;
    }

    .la-flow-card b {
        display: block;
        font-size: 0.96rem;
        font-weight: 800;
        color: var(--la-ink);
        margin-bottom: 10px;
    }

    .la-flow-card ol {
        margin: 0;
        padding-left: 18px;
        color: #475569;
        font-size: 0.85rem;
        line-height: 1.7;
    }

    .la-flow-card li + li {
        margin-top: 4px;
    }

    /* Agree Checkbox Card */
    .la-agree-box {
        display: flex;
        gap: 12px;
        align-items: flex-start;
        padding: 16px 18px;
        background: #FFFFFF;
        border: 1.5px solid var(--la-border);
        border-radius: 16px;
        cursor: pointer;
        transition: border-color 0.2s ease, background 0.2s ease;
    }

    .la-agree-box:has(input:checked) {
        border-color: var(--la-primary);
        background: #F8FAFC;
    }

    .la-agree-box input[type="checkbox"] {
        width: 17px;
        height: 17px;
        margin-top: 2px;
        accent-color: var(--la-primary);
        flex-shrink: 0;
        cursor: pointer;
    }

    .la-agree-box span {
        font-size: 0.83rem;
        line-height: 1.5;
        color: #475569;
        font-weight: 500;
    }

    /* Submit Button */
    .la-submit-btn {
        width: 100%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 14px 22px;
        border-radius: 14px;
        border: none;
        background: var(--la-primary);
        color: #FFFFFF;
        font-family: inherit;
        font-size: 0.95rem;
        font-weight: 800;
        cursor: pointer;
        box-shadow: 0 12px 24px -8px rgba(37, 99, 235, 0.48);
        transition: all 0.2s ease;
    }

    .la-submit-btn:hover:not(:disabled) {
        background: var(--la-primary-dark);
        transform: translateY(-2px);
    }

    .la-submit-btn:disabled {
        opacity: 0.55;
        cursor: not-allowed;
        box-shadow: none;
    }

    .la-back-wrap {
        text-align: center;
    }

    /* Responsive */
    @media (max-width: 960px) {
        .la-grid {
            grid-template-columns: 1fr;
        }

        .la-aside {
            position: static;
        }

        .la-stepper {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 560px) {
        .la-stepper {
            grid-template-columns: 1fr;
        }

        .la-profile-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 2px;
        }

        .la-profile-row strong {
            text-align: left;
            font-size: 0.86rem;
        }

        .la-unit-option {
            flex-wrap: wrap;
            align-items: flex-start;
            gap: 10px;
        }

        .la-unit-left {
            flex: 1 1 180px;
            min-width: 0;
        }

        .la-unit-left strong,
        .la-unit-code {
            white-space: nowrap;
            overflow-wrap: normal;
        }

        .la-unit-status {
            margin-left: auto;
            white-space: nowrap;
        }

        .la-submit-row,
        .la-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .la-submit-row .la-btn,
        .la-actions .la-btn,
        .la-submit-btn {
            width: 100%;
            justify-content: center;
        }
    }

    /* Dokumen Verifikasi Upload */
    .la-upload-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        margin-top: 6px;
    }

    .la-upload-box {
        display: flex;
        flex-direction: column;
        gap: 8px;
        padding: 16px;
        border-radius: 16px;
        background: #F8FAFC;
        border: 1.5px dashed #CBD5E1;
        transition: border-color 0.2s ease, background 0.2s ease;
    }

    .la-upload-box:hover,
    .la-upload-box:focus-within {
        border-color: #2563EB;
        background: #EFF6FF;
    }

    .la-upload-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        font-size: 13px;
        font-weight: 700;
        color: #0F172A;
    }

    .la-upload-badge {
        font-size: 10.5px;
        font-weight: 800;
        padding: 2px 8px;
        border-radius: 999px;
        white-space: nowrap;
    }

    .la-upload-badge.req {
        background: #FEE2E2;
        color: #B91C1C;
    }

    .la-upload-badge.opt {
        background: #E2E8F0;
        color: #475569;
    }

    .la-file-input {
        width: 100%;
        font-size: 12.5px;
        color: #334155;
        background: #FFFFFF;
        border: 1px solid #CBD5E1;
        border-radius: 10px;
        padding: 8px 10px;
        cursor: pointer;
        box-sizing: border-box;
    }

    .la-file-input::file-selector-button {
        margin-right: 10px;
        padding: 6px 12px;
        border: 0;
        border-radius: 8px;
        background: #2563EB;
        color: #FFFFFF;
        font-weight: 700;
        font-size: 12px;
        cursor: pointer;
    }

    .la-file-input::file-selector-button:hover {
        background: #1D4ED8;
    }

    @media (max-width: 640px) {
        .la-upload-grid {
            grid-template-columns: minmax(0, 1fr);
        }
    }
</style>

<div class="la-wrapper">
    {{-- BREADCRUMB --}}
    <nav class="la-breadcrumb" aria-label="Lokasi halaman">
        <a href="{{ route('dashboard') }}">Beranda</a>
        <span>/</span>
        <a href="{{ route('borrow.index') }}">Peminjaman</a>
        <span>/</span>
        <span>Form pengajuan</span>
    </nav>

    {{-- HERO BANNER --}}
    <header class="la-hero-card">
        <a class="la-project-pill" href="{{ route('projects.show', $projectData->id) }}">
            <span>◈ {{ $projectData->title }}</span>
        </a>
        <h1>Pengajuan Peminjaman Prototipe Hardware &amp; Modul IoT</h1>
        <p>Lengkapi tujuan riset dan jadwal pengembalian kit. Setelah petugas menyetujui pengajuan, tiket pengambilan &amp; kode kompartemen loker akan aktif di halaman peminjaman.</p>
    </header>

    {{-- STEPPER 4 LANGKAH --}}
    <nav class="la-stepper" aria-label="Bagian formulir">
        @foreach(['perangkat' => 'Detail perangkat', 'tujuan' => 'Tujuan riset', 'jadwal' => 'Jadwal', 'dokumen' => 'Dokumen'] as $target => $label)
            <a href="#{{ $target }}" class="la-step-link {{ $loop->first ? 'active' : '' }}">
                <span class="la-step-num">0{{ $loop->iteration }}</span>
                <span>{{ $label }}</span>
            </a>
        @endforeach
    </nav>

    {{-- VALIDATION & FLASH ALERTS --}}
    @if($errors->any())
        <div class="la-alert error">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <span>Periksa kembali data yang kamu masukkan: {{ $errors->first() }}</span>
        </div>
    @endif

    @if(session('success'))
        <div class="la-alert success">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- FORM UTAMA --}}
    <form method="POST" action="{{ route('borrow.submit', $projectData->id) }}" enctype="multipart/form-data" class="la-grid">
        @csrf

        {{-- KOLOM KIRI: 3 LANGKAH ISIAN --}}
        <div class="la-main-col">
            {{-- 01 · DETAIL PROYEK & PERANGKAT --}}
            <section id="perangkat" class="la-card">
                <span class="la-kicker">01 · DETAIL PROYEK &amp; PERANGKAT</span>
                <h2>{{ $projectData->title }}</h2>
                <p class="la-project-desc">{{ $projectData->description }}</p>

                <label class="la-label">Pilih unit hardware tersedia</label>

                <div class="la-unit-list">
                    @forelse($units as $unit)
                        <label class="la-unit-option">
                            <div class="la-unit-left">
                                <input type="radio"
                                       name="unit_id"
                                       value="{{ $unit->id }}"
                                       required
                                       {{ old('unit_id', request()->integer('unit')) == $unit->id ? 'checked' : '' }}>
                                <div class="la-unit-chip-icon">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="4" y="4" width="16" height="16" rx="3"/>
                                        <rect x="9" y="9" width="6" height="6" rx="1"/>
                                    </svg>
                                </div>
                                <div>
                                    <b>{{ $unit->serial_code }}</b>
                                    <small>Kondisi {{ ucfirst(str_replace('_', ' ', $unit->condition)) }}</small>
                                </div>
                            </div>
                            <span class="la-unit-status">● Tersedia</span>
                        </label>
                    @empty
                        <div class="la-empty-unit">
                            <h3>Belum ada unit tersedia</h3>
                            <p>Tombol pengajuan belum bisa digunakan karena proyek ini belum memiliki unit hardware dengan status <b>available</b>. Admin perlu menambahkan unit hardware untuk proyek ini dan memastikan statusnya tersedia.</p>
                        </div>
                    @endforelse
                </div>
            </section>

            {{-- 02 · TUJUAN & RENCANA RISET --}}
            <section id="tujuan" class="la-card">
                <span class="la-kicker">02 · TUJUAN &amp; RENCANA RISET</span>
                <h2>Keperluan Peminjaman</h2>

                <div class="la-field-group">
                    <label for="activity-type" class="la-label">Kategori kegiatan</label>
                    <select id="activity-type" name="activity_type" required class="la-control">
                        <option value="">Pilih kategori kegiatan</option>
                        <option value="tugas_akhir" @selected(old('activity_type') === 'tugas_akhir')>Tugas Akhir / Skripsi</option>
                        <option value="praktikum" @selected(old('activity_type') === 'praktikum')>Praktikum Mandiri</option>
                        <option value="riset" @selected(old('activity_type') === 'riset')>Riset / PKM / Lomba</option>
                        <option value="eksplorasi" @selected(old('activity_type') === 'eksplorasi')>Eksplorasi Pribadi</option>
                    </select>
                </div>

                <div class="la-field-group">
                    <label for="purpose" class="la-label">Deskripsi singkat tujuan peminjaman</label>
                    <textarea id="purpose"
                              name="purpose"
                              rows="5"
                              required
                              minlength="10"
                              maxlength="1000"
                              placeholder="Jelaskan rencana penggunaan perangkat, pengujian sensor, atau target prototipe yang akan dibuat..."
                              class="la-control">{{ old('purpose') }}</textarea>
                </div>
            </section>

            {{-- 03 · JADWAL PEMINJAMAN --}}
            <section id="jadwal" class="la-card">
                <span class="la-kicker">03 · JADWAL PEMINJAMAN</span>
                <h2>Tanggal Pengembalian</h2>

                <div class="la-duration-presets">
                    <button type="button" class="la-preset-btn" data-days="3">3 Hari</button>
                    <button type="button" class="la-preset-btn" data-days="7">7 Hari (1 Minggu)</button>
                    <button type="button" class="la-preset-btn" data-days="14">14 Hari (2 Minggu)</button>
                    <button type="button" class="la-preset-btn" data-days="30">30 Hari (Maksimal)</button>
                </div>

                <input aria-label="Tanggal pengembalian"
                       id="laDueDateInput"
                       type="date"
                       name="due_date"
                       min="{{ now()->addDay()->toDateString() }}"
                       max="{{ now()->addDays(30)->toDateString() }}"
                       value="{{ old('due_date', now()->addDays(max(1, min(30, request()->integer('duration', 7))))->toDateString()) }}"
                       required
                       class="la-control">

                <small class="la-helper-text">Maksimal durasi pengajuan 30 hari. Jadwal final mengikuti persetujuan pengelola lab.</small>
            </section>

            {{-- 04 · DOKUMEN VERIFIKASI --}}
            <section id="dokumen" class="la-card">
                <span class="la-kicker">04 · DOKUMEN VERIFIKASI LAB</span>
                <h2>Unggah Identitas &amp; Surat Izin</h2>
                <p class="la-project-desc">Lampiran kartu identitas wajib diunggah agar admin laboratorium dapat memverifikasi pengajuan peminjaman perangkat.</p>

                <div class="la-upload-grid">
                    <div class="la-upload-box">
                        <label for="identity_file" class="la-upload-title">
                            <span>Foto KTM / KTP</span>
                            <span class="la-upload-badge req">Wajib</span>
                        </label>
                        <input id="identity_file"
                               type="file"
                               name="identity_file"
                               accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                               required
                               class="la-file-input">
                        <small class="la-helper-text" style="margin:0;">Format JPG/PNG, ukuran maksimal 2 MB.</small>
                    </div>

                    <div class="la-upload-box">
                        <label for="letter" class="la-upload-title">
                            <span>Surat Izin / Pengantar</span>
                            <span class="la-upload-badge opt">Opsional</span>
                        </label>
                        <input id="letter"
                               type="file"
                               name="letter"
                               accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf"
                               class="la-file-input">
                        <small class="la-helper-text" style="margin:0;">Format JPG/PNG/PDF, ukuran maksimal 3 MB.</small>
                    </div>
                </div>
            </section>
        </div>

        {{-- KOLOM KANAN: IDENTITAS, ALUR SMART LOCKER & KONFIRMASI --}}
        <aside id="konfirmasi" class="la-aside">
            <section class="la-profile-card">
                <span class="la-kicker">IDENTITAS PEMINJAM</span>

                @php
                    $borrowerName = $profile->name ?? auth()->user()->name ?? 'Mahasiswa';
                @endphp

                <div class="la-profile-head">
                    <div class="la-avatar">{{ strtoupper(substr($borrowerName, 0, 1)) }}</div>
                    <div>
                        <h3>{{ $borrowerName }}</h3>
                        <small style="color:#64748B;font-size:12px;">Akun Mahasiswa Terdaftar</small>
                    </div>
                </div>

                <div class="la-profile-rows">
                    <div class="la-profile-row">
                        <span>NIM</span>
                        <strong>{{ $profile->nim ?? 'Belum diisi' }}</strong>
                    </div>
                    <div class="la-profile-row">
                        <span>Email</span>
                        <strong>{{ $profile->email ?? auth()->user()->email }}</strong>
                    </div>
                    <div class="la-profile-row">
                        <span>Telepon</span>
                        <strong>{{ $profile->phone ?? 'Belum diisi' }}</strong>
                    </div>
                </div>

                <a href="{{ route('user.profile') }}" class="la-link sw-ico-link"><span>Perbarui profil</span><svg class="sw-ico-inline" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg></a>
            </section>

            <section class="la-flow-card">
                <b>Alur setelah pengajuan</b>
                <ol>
                    <li>Pengajuan masuk ke antrian verifikasi admin lab.</li>
                    <li>Admin memeriksa ketersediaan unit dan menetapkan kabinet loker.</li>
                    <li>Jika disetujui, datang ke Smart Locker untuk validasi QR statis oleh petugas agar kunci servo terbuka.</li>
                </ol>
            </section>

            <label class="la-agree-box">
                <input type="checkbox" name="agree" value="1" @checked(old('agree')) required>
                <span>Saya menyetujui ketentuan peminjaman dan bersedia menjaga keutuhan komponen serta mengembalikan perangkat tepat waktu.</span>
            </label>

            @if($units->isNotEmpty())
                <button type="submit" class="la-submit-btn">
                    <span>Kirim Pengajuan Peminjaman</span>
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </button>
            @else
                <button type="button" class="la-submit-btn" disabled>
                    Unit belum tersedia
                </button>
            @endif

            <div class="la-back-wrap">
                <a class="la-link sw-ico-link" href="{{ route('projects.show', $projectData->id) }}"><svg class="sw-ico-inline" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg><span>Kembali ke detail proyek</span></a>
            </div>
        </aside>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Pintasan tombol durasi tanggal pengembalian
    const presetBtns = document.querySelectorAll('.la-preset-btn');
    const dueDateInput = document.getElementById('laDueDateInput');

    if (presetBtns.length > 0 && dueDateInput) {
        presetBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const days = parseInt(btn.dataset.days, 10);
                const target = new Date();
                target.setDate(target.getDate() + days);
                const yyyy = target.getFullYear();
                const mm = String(target.getMonth() + 1).padStart(2, '0');
                const dd = String(target.getDate()).padStart(2, '0');
                dueDateInput.value = `${yyyy}-${mm}-${dd}`;
            });
        });
    }

    // Highlight active stepper link saat diklik
    const stepLinks = document.querySelectorAll('.la-step-link');
    stepLinks.forEach(link => {
        link.addEventListener('click', () => {
            stepLinks.forEach(l => l.classList.remove('active'));
            link.classList.add('active');
        });
    });
});
</script>
@endsection