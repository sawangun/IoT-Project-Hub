@extends('layouts.app')

@section('title', 'Daftar Akun — IoT Project Hub')

@section('content')
<style>
    /* ================= MODERN & UNIFIED REGISTER PAGE ================= */
    .reg-shell {
        --rg-primary: #2563EB;
        --rg-primary-dark: #1D4ED8;
        --rg-accent: #0EA5E9;
        --rg-ink: #0F172A;
        --rg-muted: #64748B;
        --rg-border: #E2E8F0;
        --rg-bg: #F8FAFC;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        min-height: calc(100vh - 72px);
        background:
            radial-gradient(circle at 12% 14%, rgba(37, 99, 235, 0.11), transparent 42%),
            radial-gradient(circle at 88% 84%, rgba(14, 165, 233, 0.10), transparent 44%),
            var(--rg-bg);
        padding: 28px 24px 52px;
        color: var(--rg-ink);
    }

    .reg-wrapper {
        max-width: 1220px;
        width: 100%;
        margin: 0 auto;
    }

    /* Top Bar */
    .reg-topbar {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 22px;
    }

    .reg-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 16px;
        border-radius: 12px;
        background: #FFFFFF;
        border: 1px solid var(--rg-border);
        color: var(--rg-ink);
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
        transition: all 0.2s ease;
    }

    .reg-back-btn:hover {
        border-color: #93C5FD;
        color: var(--rg-primary);
        background: #EFF6FF;
        transform: translateX(-2px);
    }

    .reg-top-badges {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }

    .reg-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 14px;
        border-radius: 999px;
        background: #FFFFFF;
        border: 1px solid #DBEAFE;
        color: var(--rg-primary);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.05em;
    }

    .reg-pill-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #10B981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.22);
        animation: rgPulse 2s infinite;
    }

    @keyframes rgPulse {
        0%, 100% { transform: scale(0.95); opacity: 0.9; }
        50% { transform: scale(1.22); opacity: 1; }
    }

    /* Main 2-Column Layout */
    .reg-card {
        display: grid;
        grid-template-columns: 0.88fr 1.18fr;
        background: #FFFFFF;
        border: 1px solid var(--rg-border);
        border-radius: 30px;
        overflow: hidden;
        box-shadow: 0 24px 60px -18px rgba(15, 23, 42, 0.14);
    }

    /* Left Showcase Panel */
    .reg-showcase {
        position: relative;
        overflow: hidden;
        background: linear-gradient(155deg, #091126 0%, #132554 55%, #1E3A8A 100%);
        padding: 40px 36px;
        color: #FFFFFF;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .reg-showcase::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(147, 197, 253, 0.16) 1.2px, transparent 1.2px);
        background-size: 22px 22px;
        pointer-events: none;
    }

    .reg-showcase::after {
        content: "";
        position: absolute;
        width: 320px;
        height: 320px;
        right: -90px;
        bottom: -90px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(14, 165, 233, 0.28), transparent 70%);
        pointer-events: none;
    }

    .reg-showcase-inner {
        position: relative;
        z-index: 2;
    }

    .reg-node-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 22px;
    }

    .reg-node-chip {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 5px 12px;
        border-radius: 8px;
        background: rgba(56, 189, 248, 0.16);
        border: 1px solid rgba(56, 189, 248, 0.35);
        color: #7DD3FC;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.06em;
    }

    .reg-node-id {
        font-size: 11.5px;
        font-weight: 600;
        color: #94A3B8;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    }

    .reg-showcase h2 {
        font-size: clamp(1.75rem, 2.6vw, 2.2rem);
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -0.025em;
        margin: 0 0 12px;
        color: #FFFFFF;
    }

    .reg-showcase h2 span {
        background: linear-gradient(120deg, #60A5FA 0%, #38BDF8 50%, #34D399 100%);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .reg-showcase-desc {
        font-size: 13.8px;
        line-height: 1.65;
        color: #CBD5E1;
        margin: 0 0 22px;
    }

    /* Lab Photo Card */
    .reg-photo-card {
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid rgba(125, 211, 252, 0.28);
        margin-bottom: 22px;
        height: 175px;
        background: #0F172A;
    }

    .reg-photo-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0.85;
        display: block;
    }

    .reg-photo-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(9, 17, 38, 0.12) 25%, rgba(9, 17, 38, 0.88) 100%);
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        padding: 14px 16px;
    }

    .reg-photo-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 11.5px;
        font-weight: 700;
        color: #6EE7B7;
    }

    .reg-photo-tag {
        font-size: 11px;
        font-weight: 700;
        color: #93C5FD;
        background: rgba(37, 99, 235, 0.35);
        border: 1px solid rgba(147, 197, 253, 0.3);
        padding: 3px 9px;
        border-radius: 7px;
    }

    /* Feature List */
    .reg-features {
        display: grid;
        gap: 11px;
    }

    .reg-feat-item {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 13px 14px;
        border-radius: 15px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.09);
        transition: all 0.22s ease;
    }

    .reg-feat-item:hover {
        background: rgba(255, 255, 255, 0.09);
        border-color: rgba(96, 165, 250, 0.35);
        transform: translateX(4px);
    }

    .reg-feat-ico {
        width: 36px;
        height: 36px;
        border-radius: 11px;
        background: rgba(56, 189, 248, 0.16);
        color: #7DD3FC;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .reg-feat-item strong {
        display: block;
        font-size: 13.5px;
        font-weight: 700;
        color: #F8FAFC;
        margin-bottom: 2px;
    }

    .reg-feat-item p {
        font-size: 12px;
        line-height: 1.5;
        color: #94A3B8;
        margin: 0;
    }

    .reg-showcase-foot {
        position: relative;
        z-index: 2;
        padding: 13px 16px;
        margin-top: 22px;
        border-radius: 14px;
        background: rgba(15, 23, 42, 0.55);
        border: 1px solid rgba(255, 255, 255, 0.1);
        font-size: 12px;
        color: #CBD5E1;
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .reg-showcase-foot strong {
        color: #7DD3FC;
    }

    /* Right Form Panel */
    .reg-form-panel {
        padding: 38px 42px;
        background: #FFFFFF;
    }

    .reg-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.07em;
        color: var(--rg-primary);
        margin-bottom: 8px;
    }

    .reg-eyebrow i {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--rg-primary);
    }

    .reg-form-panel h1 {
        font-size: 1.7rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--rg-ink);
        margin: 0 0 6px;
    }

    .reg-subtitle {
        font-size: 13.8px;
        line-height: 1.6;
        color: var(--rg-muted);
        margin: 0 0 20px;
    }

    /* SSO Box */
    .reg-sso-box {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 13px 16px;
        border-radius: 16px;
        background: #F8FAFC;
        border: 1px solid var(--rg-border);
        margin-bottom: 18px;
    }

    .reg-sso-logo {
        width: 38px;
        height: 38px;
        border-radius: 11px;
        background: linear-gradient(135deg, #2563EB, #0EA5E9);
        color: #FFFFFF;
        font-size: 15px;
        font-weight: 800;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .reg-sso-box strong {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: var(--rg-ink);
    }

    .reg-sso-box small {
        display: block;
        font-size: 11.5px;
        color: var(--rg-muted);
    }

    .reg-sso-tag {
        margin-left: auto;
        padding: 4px 10px;
        border-radius: 999px;
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        color: var(--rg-primary);
        font-size: 10.5px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* Divider */
    .reg-divider {
        position: relative;
        text-align: center;
        margin: 0 0 20px;
    }

    .reg-divider::before {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        top: 50%;
        height: 1px;
        background: #E2E8F0;
    }

    .reg-divider span {
        position: relative;
        background: #FFFFFF;
        padding: 0 12px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.06em;
        color: #94A3B8;
    }

    /* Grid Fields */
    .reg-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px 16px;
        margin-bottom: 18px;
    }

    .reg-field {
        display: flex;
        flex-direction: column;
    }

    .reg-field.full {
        grid-column: 1 / -1;
    }

    .reg-field label {
        font-size: 12.5px;
        font-weight: 700;
        color: var(--rg-ink);
        margin-bottom: 6px;
    }

    .reg-field label b {
        color: #EF4444;
    }

    .reg-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .reg-input-ico {
        position: absolute;
        left: 13px;
        color: #94A3B8;
        display: grid;
        place-items: center;
        pointer-events: none;
        transition: color 0.2s ease;
    }

    .reg-input-wrap input,
    .reg-input-wrap select {
        width: 100%;
        height: 45px;
        padding: 0 38px 0 39px;
        border-radius: 13px;
        border: 1.5px solid #CBD5E1;
        background: #F8FAFC;
        font-family: inherit;
        font-size: 13.5px;
        font-weight: 500;
        color: var(--rg-ink);
        outline: none;
        transition: all 0.2s ease;
        appearance: none;
        -webkit-appearance: none;
    }

    .reg-input-wrap select {
        cursor: pointer;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2364748B' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 13px center;
    }

    .reg-input-wrap input:focus,
    .reg-input-wrap select:focus {
        background-color: #FFFFFF;
        border-color: var(--rg-primary);
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
    }

    .reg-input-wrap:focus-within .reg-input-ico {
        color: var(--rg-primary);
    }

    .reg-eye-btn {
        position: absolute;
        right: 10px;
        background: transparent;
        border: none;
        color: #64748B;
        width: 30px;
        height: 30px;
        border-radius: 8px;
        display: grid;
        place-items: center;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .reg-eye-btn:hover {
        background: #EFF6FF;
        color: var(--rg-primary);
    }

    .reg-hint {
        font-size: 11.5px;
        color: var(--rg-muted);
        margin-top: 5px;
    }

    .reg-error {
        font-size: 11.5px;
        font-weight: 600;
        color: #DC2626;
        margin-top: 5px;
    }

    .reg-valid {
        font-size: 11.5px;
        font-weight: 600;
        color: #059669;
        margin-top: 5px;
    }

    /* Role Checkboxes */
    .reg-role-box {
        border: 1px solid var(--rg-border);
        border-radius: 16px;
        padding: 14px 16px;
        margin: 0 0 16px;
        background: #F8FAFC;
    }

    .reg-role-box legend {
        font-size: 12.5px;
        font-weight: 700;
        color: var(--rg-ink);
        padding: 0 6px;
    }

    .reg-role-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
        margin-top: 6px;
    }

    .reg-role-chip {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 12px;
        border-radius: 12px;
        background: #FFFFFF;
        border: 1.5px solid #E2E8F0;
        font-size: 12px;
        font-weight: 600;
        color: #334155;
        cursor: pointer;
        transition: all 0.18s ease;
    }

    .reg-role-chip:hover {
        border-color: #93C5FD;
        background: #EFF6FF;
    }

    .reg-role-chip input {
        width: 15px;
        height: 15px;
        accent-color: var(--rg-primary);
        flex-shrink: 0;
        cursor: pointer;
    }

    .reg-role-chip:has(input:checked) {
        border-color: var(--rg-primary);
        background: #EFF6FF;
        color: var(--rg-primary);
        font-weight: 700;
    }

    /* Terms */
    .reg-terms {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 12.5px;
        line-height: 1.55;
        color: #475569;
        margin-bottom: 18px;
        cursor: pointer;
    }

    .reg-terms input {
        width: 16px;
        height: 16px;
        margin-top: 2px;
        accent-color: var(--rg-primary);
        flex-shrink: 0;
        cursor: pointer;
    }

    .reg-terms a {
        color: var(--rg-primary);
        font-weight: 700;
        text-decoration: none;
    }

    .reg-terms a:hover {
        text-decoration: underline;
    }

    /* Submit Button */
    .reg-submit-btn {
        width: 100%;
        height: 48px;
        border: none;
        border-radius: 14px;
        background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
        color: #FFFFFF;
        font-family: inherit;
        font-size: 14.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        cursor: pointer;
        box-shadow: 0 12px 24px -6px rgba(37, 99, 235, 0.45);
        transition: all 0.22s ease;
    }

    .reg-submit-btn:hover {
        background: linear-gradient(135deg, #1D4ED8 0%, #0EA5E9 100%);
        transform: translateY(-2px);
        box-shadow: 0 16px 30px -6px rgba(37, 99, 235, 0.55);
    }

    .reg-login-line {
        text-align: center;
        font-size: 13.5px;
        color: var(--rg-muted);
        margin: 18px 0 16px;
    }

    .reg-login-line a {
        color: var(--rg-primary);
        font-weight: 700;
        text-decoration: none;
    }

    .reg-login-line a:hover {
        text-decoration: underline;
    }

    .reg-card-foot {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        padding-top: 14px;
        border-top: 1px solid #F1F5F9;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.05em;
        color: #94A3B8;
    }

    .reg-bottom-footer {
        max-width: 1220px;
        margin: 18px auto 0;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        font-size: 12px;
        color: #94A3B8;
    }

    .reg-bottom-footer a {
        color: #64748B;
        font-weight: 600;
        text-decoration: none;
        margin-left: 14px;
    }

    .reg-bottom-footer a:hover {
        color: var(--rg-primary);
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .reg-card {
            grid-template-columns: 1fr;
        }

        .reg-role-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 640px) {
        .reg-shell {
            padding: 20px 16px 36px;
        }

        .reg-form-panel {
            padding: 28px 20px;
        }

        .reg-showcase {
            padding: 28px 22px;
        }

        .reg-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<section class="reg-shell">
    <div class="reg-wrapper">
        {{-- TOP BAR --}}
        <div class="reg-topbar">
            <a href="{{ route('home') }}" class="reg-back-btn">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                <span>Kembali ke Beranda</span>
            </a>

            <div class="reg-top-badges">
                <span class="reg-pill">
                    <span class="reg-pill-dot"></span>
                    <span>REGISTRASI EKOSISTEM PERANGKAT KERAS KAMPUS</span>
                </span>
                <span class="reg-pill" style="color:#475569; border-color:#E2E8F0;">
                    FTI UNSAP · Node Online (v2.8.4)
                </span>
            </div>
        </div>

        {{-- MAIN REGISTER CARD --}}
        <div class="reg-card">
            {{-- LEFT PANEL: LAB INFRASTRUCTURE SHOWCASE --}}
            <aside class="reg-showcase">
                <div class="reg-showcase-inner">
                    <div class="reg-node-meta">
                        <span class="reg-node-chip">NEXUS NODE · UNSAP</span>
                        <span class="reg-node-id">SEC-ID: FT-LAB-{{ date('Y') }}</span>
                    </div>

                    <h2>Infrastruktur Lab IoT <span>dalam Genggaman</span></h2>
                    <p class="reg-showcase-desc">Akses cepat instrumen riset, peminjaman modul mikrokontroler real-time di Smart Locker, dan kolaborasi repositori open-hardware lintas program studi.</p>

                    <div class="reg-photo-card">
                        <img src="https://images.unsplash.com/photo-1581092921461-eab62e97a780?auto=format&fit=crop&w=900&q=85" alt="Mahasiswa bekerja dengan perangkat elektronik" loading="lazy">
                        <div class="reg-photo-overlay">
                            <span class="reg-photo-status">● Smart Locker Active: 24 Unit</span>
                            <span class="reg-photo-tag">ESP32 / LoRaWAN</span>
                        </div>
                    </div>

                    <div class="reg-features">
                        <div class="reg-feat-item">
                            <div class="reg-feat-ico">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M9 3v18"/><circle cx="14.5" cy="12" r="1.5"/></svg>
                            </div>
                            <div>
                                <strong>Akses Terjadwal Smart Locker</strong>
                                <p>Ajukan peminjaman mikrokontroler &amp; sensor dari dashboard, lalu ambil di loker dengan verifikasi QR petugas lab.</p>
                            </div>
                        </div>

                        <div class="reg-feat-item">
                            <div class="reg-feat-ico">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                            </div>
                            <div>
                                <strong>Asisten AI &amp; Komponen Terkurasi</strong>
                                <p>Konsultasikan rancangan skematik dengan Asisten AI dan pilih kit praktikum teruji standar laboratorium.</p>
                            </div>
                        </div>

                        <div class="reg-feat-item">
                            <div class="reg-feat-ico">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
                            </div>
                            <div>
                                <strong>Portofolio Riset Terindeks</strong>
                                <p>Publikasikan prototipe tugas akhir Anda, bagikan skematik open-hardware, dan bangun portofolio kampus.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="reg-showcase-foot">
                    <span>●</span>
                    <span>Terintegrasi dengan Ekosistem Akademik <strong>FTI UNSAP.</strong></span>
                </div>
            </aside>

            {{-- RIGHT PANEL: REGISTRATION FORM --}}
            <div class="reg-form-panel">
                <span class="reg-eyebrow"><i></i> LANGKAH 1 DARI 2 · REGISTRASI PROFIL</span>
                <h1>Buat Akun Peneliti &amp; Mahasiswa</h1>
                <p class="reg-subtitle">Daftarkan identitas akademik Anda untuk mendapatkan akses peminjaman Smart Locker, unduh source code open-hardware, dan terbitkan proyek IoT.</p>

                <div class="reg-sso-box">
                    <div class="reg-sso-logo">U</div>
                    <div>
                        <strong>Daftar Cepat via SSO Universitas</strong>
                        <small>Otomatis memvalidasi status mahasiswa aktif dengan akun SSO Kampus.</small>
                    </div>
                    <span class="reg-sso-tag">SEGERA</span>
                </div>

                <div class="reg-divider"><span>ATAU LENGKAPI FORMULIR PENDAFTARAN MANUAL</span></div>

                <form method="POST" action="{{ route('register.store') }}" class="signup-form">
                    @csrf

                    <div class="reg-grid">
                        {{-- Nama Lengkap --}}
                        <div class="reg-field">
                            <label for="name">Nama Lengkap Sesuai KTM <b>*</b></label>
                            <div class="reg-input-wrap">
                                <span class="reg-input-ico" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                </span>
                                <input id="name" name="name" type="text" value="{{ old('name') }}" placeholder="Rafi Pratama" required autocomplete="name">
                            </div>
                            @error('name')<small class="reg-error">{{ $message }}</small>@enderror
                        </div>

                        {{-- NIM --}}
                        <div class="reg-field">
                            <label for="student_id">NIM / Nomor Induk Mahasiswa</label>
                            <div class="reg-input-wrap">
                                <span class="reg-input-ico" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"/><line x1="7" y1="9" x2="17" y2="9"/><line x1="7" y1="13" x2="13" y2="13"/></svg>
                                </span>
                                <input id="student_id" name="student_id" type="text" value="{{ old('student_id') }}" placeholder="2110502041">
                            </div>
                            @error('student_id')<small class="reg-error">{{ $message }}</small>@enderror
                        </div>

                        {{-- Email --}}
                        <div class="reg-field">
                            <label for="email">Email Akademik Kampus <b>*</b></label>
                            <div class="reg-input-wrap">
                                <span class="reg-input-ico" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="3"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                                </span>
                                <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@mahasiswa.unsap.ac.id" required autocomplete="email">
                            </div>
                            @error('email')<small class="reg-error">{{ $message }}</small>@enderror
                        </div>

                        {{-- Program Studi --}}
                        <div class="reg-field">
                            <label for="department">Departemen / Program Studi <b>*</b></label>
                            <div class="reg-input-wrap">
                                <span class="reg-input-ico" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                                </span>
                                <select id="department" name="department" required>
                                    <option value="">Pilih Program Studi Anda</option>
                                    <option value="Teknik Informatika" @selected(old('department') === 'Teknik Informatika')>Teknik Informatika</option>
                                    <option value="Sistem Informasi" @selected(old('department') === 'Sistem Informasi')>Sistem Informasi</option>
                                    <option value="Lainnya" @selected(old('department') === 'Lainnya')>Lainnya</option>
                                </select>
                            </div>
                            @error('department')<small class="reg-error">{{ $message }}</small>@enderror
                        </div>

                        {{-- Angkatan --}}
                        <div class="reg-field">
                            <label for="year">Angkatan / Tahun Masuk <b>*</b></label>
                            <div class="reg-input-wrap">
                                <span class="reg-input-ico" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                </span>
                                <input id="year" name="year" type="number" min="1990" max="{{ date('Y') + 1 }}" value="{{ old('year') }}" placeholder="{{ date('Y') }}" required>
                            </div>
                            @error('year')<small class="reg-error">{{ $message }}</small>@enderror
                        </div>

                        {{-- WhatsApp --}}
                        <div class="reg-field">
                            <label for="phone">Nomor WhatsApp Aktif <b>*</b></label>
                            <div class="reg-input-wrap">
                                <span class="reg-input-ico" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                </span>
                                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" placeholder="081234567890" required autocomplete="tel">
                            </div>
                            <small class="reg-hint">Digunakan untuk notifikasi peminjaman &amp; verifikasi loker.</small>
                            @error('phone')<small class="reg-error">{{ $message }}</small>@enderror
                        </div>

                        {{-- Jenis Akun --}}
                        <div class="reg-field">
                            <label for="account_type">Jenis Akun <b>*</b></label>
                            <div class="reg-input-wrap">
                                <span class="reg-input-ico" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><polyline points="17 11 19 13 23 9"/></svg>
                                </span>
                                <select id="account_type" name="account_type" required>
                                    <option value="mahasiswa" @selected(old('account_type', 'mahasiswa') === 'mahasiswa')>Mahasiswa</option>
                                    <option value="umum" @selected(old('account_type') === 'umum')>Umum</option>
                                </select>
                            </div>
                            @error('account_type')<small class="reg-error">{{ $message }}</small>@enderror
                        </div>

                        {{-- Kata Sandi --}}
                        <div class="reg-field">
                            <label for="password">Kata Sandi <b>*</b></label>
                            <div class="reg-input-wrap">
                                <span class="reg-input-ico" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                </span>
                                <input id="password" name="password" type="password" placeholder="Minimal 8 karakter" required autocomplete="new-password">
                                <button class="reg-eye-btn password-toggle" type="button" data-target="password" aria-label="Tampilkan kata sandi">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>
                            <small id="password-hint" class="reg-hint" aria-live="polite">Minimal 8 karakter.</small>
                            @error('password')<small class="reg-error">{{ $message }}</small>@enderror
                        </div>

                        {{-- Konfirmasi Kata Sandi --}}
                        <div class="reg-field full">
                            <label for="password_confirmation">Konfirmasi Kata Sandi <b>*</b></label>
                            <div class="reg-input-wrap">
                                <span class="reg-input-ico" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                                </span>
                                <input id="password_confirmation" name="password_confirmation" type="password" placeholder="Ulangi kata sandi yang sama" required autocomplete="new-password">
                                <button class="reg-eye-btn password-toggle" type="button" data-target="password_confirmation" aria-label="Tampilkan konfirmasi kata sandi">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>
                            <small id="password-confirmation-hint" class="reg-hint" aria-live="polite">Masukkan ulang kata sandi yang sama.</small>
                        </div>
                    </div>

                    {{-- Peran Utama & Minat --}}
                    <fieldset class="reg-role-box">
                        <legend>Peran Utama &amp; Minat Ekosistem IoT (Pilih yang relevan)</legend>
                        <div class="reg-role-grid">
                            <label class="reg-role-chip">
                                <input type="checkbox" name="interests[]" value="Peminjam Hardware Praktikum" @checked(in_array('Peminjam Hardware Praktikum', old('interests', [])))>
                                <span>Peminjam Hardware Praktikum</span>
                            </label>
                            <label class="reg-role-chip">
                                <input type="checkbox" name="interests[]" value="Pengembang Riset Skripsi" @checked(in_array('Pengembang Riset Skripsi', old('interests', [])))>
                                <span>Pengembang Riset Skripsi</span>
                            </label>
                            <label class="reg-role-chip">
                                <input type="checkbox" name="interests[]" value="Dosen / Pembimbing Lab" @checked(in_array('Dosen / Pembimbing Lab', old('interests', [])))>
                                <span>Dosen / Pembimbing Lab</span>
                            </label>
                        </div>
                    </fieldset>

                    {{-- Persetujuan --}}
                    <label class="reg-terms">
                        <input type="checkbox" name="terms" value="1" required>
                        <span>Saya menyetujui <a href="{{ Route::has('service.info') ? route('service.info') . '#peminjaman' : '#terms' }}">Ketentuan Peminjaman Hardware Smart Locker</a>, Standar Lisensi Open-Hardware (OSHWA), dan <a href="{{ Route::has('service.info') ? route('service.info') . '#data' : '#privacy' }}">Kebijakan Privasi Kampus</a>.</span>
                    </label>
                    @error('terms')<small class="reg-error" style="display:block; margin:-10px 0 14px;">{{ $message }}</small>@enderror

                    <button class="reg-submit-btn" type="submit">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                        <span>Daftar &amp; Masuk Sekarang</span>
                    </button>
                </form>

                <p class="reg-login-line">
                    Sudah memiliki akun terdaftar? <a href="{{ route('login') }}">Masuk ke Akun Anda</a>
                </p>

                <div class="reg-card-foot">
                    <span>TLS 1.3 · 256-BIT ENCRYPTION</span>
                    <span>SMART LOCKER API: READY</span>
                </div>
            </div>
        </div>

        <div class="reg-bottom-footer">
            <span>© {{ date('Y') }} IoT Project Hub — Sawangun Digital. Platform Kolaborasi &amp; Peminjaman Hardware Mahasiswa.</span>
            <div>
                <a href="{{ Route::has('service.info') ? route('service.info') . '#data' : '#privacy' }}">Privasi</a>
                <a href="{{ Route::has('service.info') ? route('service.info') . '#peminjaman' : '#terms' }}">Ketentuan</a>
            </div>
        </div>
    </div>
</section>

<script>
const passwordInput = document.getElementById('password');
const confirmationInput = document.getElementById('password_confirmation');
const passwordHint = document.getElementById('password-hint');
const confirmationHint = document.getElementById('password-confirmation-hint');
const registerForm = document.querySelector('.signup-form');

function validatePasswords() {
    const password = passwordInput.value;
    const confirmation = confirmationInput.value;
    const longEnough = password.length >= 8;

    passwordInput.setCustomValidity(password && !longEnough ? 'Kata sandi minimal 8 karakter.' : '');
    passwordHint.textContent = password && !longEnough
        ? 'Kata sandi masih kurang dari 8 karakter.'
        : (longEnough ? '✓ Panjang kata sandi sudah cukup.' : 'Minimal 8 karakter.');
    passwordHint.className = password && !longEnough
        ? 'reg-error'
        : (longEnough ? 'reg-valid' : 'reg-hint');

    const matches = confirmation.length > 0 && password === confirmation;
    confirmationInput.setCustomValidity(confirmation && !matches ? 'Konfirmasi kata sandi tidak cocok.' : '');
    confirmationHint.textContent = !confirmation
        ? 'Masukkan ulang kata sandi yang sama.'
        : (matches ? '✓ Kata sandi cocok.' : 'Kata sandi belum cocok.');
    confirmationHint.className = !confirmation
        ? 'reg-hint'
        : (matches ? 'reg-valid' : 'reg-error');
}

passwordInput.addEventListener('input', validatePasswords);
confirmationInput.addEventListener('input', validatePasswords);
registerForm.addEventListener('submit', event => {
    validatePasswords();
    if (!registerForm.checkValidity()) {
        event.preventDefault();
        registerForm.reportValidity();
    }
});

document.querySelectorAll('.password-toggle').forEach(button => {
    button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.target);
        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        button.innerHTML = isHidden
            ? '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>'
            : '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
    });
});
</script>
@endsection