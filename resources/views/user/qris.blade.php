@extends('layouts.app')

@section('title', 'Pembayaran QRIS — IoT Project Hub')

@section('content')
<style>
    /* ================= MODERN & UNIFIED QRIS PAYMENT PAGE ================= */
    .qrs-shell {
        --qr-primary: #2563EB;
        --qr-primary-dark: #1D4ED8;
        --qr-accent: #0EA5E9;
        --qr-ink: #0F172A;
        --qr-muted: #64748B;
        --qr-border: #E2E8F0;
        --qr-bg: #F8FAFC;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        background:
            radial-gradient(circle at 12% 10%, rgba(37, 99, 235, 0.08), transparent 40%),
            radial-gradient(circle at 88% 85%, rgba(14, 165, 233, 0.08), transparent 44%),
            var(--qr-bg);
        min-height: calc(100vh - 72px);
        padding: 28px 0 68px;
        color: var(--qr-ink);
    }

    .qrs-wrap {
        max-width: 820px;
        margin: 0 auto;
        padding: 0 24px;
    }

    /* Breadcrumb */
    .qrs-breadcrumb {
        display: inline-flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--qr-muted);
        margin-bottom: 18px;
    }

    .qrs-breadcrumb a {
        color: var(--qr-muted);
        text-decoration: none;
        transition: color 0.18s ease;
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
        background: linear-gradient(145deg, #091126 0%, #132554 58%, #1E3A8A 100%);
        border-radius: 26px;
        padding: 32px 36px;
        color: #FFFFFF;
        margin-bottom: 24px;
        box-shadow: 0 22px 52px -18px rgba(15, 23, 42, 0.26);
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
        bottom: -80px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(14, 165, 233, 0.28), transparent 70%);
        pointer-events: none;
    }

    .qrs-hero-inner {
        position: relative;
        z-index: 2;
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
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.05em;
        margin-bottom: 12px;
    }

    .qrs-hero h1 {
        font-size: clamp(1.6rem, 2.8vw, 2.15rem);
        font-weight: 800;
        letter-spacing: -0.025em;
        line-height: 1.18;
        margin: 0 0 8px;
        color: #FFFFFF;
    }

    .qrs-hero p {
        font-size: 14px;
        line-height: 1.65;
        color: #CBD5E1;
        margin: 0;
    }

    /* Alert */
    .qrs-alert {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 14px 18px;
        border-radius: 15px;
        margin-bottom: 20px;
        font-size: 13.5px;
        font-weight: 600;
    }

    .qrs-alert.error {
        background: #FEF2F2;
        border: 1px solid #FECACA;
        color: #991B1B;
    }

    .qrs-alert.success {
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        color: #065F46;
    }

    .qrs-alert.warning {
        background: #FFFBEB;
        border: 1px solid #FDE68A;
        color: #92400E;
    }

    .qrs-alert.neutral {
        background: #F1F5F9;
        border: 1px solid #CBD5E1;
        color: #334155;
    }

    /* Main Card */
    .qrs-card {
        background: #FFFFFF;
        border: 1px solid var(--qr-border);
        border-radius: 26px;
        padding: 32px 34px;
        box-shadow: 0 18px 44px -18px rgba(15, 23, 42, 0.1);
    }

    .qrs-card-top {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        padding-bottom: 20px;
        border-bottom: 1px solid #F1F5F9;
        margin-bottom: 22px;
    }

    .qrs-order-tag {
        display: inline-block;
        padding: 4px 11px;
        border-radius: 8px;
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        color: var(--qr-primary);
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 11.5px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .qrs-item-title {
        font-size: 1.35rem;
        font-weight: 800;
        color: var(--qr-ink);
        margin: 0 0 4px;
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
        gap: 6px;
        padding: 6px 13px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 800;
        letter-spacing: 0.04em;
    }

    .qrs-status-pill.paid {
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        color: #059669;
    }

    .qrs-status-pill.pending {
        background: #FFFBEB;
        border: 1px solid #FDE68A;
        color: #D97706;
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
        border-radius: 18px;
        padding: 18px 20px;
        margin-bottom: 24px;
    }

    .qrs-sum-line {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13.5px;
        color: #475569;
        margin-bottom: 10px;
    }

    .qrs-sum-line:last-child {
        margin-bottom: 0;
    }

    .qrs-sum-line strong {
        font-weight: 800;
        color: var(--qr-ink);
    }

    .qrs-sum-total {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 12px;
        padding-top: 12px;
        margin-top: 12px;
        border-top: 1px solid #E2E8F0;
    }

    .qrs-sum-total span {
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: var(--qr-muted);
    }

    .qrs-sum-total strong {
        font-size: 1.75rem;
        font-weight: 800;
        letter-spacing: -0.025em;
        color: var(--qr-primary);
    }

    /* QR Display Card */
    .qrs-qr-stage {
        background: linear-gradient(180deg, #F8FAFC 0%, #F1F6FF 100%);
        border: 1.5px dashed #93C5FD;
        border-radius: 22px;
        padding: 26px 22px;
        text-align: center;
        margin-bottom: 20px;
    }

    .qrs-invoice-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        background: #FFFFFF;
        border: 1px solid #DBEAFE;
        color: var(--qr-primary);
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 11.5px;
        font-weight: 800;
        margin-bottom: 16px;
    }

    .qrs-qr-frame {
        display: inline-block;
        padding: 14px;
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 20px;
        box-shadow: 0 16px 36px -14px rgba(15, 23, 42, 0.14);
        margin-bottom: 14px;
    }

    .qrs-qr-frame img {
        display: block;
        width: 250px;
        max-width: 100%;
        height: auto;
        border-radius: 10px;
    }

    .qrs-expiry {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        margin: 0 0 10px;
    }

    .qrs-ext-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 700;
        color: var(--qr-primary);
        text-decoration: none;
    }

    .qrs-ext-link:hover {
        text-decoration: underline;
    }

    /* Actions */
    .qrs-actions {
        display: grid;
        gap: 12px;
    }

    .qrs-btn-primary {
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

    .qrs-btn-primary:hover {
        background: linear-gradient(135deg, #1D4ED8 0%, #0EA5E9 100%);
        transform: translateY(-2px);
    }

    .qrs-wa-box {
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #F1F5F9;
        text-align: center;
    }

    .qrs-btn-wa {
        width: 100%;
        height: 47px;
        border-radius: 14px;
        background: #ECFDF5;
        border: 1.5px solid #A7F3D0;
        color: #047857;
        font-size: 14px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .qrs-btn-wa:hover {
        background: #059669;
        border-color: #059669;
        color: #FFFFFF;
    }

    .qrs-wa-hint {
        display: block;
        font-size: 12px;
        line-height: 1.55;
        color: var(--qr-muted);
        margin-top: 9px;
    }

    .qrs-auto-note {
        font-size: 12px;
        color: var(--qr-muted);
        text-align: center;
        margin: 10px 0 0;
    }

    @media (max-width: 640px) {
        .qrs-hero {
            padding: 26px 22px;
            border-radius: 22px;
        }

        .qrs-card {
            padding: 24px 20px;
            border-radius: 22px;
        }

        .qrs-sum-total {
            flex-direction: column;
            gap: 4px;
        }
    }

    /* Sawangun Responsive Polish */
    @media (max-width: 640px) {
        .qr-actions { flex-direction: column !important; align-items: stretch !important; }
        .qr-actions > a, .qr-actions > button { width: 100% !important; justify-content: center !important; }
    }

</style>

@php
    $isExpiredOrCancelled = in_array($purchase->meldapay_status, ['expired', 'cancelled'], true);
    $statusLabels = [
        'pending' => 'Menunggu pembayaran', 'paid' => 'Lunas, menunggu diproses',
        'processing' => 'Sedang dikemas', 'shipped' => 'Dalam pengiriman',
        'completed' => 'Pesanan selesai', 'cancelled' => 'Dibatalkan',
        'ready_pickup' => 'Siap diambil',
    ];
    $statusLabel = $statusLabels[$purchase->status] ?? ucfirst(str_replace('_', ' ', $purchase->status));
@endphp

<section class="qrs-shell">
    <div class="qrs-wrap">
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
                <span class="qrs-kicker">MELDAPAY GATEWAY · VERIFIKASI OTOMATIS</span>
                <h1>Pembayaran QRIS</h1>
                <p>Pindai kode QRIS menggunakan aplikasi mobile banking atau dompet digital Anda untuk menyelesaikan pembayaran pesanan.</p>
            </div>
        </header>

        @if($errors->any())
            <div class="qrs-alert error" role="alert">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        {{-- MAIN PANEL --}}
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
                        <span>Biaya Meldapay</span>
                        <strong>Rp {{ number_format($purchase->meldapay_fee, 0, ',', '.') }}</strong>
                    </div>
                    <div class="qrs-sum-total">
                        <span>Total bayar</span>
                        <strong>Rp {{ number_format($purchase->meldapay_total, 0, ',', '.') }}</strong>
                    </div>
                @endif
            </div>

            {{-- STATUS TRANSAKSI --}}
            @if($purchase->status === 'pending')
                @if($purchase->meldapay_id)
                    <div class="qrs-qr-stage">
                        <span class="qrs-invoice-tag">Menunggu pembayaran · Invoice {{ $purchase->meldapay_id }}</span>

                        <div class="qrs-qr-frame">
                            <img src="{{ $purchase->meldapay_qr }}" alt="QRIS untuk pesanan {{ $purchase->id }}" width="260">
                        </div>

                        <p class="qrs-expiry">Berlaku sampai {{ $purchase->meldapay_expiry }}</p>

                        <a class="qrs-ext-link" href="{{ $purchase->meldapay_link }}" target="_blank" rel="noopener noreferrer">
                            <span>Buka halaman pembayaran Meldapay</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                        </a>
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
                    <p class="qrs-auto-note">Status pembayaran diperiksa otomatis setiap 20 detik saat halaman ini aktif.</p>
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
    </div>
</section>
@endsection