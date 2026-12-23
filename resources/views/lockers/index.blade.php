@extends('layouts.app')

@section('title', 'Peta & Status Smart Locker — IoT Project Hub')

@section('content')
<style>
    /* ================= MODERN & UNIFIED SMART LOCKER MAP PAGE ================= */
    .lkm-shell {
        --lk-primary: #2563EB;
        --lk-primary-dark: #1D4ED8;
        --lk-accent: #0EA5E9;
        --lk-ink: #0F172A;
        --lk-muted: #64748B;
        --lk-border: #E2E8F0;
        --lk-bg: #F8FAFC;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        background:
            radial-gradient(circle at 12% 10%, rgba(37, 99, 235, 0.08), transparent 40%),
            radial-gradient(circle at 88% 85%, rgba(14, 165, 233, 0.08), transparent 44%),
            var(--lk-bg);
        min-height: calc(100vh - 72px);
        padding: 30px 0 68px;
        color: var(--lk-ink);
    }

    .lkm-wrap {
        max-width: 1160px;
        margin: 0 auto;
        padding: 0 24px;
    }

    /* Breadcrumb */
    .lkm-breadcrumb {
        display: inline-flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--lk-muted);
        margin-bottom: 18px;
    }

    .lkm-breadcrumb a {
        color: var(--lk-muted);
        text-decoration: none;
        transition: color 0.18s ease;
    }

    .lkm-breadcrumb a:hover {
        color: var(--lk-primary);
    }

    .lkm-breadcrumb .current {
        color: var(--lk-primary);
        font-weight: 700;
    }

    /* Hero Banner */
    .lkm-hero {
        position: relative;
        overflow: hidden;
        background: linear-gradient(145deg, #091126 0%, #132554 58%, #1E3A8A 100%);
        border-radius: 28px;
        padding: 36px 40px;
        color: #FFFFFF;
        margin-bottom: 28px;
        box-shadow: 0 22px 52px -18px rgba(15, 23, 42, 0.28);
    }

    .lkm-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(147, 197, 253, 0.16) 1.2px, transparent 1.2px);
        background-size: 22px 22px;
        pointer-events: none;
    }

    .lkm-hero::after {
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

    .lkm-hero-grid {
        position: relative;
        z-index: 2;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 24px;
    }

    .lkm-kicker {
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

    .lkm-live-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #34D399;
        box-shadow: 0 0 0 3px rgba(52, 211, 153, 0.25);
        animation: lkmPulse 2s infinite;
    }

    @keyframes lkmPulse {
        0%, 100% { transform: scale(0.95); opacity: 0.9; }
        50% { transform: scale(1.25); opacity: 1; }
    }

    .lkm-hero h1 {
        font-size: clamp(1.7rem, 3vw, 2.35rem);
        font-weight: 800;
        letter-spacing: -0.025em;
        line-height: 1.18;
        margin: 0 0 8px;
        color: #FFFFFF;
    }

    .lkm-hero p {
        font-size: 14px;
        line-height: 1.65;
        color: #CBD5E1;
        max-width: 600px;
        margin: 0;
    }

    /* Summary Counter Box in Hero */
    .lkm-summary-box {
        display: flex;
        gap: 14px;
        flex-wrap: wrap;
    }

    .lkm-sum-card {
        min-width: 135px;
        padding: 16px 20px;
        border-radius: 18px;
        background: rgba(255, 255, 255, 0.07);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.14);
    }

    .lkm-sum-card small {
        display: block;
        font-size: 11px;
        font-weight: 700;
        color: #93C5FD;
        margin-bottom: 4px;
    }

    .lkm-sum-card strong {
        font-size: 1.65rem;
        font-weight: 800;
        color: #FFFFFF;
        line-height: 1.1;
    }

    /* Locker Nodes Grid */
    .lkm-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
        gap: 22px;
    }

    .lkm-card {
        background: #FFFFFF;
        border: 1px solid var(--lk-border);
        border-radius: 24px;
        padding: 26px 26px 24px;
        box-shadow: 0 12px 32px -16px rgba(15, 23, 42, 0.08);
        display: flex;
        flex-direction: column;
        transition: transform 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
    }

    .lkm-card:hover {
        transform: translateY(-4px);
        border-color: #93C5FD;
        box-shadow: 0 22px 44px -18px rgba(37, 99, 235, 0.16);
    }

    .lkm-card-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 18px;
    }

    .lkm-node-ico {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%);
        border: 1px solid #BFDBFE;
        color: var(--lk-primary);
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .lkm-status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 11px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.04em;
    }

    .lkm-status-badge.available {
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        color: #059669;
    }

    .lkm-status-badge.full {
        background: #FFFBEB;
        border: 1px solid #FDE68A;
        color: #D97706;
    }

    .lkm-badge-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .lkm-node-name {
        font-size: 1.15rem;
        font-weight: 800;
        color: var(--lk-ink);
        margin: 0 0 4px;
    }

    .lkm-node-loc {
        font-size: 12.5px;
        color: var(--lk-muted);
        margin: 0 0 18px;
    }

    /* Big Counter */
    .lkm-counter-row {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 10px;
    }

    .lkm-counter-main {
        display: flex;
        align-items: baseline;
        gap: 6px;
    }

    .lkm-counter-main strong {
        font-size: 2.25rem;
        font-weight: 800;
        letter-spacing: -0.03em;
        color: var(--lk-ink);
        line-height: 1;
    }

    .lkm-counter-main span {
        font-size: 13.5px;
        font-weight: 600;
        color: var(--lk-muted);
    }

    .lkm-percent {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 12.5px;
        font-weight: 800;
        color: var(--lk-primary);
        background: #EFF6FF;
        padding: 3px 9px;
        border-radius: 8px;
    }

    /* Progress Bar */
    .lkm-progress-track {
        height: 8px;
        background: #F1F5F9;
        border-radius: 999px;
        overflow: hidden;
        margin-bottom: 18px;
    }

    .lkm-progress-fill {
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, #2563EB 0%, #0EA5E9 100%);
        transition: width 0.4s ease;
    }

    .lkm-progress-fill.is-empty {
        background: #F59E0B;
    }

    /* Visual Compartment Slots */
    .lkm-slots-label {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: var(--lk-muted);
        margin-bottom: 8px;
    }

    .lkm-slots-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(34px, 1fr));
        gap: 6px;
        margin-bottom: 20px;
    }

    .lkm-slot {
        height: 30px;
        border-radius: 8px;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 10.5px;
        font-weight: 700;
        display: grid;
        place-items: center;
    }

    .lkm-slot.ready {
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        color: var(--lk-primary);
    }

    .lkm-slot.used {
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        color: #94A3B8;
    }

    /* Card Footer */
    .lkm-card-foot {
        margin-top: auto;
        padding-top: 15px;
        border-top: 1px solid #F1F5F9;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        font-size: 12px;
        color: var(--lk-muted);
    }

    .lkm-card-link {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-weight: 700;
        color: var(--lk-primary);
        text-decoration: none;
    }

    .lkm-card-link:hover {
        text-decoration: underline;
    }

    @media (max-width: 640px) {
        .lkm-hero {
            padding: 26px 22px;
            border-radius: 22px;
        }

        .lkm-card {
            padding: 22px 20px;
            border-radius: 20px;
        }
    }

    /* Sawangun Responsive Polish */
    @media (max-width: 1024px) {
        .lkm-grid { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; }
    }
    @media (max-width: 640px) {
        .lkm-grid { grid-template-columns: 1fr !important; }
    }

</style>

@php
    $lockerCollection = collect($lockers ?? []);
    $totalReady = $lockerCollection->sum(fn ($item) => (int) ($item['ready'] ?? 0));
    $totalSlots = $lockerCollection->sum(fn ($item) => (int) ($item['total'] ?? 0));
@endphp

<section class="lkm-shell">
    <div class="lkm-wrap">
        {{-- BREADCRUMB --}}
        <nav class="lkm-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ url('/') }}">Beranda</a>
            <span>/</span>
            <span class="current">Peta &amp; Status Smart Locker</span>
        </nav>

        {{-- HERO BANNER --}}
        <header class="lkm-hero">
            <div class="lkm-hero-grid">
                <div>
                    <span class="lkm-kicker">
                        <span class="lkm-live-dot"></span>
                        <span>TELEMETRI NODE LOKER · REAL-TIME</span>
                    </span>
                    <h1>Peta &amp; Status Smart Locker</h1>
                    <p>Pantau ketersediaan kompartemen kit hardware di setiap titik kabinet Smart Locker Laboratorium IoT secara langsung sebelum mengajukan peminjaman.</p>
                </div>

                <div class="lkm-summary-box">
                    <div class="lkm-sum-card">
                        <small>Total Node Kabinet</small>
                        <strong>{{ $lockerCollection->count() }} Node</strong>
                    </div>
                    <div class="lkm-sum-card">
                        <small>Kompartemen Siap</small>
                        <strong>{{ $totalReady }} <span style="font-size:14px; font-weight:600; color:#93C5FD;">/ {{ $totalSlots }}</span></strong>
                    </div>
                </div>
            </div>
        </header>

        {{-- LOCKER CARDS GRID --}}
        <div class="lkm-grid">
            @foreach ($lockers as $i => $l)
                @php
                    $ready = (int) ($l['ready'] ?? 0);
                    $total = max(1, (int) ($l['total'] ?? 1));
                    $percent = (int) round(($ready / $total) * 100);
                    $hasAvailable = $ready > 0;
                    $location = $l['location'] ?? 'Gedung Fakultas Teknologi Informasi · UNSAP';
                @endphp

                <article class="lkm-card" data-locker="{{ $i }}">
                    <div class="lkm-card-top">
                        <div class="lkm-node-ico" aria-hidden="true">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                                <rect x="3" y="3" width="18" height="18" rx="3"/>
                                <line x1="12" y1="3" x2="12" y2="21"/>
                                <line x1="3" y1="12" x2="21" y2="12"/>
                            </svg>
                        </div>

                        <span class="lkm-status-badge {{ $hasAvailable ? 'available' : 'full' }}">
                            <span class="lkm-badge-dot"></span>
                            <span>{{ $hasAvailable ? 'Tersedia' : 'Penuh / Dipinjam' }}</span>
                        </span>
                    </div>

                    <h2 class="lkm-node-name">{{ $l['name'] }}</h2>
                    <p class="lkm-node-loc">{{ $location }}</p>

                    <div class="lkm-counter-row">
                        <div class="lkm-counter-main">
                            <strong data-ready>{{ $ready }}</strong>
                            <span>/ <span data-total>{{ $l['total'] }}</span> siap</span>
                        </div>
                        <span class="lkm-percent" data-percent>{{ $percent }}%</span>
                    </div>

                    <div class="lkm-progress-track">
                        <div data-bar class="lkm-progress-fill {{ $hasAvailable ? '' : 'is-empty' }}" style="width: {{ $percent }}%"></div>
                    </div>

                    <div class="lkm-slots-label">Visualisasi Slot Kompartemen</div>
                    <div class="lkm-slots-grid" aria-hidden="true">
                        @for ($slot = 1; $slot <= $total; $slot++)
                            <span class="lkm-slot {{ $slot <= $ready ? 'ready' : 'used' }}">
                                {{ str_pad($slot, 2, '0', STR_PAD_LEFT) }}
                            </span>
                        @endfor
                    </div>

                    <div class="lkm-card-foot">
                        <span>Sensor Loadcell &amp; Solenoid Aktif</span>
                        <a href="{{ Route::has('projects.index') ? route('projects.index') : url('/projects') }}" class="lkm-card-link">
                            <span>Pilih Kit</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection