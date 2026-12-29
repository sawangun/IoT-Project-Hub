@extends('layouts.app')
@section('title', 'Riwayat Transaksi & Peminjaman | IoT Project Hub')

@section('content')
<style>
    /* ================= MODERN HISTORY & AUDIT STYLING ================= */
    .hp-wrapper {
        --hp-primary: #2563EB;
        --hp-primary-dark: #1D4ED8;
        --hp-accent: #0EA5E9;
        --hp-ink: #0F172A;
        --hp-muted: #64748B;
        --hp-border: #E2E8F0;
        --hp-surface: #FFFFFF;
        --hp-bg: #F8FAFC;
        max-width: 1180px;
        margin: 0 auto;
        padding: 28px 24px 72px;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        color: var(--hp-ink);
    }

    /* Breadcrumb */
    .hp-breadcrumb {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 600;
        color: var(--hp-muted);
        margin-bottom: 14px;
    }

    .hp-breadcrumb a {
        color: var(--hp-primary);
        text-decoration: none;
    }

    .hp-breadcrumb a:hover {
        text-decoration: underline;
    }

    /* Hero Card */
    .hp-hero-card {
        background:
            radial-gradient(circle at 90% 18%, rgba(37, 99, 235, 0.11), transparent 44%),
            radial-gradient(circle at 12% 88%, rgba(14, 165, 233, 0.08), transparent 40%),
            #FFFFFF;
        border: 1px solid var(--hp-border);
        border-radius: 24px;
        padding: 32px 34px;
        margin-bottom: 24px;
        display: grid;
        grid-template-columns: 1.15fr 0.85fr;
        gap: 28px;
        align-items: center;
        box-shadow: 0 10px 30px -12px rgba(15, 23, 42, 0.06);
    }

    .hp-kicker {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 5px 12px;
        border-radius: 999px;
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        color: var(--hp-primary);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        margin-bottom: 12px;
    }

    .hp-kicker-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--hp-primary);
    }

    .hp-hero-copy h1 {
        font-size: clamp(1.65rem, 2.8vw, 2.25rem);
        font-weight: 800;
        line-height: 1.18;
        letter-spacing: -0.02em;
        color: var(--hp-ink);
        margin: 0 0 12px;
    }

    .hp-hero-copy p {
        font-size: 0.94rem;
        line-height: 1.6;
        color: var(--hp-muted);
        max-width: 540px;
        margin: 0 0 18px;
    }

    .hp-identity-bar {
        display: inline-flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        background: #F8FAFC;
        border: 1px solid var(--hp-border);
        padding: 8px 14px;
        border-radius: 12px;
        font-size: 12.5px;
        font-weight: 600;
        color: #334155;
    }

    .hp-identity-bar .sync-tag {
        color: #059669;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    /* 4 Metric Cards in Hero */
    .hp-metrics-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
    }

    .hp-metric-card {
        background: #F8FAFC;
        border: 1px solid var(--hp-border);
        border-radius: 18px;
        padding: 18px 20px;
        position: relative;
        overflow: hidden;
        transition: transform 0.2s ease, background 0.2s ease, border-color 0.2s ease;
    }

    .hp-metric-card:hover {
        background: #FFFFFF;
        transform: translateY(-3px);
        border-color: #BFDBFE;
        box-shadow: 0 12px 24px -12px rgba(37, 99, 235, 0.16);
    }

    .hp-metric-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
    }

    .hp-metric-card.blue::before { background: #2563EB; }
    .hp-metric-card.cyan::before { background: #0EA5E9; }
    .hp-metric-card.indigo::before { background: #4F46E5; }
    .hp-metric-card.emerald::before { background: #10B981; }

    .hp-metric-card small {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: var(--hp-muted);
        margin-bottom: 6px;
    }

    .hp-metric-card strong {
        display: block;
        font-size: 1.65rem;
        font-weight: 800;
        line-height: 1.1;
        color: var(--hp-ink);
        margin-bottom: 4px;
    }

    .hp-metric-card span {
        display: block;
        font-size: 11.5px;
        font-weight: 600;
        color: var(--hp-primary);
    }

    .hp-metric-card.emerald span {
        color: #059669;
    }

    /* Alert */
    .hp-alert {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 14px 18px;
        border-radius: 14px;
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        color: #065F46;
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 20px;
    }

    /* Filter & Tabs Toolbar */
    .hp-toolbar {
        background: #FFFFFF;
        border: 1px solid var(--hp-border);
        border-radius: 18px;
        padding: 12px 16px;
        margin-bottom: 24px;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
    }

    .hp-tabs {
        display: inline-flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .hp-tab-btn {
        border: 1px solid transparent;
        background: transparent;
        color: #475569;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        padding: 9px 16px;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .hp-tab-btn:hover {
        background: #F1F5F9;
        color: var(--hp-ink);
    }

    .hp-tab-btn.active {
        background: var(--hp-ink);
        color: #FFFFFF;
        box-shadow: 0 6px 14px -4px rgba(15, 23, 42, 0.28);
    }

    .hp-search-wrap {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .hp-search-input {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #F8FAFC;
        border: 1px solid var(--hp-border);
        border-radius: 11px;
        padding: 8px 13px;
        color: var(--hp-muted);
    }

    .hp-search-input:focus-within {
        background: #FFFFFF;
        border-color: var(--hp-primary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .hp-search-input input {
        border: none;
        background: transparent;
        outline: none;
        font-family: inherit;
        font-size: 13px;
        color: var(--hp-ink);
        width: 190px;
    }

    .hp-catalog-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 700;
        color: var(--hp-primary);
        text-decoration: none;
        padding: 8px 12px;
        border-radius: 10px;
        background: #EFF6FF;
        transition: background 0.2s ease;
    }

    .hp-catalog-link:hover {
        background: #DBEAFE;
    }

    /* Section Panel */
    .hp-section-panel {
        background: #FFFFFF;
        border: 1px solid var(--hp-border);
        border-radius: 22px;
        padding: 28px 30px;
        margin-bottom: 24px;
        box-shadow: 0 6px 20px -10px rgba(15, 23, 42, 0.05);
    }

    .hp-section-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 16px;
        margin-bottom: 22px;
    }

    .hp-section-head h2 {
        font-size: 1.35rem;
        font-weight: 800;
        color: var(--hp-ink);
        margin: 0 0 4px;
    }

    .hp-section-head p {
        font-size: 0.88rem;
        color: var(--hp-muted);
        margin: 0;
    }

    .hp-sub-title {
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--hp-muted);
        margin: 22px 0 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .hp-sub-title:first-of-type {
        margin-top: 0;
    }

    /* History Cards */
    .hp-list {
        display: grid;
        gap: 14px;
    }

    .hp-card {
        border: 1px solid var(--hp-border);
        border-radius: 16px;
        padding: 20px;
        background: #F8FAFC;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        transition: all 0.2s ease;
    }

    .hp-card:hover {
        background: #FFFFFF;
        border-color: #93C5FD;
        box-shadow: 0 12px 24px -12px rgba(37, 99, 235, 0.16);
    }

    .hp-card-left {
        display: flex;
        align-items: flex-start;
        gap: 16px;
    }

    .hp-thumb {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: #EFF6FF;
        color: var(--hp-primary);
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .hp-thumb.loan {
        background: #ECFEFF;
        color: #0891B2;
    }

    .hp-invoice-code {
        display: inline-block;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.04em;
        color: var(--hp-primary);
        background: #EFF6FF;
        border: 1px solid #DBEAFE;
        padding: 3px 9px;
        border-radius: 999px;
        margin-bottom: 6px;
    }

    .hp-invoice-code.loan {
        color: #0E7490;
        background: #ECFEFF;
        border-color: #CFFAFE;
    }

    .hp-card-left h3 {
        font-size: 1.05rem;
        font-weight: 800;
        color: var(--hp-ink);
        margin: 0 0 5px;
    }

    .hp-card-left p {
        font-size: 0.85rem;
        color: var(--hp-muted);
        margin: 0 0 10px;
    }

    .hp-badges-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }

    .hp-tag {
        display: inline-block;
        font-size: 11px;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 8px;
        background: #E2E8F0;
        color: #334155;
    }

    .hp-tag.loan {
        background: #E0F2FE;
        color: #0369A1;
    }

    .hp-due-text {
        font-size: 12px;
        font-weight: 600;
        color: #475569;
    }

    .hp-card-right {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 6px;
        flex-shrink: 0;
        text-align: right;
    }

    .hp-card-right small {
        font-size: 11.5px;
        font-weight: 600;
        color: var(--hp-muted);
    }

    .hp-card-right strong {
        font-size: 1.2rem;
        font-weight: 800;
        color: var(--hp-ink);
    }

    .hp-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 11px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
        background: #E2E8F0;
        color: #334155;
    }

    .hp-status-paid,
    .hp-status-active,
    .hp-status-returned {
        background: #DCFCE7;
        color: #15803D;
    }

    .hp-status-pending {
        background: #FEF3C7;
        color: #B45309;
    }

    .hp-status-approved {
        background: #DBEAFE;
        color: #1D4ED8;
    }

    .hp-status-overdue,
    .hp-status-cancelled {
        background: #FEE2E2;
        color: #B91C1C;
    }

    .hp-action-link {
        font-size: 12.5px;
        font-weight: 700;
        color: var(--hp-primary);
        text-decoration: none;
        margin-top: 2px;
    }

    .hp-action-link:hover {
        text-decoration: underline;
    }

    /* Empty State */
    .hp-empty {
        border: 1.5px dashed #CBD5E1;
        border-radius: 16px;
        padding: 32px 24px;
        text-align: center;
        background: #F8FAFC;
    }

    .hp-empty-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: #EFF6FF;
        color: var(--hp-primary);
        display: grid;
        place-items: center;
        margin: 0 auto 12px;
    }

    .hp-empty h3 {
        font-size: 1.02rem;
        font-weight: 800;
        color: var(--hp-ink);
        margin: 0 0 5px;
    }

    .hp-empty p {
        font-size: 0.86rem;
        color: var(--hp-muted);
        max-width: 400px;
        margin: 0 auto 16px;
    }

    /* Buttons */
    .hp-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: 11px;
        font-size: 0.88rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .hp-btn-primary {
        background: var(--hp-primary);
        color: #FFFFFF;
        box-shadow: 0 10px 20px -6px rgba(37, 99, 235, 0.42);
    }

    .hp-btn-primary:hover {
        background: var(--hp-primary-dark);
        transform: translateY(-2px);
    }

    .hp-btn-white {
        background: #FFFFFF;
        color: var(--hp-ink);
    }

    .hp-btn-white:hover {
        background: #F1F5F9;
        transform: translateY(-2px);
    }

    /* Help Banner */
    .hp-help-banner {
        background: linear-gradient(125deg, #0F172A 0%, #1E3A8A 60%, #0D9488 100%);
        border-radius: 22px;
        padding: 28px 34px;
        color: #FFFFFF;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
    }

    .hp-help-banner strong {
        display: block;
        font-size: 1.15rem;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .hp-help-banner p {
        font-size: 0.88rem;
        color: #CBD5E1;
        margin: 0;
        max-width: 600px;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .hp-hero-card { grid-template-columns: 1fr; }
    }

    @media (max-width: 640px) {
        .hp-metrics-grid { grid-template-columns: 1fr; }
        .hp-card,
        .hp-help-banner { flex-direction: column; align-items: flex-start; }
        .hp-card-right { align-items: flex-start; text-align: left; width: 100%; }
        .hp-search-input input { width: 140px; }
    }

    /* Sawangun Responsive Polish */
    @media (max-width: 640px) {
        .uh-tabs, .uh-actions, .uh-card-foot { flex-wrap: wrap !important; gap: 8px !important; }
        .uh-card-foot > a, .uh-card-foot > button { width: 100% !important; justify-content: center !important; }
    }

</style>

<div class="hp-wrapper">
    {{-- HERO SECTION --}}
    <section class="hp-hero-card">
        <div class="hp-hero-copy">
            <div class="hp-breadcrumb">
                <a href="{{ route('dashboard') }}">Beranda</a>
                <span>/</span>
                <span>Riwayat Transaksi & Peminjaman</span>
            </div>

            <div>
                <span class="hp-kicker">
                    <span class="hp-kicker-dot"></span>
                    IOT LOCKER AUDIT & TRANSACTION LOG
                </span>
            </div>

            <h1>Riwayat Transaksi & Peminjaman Hardware</h1>
            <p>Pantau semua riwayat pembelian komponen, peminjaman prototipe riset, serta status verifikasi smart locker dalam satu halaman terpadu.</p>

            <div class="hp-identity-bar sw-identity-strip">
                <div class="sw-id-user">
                    <span class="sw-id-avatar" aria-hidden="true">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </span>
                    <span class="sw-id-meta">
                        <small>Akun aktif</small>
                        <strong>{{ auth()->user()->name ?? 'Pengunjung' }}</strong>
                    </span>
                </div>
                <span class="sw-id-sep" aria-hidden="true"></span>
                <span class="sync-tag sw-sync-pill">
                    <span class="sw-sync-dot" aria-hidden="true"></span>
                    Sinkronisasi aktif
                </span>
            </div>
        </div>

        <div class="hp-metrics-grid">
            <article class="hp-metric-card blue">
                <small>Transaksi Pembelian</small>
                <strong>{{ $purchases->count() }}</strong>
                <span>Pesanan tercatat</span>
            </article>

            <article class="hp-metric-card cyan">
                <small>Peminjaman Hardware</small>
                <strong>{{ $borrowings->count() }}</strong>
                <span>Riwayat peminjaman</span>
            </article>

            <article class="hp-metric-card indigo">
                <small>Total Aktivitas</small>
                <strong>{{ $purchases->count() + $borrowings->count() }}</strong>
                <span>Pembelian & peminjaman</span>
            </article>

            <article class="hp-metric-card emerald">
                <small>Status Akun</small>
                <strong>{{ $profileId ? 'Aktif' : '—' }}</strong>
                <span>{{ $profileId ? 'Profil kampus terhubung' : 'Profil belum terhubung' }}</span>
            </article>
        </div>
    </section>

    {{-- FLASH MESSAGE --}}
    @if(session('success'))
        <div class="hp-alert">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- FILTER TABS & SEARCH TOOLBAR --}}
    <div class="hp-toolbar">
        <div class="hp-tabs" role="tablist">
            <button type="button" class="hp-tab-btn active" data-filter="all">Semua<span class="hp-extra"> Aktivitas</span> ({{ $purchases->count() + $borrowings->count() }})</button>
            <button type="button" class="hp-tab-btn" data-filter="purchases">Pembelian<span class="hp-extra"> Komponen</span> ({{ $purchases->count() }})</button>
            <button type="button" class="hp-tab-btn" data-filter="loans">Peminjaman<span class="hp-extra"> Prototipe</span> ({{ $borrowings->count() }})</button>
        </div>

        <div class="hp-search-wrap">
            <div class="hp-search-inline sw-pill-search" style="max-width:320px;">
                <input type="text" id="hpSearchInput" placeholder="Cari invoice atau proyek...">
                <button type="button" class="hp-search-btn sw-pill-search-btn" aria-label="Cari" onclick="document.getElementById('hpSearchInput').dispatchEvent(new Event('input'))"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg></button>
            </div>

            <a class="hp-catalog-link" href="{{ route('catalog.index') }}">
                <span>Belanja<span class="hp-extra"> katalog</span></span>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>
    </div>

    {{-- MAIN CONTENT PANEL --}}
    <section class="hp-section-panel">
        <div class="hp-section-head">
            <div>
                <span class="hp-kicker">AKTIVITAS AKUN</span>
                <h2>Transaksi dan Peminjaman</h2>
                <p>Riwayat terbaru ditampilkan lebih dahulu sesuai akun pengguna yang sedang aktif.</p>
            </div>
        </div>

        {{-- BAGIAN 1: PEMBELIAN KOMPONEN --}}
        <div id="purchasesSection" data-group="purchases">
            <div class="hp-sub-title">
                <span>Riwayat Pembelian Komponen</span>
            </div>

            <div class="hp-list">
                @forelse($purchases as $purchase)
                    <article class="hp-card hp-filter-item" data-search="{{ strtolower('#INV-' . str_pad($purchase->id,6,'0',STR_PAD_LEFT) . ' ' . $purchase->item_name . ' ' . $purchase->payment_method) }}">
                        <div class="hp-card-left">
                            <div class="hp-thumb">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"/><line x1="7" y1="8" x2="17" y2="8"/><line x1="7" y1="12" x2="17" y2="12"/><line x1="7" y1="16" x2="13" y2="16"/></svg>
                            </div>
                            <div>
                                <span class="hp-invoice-code">#INV-{{ str_pad($purchase->id,6,'0',STR_PAD_LEFT) }} · {{ \Illuminate\Support\Carbon::parse($purchase->created_at)->format('d M Y, H:i') }}</span>
                                <h3>{{ $purchase->item_name }}</h3>
                                <p>{{ ucfirst($purchase->item_type) }} · {{ $purchase->quantity }} item · Pembayaran {{ strtoupper(str_replace('_',' ',$purchase->payment_method)) }}</p>
                                <div class="hp-badges-row">
                                    <span class="hp-tag">Pembelian Komponen</span>
                                </div>
                            </div>
                        </div>

                        <div class="hp-card-right">
                            <small>Total transaksi</small>
                            <strong>Rp{{ number_format((float)$purchase->total,0,',','.') }}</strong>
                            <span class="hp-status-pill hp-status-{{ $purchase->status }}">
                                ● {{ $purchase->status === 'paid' ? ($purchase->meldapay_status === 'paid' ? 'Lunas' : 'Lunas (Simulasi)') : ucfirst(str_replace('_',' ',$purchase->status)) }}
                            </span>
                            @if($purchase->payment_method === 'qris' && ($purchase->status === 'pending' || $purchase->meldapay_status === 'paid'))
                                <a class="hp-action-link sw-ico-link" href="{{ route('checkout.payment', $purchase->id) }}"><svg class="sw-ico-inline" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg><span>Lihat pembayaran</span></a>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="hp-empty">
                        <div class="hp-empty-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                        </div>
                        <h3>Belum ada transaksi pembelian</h3>
                        <p>Pesanan komponen atau modul dari katalog akan muncul di bagian ini.</p>
                        <a class="hp-btn hp-btn-primary" href="{{ route('catalog.index') }}">Jelajahi Katalog</a>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- BAGIAN 2: PEMINJAMAN PROTOTIPE --}}
        <div id="loansSection" data-group="loans">
            <div class="hp-sub-title">
                <span>Riwayat Peminjaman Prototipe & Smart Locker</span>
            </div>

            <div class="hp-list">
                @forelse($borrowings as $loan)
                    <article class="hp-card hp-filter-item" data-search="{{ strtolower('#LCK-' . str_pad($loan->id,6,'0',STR_PAD_LEFT) . ' ' . ($loan->project_title ?? '') . ' ' . ($loan->serial_code ?? '') . ' ' . ($loan->locker_code ?? '')) }}">
                        <div class="hp-card-left">
                            <div class="hp-thumb loan">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M9 3v18"/><circle cx="14.5" cy="12" r="1.5"/></svg>
                            </div>
                            <div>
                                <span class="hp-invoice-code loan">#LCK-{{ str_pad($loan->id,6,'0',STR_PAD_LEFT) }} · {{ \Illuminate\Support\Carbon::parse($loan->created_at)->format('d M Y, H:i') }}</span>
                                <h3>{{ $loan->project_title ?: 'Proyek tidak tersedia' }}</h3>
                                <p>{{ $loan->serial_code ?: 'Kode unit belum tersedia' }} · Loker {{ $loan->locker_code ?: 'belum ditentukan' }}</p>
                                <div class="hp-badges-row">
                                    <span class="hp-tag loan">Peminjaman Prototipe</span>
                                    <span class="hp-due-text">• Jatuh tempo: {{ $loan->due_date ? \Illuminate\Support\Carbon::parse($loan->due_date)->format('d M Y') : 'Belum ditentukan' }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="hp-card-right">
                            <small>Status peminjaman</small>
                            <span class="hp-status-pill hp-status-{{ $loan->status }}">
                                ● {{ in_array($loan->status, ['active', 'overdue']) && ! empty($loan->return_photo_path) ? 'Sedang ditinjau' : ucfirst(str_replace('_',' ',$loan->status)) }}
                            </span>
                            <a class="hp-action-link sw-ico-link" href="{{ route('borrow.index') }}"><svg class="sw-ico-inline" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg><span>Detail peminjaman</span></a>
                        </div>
                    </article>
                @empty
                    <div class="hp-empty">
                        <div class="hp-empty-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M9 3v18"/></svg>
                        </div>
                        <h3>Belum ada riwayat peminjaman</h3>
                        <p>Pengajuan perangkat atau kit proyek yang kamu buat akan tercatat di sini.</p>
                        <a class="hp-btn hp-btn-primary" href="{{ route('borrow.index') }}">Ajukan Peminjaman</a>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- HELP BANNER --}}
    <div class="hp-help-banner">
        <div>
            <strong>Butuh bantuan transaksi atau pengembalian?</strong>
            <p>Hubungi petugas laboratorium untuk bantuan verifikasi pembayaran, scan QR loker, atau pengembalian perangkat hardware.</p>
        </div>
        <a class="hp-btn hp-btn-white" href="{{ route('borrow.index') }}">Pusat Bantuan</a>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabButtons = document.querySelectorAll('.hp-tab-btn');
    const purchasesSec = document.getElementById('purchasesSection');
    const loansSec = document.getElementById('loansSection');
    const searchInput = document.getElementById('hpSearchInput');
    const filterItems = document.querySelectorAll('.hp-filter-item');

    tabButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            tabButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const filter = btn.dataset.filter;
            if (filter === 'all') {
                purchasesSec.style.display = 'block';
                loansSec.style.display = 'block';
            } else if (filter === 'purchases') {
                purchasesSec.style.display = 'block';
                loansSec.style.display = 'none';
            } else if (filter === 'loans') {
                purchasesSec.style.display = 'none';
                loansSec.style.display = 'block';
            }
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const keyword = this.value.trim().toLowerCase();
            filterItems.forEach(item => {
                const text = item.dataset.search || '';
                item.style.display = text.includes(keyword) ? 'flex' : 'none';
            });
        });
    }
});
</script>
@endsection