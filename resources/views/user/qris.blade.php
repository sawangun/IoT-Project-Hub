@extends('layouts.app')

@section('title', 'Pembayaran QRIS — IoT Project Hub')

@section('content')
<style>
    /* ================= DEPLOYMENT-READY QRIS PAYMENT PAGE ================= */
    .qrs-shell {
        --qr-primary: #2563EB;
        --qr-primary-dark: #1D4ED8;
        --qr-accent: #0EA5E9;
        --qr-ink: #0F172A;
        --qr-slate: #334155;
        --qr-muted: #64748B;
        --qr-border: #E2E8F0;
        --qr-bg: #F8FAFC;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        background:
            radial-gradient(circle at 10% 8%, rgba(37, 99, 235, 0.08), transparent 40%),
            radial-gradient(circle at 90% 88%, rgba(14, 165, 233, 0.08), transparent 44%),
            var(--qr-bg);
        min-height: calc(100vh - 72px);
        padding: 28px 0 72px;
        color: var(--qr-ink);
    }

    .qrs-wrap {
        width: 100%;
        max-width: 1040px;
        margin: 0 auto;
        padding: 0 24px;
        box-sizing: border-box;
    }

    .qrs-wrap.is-single {
        max-width: 720px;
    }

    /* Breadcrumb */
    .qrs-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 600;
        color: var(--qr-muted);
        margin-bottom: 18px;
    }

    .qrs-breadcrumb a {
        color: var(--qr-muted);
        text-decoration: none;
        transition: color 0.16s ease;
    }

    .qrs-breadcrumb a:hover {
        color: var(--qr-primary);
    }

    .qrs-breadcrumb .current {
        color: var(--qr-primary);
        font-weight: 700;
    }

    /* Hero Banner */
    .qrs-hero {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #091126 0%, #132554 55%, #1E3A8A 100%);
        border-radius: 24px;
        padding: 28px 34px;
        color: #FFFFFF;
        margin-bottom: 24px;
        box-shadow: 0 20px 46px -18px rgba(15, 23, 42, 0.28);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
    }

    .qrs-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(147, 197, 253, 0.16) 1.2px, transparent 1.2px);
        background-size: 22px 22px;
        pointer-events: none;
    }

    .qrs-hero::after {
        content: "";
        position: absolute;
        width: 280px;
        height: 280px;
        right: -60px;
        bottom: -90px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(14, 165, 233, 0.28), transparent 70%);
        pointer-events: none;
    }

    .qrs-hero-inner {
        position: relative;
        z-index: 2;
        max-width: 620px;
    }

    .qrs-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 5px 13px;
        border-radius: 999px;
        background: rgba(56, 189, 248, 0.16);
        border: 1px solid rgba(56, 189, 248, 0.35);
        color: #7DD3FC;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 11.5px;
        font-weight: 800;
        letter-spacing: 0.05em;
        margin-bottom: 12px;
    }

    .qrs-kicker-dot {
        width: 7px;
        height: 7px;
        border-radius: 999px;
        background: #38BDF8;
        box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.28);
    }

    .qrs-hero h1 {
        font-size: clamp(1.5rem, 2.6vw, 2rem);
        font-weight: 800;
        letter-spacing: -0.025em;
        line-height: 1.2;
        margin: 0 0 8px;
        color: #FFFFFF;
    }

    .qrs-hero p {
        font-size: 14px;
        line-height: 1.6;
        color: #CBD5E1;
        margin: 0;
    }

    /* Inline Alerts */
    .qrs-alert {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 15px 18px;
        border-radius: 14px;
        margin-bottom: 20px;
        font-size: 13.5px;
        font-weight: 600;
        line-height: 1.55;
        border: 1px solid #E2E8F0;
        border-left-width: 4px;
        background: #FFFFFF;
        box-shadow: 0 8px 22px -14px rgba(15, 23, 42, 0.14);
    }

    .qrs-alert svg {
        flex-shrink: 0;
        margin-top: 2px;
    }

    .qrs-alert.error {
        background: linear-gradient(90deg, #FEF2F2 0%, #FFFFFF 35%);
        border-color: #FECACA;
        border-left-color: #EF4444;
        color: #991B1B;
    }

    .qrs-alert.success {
        background: linear-gradient(90deg, #ECFDF5 0%, #FFFFFF 35%);
        border-color: #A7F3D0;
        border-left-color: #10B981;
        color: #065F46;
    }

    .qrs-alert.warning {
        background: linear-gradient(90deg, #FFFBEB 0%, #FFFFFF 35%);
        border-color: #FDE68A;
        border-left-color: #F59E0B;
        color: #92400E;
    }

    .qrs-alert.neutral {
        background: linear-gradient(90deg, #F8FAFC 0%, #FFFFFF 35%);
        border-color: #CBD5E1;
        border-left-color: #64748B;
        color: #334155;
    }

    /* Two-Column Responsive Payment Layout */
    .qrs-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.05fr) minmax(0, 0.95fr);
        gap: 24px;
        align-items: start;
    }

    .qrs-layout.is-single {
        grid-template-columns: minmax(0, 1fr);
    }

    /* Cards */
    .qrs-card {
        background: #FFFFFF;
        border: 1px solid var(--qr-border);
        border-radius: 24px;
        padding: 28px;
        box-shadow: 0 14px 36px -18px rgba(15, 23, 42, 0.12);
        min-width: 0;
    }

    .qrs-card-top {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        padding-bottom: 18px;
        border-bottom: 1px solid #F1F5F9;
        margin-bottom: 20px;
    }

    .qrs-order-tag {
        display: inline-flex;
        align-items: center;
        padding: 4px 11px;
        border-radius: 8px;
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        color: var(--qr-primary);
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .qrs-item-title {
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--qr-ink);
        line-height: 1.3;
        margin: 0 0 4px;
        overflow-wrap: anywhere;
    }

    .qrs-item-sub {
        font-size: 13.5px;
        font-weight: 600;
        color: var(--qr-muted);
        margin: 0;
    }

    .qrs-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 13px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.03em;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .qrs-status-pill.paid {
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        color: #059669;
    }

    .qrs-status-pill.pending {
        background: #FFFBEB;
        border: 1px solid #FDE68A;
        color: #B45309;
    }

    .qrs-status-pill.expired {
        background: #FEF2F2;
        border: 1px solid #FECACA;
        color: #DC2626;
    }

    .qrs-status-pill.other {
        background: #F1F5F9;
        border: 1px solid #CBD5E1;
        color: #475569;
    }

    /* Breakdown Box */
    .qrs-summary-box {
        background: #F8FAFC;
        border: 1px solid var(--qr-border);
        border-radius: 16px;
        padding: 18px 20px;
        margin-bottom: 20px;
    }

    .qrs-sum-line {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        font-size: 14px;
        color: #475569;
        margin-bottom: 10px;
    }

    .qrs-sum-line:last-child {
        margin-bottom: 0;
    }

    .qrs-sum-line strong {
        font-weight: 700;
        color: var(--qr-ink);
        white-space: nowrap;
    }

    .qrs-sum-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding-top: 14px;
        margin-top: 12px;
        border-top: 1px dashed #CBD5E1;
    }

    .qrs-sum-total span {
        font-size: 12.5px;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: var(--qr-muted);
    }

    .qrs-sum-total strong {
        font-size: clamp(1.35rem, 2.4vw, 1.65rem);
        font-weight: 800;
        letter-spacing: -0.025em;
        color: var(--qr-primary);
        white-space: nowrap;
    }

    /* Dedicated QRIS Scan Card (Strictly Vertically Stacked & Dead-Center) */
    .qrs-qr-card {
        background: #FFFFFF;
        border: 1px solid var(--qr-border);
        border-radius: 24px;
        padding: 26px 24px;
        box-shadow: 0 18px 42px -18px rgba(15, 23, 42, 0.14);
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 16px;
        min-width: 0;
    }

    .qrs-qr-header {
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        padding-bottom: 14px;
        border-bottom: 1px solid #F1F5F9;
    }

    .qrs-brand-row {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .qrs-brand-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px 10px;
        border-radius: 8px;
        background: #0F172A;
        color: #FFFFFF;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.08em;
    }

    .qrs-brand-sub {
        font-size: 12.5px;
        font-weight: 700;
        color: var(--qr-muted);
    }

    .qrs-invoice-tag {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        max-width: 100%;
        padding: 6px 13px;
        border-radius: 999px;
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        color: var(--qr-primary-dark);
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 12px;
        font-weight: 700;
        word-break: break-all;
    }

    /* Perfectly Centered QR Stage with Scanner Corner Brackets */
    .qrs-qr-stage {
        width: 100%;
        background: linear-gradient(180deg, #F8FAFC 0%, #EFF6FF 100%);
        border: 1px solid #DBEAFE;
        border-radius: 20px;
        padding: 22px 18px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 14px;
        box-sizing: border-box;
    }

    .qrs-qr-frame {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        max-width: 276px;
        padding: 16px;
        margin: 0 auto;
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 18px;
        box-shadow: 0 14px 32px -14px rgba(15, 23, 42, 0.16);
        box-sizing: border-box;
    }

    .qrs-corner {
        position: absolute;
        width: 18px;
        height: 18px;
        border-color: #2563EB;
        border-style: solid;
        pointer-events: none;
    }
    .qrs-corner.tl { top: 8px; left: 8px; border-width: 3px 0 0 3px; border-top-left-radius: 6px; }
    .qrs-corner.tr { top: 8px; right: 8px; border-width: 3px 3px 0 0; border-top-right-radius: 6px; }
    .qrs-corner.bl { bottom: 8px; left: 8px; border-width: 0 0 3px 3px; border-bottom-left-radius: 6px; }
    .qrs-corner.br { bottom: 8px; right: 8px; border-width: 0 3px 3px 0; border-bottom-right-radius: 6px; }

    .qrs-qr-frame img {
        display: block;
        width: 100%;
        max-width: 236px;
        height: auto;
        object-fit: contain;
        margin: 0 auto;
        border-radius: 8px;
        background: #FFFFFF;
    }

    .qrs-expiry-pill {
        display: inline-flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 4px 7px;
        max-width: 100%;
        padding: 8px 16px;
        border-radius: 999px;
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        font-size: 12.5px;
        line-height: 1.45;
        text-align: center;
        color: #334155;
        margin: 0;
        box-sizing: border-box;
    }

    .qrs-expiry-pill svg {
        color: var(--qr-primary);
        flex-shrink: 0;
    }

    .qrs-expiry-text {
        display: inline-flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 2px 5px;
        min-width: 0;
    }

    .qrs-expiry-label {
        font-weight: 600;
        color: #64748B;
    }

    .qrs-expiry-value {
        font-weight: 700;
        color: #0F172A;
        white-space: nowrap;
    }

    .qrs-wallets {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 6px;
        width: 100%;
    }

    .qrs-wallet-chip {
        padding: 4px 10px;
        border-radius: 8px;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        color: #475569;
        font-size: 11.5px;
        font-weight: 700;
    }

    .qrs-ext-link {
        width: 100%;
        min-height: 44px;
        padding: 10px 16px;
        border-radius: 12px;
        border: 1px solid #BFDBFE;
        background: #EFF6FF;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-size: 13.5px;
        font-weight: 700;
        color: var(--qr-primary-dark);
        text-decoration: none;
        transition: background-color 0.16s ease, border-color 0.16s ease, transform 0.15s ease;
    }

    .qrs-ext-link:hover {
        background: #DBEAFE;
        border-color: #93C5FD;
        transform: translateY(-1px);
    }

    /* Payment Steps Box */
    .qrs-steps {
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 16px;
        padding: 16px 18px;
        margin-bottom: 20px;
    }

    .qrs-steps-title {
        font-size: 12.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--qr-muted);
        margin: 0 0 10px;
    }

    .qrs-steps ol {
        margin: 0;
        padding-left: 18px;
        display: grid;
        gap: 6px;
        font-size: 13.5px;
        color: var(--qr-slate);
        line-height: 1.5;
    }

    /* Actions */
    .qrs-actions {
        display: grid;
        gap: 10px;
        margin: 0;
    }

    .qrs-btn-primary {
        width: 100%;
        min-height: 48px;
        padding: 12px 18px;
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
        text-decoration: none;
        cursor: pointer;
        box-shadow: 0 12px 24px -8px rgba(37, 99, 235, 0.45);
        transition: transform 0.18s ease, box-shadow 0.18s ease, filter 0.18s ease;
    }

    .qrs-btn-primary:hover {
        filter: brightness(1.04);
        transform: translateY(-1px);
        box-shadow: 0 16px 30px -10px rgba(37, 99, 235, 0.52);
    }

    .qrs-btn-primary:active {
        transform: scale(0.985);
    }

    .qrs-auto-note {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        font-size: 12.5px;
        color: var(--qr-muted);
        text-align: center;
        margin: 12px 0 0;
    }

    .qrs-pulse {
        width: 7px;
        height: 7px;
        border-radius: 999px;
        background: #10B981;
        flex-shrink: 0;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.22);
    }

    .qrs-wa-box {
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #F1F5F9;
        text-align: center;
    }

    .qrs-btn-wa {
        width: 100%;
        min-height: 46px;
        padding: 10px 16px;
        border-radius: 14px;
        background: #ECFDF5;
        border: 1.5px solid #A7F3D0;
        color: #047857;
        font-size: 14px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
        transition: all 0.18s ease;
    }

    .qrs-btn-wa:hover {
        background: #059669;
        border-color: #059669;
        color: #FFFFFF;
    }

    .qrs-wa-hint {
        display: block;
        font-size: 12.5px;
        line-height: 1.55;
        color: var(--qr-muted);
        margin-top: 9px;
    }

    /* Tablet & Mobile Responsive */
    @media (max-width: 860px) {
        .qrs-layout {
            grid-template-columns: minmax(0, 1fr);
            gap: 20px;
        }

        /* Place QR code card first on mobile so users can scan immediately */
        .qrs-qr-card {
            order: -1;
        }
    }

    @media (max-width: 640px) {
        .qrs-shell {
            padding: 18px 0 56px;
        }

        .qrs-wrap {
            padding: 0 16px;
        }

        .qrs-hero {
            padding: 22px 20px;
            border-radius: 20px;
            margin-bottom: 18px;
        }

        .qrs-card,
        .qrs-qr-card {
            padding: 20px 18px;
            border-radius: 20px;
        }

        .qrs-qr-stage {
            padding: 18px 14px;
        }

        .qrs-expiry-pill {
            width: 100%;
            max-width: 300px;
            padding: 9px 12px;
            border-radius: 12px;
            font-size: 12px;
        }

        .qrs-sum-total {
            flex-direction: column;
            align-items: flex-start;
            gap: 4px;
        }
    }
</style>

@php
    $isExpiredOrCancelled = in_array($purchase->meldapay_status, ['expired', 'cancelled'], true);
    $showQrColumn = $purchase->status === 'pending' && !empty($purchase->meldapay_id);
    $statusLabels = [
        'pending' => 'Menunggu pembayaran', 'paid' => 'Lunas, menunggu diproses',
        'processing' => 'Sedang dikemas', 'shipped' => 'Dalam pengiriman',
        'completed' => 'Pesanan selesai', 'cancelled' => 'Dibatalkan',
        'ready_pickup' => 'Siap diambil',
    ];
    $statusLabel = $statusLabels[$purchase->status] ?? ucfirst(str_replace('_', ' ', $purchase->status));
    $expiryDisplay = (string) ($purchase->meldapay_expiry ?? '');
    if ($expiryDisplay !== '') {
        try {
            $idMonths = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            $expAt = \Carbon\Carbon::parse($expiryDisplay)->timezone('Asia/Jakarta');
            $expiryDisplay = $expAt->format('d') . ' ' . $idMonths[(int) $expAt->format('n')] . ' ' . $expAt->format('Y, H:i') . ' WIB';
        } catch (\Throwable $e) {
            // Gunakan nilai asli jika format tanggal tidak dikenali
        }
    }
@endphp

<section class="qrs-shell">
    <div class="qrs-wrap {{ $showQrColumn ? '' : 'is-single' }}">
        {{-- BREADCRUMB --}}
        <nav class="qrs-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ url('/') }}">Beranda</a>
            <span>/</span>
            <a href="{{ route('user.history') }}">Riwayat Transaksi</a>
            <span>/</span>
            <span class="current">Pembayaran QRIS</span>
        </nav>

        {{-- HERO HEADER --}}
        <header class="qrs-hero">
            <div class="qrs-hero-inner">
                <span class="qrs-kicker"><span class="qrs-kicker-dot" aria-hidden="true"></span>MELDAPAY GATEWAY · VERIFIKASI OTOMATIS</span>
                <h1>Pembayaran QRIS</h1>
                <p>Pindai kode QRIS menggunakan aplikasi mobile banking atau dompet digital Anda untuk menyelesaikan pembayaran pesanan secara instan.</p>
            </div>
        </header>

        @if($errors->any())
            <div class="qrs-alert error" role="alert">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <div class="qrs-layout {{ $showQrColumn ? '' : 'is-single' }}">
            {{-- LEFT COLUMN: ORDER SUMMARY & ACTIONS --}}
            <article class="qrs-card">
                <div class="qrs-card-top">
                    <div>
                        <span class="qrs-order-tag">PESANAN #{{ $purchase->id }}</span>
                        <h2 class="qrs-item-title">{{ $purchase->item_name }}</h2>
                        <p class="qrs-item-sub">{{ $purchase->quantity }} unit</p>
                    </div>

                    @if($purchase->status === 'pending')
                        <span class="qrs-status-pill pending">● MENUNGGU PEMBAYARAN</span>
                    @elseif($isExpiredOrCancelled)
                        <span class="qrs-status-pill expired">● {{ $purchase->meldapay_status === 'expired' ? 'KEDALUWARSA' : 'DIBATALKAN' }}</span>
                    @elseif($purchase->meldapay_status === 'paid' || $purchase->status === 'paid')
                        <span class="qrs-status-pill paid">● {{ strtoupper($statusLabel) }}</span>
                    @else
                        <span class="qrs-status-pill other">● {{ strtoupper($statusLabel) }}</span>
                    @endif
                </div>

                {{-- RINCIAN NOMINAL --}}
                <div class="qrs-summary-box">
                    <div class="qrs-sum-line">
                        <span>Subtotal barang</span>
                        <strong>Rp {{ number_format($purchase->total, 0, ',', '.') }}</strong>
                    </div>

                    @if($purchase->meldapay_id)
                        <div class="qrs-sum-line">
                            <span>Biaya layanan Meldapay</span>
                            <strong>Rp {{ number_format($purchase->meldapay_fee, 0, ',', '.') }}</strong>
                        </div>
                        <div class="qrs-sum-total">
                            <span>Total bayar</span>
                            <strong>Rp {{ number_format($purchase->meldapay_total, 0, ',', '.') }}</strong>
                        </div>
                    @endif
                </div>

                {{-- STATUS TRANSAKSI & AKSI --}}
                @if($purchase->status === 'pending')
                    @if($purchase->meldapay_id)
                        <div class="qrs-steps">
                            <p class="qrs-steps-title">Cara Pembayaran</p>
                            <ol>
                                <li>Buka aplikasi e-wallet atau mobile banking yang mendukung QRIS.</li>
                                <li>Pindai kode QRIS pada panel pembayaran dan pastikan nominal sesuai.</li>
                                <li>Setelah berhasil, status pesanan akan diperbarui otomatis.</li>
                            </ol>
                        </div>
                    @endif

                    <form method="post" action="{{ route('checkout.payment.check', $purchase->id) }}" id="qris-check" class="qrs-actions">
                        @csrf
                        <button class="qrs-btn-primary" type="submit">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                                @if($purchase->meldapay_id)
                                    <polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/>
                                @else
                                    <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><path d="M14 14h3v3h-3zM18 18h3v3h-3z"/>
                                @endif
                            </svg>
                            <span>{{ $purchase->meldapay_id ? 'Cek status pembayaran' : 'Buat invoice QRIS' }}</span>
                        </button>
                    </form>

                    @if($purchase->meldapay_id && !$errors->any())
                        <p class="qrs-auto-note">
                            <span class="qrs-pulse" aria-hidden="true"></span>
                            <span>Status pembayaran diperiksa otomatis setiap 20 detik saat halaman aktif.</span>
                        </p>
                        <script>
                            setTimeout(() => {
                                if (!document.hidden) document.getElementById('qris-check').requestSubmit();
                            }, 20000);
                        </script>
                    @endif
                @elseif($isExpiredOrCancelled)
                    <div class="qrs-alert warning" role="status">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        <span>{{ $purchase->meldapay_status === 'expired' ? 'Invoice kedaluwarsa.' : 'Invoice dibatalkan.' }} Buat pesanan baru jika masih ingin membeli.</span>
                    </div>
                @else
                    <div class="qrs-alert {{ $purchase->meldapay_status === 'paid' ? 'success' : 'neutral' }}" role="status">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        <span>{{ $purchase->meldapay_status === 'paid' ? 'Pembayaran diterima Meldapay.' : 'Pesanan terdahulu.' }} Status pesanan <strong>{{ $statusLabel }}</strong>.</span>
                    </div>
                @endif

                {{-- HUBUNGI ADMIN TENTANG STATUS PESANAN --}}
                @if($confirmationUrl)
                    <div class="qrs-wa-box">
                        <a class="qrs-btn-wa" href="{{ $confirmationUrl }}" target="_blank" rel="noopener noreferrer">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                            <span>Tanyakan status pesanan via WhatsApp</span>
                        </a>
                        <small class="qrs-wa-hint">WhatsApp akan membuka template berisi ID pesanan, rincian barang, dan status terbaru. Tekan Kirim untuk menghubungi admin IoT Project Hub.</small>
                    </div>
                @endif
            </article>

            {{-- RIGHT COLUMN: DEDICATED CENTERED QRIS SCAN CARD --}}
            @if($showQrColumn)
                <aside class="qrs-qr-card" aria-label="Kode QRIS Pembayaran">
                    <div class="qrs-qr-header">
                        <div class="qrs-brand-row">
                            <span class="qrs-brand-badge">QRIS</span>
                            <span class="qrs-brand-sub">Standar Nasional Indonesia</span>
                        </div>
                        <span class="qrs-invoice-tag">Invoice {{ $purchase->meldapay_id }}</span>
                    </div>

                    <div class="qrs-qr-stage">
                        <div class="qrs-qr-frame">
                            <span class="qrs-corner tl" aria-hidden="true"></span>
                            <span class="qrs-corner tr" aria-hidden="true"></span>
                            <span class="qrs-corner bl" aria-hidden="true"></span>
                            <span class="qrs-corner br" aria-hidden="true"></span>
                            <img src="{{ $purchase->meldapay_qr }}" alt="QRIS untuk pesanan {{ $purchase->id }}" width="236">
                        </div>

                        <p class="qrs-expiry-pill">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            <span class="qrs-expiry-text">
                                <span class="qrs-expiry-label">Berlaku sampai</span>
                                <strong class="qrs-expiry-value">{{ $expiryDisplay }}</strong>
                            </span>
                        </p>
                    </div>

                    <div class="qrs-wallets" aria-label="Metode pembayaran didukung">
                        <span class="qrs-wallet-chip">GoPay</span>
                        <span class="qrs-wallet-chip">OVO</span>
                        <span class="qrs-wallet-chip">DANA</span>
                        <span class="qrs-wallet-chip">ShopeePay</span>
                        <span class="qrs-wallet-chip">m-Banking</span>
                    </div>

                    <a class="qrs-ext-link" href="{{ $purchase->meldapay_link }}" target="_blank" rel="noopener noreferrer">
                        <span>Buka halaman pembayaran Meldapay</span>
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                    </a>
                </aside>
            @endif
        </div>
    </div>
</section>
@endsection