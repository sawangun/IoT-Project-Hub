@extends('layouts.app')

@section('title', 'Simulasi Pembayaran — IoT Project Hub')

@section('content')
<style>
    /* ================= MODERN & UNIFIED PAYMENT SIMULATION PAGE ================= */
    .sim-shell {
        --sm-primary: #2563EB;
        --sm-primary-dark: #1D4ED8;
        --sm-accent: #0EA5E9;
        --sm-ink: #0F172A;
        --sm-muted: #64748B;
        --sm-border: #E2E8F0;
        --sm-bg: #F8FAFC;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        background:
            radial-gradient(circle at 12% 10%, rgba(37, 99, 235, 0.08), transparent 40%),
            radial-gradient(circle at 88% 85%, rgba(14, 165, 233, 0.08), transparent 44%),
            var(--sm-bg);
        min-height: calc(100vh - 72px);
        padding: 28px 0 68px;
        color: var(--sm-ink);
    }

    .sim-wrap {
        max-width: 820px;
        margin: 0 auto;
        padding: 0 24px;
    }

    /* Breadcrumb */
    .sim-breadcrumb {
        display: inline-flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--sm-muted);
        margin-bottom: 18px;
    }

    .sim-breadcrumb a {
        color: var(--sm-muted);
        text-decoration: none;
        transition: color 0.18s ease;
    }

    .sim-breadcrumb a:hover {
        color: var(--sm-primary);
    }

    .sim-breadcrumb .current {
        color: var(--sm-primary);
        font-weight: 700;
    }

    /* Hero Banner */
    .sim-hero {
        position: relative;
        overflow: hidden;
        background: linear-gradient(145deg, #091126 0%, #132554 58%, #1E3A8A 100%);
        border-radius: 26px;
        padding: 32px 36px;
        color: #FFFFFF;
        margin-bottom: 24px;
        box-shadow: 0 22px 52px -18px rgba(15, 23, 42, 0.26);
    }

    .sim-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(147, 197, 253, 0.16) 1.2px, transparent 1.2px);
        background-size: 22px 22px;
        pointer-events: none;
    }

    .sim-hero::after {
        content: "";
        position: absolute;
        width: 280px;
        height: 280px;
        right: -60px;
        bottom: -80px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(14, 165, 233, 0.28), transparent 70%);
        pointer-events: none;
    }

    .sim-hero-inner {
        position: relative;
        z-index: 2;
    }

    .sim-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 5px 13px;
        border-radius: 999px;
        background: rgba(251, 191, 36, 0.16);
        border: 1px solid rgba(251, 191, 36, 0.35);
        color: #FDE68A;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.05em;
        margin-bottom: 12px;
    }

    .sim-hero h1 {
        font-size: clamp(1.6rem, 2.8vw, 2.15rem);
        font-weight: 800;
        letter-spacing: -0.025em;
        line-height: 1.18;
        margin: 0 0 8px;
        color: #FFFFFF;
    }

    .sim-hero p {
        font-size: 14px;
        line-height: 1.65;
        color: #CBD5E1;
        margin: 0;
    }

    /* Alert */
    .sim-alert {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 14px 18px;
        border-radius: 15px;
        margin-bottom: 20px;
        font-size: 13.5px;
        font-weight: 600;
    }

    .sim-alert.success {
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        color: #065F46;
    }

    .sim-alert.neutral {
        background: #F1F5F9;
        border: 1px solid #CBD5E1;
        color: #334155;
    }

    /* Main Card */
    .sim-card {
        background: #FFFFFF;
        border: 1px solid var(--sm-border);
        border-radius: 26px;
        padding: 32px 34px;
        box-shadow: 0 18px 44px -18px rgba(15, 23, 42, 0.1);
    }

    .sim-card-top {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        padding-bottom: 20px;
        border-bottom: 1px solid #F1F5F9;
        margin-bottom: 22px;
    }

    .sim-order-tag {
        display: inline-block;
        padding: 4px 11px;
        border-radius: 8px;
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        color: var(--sm-primary);
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 11.5px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .sim-item-title {
        font-size: 1.35rem;
        font-weight: 800;
        color: var(--sm-ink);
        margin: 0 0 4px;
    }

    .sim-item-sub {
        font-size: 13.5px;
        font-weight: 600;
        color: var(--sm-muted);
        margin: 0;
    }

    .sim-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 13px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 800;
        letter-spacing: 0.04em;
    }

    .sim-status-pill.paid {
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        color: #059669;
    }

    .sim-status-pill.pending {
        background: #FFFBEB;
        border: 1px solid #FDE68A;
        color: #D97706;
    }

    .sim-status-pill.other {
        background: #F1F5F9;
        border: 1px solid #CBD5E1;
        color: #475569;
    }

    /* Summary Box */
    .sim-summary-box {
        background: #F8FAFC;
        border: 1px solid var(--sm-border);
        border-radius: 18px;
        padding: 18px 20px;
        margin-bottom: 24px;
    }

    .sim-sum-line {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13.5px;
        color: #475569;
        padding-bottom: 12px;
        border-bottom: 1px solid #E2E8F0;
        margin-bottom: 12px;
    }

    .sim-sum-line strong {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 13px;
        font-weight: 800;
        color: var(--sm-ink);
    }

    .sim-sum-total {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 12px;
    }

    .sim-sum-total small {
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: var(--sm-muted);
    }

    .sim-sum-total strong {
        font-size: 1.75rem;
        font-weight: 800;
        letter-spacing: -0.025em;
        color: var(--sm-primary);
    }

    /* Demo Payment Area */
    .sim-demo-area {
        background: linear-gradient(180deg, #F8FAFC 0%, #F1F6FF 100%);
        border: 1.5px dashed #93C5FD;
        border-radius: 20px;
        padding: 28px 24px;
        text-align: center;
        margin-bottom: 22px;
    }

    .sim-demo-ico {
        width: 58px;
        height: 58px;
        border-radius: 16px;
        background: #FFFFFF;
        border: 1px solid #DBEAFE;
        color: var(--sm-primary);
        display: grid;
        place-items: center;
        margin: 0 auto 14px;
        box-shadow: 0 10px 24px -10px rgba(37, 99, 235, 0.25);
    }

    .sim-demo-area strong {
        display: block;
        font-size: 15px;
        font-weight: 800;
        color: var(--sm-ink);
        margin-bottom: 6px;
    }

    .sim-demo-area p {
        font-size: 13px;
        line-height: 1.6;
        color: #475569;
        max-width: 480px;
        margin: 0 auto;
    }

    /* Buttons */
    .sim-btn-primary {
        width: 100%;
        height: 49px;
        border: none;
        border-radius: 14px;
        background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
        color: #FFFFFF;
        font-family: inherit;
        font-size: 14.5px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
        cursor: pointer;
        box-shadow: 0 14px 28px -8px rgba(37, 99, 235, 0.48);
        transition: all 0.22s ease;
    }

    .sim-btn-primary:hover {
        background: linear-gradient(135deg, #1D4ED8 0%, #0EA5E9 100%);
        transform: translateY(-2px);
    }

    .sim-btn-secondary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 46px;
        padding: 0 22px;
        border-radius: 13px;
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        color: var(--sm-primary);
        font-size: 13.8px;
        font-weight: 800;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .sim-btn-secondary:hover {
        background: var(--sm-primary);
        color: #FFFFFF;
    }

    .sim-note {
        font-size: 12.5px;
        line-height: 1.6;
        color: var(--sm-muted);
        text-align: center;
        margin: 14px 0 0;
    }

    @media (max-width: 640px) {
        .sim-hero {
            padding: 26px 22px;
            border-radius: 22px;
        }

        .sim-card {
            padding: 24px 20px;
            border-radius: 22px;
        }

        .sim-sum-total {
            flex-direction: column;
            gap: 4px;
        }
    }

    /* Sawangun Responsive Polish */
    @media (max-width: 640px) {
        .ps-actions { flex-direction: column !important; align-items: stretch !important; }
        .ps-actions > a, .ps-actions > button { width: 100% !important; justify-content: center !important; }
    }

</style>

@php
    $methodLabel = strtoupper(str_replace('_', ' ', $purchase->payment_method));
    $statusLabel = ucfirst(str_replace('_', ' ', $purchase->status));
@endphp

<div class="sim-shell">
    <div class="sim-wrap">
        {{-- BREADCRUMB --}}
        <nav class="sim-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('dashboard') }}">Beranda</a>
            <span>/</span>
            <a href="{{ route('user.history') }}">Riwayat Transaksi</a>
            <span>/</span>
            <span class="current">Simulasi Pembayaran</span>
        </nav>

        {{-- HERO HEADER --}}
        <header class="sim-hero">
            <div class="sim-hero-inner">
                <span class="sim-kicker">DEMO TRANSAKSI · TANPA UANG SUNGGUHAN</span>
                <h1>Simulasi Pembayaran</h1>
                <p>Halaman ini hanya digunakan untuk menguji alur pembelian dan verifikasi pesanan. Tidak ada transaksi keuangan sungguhan yang diproses.</p>
            </div>
        </header>

        @if(session('success'))
            <div class="sim-alert success" role="status">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><polyline points="20 6 9 17 4 12"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- MAIN PANEL --}}
        <section class="sim-card">
            <div class="sim-card-top">
                <div>
                    <span class="sim-order-tag">PESANAN #{{ str_pad($purchase->id, 6, '0', STR_PAD_LEFT) }}</span>
                    <h2 class="sim-item-title">{{ $purchase->item_name }}</h2>
                    <p class="sim-item-sub">{{ ucfirst($purchase->item_type) }} · {{ $purchase->quantity }} item</p>
                </div>

                @if($purchase->status === 'paid')
                    <span class="sim-status-pill paid">● LUNAS</span>
                @elseif($purchase->status === 'pending')
                    <span class="sim-status-pill pending">● MENUNGGU SIMULASI</span>
                @else
                    <span class="sim-status-pill other">● {{ strtoupper($statusLabel) }}</span>
                @endif
            </div>

            <div class="sim-summary-box">
                <div class="sim-sum-line">
                    <span>Metode Simulasi</span>
                    <strong>{{ $methodLabel }}</strong>
                </div>
                <div class="sim-sum-total">
                    <small>Total Simulasi</small>
                    <strong>Rp {{ number_format((float) $purchase->total, 0, ',', '.') }}</strong>
                </div>
            </div>

            @if($purchase->status === 'paid')
                <div class="sim-alert success" role="status">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    <span>Pembayaran simulasi sudah berhasil. Status pesanan saat ini: <strong>LUNAS</strong>.</span>
                </div>
                <a class="sim-btn-secondary" href="{{ route('user.history') }}">
                    <span>Lihat Riwayat Transaksi</span>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            @elseif($purchase->status === 'pending')
                <div class="sim-demo-area">
                    <div class="sim-demo-ico" aria-hidden="true">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                            <rect x="3" y="3" width="7" height="7"/>
                            <rect x="14" y="3" width="7" height="7"/>
                            <rect x="3" y="14" width="7" height="7"/>
                            <path d="M14 14h3v3h-3zM18 18h3v3h-3z"/>
                        </svg>
                    </div>
                    <strong>Area Pembayaran {{ $methodLabel }}</strong>
                    <p>Ini hanya ilustrasi metode pembayaran. Tidak ada kode QR aktif ataupun nomor rekening/Virtual Account sungguhan yang perlu dibayar.</p>
                </div>

                <form method="POST" action="{{ route('checkout.simulation.success', $purchase->id) }}" onsubmit="return confirm('Jalankan simulasi pembayaran berhasil? Tidak ada uang sungguhan yang diproses.');">
                    @csrf
                    <button class="sim-btn-primary" type="submit">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><polyline points="20 6 9 17 4 12"/></svg>
                        <span>Simulasikan Pembayaran Berhasil</span>
                    </button>
                </form>

                <p class="sim-note">Dengan menekan tombol di atas, status pesanan demo berubah menjadi <strong>Lunas</strong> dan stok item di sistem akan diperbarui.</p>
            @else
                <div class="sim-alert neutral">
                    <span>Pesanan ini berstatus <strong>{{ $statusLabel }}</strong> dan tidak dapat dibayar melalui simulasi.</span>
                </div>
                <a class="sim-btn-secondary" href="{{ route('user.history') }}">
                    <span>Kembali ke Riwayat Transaksi</span>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            @endif
        </section>
    </div>
</div>
@endsection