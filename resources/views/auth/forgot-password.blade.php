@extends('layouts.app')

@section('title', 'Lupa Kata Sandi — IoT Project Hub')

@section('content')
<style>
    /* ================= MODERN & UNIFIED FORGOT PASSWORD PAGE ================= */
    .fp-shell {
        --fp-primary: #2563EB;
        --fp-primary-dark: #1D4ED8;
        --fp-accent: #0EA5E9;
        --fp-ink: #0F172A;
        --fp-muted: #64748B;
        --fp-border: #E2E8F0;
        --fp-bg: #F8FAFC;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        min-height: calc(100vh - 72px);
        background:
            radial-gradient(circle at 12% 14%, rgba(37, 99, 235, 0.11), transparent 42%),
            radial-gradient(circle at 88% 84%, rgba(14, 165, 233, 0.10), transparent 44%),
            var(--fp-bg);
        padding: 28px 24px 48px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        color: var(--fp-ink);
    }

    .fp-wrapper {
        max-width: 1060px;
        width: 100%;
        margin: 0 auto;
    }

    /* Top Bar */
    .fp-topbar {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 22px;
    }

    .fp-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 16px;
        border-radius: 12px;
        background: #FFFFFF;
        border: 1px solid var(--fp-border);
        color: var(--fp-ink);
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
        transition: all 0.2s ease;
    }

    .fp-back-btn:hover {
        border-color: #93C5FD;
        color: var(--fp-primary);
        background: #EFF6FF;
        transform: translateX(-2px);
    }

    .fp-top-badges {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }

    .fp-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 14px;
        border-radius: 999px;
        background: #FFFFFF;
        border: 1px solid #DBEAFE;
        color: var(--fp-primary);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.05em;
    }

    .fp-pill-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #10B981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.22);
        animation: fpPulse 2s infinite;
    }

    @keyframes fpPulse {
        0%, 100% { transform: scale(0.95); opacity: 0.9; }
        50% { transform: scale(1.22); opacity: 1; }
    }

    /* Main 2-Column Card */
    .fp-card {
        display: grid;
        grid-template-columns: 0.96fr 1.04fr;
        background: #FFFFFF;
        border: 1px solid var(--fp-border);
        border-radius: 30px;
        overflow: hidden;
        box-shadow: 0 24px 60px -18px rgba(15, 23, 42, 0.14);
    }

    /* Left Showcase Panel */
    .fp-showcase {
        position: relative;
        overflow: hidden;
        background: linear-gradient(155deg, #091126 0%, #132554 55%, #1E3A8A 100%);
        padding: 40px 38px;
        color: #FFFFFF;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .fp-showcase::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(147, 197, 253, 0.16) 1.2px, transparent 1.2px);
        background-size: 22px 22px;
        pointer-events: none;
    }

    .fp-showcase::after {
        content: "";
        position: absolute;
        width: 300px;
        height: 300px;
        right: -85px;
        bottom: -85px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(14, 165, 233, 0.28), transparent 70%);
        pointer-events: none;
    }

    .fp-showcase-inner {
        position: relative;
        z-index: 2;
    }

    .fp-node-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 24px;
    }

    .fp-node-chip {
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

    .fp-node-id {
        font-size: 11.5px;
        font-weight: 600;
        color: #94A3B8;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    }

    .fp-showcase h1 {
        font-size: clamp(1.8rem, 2.7vw, 2.25rem);
        font-weight: 800;
        line-height: 1.18;
        letter-spacing: -0.025em;
        margin: 0 0 12px;
        color: #FFFFFF;
    }

    .fp-showcase h1 span {
        background: linear-gradient(120deg, #60A5FA 0%, #38BDF8 50%, #34D399 100%);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .fp-showcase-desc {
        font-size: 14px;
        line-height: 1.65;
        color: #CBD5E1;
        margin: 0 0 26px;
    }

    /* Recovery Steps Box */
    .fp-steps {
        display: grid;
        gap: 12px;
    }

    .fp-step-item {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 13px 15px;
        border-radius: 15px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.09);
    }

    .fp-step-num {
        width: 28px;
        height: 28px;
        border-radius: 9px;
        background: rgba(56, 189, 248, 0.18);
        border: 1px solid rgba(125, 211, 252, 0.35);
        color: #7DD3FC;
        font-size: 12px;
        font-weight: 800;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .fp-step-item strong {
        display: block;
        font-size: 13.5px;
        font-weight: 700;
        color: #F8FAFC;
        margin-bottom: 2px;
    }

    .fp-step-item small {
        display: block;
        font-size: 12px;
        line-height: 1.5;
        color: #94A3B8;
    }

    .fp-showcase-foot {
        position: relative;
        z-index: 2;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 18px;
        margin-top: 26px;
        border-top: 1px solid rgba(255, 255, 255, 0.12);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.05em;
        color: #94A3B8;
    }

    /* Right Form Panel */
    .fp-form-panel {
        padding: 44px 44px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        background: #FFFFFF;
    }

    .fp-icon-badge {
        width: 50px;
        height: 50px;
        border-radius: 16px;
        background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%);
        border: 1px solid #BFDBFE;
        color: var(--fp-primary);
        display: grid;
        place-items: center;
        margin-bottom: 18px;
    }

    .fp-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.07em;
        color: var(--fp-primary);
        margin-bottom: 6px;
    }

    .fp-eyebrow i {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--fp-primary);
    }

    .fp-form-panel h2 {
        font-size: 1.7rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--fp-ink);
        margin: 0 0 8px;
    }

    .fp-subtitle {
        font-size: 14px;
        line-height: 1.65;
        color: var(--fp-muted);
        margin: 0 0 22px;
    }

    /* Status Notice */
    .fp-notice {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 16px 18px;
        border-radius: 16px;
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        color: #065F46;
        margin-bottom: 20px;
    }

    .fp-notice-ico {
        width: 38px;
        height: 38px;
        border-radius: 11px;
        background: #D1FAE5;
        color: #059669;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .fp-notice-body strong {
        display: block;
        font-size: 14px;
        font-weight: 800;
        margin-bottom: 4px;
    }

    .fp-notice-body p {
        font-size: 13px;
        line-height: 1.55;
        margin: 0 0 8px;
    }

    .fp-notice-tip {
        display: flex;
        align-items: flex-start;
        gap: 7px;
        padding: 9px 11px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.75);
        font-size: 12px;
        line-height: 1.5;
        color: #047857;
        font-weight: 600;
    }

    /* Error Alert */
    .fp-alert-error {
        padding: 13px 16px;
        border-radius: 14px;
        background: #FEF2F2;
        border: 1px solid #FECACA;
        color: #991B1B;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 18px;
    }

    .fp-alert-error p {
        margin: 0;
    }

    /* Form */
    .fp-field {
        margin-bottom: 18px;
    }

    .fp-field label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: var(--fp-ink);
        margin-bottom: 7px;
    }

    .fp-field label span {
        color: #EF4444;
    }

    .fp-input-group {
        position: relative;
        display: flex;
        align-items: center;
    }

    .fp-input-ico {
        position: absolute;
        left: 14px;
        color: #94A3B8;
        display: grid;
        place-items: center;
        pointer-events: none;
        transition: color 0.2s ease;
    }

    .fp-input-group input {
        width: 100%;
        height: 48px;
        padding: 0 16px 0 42px;
        border-radius: 14px;
        border: 1.5px solid #CBD5E1;
        background: #F8FAFC;
        font-family: inherit;
        font-size: 14px;
        font-weight: 500;
        color: var(--fp-ink);
        outline: none;
        transition: all 0.2s ease;
    }

    .fp-input-group input:focus {
        background: #FFFFFF;
        border-color: var(--fp-primary);
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
    }

    .fp-input-group:focus-within .fp-input-ico {
        color: var(--fp-primary);
    }

    .fp-submit-btn {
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

    .fp-submit-btn:hover {
        background: linear-gradient(135deg, #1D4ED8 0%, #0EA5E9 100%);
        transform: translateY(-2px);
        box-shadow: 0 16px 30px -6px rgba(37, 99, 235, 0.55);
    }

    .fp-footer-links {
        margin-top: 22px;
        padding-top: 18px;
        border-top: 1px solid #F1F5F9;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        font-size: 13px;
    }

    .fp-footer-links a {
        color: var(--fp-primary);
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .fp-footer-links a:hover {
        text-decoration: underline;
    }

    .fp-bottom-copy {
        text-align: center;
        font-size: 12px;
        color: #94A3B8;
        margin: 20px 0 0;
    }

    /* Responsive */
    @media (max-width: 900px) {
        .fp-card {
            grid-template-columns: 1fr;
        }

        .fp-showcase {
            padding: 32px 28px;
        }

        .fp-form-panel {
            padding: 34px 28px;
        }
    }

    @media (max-width: 520px) {
        .fp-shell {
            padding: 20px 16px 36px;
        }

        .fp-form-panel {
            padding: 28px 20px;
        }
    }
</style>

<section class="fp-shell">
    <div class="fp-wrapper">
        {{-- TOP BAR --}}
        <div class="fp-topbar">
            <a class="fp-back-btn" href="{{ route('login') }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                <span>Kembali ke Login</span>
            </a>

            <div class="fp-top-badges">
                <span class="fp-pill">
                    <span class="fp-pill-dot"></span>
                    <span>PEMULIHAN AKUN</span>
                </span>
                <span class="fp-pill" style="color:#475569; border-color:#E2E8F0;">
                    IoT Project Hub · UNSAP
                </span>
            </div>
        </div>

        {{-- MAIN 2-COLUMN CARD --}}
        <div class="fp-card">
            {{-- LEFT PANEL: ACCOUNT RECOVERY GUIDE --}}
            <aside class="fp-showcase">
                <div class="fp-showcase-inner">
                    <div class="fp-node-meta">
                        <span class="fp-node-chip">ACCOUNT RECOVERY</span>
                        <span class="fp-node-id">TTL: {{ config('services.supabase.recovery_link_minutes', 60) }} MIN</span>
                    </div>

                    <h1>Akses akun Anda <span>kembali.</span></h1>
                    <p class="fp-showcase-desc">Masukkan email yang digunakan saat mendaftar. Jika akun terdaftar, kami akan mengirim tautan untuk mengatur ulang kata sandi secara aman.</p>

                    <div class="fp-steps">
                        <div class="fp-step-item">
                            <span class="fp-step-num">1</span>
                            <div>
                                <strong>Kirim Email Terdaftar</strong>
                                <small>Gunakan alamat email akademik atau email yang terdaftar di IoT Project Hub.</small>
                            </div>
                        </div>

                        <div class="fp-step-item">
                            <span class="fp-step-num">2</span>
                            <div>
                                <strong>Buka Tautan Verifikasi</strong>
                                <small>Cek kotak masuk atau folder Spam. Tautan pemulihan berlaku selama {{ config('services.supabase.recovery_link_minutes', 60) }} menit.</small>
                            </div>
                        </div>

                        <div class="fp-step-item">
                            <span class="fp-step-num">3</span>
                            <div>
                                <strong>Buat Kata Sandi Baru</strong>
                                <small>Atur kata sandi minimal 8 karakter untuk kembali mengakses Smart Locker &amp; proyek Anda.</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="fp-showcase-foot">
                    <span>SECURE TOKEN RECOVERY</span>
                    <span>IoT PROJECT HUB</span>
                </div>
            </aside>

            {{-- RIGHT PANEL: FORM --}}
            <section class="fp-form-panel">
                <div class="fp-icon-badge" aria-hidden="true">
                    <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                        <rect x="2" y="4" width="20" height="16" rx="3"/>
                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                    </svg>
                </div>

                <span class="fp-eyebrow"><i></i> LUPA KATA SANDI</span>
                <h2>Atur ulang kata sandi</h2>
                <p class="fp-subtitle">Gunakan email akun Anda untuk menerima tautan pemulihan. Tautan kedaluwarsa dalam {{ config('services.supabase.recovery_link_minutes', 60) }} menit.</p>

                @if (session('status'))
                    <div class="fp-notice" role="status" aria-live="polite">
                        <div class="fp-notice-ico" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4.5 7.5 12 13l7.5-5.5M6 5.5h12A1.5 1.5 0 0 1 19.5 7v10A1.5 1.5 0 0 1 18 18.5H6A1.5 1.5 0 0 1 4.5 17V7A1.5 1.5 0 0 1 6 5.5Z" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <div class="fp-notice-body">
                            <strong>Permintaan pemulihan diterima</strong>
                            <p>{{ session('status') }}</p>
                            <div class="fp-notice-tip">
                                <span aria-hidden="true">ⓘ</span>
                                <span>Periksa juga folder Spam atau Promotions. Demi keamanan, tautan hanya dapat digunakan dalam {{ config('services.supabase.recovery_link_minutes', 60) }} menit.</span>
                            </div>
                        </div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="fp-alert-error" role="alert">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <div class="fp-field">
                        <label for="email">Email terdaftar <span>*</span></label>
                        <div class="fp-input-group">
                            <span class="fp-input-ico" aria-hidden="true">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="3"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                            </span>
                            <input id="email" name="email" type="email" autocomplete="email" placeholder="nama@mahasiswa.unsap.ac.id" value="{{ old('email') }}" required maxlength="255">
                        </div>
                    </div>

                    <button class="fp-submit-btn" type="submit">
                        <span>Kirim Tautan Pemulihan</span>
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </button>
                </form>

                <div class="fp-footer-links">
                    <a href="{{ route('login') }}">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                        <span>Kembali ke login</span>
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" style="color:#64748B; font-weight:600;">Belum punya akun? Daftar</a>
                    @endif
                </div>
            </section>
        </div>

        <p class="fp-bottom-copy">© {{ date('Y') }} IoT Project Hub — Sawangun Digital · Platform Kolaborasi Riset Kampus</p>
    </div>
</section>
@endsection