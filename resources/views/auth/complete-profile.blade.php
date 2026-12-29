@extends('layouts.app')

@section('title', 'Masuk — IoT Project Hub')

@section('content')
<style>
    /* ================= MODERN & UNIFIED LOGIN PAGE ================= */
    .auth-shell {
        --au-primary: #2563EB;
        --au-primary-dark: #1D4ED8;
        --au-accent: #0EA5E9;
        --au-ink: #0F172A;
        --au-muted: #64748B;
        --au-border: #E2E8F0;
        --au-bg: #F8FAFC;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        min-height: calc(100vh - 72px);
        background:
            radial-gradient(circle at 12% 14%, rgba(37, 99, 235, 0.11), transparent 42%),
            radial-gradient(circle at 88% 84%, rgba(14, 165, 233, 0.10), transparent 44%),
            var(--au-bg);
        padding: 28px 24px 48px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        color: var(--au-ink);
    }

    .auth-wrapper {
        max-width: 1140px;
        width: 100%;
        margin: 0 auto;
    }

    /* Top Bar */
    .auth-topbar {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 22px;
    }

    .auth-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 16px;
        border-radius: 12px;
        background: #FFFFFF;
        border: 1px solid var(--au-border);
        color: var(--au-ink);
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
        transition: all 0.2s ease;
    }

    .auth-back-btn:hover {
        border-color: #93C5FD;
        color: var(--au-primary);
        background: #EFF6FF;
        transform: translateX(-2px);
    }

    .auth-top-badges {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }

    .auth-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 14px;
        border-radius: 999px;
        background: #FFFFFF;
        border: 1px solid #DBEAFE;
        color: var(--au-primary);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.05em;
    }

    .auth-pill-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #10B981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.22);
        animation: auPulse 2s infinite;
    }

    @keyframes auPulse {
        0%, 100% { transform: scale(0.95); opacity: 0.9; }
        50% { transform: scale(1.22); opacity: 1; }
    }

    /* Main 2-Column Card */
    .auth-card {
        display: grid;
        grid-template-columns: 1.02fr 1fr;
        background: #FFFFFF;
        border: 1px solid var(--au-border);
        border-radius: 30px;
        overflow: hidden;
        box-shadow: 0 24px 60px -18px rgba(15, 23, 42, 0.14);
    }

    /* Left Showcase Panel */
    .auth-showcase {
        position: relative;
        overflow: hidden;
        background: linear-gradient(155deg, #091126 0%, #132554 55%, #1E3A8A 100%);
        padding: 40px 38px;
        color: #FFFFFF;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .auth-showcase::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(147, 197, 253, 0.16) 1.2px, transparent 1.2px);
        background-size: 22px 22px;
        pointer-events: none;
    }

    .auth-showcase::after {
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

    .auth-showcase-inner {
        position: relative;
        z-index: 2;
    }

    .auth-node-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 24px;
    }

    .auth-node-chip {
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

    .auth-node-id {
        font-size: 11.5px;
        font-weight: 600;
        color: #94A3B8;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    }

    .auth-showcase h1 {
        font-size: clamp(1.85rem, 2.8vw, 2.35rem);
        font-weight: 800;
        line-height: 1.18;
        letter-spacing: -0.025em;
        margin: 0 0 12px;
        color: #FFFFFF;
    }

    .auth-showcase h1 span {
        background: linear-gradient(120deg, #60A5FA 0%, #38BDF8 50%, #34D399 100%);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .auth-showcase-desc {
        font-size: 14px;
        line-height: 1.65;
        color: #CBD5E1;
        margin: 0 0 24px;
    }

    /* Hardware Telemetry Visual Box */
    .auth-hw-box {
        background: rgba(15, 23, 42, 0.65);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(96, 165, 250, 0.28);
        border-radius: 20px;
        padding: 18px 20px;
        margin-bottom: 24px;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08);
    }

    .auth-hw-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 14px;
    }

    .auth-hw-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.05em;
        color: #6EE7B7;
    }

    .auth-hw-proto {
        font-size: 11px;
        font-weight: 700;
        color: #93C5FD;
        background: rgba(37, 99, 235, 0.25);
        padding: 3px 9px;
        border-radius: 6px;
    }

    .auth-hw-chip-row {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 12px 14px;
        border-radius: 14px;
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.22), rgba(14, 165, 233, 0.12));
        border: 1px solid rgba(125, 211, 252, 0.25);
    }

    .auth-mcu-icon {
        width: 46px;
        height: 46px;
        border-radius: 13px;
        background: #2563EB;
        color: #FFFFFF;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.45);
    }

    .auth-hw-chip-row strong {
        display: block;
        font-size: 13.5px;
        font-weight: 800;
        color: #FFFFFF;
        margin-bottom: 2px;
    }

    .auth-hw-chip-row small {
        display: block;
        font-size: 12px;
        color: #94A3B8;
    }

    /* Feature List */
    .auth-features {
        display: grid;
        gap: 11px;
    }

    .auth-feat-item {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 12px 14px;
        border-radius: 15px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.09);
        transition: all 0.22s ease;
    }

    .auth-feat-item:hover {
        background: rgba(255, 255, 255, 0.09);
        border-color: rgba(96, 165, 250, 0.35);
        transform: translateX(4px);
    }

    .auth-feat-ico {
        width: 36px;
        height: 36px;
        border-radius: 11px;
        background: rgba(56, 189, 248, 0.16);
        color: #7DD3FC;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .auth-feat-item strong {
        display: block;
        font-size: 13.5px;
        font-weight: 700;
        color: #F8FAFC;
        margin-bottom: 1px;
    }

    .auth-feat-item small {
        display: block;
        font-size: 12px;
        color: #94A3B8;
    }

    .auth-showcase-foot {
        position: relative;
        z-index: 2;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 20px;
        margin-top: 24px;
        border-top: 1px solid rgba(255, 255, 255, 0.12);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.05em;
        color: #94A3B8;
    }

    /* Right Form Panel */
    .auth-form-panel {
        padding: 42px 44px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        background: #FFFFFF;
    }

    .auth-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.07em;
        color: var(--au-primary);
        margin-bottom: 8px;
    }

    .auth-eyebrow i {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--au-primary);
    }

    .auth-form-panel h2 {
        font-size: 1.75rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--au-ink);
        margin: 0 0 6px;
    }

    .auth-subtitle {
        font-size: 14px;
        color: var(--au-muted);
        margin: 0 0 22px;
    }

    /* SSO Card */
    .auth-sso-box {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 13px 16px;
        border-radius: 16px;
        background: #F8FAFC;
        border: 1px solid var(--au-border);
        margin-bottom: 20px;
    }

    .auth-sso-logo {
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

    .auth-sso-box strong {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: var(--au-ink);
    }

    .auth-sso-box small {
        display: block;
        font-size: 11.5px;
        color: var(--au-muted);
    }

    .auth-sso-tag {
        margin-left: auto;
        padding: 4px 10px;
        border-radius: 999px;
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        color: var(--au-primary);
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: 0.04em;
    }

    /* Divider */
    .auth-divider {
        position: relative;
        text-align: center;
        margin: 0 0 20px;
    }

    .auth-divider::before {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        top: 50%;
        height: 1px;
        background: #E2E8F0;
    }

    .auth-divider span {
        position: relative;
        background: #FFFFFF;
        padding: 0 12px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.06em;
        color: #94A3B8;
    }

    /* Alerts */
    .auth-alert-success {
        padding: 12px 15px;
        border-radius: 13px;
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        color: #065F46;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 16px;
    }

    .auth-alert-error {
        padding: 12px 15px;
        border-radius: 13px;
        background: #FEF2F2;
        border: 1px solid #FECACA;
        color: #991B1B;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 16px;
    }

    .auth-alert-error p {
        margin: 0;
    }

    /* Form Fields */
    .auth-field {
        margin-bottom: 16px;
    }

    .auth-label-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 7px;
    }

    .auth-field label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: var(--au-ink);
        margin-bottom: 7px;
    }

    .auth-label-row label {
        margin-bottom: 0;
    }

    .auth-field label span {
        color: #EF4444;
    }

    .auth-forgot {
        font-size: 12.5px;
        font-weight: 700;
        color: var(--au-primary);
        text-decoration: none;
    }

    .auth-forgot:hover {
        text-decoration: underline;
    }

    .auth-input-group {
        position: relative;
        display: flex;
        align-items: center;
    }

    .auth-input-ico {
        position: absolute;
        left: 14px;
        color: #94A3B8;
        display: grid;
        place-items: center;
        pointer-events: none;
        transition: color 0.2s ease;
    }

    .auth-input-group input {
        width: 100%;
        height: 48px;
        padding: 0 44px 0 42px;
        border-radius: 14px;
        border: 1.5px solid #CBD5E1;
        background: #F8FAFC;
        font-family: inherit;
        font-size: 14px;
        font-weight: 500;
        color: var(--au-ink);
        transition: all 0.2s ease;
        outline: none;
    }

    .auth-input-group input:focus {
        background: #FFFFFF;
        border-color: var(--au-primary);
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
    }

    .auth-input-group:focus-within .auth-input-ico {
        color: var(--au-primary);
    }

    .auth-eye-btn {
        position: absolute;
        right: 12px;
        background: transparent;
        border: none;
        color: #64748B;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: grid;
        place-items: center;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .auth-eye-btn:hover {
        background: #EFF6FF;
        color: var(--au-primary);
    }

    .auth-remember {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        font-size: 13px;
        font-weight: 600;
        color: #475569;
        cursor: pointer;
        margin: 2px 0 20px;
    }

    .auth-remember input {
        width: 16px;
        height: 16px;
        accent-color: var(--au-primary);
        border-radius: 4px;
        cursor: pointer;
    }

    .auth-submit-btn {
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
        gap: 8px;
        cursor: pointer;
        box-shadow: 0 12px 24px -6px rgba(37, 99, 235, 0.45);
        transition: all 0.22s ease;
    }

    .auth-submit-btn:hover {
        background: linear-gradient(135deg, #1D4ED8 0%, #0EA5E9 100%);
        transform: translateY(-2px);
        box-shadow: 0 16px 30px -6px rgba(37, 99, 235, 0.55);
    }

    .auth-register-line {
        text-align: center;
        font-size: 13.5px;
        color: var(--au-muted);
        margin: 18px 0 16px;
    }

    .auth-register-line a {
        color: var(--au-primary);
        font-weight: 700;
        text-decoration: none;
    }

    .auth-register-line a:hover {
        text-decoration: underline;
    }

    .auth-security-note {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 15px;
        border-radius: 14px;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
    }

    .auth-security-ico {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: #EFF6FF;
        color: var(--au-primary);
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .auth-security-note strong {
        display: block;
        font-size: 12.5px;
        font-weight: 700;
        color: var(--au-ink);
    }

    .auth-security-note small {
        display: block;
        font-size: 11.5px;
        color: var(--au-muted);
    }

    .auth-bottom-copy {
        text-align: center;
        font-size: 12px;
        color: #94A3B8;
        margin: 20px 0 0;
    }

    /* Responsive */
    @media (max-width: 920px) {
        .auth-card {
            grid-template-columns: 1fr;
        }

        .auth-showcase {
            padding: 32px 28px;
        }

        .auth-form-panel {
            padding: 34px 28px;
        }
    }

    @media (max-width: 520px) {
        .auth-shell {
            padding: 20px 16px 36px;
        }

        .auth-form-panel {
            padding: 28px 20px;
        }
    }
</style>

<section class="auth-shell">
    <div class="auth-wrapper">
        {{-- TOP BAR --}}
        <div class="auth-topbar">
            <a class="auth-back-btn" href="{{ route('home') }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                <span>Kembali ke Beranda</span>
            </a>

            <div class="auth-top-badges">
                <span class="auth-pill">
                    <span class="auth-pill-dot"></span>
                    <span>PORTAL RISET &amp; EKOSISTEM IoT</span>
                </span>
                <span class="auth-pill" style="color:#475569; border-color:#E2E8F0;">
                    FTI UNSAP · Smart Locker Online
                </span>
            </div>
        </div>

        {{-- MAIN AUTH CARD --}}
        <div class="auth-card">
            {{-- LEFT PANEL: IOT SHOWCASE --}}
            <aside class="auth-showcase">
                <div class="auth-showcase-inner">
                    <div class="auth-node-meta">
                        <span class="auth-node-chip">NEXUS NODE · UNSAP</span>
                        <span class="auth-node-id">SEC-ID: AUTH-{{ date('Y') }}</span>
                    </div>

                    <h1>Eksplorasi IoT <span>dimulai dari sini.</span></h1>
                    <p class="auth-showcase-desc">Masuk ke ruang kolaborasi riset, ajukan peminjaman perangkat di Smart Locker, dan kelola portofolio open-hardware kampus dalam satu portal.</p>

                    {{-- Hardware Status Visual --}}
                    <div class="auth-hw-box">
                        <div class="auth-hw-top">
                            <span class="auth-hw-badge">● SMART LAB NETWORK</span>
                            <span class="auth-hw-proto">ESP32 / LoRaWAN</span>
                        </div>
                        <div class="auth-hw-chip-row">
                            <div class="auth-mcu-icon" style="background:transparent;padding:0;border:none;overflow:hidden;">
                                <img src="{{ asset('logo/logo-iot-hub-loker.svg') }}" alt="Logo IoT Hub" width="36" height="36" style="width:100%;height:100%;object-fit:contain;display:block;border-radius:9px;">
                            </div>
                            <div>
                                <strong>IoT Project Hub — Gedung FTI</strong>
                                <small>Tiket QR terintegrasi • 3 Bank Loker Aktif</small>
                            </div>
                        </div>
                    </div>

                    {{-- Benefits --}}
                    <div class="auth-features">
                        <div class="auth-feat-item">
                            <div class="auth-feat-ico">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M9 3v18"/><circle cx="14.5" cy="12" r="1.5"/></svg>
                            </div>
                            <div>
                                <strong>Akses Smart Locker</strong>
                                <small>Kelola peminjaman instrumen dan modul praktikum via QR.</small>
                            </div>
                        </div>

                        <div class="auth-feat-item">
                            <div class="auth-feat-ico">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            </div>
                            <div>
                                <strong>Kolaborasi Riset &amp; Asisten AI</strong>
                                <small>Rancang skematik, cek komponen, dan kolaborasi lintas prodi.</small>
                            </div>
                        </div>

                        <div class="auth-feat-item">
                            <div class="auth-feat-ico">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
                            </div>
                            <div>
                                <strong>Portofolio Terintegrasi</strong>
                                <small>Dokumentasikan eksperimen dan publikasi proyek open-hardware.</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="auth-showcase-foot">
                    <span>BUILT FOR CAMPUS INNOVATORS</span>
                    <span>UNSAP · v2.8.4</span>
                </div>
            </aside>

            {{-- RIGHT PANEL: LOGIN FORM --}}
            <section class="auth-form-panel">
                <span class="auth-eyebrow"><i></i> SATU LANGKAH LAGI</span>
                <h2>Lengkapi profil</h2>
                <p class="auth-subtitle">Masuk sebagai {{ $user->email }}. Data ini cukup diisi sekali.</p>

                @if ($errors->any())
                    <div class="auth-alert-error" role="alert">@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
                @endif

                <form method="POST" action="{{ route('user.complete.store') }}">
                    @csrf
                    <div class="auth-field">
                        <label for="name">Nama lengkap <span>*</span></label>
                        <div class="auth-input-group">
                            <input id="name" name="name" type="text" maxlength="255" value="{{ old('name', $user->name) }}" required style="padding-left:14px">
                        </div>
                    </div>
                    @php
                        $autoNpm = '';
                        if (preg_match('/^(\d+)@student\.unsap\.ac\.id$/i', (string) ($user->email ?? ''), $npmMatch)) {
                            $autoNpm = $npmMatch[1];
                        }
                        $resolvedNpm = old('nim', $user->nim ?: $autoNpm);
                    @endphp
                    @if ($user->role === 'mahasiswa')
                    <div class="auth-field">
                        <label for="nim">NPM / NIM <span>*</span></label>
                        <div class="auth-input-group">
                            <input id="nim" name="nim" type="text" inputmode="numeric" maxlength="50" value="{{ $resolvedNpm }}" {{ $autoNpm !== '' ? 'readonly' : '' }} placeholder="Diambil otomatis dari email UNSAP" required style="padding-left:14px">
                        </div>
                        @if ($autoNpm !== '')
                            <span class="sw-npm-badge">✓ NPM otomatis diambil dari email {{ $user->email }}</span>
                        @endif
                    </div>
                    @endif
                    <div class="auth-field">
                        <label for="phone">Nomor WhatsApp <span>*</span></label>
                        <div class="sw-phone-group">
                            <span class="sw-phone-prefix">+62</span>
                            <input id="phone" name="phone" type="tel" inputmode="numeric" maxlength="20" value="{{ old('phone', $user->phone) }}" placeholder="81234567890" data-phone-62 required>
                        </div>
                    </div>
                    <button class="auth-submit-btn" type="submit"><span>Simpan dan lanjutkan</span></button>
                </form>
            </section>
        </div>

        <p class="auth-bottom-copy">© {{ date('Y') }} IoT Project Hub — Sawangun Digital · Platform Kolaborasi Riset Kampus</p>
    </div>
</section>

@endsection