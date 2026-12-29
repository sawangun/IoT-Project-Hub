@extends('layouts.app')
@section('title', ($showAvailableUnits ? 'Cari Perangkat' : 'Peminjaman Berlangsung').' | IoT Project Hub')

@section('content')
<style>
    /* ================= MODERN BORROWING & AVAILABLE UNITS STYLING ================= */
    .bp-wrapper {
        --bp-primary: #2563EB;
        --bp-primary-dark: #1D4ED8;
        --bp-accent: #0EA5E9;
        --bp-ink: #0F172A;
        --bp-muted: #64748B;
        --bp-border: #E2E8F0;
        --bp-surface: #FFFFFF;
        --bp-bg: #F8FAFC;
        max-width: 1180px;
        margin: 0 auto;
        padding: 28px 24px 72px;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        color: var(--bp-ink);
    }

    /* Breadcrumb */
    .bp-breadcrumb {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 600;
        color: var(--bp-muted);
        margin-bottom: 14px;
    }

    .bp-breadcrumb a {
        color: var(--bp-primary);
        text-decoration: none;
    }

    .bp-breadcrumb a:hover {
        text-decoration: underline;
    }

    /* Hero Banner */
    .bp-hero-card {
        position: relative;
        overflow: hidden;
        background:
            radial-gradient(circle at 92% 15%, rgba(37, 99, 235, 0.12), transparent 45%),
            radial-gradient(circle at 8% 90%, rgba(14, 165, 233, 0.08), transparent 40%),
            #FFFFFF;
        border: 1px solid var(--bp-border);
        border-radius: 22px;
        padding: 32px 34px;
        margin-bottom: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 24px;
        box-shadow: 0 10px 30px -12px rgba(15, 23, 42, 0.06);
    }

    .bp-kicker {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 5px 12px;
        border-radius: 999px;
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        color: var(--bp-primary);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        margin-bottom: 12px;
    }

    .bp-kicker-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--bp-primary);
    }

    .bp-hero-copy h1 {
        font-size: clamp(1.65rem, 2.8vw, 2.25rem);
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -0.02em;
        color: var(--bp-ink);
        margin: 0 0 10px;
    }

    .bp-hero-copy p {
        font-size: 0.95rem;
        line-height: 1.6;
        color: var(--bp-muted);
        max-width: 620px;
        margin: 0;
    }

    .bp-hero-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
    }

    /* Buttons */
    .bp-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: 12px;
        font-size: 0.88rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
        cursor: pointer;
        border: 1px solid transparent;
        white-space: nowrap;
    }

    .bp-btn-primary {
        background: var(--bp-primary);
        color: #FFFFFF;
        box-shadow: 0 10px 20px -6px rgba(37, 99, 235, 0.42);
    }

    .bp-btn-primary:hover {
        background: var(--bp-primary-dark);
        transform: translateY(-2px);
    }

    .bp-btn-secondary {
        background: #FFFFFF;
        color: var(--bp-ink);
        border-color: var(--bp-border);
    }

    .bp-btn-secondary:hover {
        background: #F8FAFC;
        border-color: #CBD5E1;
        transform: translateY(-2px);
    }

    .bp-btn-emerald {
        background: #059669;
        color: #FFFFFF;
        box-shadow: 0 10px 20px -6px rgba(5, 150, 105, 0.38);
    }

    .bp-btn-emerald:hover {
        background: #047857;
        transform: translateY(-2px);
    }

    /* Alerts */
    .bp-alert {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 14px 18px;
        border-radius: 14px;
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .bp-alert.success {
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        color: #065F46;
    }

    .bp-alert.error {
        background: #FEF2F2;
        border: 1px solid #FECACA;
        color: #991B1B;
    }

    /* 4 Stat Cards */
    .bp-stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 28px;
    }

    .bp-stat-card {
        background: #FFFFFF;
        border: 1px solid var(--bp-border);
        border-radius: 18px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 16px;
        position: relative;
        overflow: hidden;
        transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
    }

    .bp-stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 16px 30px -12px rgba(15, 23, 42, 0.10);
        border-color: #CBD5E1;
    }

    .bp-stat-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
    }

    .bp-stat-card.blue::before { background: #2563EB; }
    .bp-stat-card.amber::before { background: #F59E0B; }
    .bp-stat-card.emerald::before { background: #10B981; }
    .bp-stat-card.rose::before { background: #EF4444; }

    .bp-stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .bp-stat-icon.blue { background: #EFF6FF; color: #2563EB; }
    .bp-stat-icon.amber { background: #FFFBEB; color: #D97706; }
    .bp-stat-icon.emerald { background: #ECFDF5; color: #059669; }
    .bp-stat-icon.rose { background: #FEF2F2; color: #DC2626; }

    .bp-stat-info strong {
        display: block;
        font-size: 1.65rem;
        font-weight: 800;
        line-height: 1.1;
        color: var(--bp-ink);
    }

    .bp-stat-info small {
        display: block;
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--bp-muted);
        margin-top: 3px;
    }

    /* Section Container Card */
    .bp-panel {
        background: #FFFFFF;
        border: 1px solid var(--bp-border);
        border-radius: 22px;
        padding: 28px 30px;
        margin-bottom: 26px;
        box-shadow: 0 6px 20px -10px rgba(15, 23, 42, 0.05);
    }

    .bp-panel-head {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: flex-end;
        gap: 16px;
        margin-bottom: 22px;
    }

    .bp-panel-head h2 {
        font-size: 1.35rem;
        font-weight: 800;
        color: var(--bp-ink);
        margin: 0 0 4px;
    }

    .bp-panel-head p {
        font-size: 0.88rem;
        color: var(--bp-muted);
        margin: 0;
    }

    .bp-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.88rem;
        font-weight: 700;
        color: var(--bp-primary);
        text-decoration: none;
    }

    .bp-link:hover {
        text-decoration: underline;
    }

    /* Filter & Search Bar for Available Units */
    .bp-unit-toolbar {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        background: #F8FAFC;
        border: 1px solid var(--bp-border);
        border-radius: 16px;
        padding: 12px 16px;
        margin-bottom: 22px;
    }

    .bp-filter-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .bp-pill-btn {
        border: 1px solid var(--bp-border);
        background: #FFFFFF;
        color: #475569;
        font-family: inherit;
        font-size: 12.5px;
        font-weight: 700;
        padding: 7px 14px;
        border-radius: 999px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .bp-pill-btn:hover {
        border-color: #93C5FD;
        color: var(--bp-primary);
    }

    .bp-pill-btn.active {
        background: var(--bp-primary);
        border-color: var(--bp-primary);
        color: #FFFFFF;
        box-shadow: 0 6px 14px -4px rgba(37, 99, 235, 0.35);
    }

    .bp-unit-search {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #FFFFFF;
        border: 1px solid var(--bp-border);
        border-radius: 12px;
        padding: 8px 14px;
        color: var(--bp-muted);
    }

    .bp-unit-search:focus-within {
        border-color: var(--bp-primary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .bp-unit-search input {
        border: none;
        background: transparent;
        outline: none;
        font-family: inherit;
        font-size: 13px;
        color: var(--bp-ink);
        width: 210px;
    }

    /* Available Units Grid (Enhanced) */
    .bp-units-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }

    .bp-unit-card {
        border: 1px solid var(--bp-border);
        border-radius: 18px;
        padding: 20px;
        background: #FFFFFF;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 16px;
        position: relative;
        transition: all 0.22s ease;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.02);
    }

    .bp-unit-card:hover {
        border-color: #93C5FD;
        transform: translateY(-4px);
        box-shadow: 0 18px 32px -14px rgba(37, 99, 235, 0.18);
    }

    .bp-unit-top {
        display: flex;
        align-items: flex-start;
        gap: 14px;
    }

    .bp-unit-icon-box {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%);
        border: 1px solid #BFDBFE;
        color: var(--bp-primary);
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .bp-unit-meta-top {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
        margin-bottom: 6px;
    }

    .bp-serial-chip {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.04em;
        color: #1E40AF;
        background: #EFF6FF;
        border: 1px solid #DBEAFE;
        padding: 2px 9px;
        border-radius: 999px;
    }

    .bp-level-chip {
        font-size: 11px;
        font-weight: 700;
        padding: 2px 9px;
        border-radius: 999px;
        background: #F1F5F9;
        color: #475569;
    }

    .bp-level-chip.pemula,
    .bp-level-chip.beginner {
        background: #E0F2FE;
        color: #0369A1;
    }

    .bp-level-chip.menengah,
    .bp-level-chip.intermediate {
        background: #FEF3C7;
        color: #B45309;
    }

    .bp-level-chip.mahir,
    .bp-level-chip.advanced {
        background: #EDE9FE;
        color: #6D28D9;
    }

    .bp-unit-copy h3 {
        font-size: 1.03rem;
        font-weight: 800;
        line-height: 1.35;
        color: var(--bp-ink);
        margin: 0;
    }

    .bp-unit-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding-top: 14px;
        border-top: 1px dashed var(--bp-border);
    }

    .bp-condition-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 11.5px;
        font-weight: 700;
        color: #047857;
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        padding: 4px 10px;
        border-radius: 999px;
    }

    /* Active Borrowing Cards */
    .bp-loan-list {
        display: grid;
        gap: 14px;
    }

    .bp-loan-card {
        border: 1px solid var(--bp-border);
        border-radius: 16px;
        padding: 20px;
        background: #F8FAFC;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        transition: all 0.2s ease;
    }

    .bp-loan-card:hover {
        background: #FFFFFF;
        border-color: #93C5FD;
        box-shadow: 0 12px 24px -12px rgba(37, 99, 235, 0.16);
    }

    .bp-loan-left {
        display: flex;
        align-items: flex-start;
        gap: 16px;
    }

    .bp-loan-badge-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: linear-gradient(135deg, #2563EB, #0EA5E9);
        color: #FFFFFF;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .bp-loan-id {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.05em;
        color: var(--bp-primary);
        text-transform: uppercase;
    }

    .bp-loan-left h3 {
        font-size: 1.06rem;
        font-weight: 800;
        color: var(--bp-ink);
        margin: 2px 0 6px;
    }

    .bp-loan-unit {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        font-size: 0.84rem;
        color: var(--bp-muted);
        margin-bottom: 10px;
    }

    .bp-locker-tag {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        color: #1D4ED8;
        font-weight: 700;
        font-size: 11.5px;
        padding: 2px 9px;
        border-radius: 999px;
    }

    .bp-loan-dates {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
        font-size: 0.8rem;
        font-weight: 600;
        color: #475569;
    }

    .bp-loan-right {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 10px;
        flex-shrink: 0;
    }

    .bp-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
    }

    .bp-status-pending { background: #FEF3C7; color: #B45309; }
    .bp-status-approved { background: #DBEAFE; color: #1D4ED8; }
    .bp-status-active { background: #D1FAE5; color: #047857; }
    .bp-status-overdue { background: #FEE2E2; color: #B91C1C; }

    /* Empty State & Notice */
    .bp-empty {
        border: 1.5px dashed #CBD5E1;
        border-radius: 18px;
        padding: 44px 24px;
        text-align: center;
        background: linear-gradient(180deg, #F8FAFC 0%, #FFFFFF 100%);
    }

    .bp-empty-icon {
        width: 58px;
        height: 58px;
        border-radius: 16px;
        background: #EFF6FF;
        color: var(--bp-primary);
        display: grid;
        place-items: center;
        margin: 0 auto 14px;
    }

    .bp-empty h3 {
        font-size: 1.08rem;
        font-weight: 800;
        color: var(--bp-ink);
        margin: 0 0 6px;
    }

    .bp-empty p {
        font-size: 0.88rem;
        color: var(--bp-muted);
        max-width: 420px;
        margin: 0 auto 20px;
    }

    .bp-notice {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 18px 20px;
        border-radius: 16px;
        background: #FFFBEB;
        border: 1px solid #FDE68A;
        color: #92400E;
        font-size: 0.9rem;
        font-weight: 600;
    }

    /* Panduan Peminjaman Panel */
    .bp-guide-box {
        background: linear-gradient(180deg, #EFF6FF 0%, #F8FAFC 100%);
        border: 1px solid #DBEAFE;
        border-radius: 22px;
        padding: 28px 30px;
    }

    .bp-guide-steps {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin: 20px 0 18px;
    }

    .bp-guide-step {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 16px;
        padding: 18px;
        display: flex;
        align-items: flex-start;
        gap: 14px;
        transition: transform 0.2s ease, border-color 0.2s ease;
    }

    .bp-guide-step:hover {
        transform: translateY(-3px);
        border-color: #93C5FD;
    }

    .bp-step-num {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: #EFF6FF;
        color: var(--bp-primary);
        font-size: 0.85rem;
        font-weight: 800;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .bp-guide-step strong {
        display: block;
        font-size: 0.94rem;
        font-weight: 800;
        color: var(--bp-ink);
        margin-bottom: 4px;
    }

    .bp-guide-step p {
        font-size: 0.83rem;
        line-height: 1.5;
        color: var(--bp-muted);
        margin: 0;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .bp-hero-card { flex-direction: column; align-items: flex-start; }
        .bp-stats-grid { grid-template-columns: repeat(2, 1fr); }
        .bp-units-grid,
        .bp-guide-steps { grid-template-columns: 1fr; }
    }

    @media (max-width: 640px) {
        .bp-stats-grid { grid-template-columns: 1fr; }
        .bp-panel-head { flex-wrap: wrap; align-items: flex-start; gap: 8px; }
        .bp-loan-card { flex-direction: column !important; align-items: stretch !important; padding: 16px !important; gap: 14px !important; }
        .bp-loan-left { flex-direction: column !important; align-items: stretch !important; gap: 10px !important; width: 100% !important; }
        .bp-loan-left > div:last-child { width: 100% !important; min-width: 0 !important; }
        .bp-loan-badge-icon { width: 42px !important; height: 42px !important; border-radius: 12px !important; }
        .bp-loan-dates { flex-direction: column !important; gap: 4px !important; padding: 10px 12px !important; background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; }
        .bp-loan-dates .bp-date-sep { display: none !important; }
        .bp-loan-right { align-items: stretch !important; width: 100% !important; padding-top: 12px !important; border-top: 1px dashed #E2E8F0 !important; gap: 10px !important; }
        .bp-loan-right .bp-status-pill { align-self: flex-start !important; }
        .bp-loan-right .bp-link { display: inline-flex !important; align-items: center !important; justify-content: center !important; width: 100% !important; padding: 9px 14px !important; border-radius: 12px !important; background: #EFF6FF !important; border: 1px solid #BFDBFE !important; box-sizing: border-box !important; }
        .bp-loan-right .bp-btn { width: 100% !important; justify-content: center !important; text-align: center !important; box-sizing: border-box !important; }
        .bp-unit-footer { flex-direction: column; align-items: stretch; }
        .bp-unit-footer .bp-btn { width: 100%; justify-content: center; text-align: center; }
        .bp-unit-search { width: 100%; }
        .bp-unit-search input { width: 100%; }
    }
</style>

@if($showAvailableUnits && $availableUnits->isNotEmpty())
{{-- SUB-NAVBAR FILTER ALA OLSHOP (HILANG SAAT SCROLL TURUN, MUNCUL SAAT SCROLL NAIK) --}}
<div class="sw-filter-subnav" data-sw-filter-subnav>
    <div class="sw-subnav-inner">
        <button type="button" class="sw-subnav-filter-btn" data-ef-toggle="efBorrowLayout" aria-expanded="true">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                <line x1="4" y1="6" x2="20" y2="6"/><line x1="7" y1="12" x2="17" y2="12"/><line x1="10" y1="18" x2="14" y2="18"/>
            </svg>
            <span data-ef-toggle-label>Filter</span>
            <span class="ef-badge-count" id="bpActiveFilterBadge" hidden>0</span>
        </button>
        <div class="sw-subnav-pills">
            <button type="button" class="sw-subnav-pill is-active" data-bp-quick-level="all">Semua</button>
            <button type="button" class="sw-subnav-pill" data-bp-quick-level="pemula">Pemula</button>
            <button type="button" class="sw-subnav-pill" data-bp-quick-level="menengah">Menengah</button>
            <button type="button" class="sw-subnav-pill" data-bp-quick-level="mahir">Mahir</button>
            <button type="button" class="sw-subnav-reset" id="bpSubnavResetBtn" hidden>Reset</button>
        </div>
    </div>
</div>
@endif

<div class="bp-wrapper">
    {{-- HERO SECTION --}}
    <section class="bp-hero-card">
        <div class="bp-hero-copy">
            <div class="bp-breadcrumb">
                <a href="{{ route('dashboard') }}">Beranda</a>
                <span>/</span>
                <span>{{ $showAvailableUnits ? 'Cari Perangkat' : 'Peminjaman' }}</span>
            </div>

            <div>
                <span class="bp-kicker">
                    <span class="bp-kicker-dot"></span>
                    AKTIVITAS AKUN & LOKER LAB
                </span>
            </div>

            <h1>{{ $showAvailableUnits ? 'Cari Perangkat untuk Dipinjam' : 'Pusat Peminjaman & Akses Smart Locker' }}</h1>
            <p>{{ $showAvailableUnits ? 'Pilih perangkat yang tersedia di kabinet loker dan ajukan jadwal peminjamanmu secara daring.' : 'Pantau proyek dan perangkat yang sedang kamu pinjam, status persetujuan petugas, serta jadwal pengembaliannya.' }}</p>
        </div>

        <div class="bp-hero-actions">
            @if(!$showAvailableUnits)
                <a class="bp-btn bp-btn-primary" href="{{ route('borrow.index', ['tab' => 'tersedia']) }}#available-units">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <span>Cari Perangkat</span>
                </a>
            @else
                <a class="bp-btn bp-btn-secondary" href="{{ route('borrow.index') }}">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                    <span>Lihat Peminjaman Saya</span>
                </a>
            @endif
        </div>
    </section>

    {{-- FLASH ALERTS --}}
    @if(session('success'))
        <div class="bp-alert success">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="bp-alert error">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($showAvailableUnits)
        {{-- TAB UNIT TERSEDIA --}}
        <section class="bp-panel" id="available-units">
            <div class="bp-panel-head">
                <div>
                    <span class="bp-kicker">UNIT TERSEDIA ({{ $availableUnits->count() }} KIT)</span>
                    <h2>{{ $selectedProjectId ? 'Unit tersedia untuk proyek ini' : 'Perangkat yang bisa dipinjam' }}</h2>
                    <p>Pilih unit kit untuk melengkapi tujuan riset dan jadwal peminjaman.</p>
                </div>
            </div>

            @if($availableUnits->isEmpty())
                <div class="bp-empty">
                    <div class="bp-empty-icon">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M9 3v18"/></svg>
                    </div>
                    <h3>{{ $selectedProjectId ? 'Belum ada unit tersedia untuk proyek ini' : 'Belum ada perangkat tersedia' }}</h3>
                    <p>{{ $selectedProjectId ? 'Proyek ini belum memiliki unit fisik berstatus tersedia, atau belum dipublikasikan.' : 'Semua kit sedang digunakan. Silakan periksa kembali secara berkala.' }}</p>
                </div>
            @else
                @php
                    $bpLevelCounts = [
                        'all' => $availableUnits->count(),
                        'pemula' => $availableUnits->filter(fn($u) => strtolower(trim($u->difficulty ?? 'pemula')) === 'pemula')->count(),
                        'menengah' => $availableUnits->filter(fn($u) => strtolower(trim($u->difficulty ?? 'pemula')) === 'menengah')->count(),
                        'mahir' => $availableUnits->filter(fn($u) => strtolower(trim($u->difficulty ?? 'pemula')) === 'mahir')->count(),
                    ];
                    $bpConditions = $availableUnits->pluck('condition')->filter()->map(fn($c) => strtolower(trim($c)))->unique()->values();
                @endphp

                {{-- SEARCH BAR PILL DENGAN TOMBOL IKON BULAT --}}
                <div class="bp-search-bar-wrap">
                    <div class="bp-unit-search-inline sw-pill-search">
                        <input type="text" id="bpUnitSearchInput" placeholder="Cari nama proyek atau kode seri...">
                        <button type="button" id="bpUnitSearchBtn" class="bp-unit-search-btn sw-pill-search-btn" aria-label="Cari kit"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg></button>
                    </div>
                </div>

                <div class="ef-layout" id="efBorrowLayout" data-ef-layout>
                    <div class="ef-backdrop" aria-hidden="true"></div>

                    {{-- SIDEBAR FILTER PEMINJAMAN (BISA BUKA-TUTUP ALA ERAFONE) --}}
                    <aside class="ef-sidebar" aria-label="Filter perangkat peminjaman">
                        <form id="bpFilterForm" class="ef-sidebar-form" autocomplete="off">
                        <div class="ef-sidebar-head">
                            <h3 class="ef-sidebar-title">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                    <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/>
                                </svg>
                                Filter
                            </h3>
                            <div class="ef-sidebar-head-actions">
                                <button type="button" class="ef-reset-link" id="bpFilterResetBtn">Reset</button>
                                <button type="button" class="ef-sidebar-close" data-ef-close aria-label="Tutup panel filter" title="Tutup filter">&times;</button>
                            </div>
                        </div>

                        <div class="ef-group is-open">
                            <button type="button" class="ef-group-trigger" aria-expanded="true">
                                <span>Urutkan</span>
                                <svg class="ef-group-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="6 9 12 15 18 9"/></svg>
                            </button>
                            <div class="ef-group-body">
                                <label class="ef-option is-active">
                                    <span class="ef-option-left">
                                        <input type="radio" name="bp_sort" value="default" checked>
                                        <span>Rekomendasi</span>
                                    </span>
                                </label>
                                <label class="ef-option">
                                    <span class="ef-option-left">
                                        <input type="radio" name="bp_sort" value="title_asc">
                                        <span>Nama Proyek (A–Z)</span>
                                    </span>
                                </label>
                                <label class="ef-option">
                                    <span class="ef-option-left">
                                        <input type="radio" name="bp_sort" value="level_asc">
                                        <span>Level: Pemula &rarr; Mahir</span>
                                    </span>
                                </label>
                                <label class="ef-option">
                                    <span class="ef-option-left">
                                        <input type="radio" name="bp_sort" value="level_desc">
                                        <span>Level: Mahir &rarr; Pemula</span>
                                    </span>
                                </label>
                            </div>
                        </div>

                        <div class="ef-group is-open">
                            <button type="button" class="ef-group-trigger" aria-expanded="true">
                                <span>Level Kesulitan</span>
                                <svg class="ef-group-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="6 9 12 15 18 9"/></svg>
                            </button>
                            <div class="ef-group-body">
                                <label class="ef-option is-active">
                                    <span class="ef-option-left">
                                        <input type="radio" name="bp_level" value="all" checked>
                                        <span>Semua Level</span>
                                    </span>
                                    <span class="ef-option-count">{{ $bpLevelCounts['all'] }}</span>
                                </label>
                                <label class="ef-option">
                                    <span class="ef-option-left">
                                        <input type="radio" name="bp_level" value="pemula">
                                        <span>Pemula</span>
                                    </span>
                                    <span class="ef-option-count">{{ $bpLevelCounts['pemula'] }}</span>
                                </label>
                                <label class="ef-option">
                                    <span class="ef-option-left">
                                        <input type="radio" name="bp_level" value="menengah">
                                        <span>Menengah</span>
                                    </span>
                                    <span class="ef-option-count">{{ $bpLevelCounts['menengah'] }}</span>
                                </label>
                                <label class="ef-option">
                                    <span class="ef-option-left">
                                        <input type="radio" name="bp_level" value="mahir">
                                        <span>Mahir</span>
                                    </span>
                                    <span class="ef-option-count">{{ $bpLevelCounts['mahir'] }}</span>
                                </label>
                            </div>
                        </div>

                        <div class="ef-group is-open">
                            <button type="button" class="ef-group-trigger" aria-expanded="true">
                                <span>Kondisi Perangkat</span>
                                <svg class="ef-group-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="6 9 12 15 18 9"/></svg>
                            </button>
                            <div class="ef-group-body">
                                <label class="ef-option is-active">
                                    <span class="ef-option-left">
                                        <input type="radio" name="bp_condition" value="all" checked>
                                        <span>Semua Kondisi</span>
                                    </span>
                                    <span class="ef-option-count">{{ $availableUnits->count() }}</span>
                                </label>
                                @foreach($bpConditions as $condSlug)
                                    @php
                                        $condCount = $availableUnits->filter(fn($u) => strtolower(trim($u->condition ?? '')) === $condSlug)->count();
                                    @endphp
                                    <label class="ef-option">
                                        <span class="ef-option-left">
                                            <input type="radio" name="bp_condition" value="{{ $condSlug }}">
                                            <span>{{ ucfirst(str_replace('_', ' ', $condSlug)) }}</span>
                                        </span>
                                        <span class="ef-option-count">{{ $condCount }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                            <div class="ef-sidebar-foot">
                                <button type="submit" class="ef-apply-btn" id="bpApplyFiltersBtn">
                                    Terapkan Filter (<span id="bpFilteredCount">{{ $availableUnits->count() }}</span> Perangkat)
                                </button>
                            </div>
                        </form>
                    </aside>

                    <div class="ef-main">
                <div class="bp-units-grid" id="bpUnitsGrid">
                    @foreach($availableUnits as $unit)
                        @php
                            $diffSlug = strtolower(trim($unit->difficulty ?? 'pemula'));
                            $condSlugCard = strtolower(trim($unit->condition ?? 'baik'));
                        @endphp
                        <article class="bp-unit-card"
                                 data-level="{{ $diffSlug }}"
                                 data-condition="{{ $condSlugCard }}"
                                 data-title="{{ strtolower($unit->title) }}"
                                 data-order="{{ $loop->index }}"
                                 data-search="{{ strtolower($unit->title . ' ' . $unit->serial_code . ' ' . $diffSlug . ' ' . $condSlugCard) }}">
                            <div class="bp-unit-top">
                                <div class="bp-unit-icon-box">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="4" y="4" width="16" height="16" rx="3"/>
                                        <rect x="9" y="9" width="6" height="6" rx="1"/>
                                        <path d="M9 1v3M15 1v3M9 20v3M15 20v3M20 9h3M20 14h3M1 9h3M1 14h3"/>
                                    </svg>
                                </div>

                                <div class="bp-unit-copy">
                                    <div class="bp-unit-meta-top">
                                        <span class="bp-serial-chip">{{ $unit->serial_code }}</span>
                                        <span class="bp-level-chip {{ $diffSlug }}">Level {{ ucfirst($unit->difficulty) }}</span>
                                    </div>
                                    <h3>{{ $unit->title }}</h3>
                                </div>
                            </div>

                            <div class="bp-unit-footer">
                                <span class="bp-condition-badge">● Kondisi: {{ ucfirst(str_replace('_',' ',$unit->condition)) }}</span>

                                @if($profileId)
                                    <a class="bp-btn bp-btn-primary" href="{{ route('borrow.create', ['project' => $unit->project_id, 'unit' => $unit->id]) }}">
                                        <span>Ajukan Pinjam</span>
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                                    </a>
                                @else
                                    <a class="bp-btn bp-btn-secondary" href="{{ route('user.profile') }}">
                                        Periksa Profil
                                    </a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="bp-empty" id="bpFilterEmpty" style="display:none;margin-top:14px;">
                    <h3>Tidak ada proyek atau perangkat yang cocok dengan filter</h3>
                    <p>Coba ubah kata kunci atau pilihan filter, lalu terapkan kembali.</p>
                </div>
                    </div>{{-- /.ef-main --}}
                </div>{{-- /.ef-layout --}}
            @endif
        </section>
    @else
        {{-- 4 KARTU STATISTIK RINGKAS --}}
        <section class="bp-stats-grid">
            <article class="bp-stat-card blue">
                <div class="bp-stat-icon blue">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M9 3v18"/></svg>
                </div>
                <div class="bp-stat-info">
                    <strong>{{ $borrowings->whereIn('status', ['pending', 'approved', 'active', 'overdue'])->count() }}</strong>
                    <small>Peminjaman berjalan</small>
                </div>
            </article>

            <article class="bp-stat-card amber">
                <div class="bp-stat-icon amber">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
                <div class="bp-stat-info">
                    <strong>{{ $borrowings->where('status', 'pending')->count() }}</strong>
                    <small>Menunggu persetujuan</small>
                </div>
            </article>

            <article class="bp-stat-card emerald">
                <div class="bp-stat-icon emerald">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                </div>
                <div class="bp-stat-info">
                    <strong>{{ $borrowings->whereIn('status', ['approved', 'active'])->count() }}</strong>
                    <small>Disetujui / dipinjam</small>
                </div>
            </article>

            <article class="bp-stat-card rose">
                <div class="bp-stat-icon rose">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                </div>
                <div class="bp-stat-info">
                    <strong>{{ $borrowings->where('status', 'overdue')->count() }}</strong>
                    <small>Terlambat</small>
                </div>
            </article>
        </section>

        {{-- DAFTAR PEMINJAMAN BERLANGSUNG --}}
        <section class="bp-panel">
            <div class="bp-panel-head">
                <div>
                    <span class="bp-kicker">DAFTAR AKTIVITAS</span>
                    <h2>Proyek yang sedang kamu pinjam</h2>
                    <p>Pengajuan yang masih diproses dan pinjaman kit yang belum selesai.</p>
                </div>
                <a class="bp-link" href="{{ route('user.history') }}">
                    <span>Lihat riwayat</span>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </div>

            @if(!$profileId)
                <div class="bp-notice">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                    <span>Akun belum terhubung dengan profil kampus. Hubungi pengelola lab agar data peminjaman dapat ditampilkan.</span>
                </div>
            @elseif($borrowings->isEmpty())
                <div class="bp-empty">
                    <div class="bp-empty-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M9 3v18"/><circle cx="14.5" cy="12" r="1.5"/></svg>
                    </div>
                    <h3>Belum ada peminjaman yang sedang berlangsung</h3>
                    <p>Perangkat atau kit proyek IoT yang kamu ajukan akan muncul lengkap dengan kode loker dan status tiketnya di sini.</p>
                    <a class="bp-btn bp-btn-primary" href="{{ route('borrow.index', ['tab' => 'tersedia']) }}#available-units">
                        Cari Perangkat Sekarang
                    </a>
                </div>
            @else
                <div class="bp-loan-list">
                    @foreach($borrowings as $loan)
                        <article class="bp-loan-card">
                            <div class="bp-loan-left">
                                <div class="bp-loan-badge-icon">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/></svg>
                                </div>
                                <div>
                                    <span class="bp-loan-id">PEMINJAMAN #{{ $loan->id }}</span>
                                    <h3>{{ $loan->project_title ?: 'Proyek tidak tersedia' }}</h3>
                                    <div class="bp-loan-unit">
                                        <span>Unit: <strong>{{ $loan->serial_code ?: 'Belum ditetapkan' }}</strong></span>
                                        @if($loan->locker_code)
                                            <span class="bp-locker-tag">● Loker {{ $loan->locker_code }}</span>
                                        @endif
                                    </div>
                                    <div class="bp-loan-dates">
                                        <span>Mulai: {{ \Illuminate\Support\Carbon::parse($loan->start_date ?: $loan->created_at)->format('d M Y') }}</span>
                                        <span class="bp-date-sep" aria-hidden="true">·</span>
                                        <span>Batas kembali: {{ \Illuminate\Support\Carbon::parse($loan->due_date)->format('d M Y') }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="bp-loan-right">
                                <span class="bp-status-pill bp-status-{{ $loan->status }}">
                                    ● {{ in_array($loan->status, ['active', 'overdue']) && ! empty($loan->return_photo_path) ? 'Sedang ditinjau' : ucfirst(str_replace('_',' ',$loan->status)) }}
                                </span>

                                @if($loan->status === 'pending')
                                    <a class="bp-link sw-ico-link" href="{{ route('borrow.ticket', $loan->id) }}"><svg class="sw-ico-inline" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg><span>Lihat detail pengajuan</span></a>
                                @elseif($loan->status === 'approved')
                                    <a class="bp-btn bp-btn-primary" href="{{ route('borrow.ticket', $loan->id) }}">
                                        Lihat Tiket & Kode Loker
                                    </a>
                                @elseif(in_array($loan->status, ['active', 'overdue']) && ! empty($loan->return_photo_path))
                                    <a class="bp-link" href="{{ route('borrow.ticket', $loan->id) }}">Lihat status pengembalian</a>
                                @elseif(in_array($loan->status, ['active', 'overdue']))
                                    <a class="bp-link" href="{{ route('borrow.ticket', $loan->id) }}">Detail &amp; perpanjang</a>
                                    <a class="bp-btn bp-btn-emerald" href="{{ route('borrow.return.form', $loan->id) }}">
                                        Form Pengembalian
                                    </a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- PANDUAN PEMINJAMAN (SESUAI ALUR QR STATIS & KUNCI SERVO) --}}
        <section class="bp-guide-box" id="panduan">
            <div>
                <span class="bp-kicker">BUTUH BANTUAN?</span>
                <h2 style="font-size:1.3rem;font-weight:800;margin:0 0 4px;">Panduan Peminjaman Smart Locker</h2>
                <p style="font-size:0.88rem;color:#64748B;margin:0;">Alur singkat peminjaman dan pengambilan kit melalui verifikasi petugas lab.</p>
            </div>

            <div class="bp-guide-steps">
                <article class="bp-guide-step">
                    <span class="bp-step-num">01</span>
                    <div>
                        <strong>Pilih perangkat</strong>
                        <p>Buka menu Cari Perangkat dan pilih unit kit proyek yang berstatus tersedia.</p>
                    </div>
                </article>

                <article class="bp-guide-step">
                    <span class="bp-step-num">02</span>
                    <div>
                        <strong>Tunggu persetujuan</strong>
                        <p>Pantau status pengajuan dan nomor kompartemen loker pada halaman ini.</p>
                    </div>
                </article>

                <article class="bp-guide-step">
                    <span class="bp-step-num">03</span>
                    <div>
                        <strong>Validasi QR & Servo Lock</strong>
                        <p>Datang ke loker untuk scan QR statis oleh petugas agar kunci servo terbuka, lalu kembalikan sebelum tenggat.</p>
                    </div>
                </article>
            </div>

            <a class="bp-link" href="{{ route('borrow.index', ['tab' => 'tersedia']) }}#available-units">
                <span>Lihat perangkat tersedia</span>
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </section>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const levelRadios = document.querySelectorAll('input[name="bp_level"]');
    const condRadios = document.querySelectorAll('input[name="bp_condition"]');
    const sortRadios = document.querySelectorAll('input[name="bp_sort"]');
    const quickLevelBtns = document.querySelectorAll('[data-bp-quick-level]');
    const searchInput = document.getElementById('bpUnitSearchInput');
    const searchBtn = document.getElementById('bpUnitSearchBtn');
    const resetBtn = document.getElementById('bpFilterResetBtn');
    const subnavResetBtn = document.getElementById('bpSubnavResetBtn');
    const activeBadge = document.getElementById('bpActiveFilterBadge');
    const filterForm = document.getElementById('bpFilterForm');
    const filteredCountEl = document.getElementById('bpFilteredCount');
    const grid = document.getElementById('bpUnitsGrid');
    const unitCards = Array.from(document.querySelectorAll('#bpUnitsGrid .bp-unit-card'));
    const emptyEl = document.getElementById('bpFilterEmpty');

    if (unitCards.length > 0 && grid) {
        let activeLevel = 'all';
        let activeCond = 'all';
        let activeSort = 'default';
        const levelWeight = { pemula: 1, menengah: 2, mahir: 3 };

        function syncOptionStates(radios) {
            radios.forEach(r => {
                const lbl = r.closest('.ef-option');
                if (lbl) lbl.classList.toggle('is-active', r.checked);
            });
        }

        function syncQuickPills() {
            quickLevelBtns.forEach(btn => {
                btn.classList.toggle('is-active', btn.dataset.bpQuickLevel === activeLevel);
            });
        }

        function sortCards() {
            const sorted = unitCards.slice().sort((a, b) => {
                if (activeSort === 'title_asc') {
                    return (a.dataset.title || '').localeCompare(b.dataset.title || '');
                }
                if (activeSort === 'level_asc') {
                    return (levelWeight[a.dataset.level] || 9) - (levelWeight[b.dataset.level] || 9);
                }
                if (activeSort === 'level_desc') {
                    return (levelWeight[b.dataset.level] || 0) - (levelWeight[a.dataset.level] || 0);
                }
                return Number(a.dataset.order || 0) - Number(b.dataset.order || 0);
            });
            sorted.forEach(card => grid.appendChild(card));
        }

        function applyUnitFilter() {
            const keyword = searchInput ? searchInput.value.trim().toLowerCase() : '';
            let shown = 0;
            sortCards();
            unitCards.forEach(card => {
                const level = card.dataset.level || '';
                const cond = card.dataset.condition || '';
                const text = card.dataset.search || '';
                const matchLevel = (activeLevel === 'all') || (level === activeLevel);
                const matchCond = (activeCond === 'all') || (cond === activeCond);
                const matchText = !keyword || text.includes(keyword);
                const visible = matchLevel && matchCond && matchText;
                card.style.display = visible ? 'flex' : 'none';
                if (visible) shown++;
            });

            let activeCount = 0;
            if (activeLevel !== 'all') activeCount++;
            if (activeCond !== 'all') activeCount++;
            if (activeSort !== 'default') activeCount++;
            if (keyword) activeCount++;
            if (activeBadge) {
                activeBadge.textContent = String(activeCount);
                activeBadge.hidden = activeCount === 0;
            }
            if (subnavResetBtn) {
                subnavResetBtn.hidden = activeCount === 0 && !keyword;
            }
            if (filteredCountEl) filteredCountEl.textContent = String(shown);
            if (emptyEl) {
                emptyEl.style.display = shown === 0 ? 'block' : 'none';
            }
        }

        function resetAllFilters() {
            activeLevel = 'all';
            activeCond = 'all';
            activeSort = 'default';
            if (searchInput) searchInput.value = '';
            levelRadios.forEach(r => { r.checked = (r.value === 'all'); });
            condRadios.forEach(r => { r.checked = (r.value === 'all'); });
            sortRadios.forEach(r => { r.checked = (r.value === 'default'); });
            syncOptionStates(levelRadios);
            syncOptionStates(condRadios);
            syncOptionStates(sortRadios);
            syncQuickPills();
            applyUnitFilter();
        }

        levelRadios.forEach(radio => {
            radio.addEventListener('change', () => {
                activeLevel = radio.value;
                syncOptionStates(levelRadios);
                syncQuickPills();
                applyUnitFilter();
            });
        });

        quickLevelBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                activeLevel = btn.dataset.bpQuickLevel || 'all';
                levelRadios.forEach(r => { r.checked = (r.value === activeLevel); });
                syncOptionStates(levelRadios);
                syncQuickPills();
                applyUnitFilter();
            });
        });

        condRadios.forEach(radio => {
            radio.addEventListener('change', () => {
                activeCond = radio.value;
                syncOptionStates(condRadios);
                applyUnitFilter();
            });
        });

        sortRadios.forEach(radio => {
            radio.addEventListener('change', () => {
                activeSort = radio.value;
                syncOptionStates(sortRadios);
                applyUnitFilter();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', applyUnitFilter);
            searchInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    applyUnitFilter();
                }
            });
        }
        if (searchBtn) searchBtn.addEventListener('click', applyUnitFilter);
        if (filterForm) {
            filterForm.addEventListener('submit', function (event) {
                event.preventDefault();
                applyUnitFilter();
                if (window.matchMedia && window.matchMedia('(max-width: 992px)').matches) {
                    const closeButton = filterForm.querySelector('[data-ef-close]');
                    if (closeButton) closeButton.click();
                }
            });
        }
        if (resetBtn) resetBtn.addEventListener('click', resetAllFilters);
        if (subnavResetBtn) subnavResetBtn.addEventListener('click', resetAllFilters);
    }
});
</script>
@endsection