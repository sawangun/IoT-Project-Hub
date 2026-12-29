@extends('layouts.app')

@section('title', 'Kit & Komponen — IoT Project Hub')

@section('content')
<style>
    /* ================= MODERN & UNIFIED KIT & COMPONENTS PAGE ================= */
    .ktc-shell {
        --kt-primary: #2563EB;
        --kt-primary-dark: #1D4ED8;
        --kt-accent: #0EA5E9;
        --kt-ink: #0F172A;
        --kt-muted: #64748B;
        --kt-border: #E2E8F0;
        --kt-bg: #F8FAFC;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        background:
            radial-gradient(circle at 12% 10%, rgba(37, 99, 235, 0.08), transparent 40%),
            radial-gradient(circle at 88% 85%, rgba(14, 165, 233, 0.08), transparent 44%),
            var(--kt-bg);
        min-height: calc(100vh - 72px);
        padding: 30px 0 68px;
        color: var(--kt-ink);
    }

    .ktc-wrap {
        max-width: 1120px;
        margin: 0 auto;
        padding: 0 24px;
    }

    /* Breadcrumb */
    .ktc-breadcrumb {
        display: inline-flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--kt-muted);
        margin-bottom: 18px;
    }

    .ktc-breadcrumb a {
        color: var(--kt-muted);
        text-decoration: none;
        transition: color 0.18s ease;
    }

    .ktc-breadcrumb a:hover {
        color: var(--kt-primary);
    }

    .ktc-breadcrumb .current {
        color: var(--kt-primary);
        font-weight: 700;
    }

    /* Hero Banner */
    .ktc-hero {
        position: relative;
        overflow: hidden;
        background: linear-gradient(145deg, #091126 0%, #132554 58%, #1E3A8A 100%);
        border-radius: 28px;
        padding: 36px 40px;
        color: #FFFFFF;
        margin-bottom: 26px;
        box-shadow: 0 22px 52px -18px rgba(15, 23, 42, 0.28);
    }

    .ktc-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(147, 197, 253, 0.16) 1.2px, transparent 1.2px);
        background-size: 22px 22px;
        pointer-events: none;
    }

    .ktc-hero::after {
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

    .ktc-hero-inner {
        position: relative;
        z-index: 2;
        max-width: 680px;
    }

    .ktc-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 5px 13px;
        border-radius: 999px;
        background: rgba(56, 189, 248, 0.16);
        border: 1px solid rgba(56, 189, 248, 0.35);
        color: #7DD3FC;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.06em;
        margin-bottom: 12px;
    }

    .ktc-hero h1 {
        font-size: clamp(1.7rem, 3vw, 2.35rem);
        font-weight: 800;
        letter-spacing: -0.025em;
        line-height: 1.18;
        margin: 0 0 8px;
        color: #FFFFFF;
    }

    .ktc-hero p {
        font-size: 14px;
        line-height: 1.65;
        color: #CBD5E1;
        margin: 0;
    }

    /* Main Coming Soon Card */
    .ktc-empty-card {
        background: #FFFFFF;
        border: 1px solid var(--kt-border);
        border-radius: 26px;
        padding: 48px 32px;
        text-align: center;
        box-shadow: 0 18px 44px -18px rgba(15, 23, 42, 0.09);
    }

    .ktc-icon-wrap {
        width: 68px;
        height: 68px;
        border-radius: 20px;
        background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%);
        border: 1px solid #BFDBFE;
        color: var(--kt-primary);
        display: grid;
        place-items: center;
        margin: 0 auto 20px;
        box-shadow: 0 12px 28px -12px rgba(37, 99, 235, 0.35);
    }

    .ktc-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 5px 13px;
        border-radius: 999px;
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        color: var(--kt-primary);
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.05em;
        margin-bottom: 14px;
    }

    .ktc-pulse {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--kt-primary);
        animation: ktcPulse 2s infinite;
    }

    @keyframes ktcPulse {
        0%, 100% { transform: scale(0.95); opacity: 0.85; }
        50% { transform: scale(1.25); opacity: 1; }
    }

    .ktc-empty-card h2 {
        font-size: 1.45rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--kt-ink);
        margin: 0 0 8px;
    }

    .ktc-empty-card p {
        font-size: 14.5px;
        line-height: 1.65;
        color: var(--kt-muted);
        max-width: 520px;
        margin: 0 auto 28px;
    }

    /* Action Buttons */
    .ktc-actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 12px;
    }

    .ktc-btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 46px;
        padding: 0 22px;
        border-radius: 13px;
        background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
        color: #FFFFFF;
        font-size: 13.8px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 12px 24px -8px rgba(37, 99, 235, 0.45);
        transition: all 0.2s ease;
    }

    .ktc-btn-primary:hover {
        background: linear-gradient(135deg, #1D4ED8 0%, #0EA5E9 100%);
        transform: translateY(-2px);
    }

    .ktc-btn-secondary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 46px;
        padding: 0 20px;
        border-radius: 13px;
        background: #FFFFFF;
        border: 1px solid #CBD5E1;
        color: var(--kt-ink);
        font-size: 13.8px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .ktc-btn-secondary:hover {
        border-color: #93C5FD;
        color: var(--kt-primary);
        background: #EFF6FF;
    }

    /* Preview Modules Grid */
    .ktc-preview-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-top: 36px;
        padding-top: 28px;
        border-top: 1px solid #F1F5F9;
        text-align: left;
    }

    .ktc-preview-item {
        background: #F8FAFC;
        border: 1px solid var(--kt-border);
        border-radius: 18px;
        padding: 18px 20px;
    }

    .ktc-preview-item strong {
        display: block;
        font-size: 13.5px;
        font-weight: 800;
        color: var(--kt-ink);
        margin-bottom: 4px;
    }

    .ktc-preview-item span {
        font-size: 12.5px;
        line-height: 1.55;
        color: var(--kt-muted);
    }

    @media (max-width: 768px) {
        .ktc-preview-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 640px) {
        .ktc-hero {
            padding: 26px 22px;
            border-radius: 22px;
        }

        .ktc-empty-card {
            padding: 36px 20px;
            border-radius: 22px;
        }
    }
</style>

<section class="ktc-shell">
    <div class="ktc-wrap">
        {{-- BREADCRUMB --}}
        <nav class="ktc-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ url('/') }}">Beranda</a>
            <span>/</span>
            <span class="current">Kit &amp; Komponen</span>
        </nav>

        {{-- HERO HEADER --}}
        <header class="ktc-hero">
            <div class="ktc-hero-inner">
                <span class="ktc-kicker">INVENTARIS HARDWARE · IOT PROJECT HUB</span>
                <h1>Kit &amp; Komponen</h1>
                <p>Katalog modul mikrokontroler, sensor presisi, aktuator, dan paket praktikum laboratorium yang terintegrasi dengan Smart Locker kampus.</p>
            </div>
        </header>

        {{-- MAIN PANEL --}}
        <div class="ktc-empty-card">
            <div class="ktc-icon-wrap" aria-hidden="true">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="4" y="4" width="16" height="16" rx="3"/>
                    <rect x="9" y="9" width="6" height="6" rx="1"/>
                    <path d="M9 1v3M15 1v3M9 20v3M15 20v3M20 9h3M20 14h3M1 9h3M1 14h3"/>
                </svg>
            </div>

            <span class="ktc-status-pill">
                <span class="ktc-pulse"></span>
                <span>SINKRONISASI KATALOG</span>
            </span>

            <h2>Konten Halaman Segera Hadir</h2>
            <p>Daftar lengkap paket kit praktikum dan komponen elektronika satuan sedang disiapkan agar terhubung langsung dengan ketersediaan slot Smart Locker.</p>

            <div class="ktc-actions">
                @if(\Illuminate\Support\Facades\Route::has('projects.index'))
                    <a href="{{ route('projects.index') }}" class="ktc-btn-primary">
                        <span>Eksplorasi Katalog Proyek</span>
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                @endif

                @if(\Illuminate\Support\Facades\Route::has('lockers.index'))
                    <a href="{{ route('lockers.index') }}" class="ktc-btn-secondary">
                        <span>Cek Peta Smart Locker</span>
                    </a>
                @endif
            </div>

            <div class="ktc-preview-grid">
                <div class="ktc-preview-item">
                    <strong>Mikrokontroler &amp; SoC</strong>
                    <span>ESP32, ESP8266, Arduino, Raspberry Pi Pico, dan board pengembangan teruji lab.</span>
                </div>
                <div class="ktc-preview-item">
                    <strong>Sensor &amp; Aktuator</strong>
                    <span>Modul sensor lingkungan, loadcell, RFID, relay, servo, dan driver motor presisi.</span>
                </div>
                <div class="ktc-preview-item">
                    <strong>Paket Bundle Riset</strong>
                    <span>Kit siap rakit lengkap dengan skematik wiring dan panduan peminjaman mandiri.</span>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection