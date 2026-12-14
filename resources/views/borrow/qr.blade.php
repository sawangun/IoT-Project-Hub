@extends('layouts.app')

@section('title', 'Tiket QR Smart Locker — IoT Project Hub')

@section('content')
<style>
    /* ================= MODERN & UNIFIED QR PASS TICKET PAGE ================= */
    .qrp-shell {
        --qr-primary: #2563EB;
        --qr-primary-dark: #1D4ED8;
        --qr-accent: #0EA5E9;
        --qr-ink: #0F172A;
        --qr-muted: #64748B;
        --qr-border: #E2E8F0;
        --qr-bg: #F8FAFC;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        min-height: calc(100vh - 72px);
        background:
            radial-gradient(circle at 18% 16%, rgba(37, 99, 235, 0.11), transparent 42%),
            radial-gradient(circle at 82% 84%, rgba(14, 165, 233, 0.10), transparent 44%),
            var(--qr-bg);
        padding: 32px 20px 56px;
        color: var(--qr-ink);
    }

    .qrp-wrapper {
        max-width: 480px;
        width: 100%;
        margin: 0 auto;
    }

    /* Top Navigation */
    .qrp-topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
    }

    .qrp-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 15px;
        border-radius: 12px;
        background: #FFFFFF;
        border: 1px solid var(--qr-border);
        color: var(--qr-ink);
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
        transition: all 0.2s ease;
    }

    .qrp-back-btn:hover {
        border-color: #93C5FD;
        color: var(--qr-primary);
        background: #EFF6FF;
        transform: translateX(-2px);
    }

    .qrp-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 13px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
    }

    .qrp-status-pill.active {
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        color: #059669;
    }

    .qrp-status-pill.expired {
        background: #FEF2F2;
        border: 1px solid #FECACA;
        color: #DC2626;
    }

    .qrp-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    .qrp-status-pill.active .qrp-dot {
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.22);
        animation: qrpPulse 2s infinite;
    }

    @keyframes qrpPulse {
        0%, 100% { transform: scale(0.95); opacity: 0.9; }
        50% { transform: scale(1.22); opacity: 1; }
    }

    /* Boarding-Pass Style Ticket Card */
    .qrp-ticket {
        background: #FFFFFF;
        border: 1px solid var(--qr-border);
        border-radius: 30px;
        overflow: hidden;
        box-shadow: 0 24px 60px -18px rgba(15, 23, 42, 0.14);
    }

    /* Ticket Header */
    .qrp-ticket-head {
        position: relative;
        overflow: hidden;
        background: linear-gradient(145deg, #091126 0%, #132554 58%, #1E3A8A 100%);
        padding: 28px 28px 26px;
        color: #FFFFFF;
        text-align: center;
    }

    .qrp-ticket-head::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(147, 197, 253, 0.16) 1.2px, transparent 1.2px);
        background-size: 20px 20px;
        pointer-events: none;
    }

    .qrp-head-inner {
        position: relative;
        z-index: 2;
    }

    .qrp-kicker {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        background: rgba(56, 189, 248, 0.16);
        border: 1px solid rgba(56, 189, 248, 0.35);
        color: #7DD3FC;
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: 0.06em;
        margin-bottom: 12px;
    }

    .qrp-ticket-head h1 {
        font-size: 1.5rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 6px;
        color: #FFFFFF;
    }

    .qrp-project-name {
        font-size: 13.5px;
        font-weight: 600;
        color: #CBD5E1;
        margin: 0;
    }

    /* Ticket Body */
    .qrp-ticket-body {
        padding: 28px 28px 24px;
        text-align: center;
    }

    /* QR Frame */
    .qrp-qr-stage {
        position: relative;
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 22px;
        border-radius: 24px;
        background: #F8FAFC;
        border: 1.5px dashed #CBD5E1;
        margin-bottom: 20px;
        transition: all 0.2s ease;
    }

    .qrp-qr-stage.is-expired {
        opacity: 0.55;
        filter: grayscale(1);
    }

    /* Corner Brackets */
    .qrp-corner {
        position: absolute;
        width: 18px;
        height: 18px;
        border-color: var(--qr-primary);
        border-style: solid;
        pointer-events: none;
    }

    .qrp-corner.tl { top: 10px; left: 10px; border-width: 3px 0 0 3px; border-top-left-radius: 8px; }
    .qrp-corner.tr { top: 10px; right: 10px; border-width: 3px 3px 0 0; border-top-right-radius: 8px; }
    .qrp-corner.bl { bottom: 10px; left: 10px; border-width: 0 0 3px 3px; border-bottom-left-radius: 8px; }
    .qrp-corner.br { bottom: 10px; right: 10px; border-width: 0 3px 3px 0; border-bottom-right-radius: 8px; }

    .qrp-qr-box {
        background: #FFFFFF;
        padding: 14px;
        border-radius: 16px;
        box-shadow: 0 8px 20px -8px rgba(15, 23, 42, 0.12);
        display: grid;
        place-items: center;
    }

    .qrp-qr-box svg,
    .qrp-qr-box img {
        display: block;
        width: 210px;
        height: 210px;
    }

    /* Expiration Banner */
    .qrp-expiry-box {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 12px 16px;
        border-radius: 14px;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 18px;
    }

    .qrp-expiry-box.valid {
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        color: #1D4ED8;
    }

    .qrp-expiry-box.expired {
        background: #FEF2F2;
        border: 1px solid #FECACA;
        color: #DC2626;
    }

    /* Token Copy Box */
    .qrp-token-label {
        display: block;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: var(--qr-muted);
        margin-bottom: 7px;
        text-align: left;
    }

    .qrp-token-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 11px 14px;
        border-radius: 14px;
        background: #F8FAFC;
        border: 1px solid var(--qr-border);
        text-align: left;
    }

    .qrp-token-code {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 12px;
        font-weight: 600;
        color: #334155;
        word-break: break-all;
        line-height: 1.45;
    }

    .qrp-copy-btn {
        flex-shrink: 0;
        padding: 7px 12px;
        border-radius: 10px;
        border: 1px solid #CBD5E1;
        background: #FFFFFF;
        color: var(--qr-ink);
        font-family: inherit;
        font-size: 11.5px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.18s ease;
    }

    .qrp-copy-btn:hover {
        border-color: #93C5FD;
        color: var(--qr-primary);
        background: #EFF6FF;
    }

    /* Perforated Divider */
    .qrp-perforation {
        position: relative;
        height: 24px;
        display: flex;
        align-items: center;
        padding: 0 22px;
    }

    .qrp-perforation::before,
    .qrp-perforation::after {
        content: "";
        position: absolute;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: var(--qr-bg);
        border: 1px solid var(--qr-border);
    }

    .qrp-perforation::before { left: -13px; }
    .qrp-perforation::after { right: -13px; }

    .qrp-dash-line {
        width: 100%;
        border-top: 2px dashed #E2E8F0;
    }

    /* Ticket Footer Info */
    .qrp-ticket-foot {
        padding: 16px 28px 26px;
        background: #FFFFFF;
    }

    .qrp-info-row {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 12px 14px;
        border-radius: 14px;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        text-align: left;
    }

    .qrp-info-ico {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        background: #EFF6FF;
        color: var(--qr-primary);
        display: grid;
        place-items: center;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .qrp-info-row strong {
        display: block;
        font-size: 12.5px;
        font-weight: 800;
        color: var(--qr-ink);
        margin-bottom: 2px;
    }

    .qrp-info-row small {
        display: block;
        font-size: 11.8px;
        line-height: 1.5;
        color: var(--qr-muted);
    }

    .qrp-actions {
        margin-top: 16px;
        display: grid;
        gap: 10px;
    }

    .qrp-btn-primary {
        width: 100%;
        height: 45px;
        border-radius: 13px;
        background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
        color: #FFFFFF;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 10px 20px -6px rgba(37, 99, 235, 0.45);
        transition: all 0.2s ease;
    }

    .qrp-btn-primary:hover {
        background: linear-gradient(135deg, #1D4ED8 0%, #0EA5E9 100%);
        transform: translateY(-2px);
    }

    @media (max-width: 480px) {
        .qrp-ticket-head,
        .qrp-ticket-body,
        .qrp-ticket-foot {
            padding-left: 20px;
            padding-right: 20px;
        }
    }
</style>

@php
    $isExpired = $borrowing->isExpired();
    $projectTitle = $project['title'] ?? ($project->title ?? $borrowing->project_slug);
@endphp

<section class="qrp-shell">
    <div class="qrp-wrapper">
        {{-- TOP BAR --}}
        <div class="qrp-topbar">
            <a href="{{ Route::has('borrow.index') ? route('borrow.index') : url('/peminjaman') }}" class="qrp-back-btn">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                <span>Peminjaman Saya</span>
            </a>

            <span class="qrp-status-pill {{ $isExpired ? 'expired' : 'active' }}">
                <span class="qrp-dot"></span>
                <span>{{ $isExpired ? 'Kedaluwarsa' : 'Tiket Aktif' }}</span>
            </span>
        </div>

        {{-- TICKET CARD --}}
        <div class="qrp-ticket">
            {{-- Header --}}
            <div class="qrp-ticket-head">
                <div class="qrp-head-inner">
                    <span class="qrp-kicker">SMART LOCKER · FTI UNSAP</span>
                    <h1>QR Pass Dinamis</h1>
                    <p class="qrp-project-name">{{ $projectTitle }}</p>
                </div>
            </div>

            {{-- QR Stage --}}
            <div class="qrp-ticket-body">
                <div class="qrp-qr-stage {{ $isExpired ? 'is-expired' : '' }}">
                    <span class="qrp-corner tl"></span>
                    <span class="qrp-corner tr"></span>
                    <span class="qrp-corner bl"></span>
                    <span class="qrp-corner br"></span>

                    <div class="qrp-qr-box" id="qrCodeRender">
                        @if(class_exists(\SimpleSoftwareIO\QrCode\Facades\QrCode::class))
                            {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(210)->margin(1)->generate($borrowing->token) !!}
                        @else
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=210x210&data={{ urlencode($borrowing->token) }}"
                                 alt="QR Pass Token"
                                 width="210"
                                 height="210">
                        @endif
                    </div>
                </div>

                {{-- Expiration Status --}}
                <div class="qrp-expiry-box {{ $isExpired ? 'expired' : 'valid' }}">
                    @if($isExpired)
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                        <span>Token kedaluwarsa — silakan ajukan ulang peminjaman</span>
                    @else
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        <span>Berlaku sampai pukul {{ $borrowing->expires_at->format('H:i') }} WIB</span>
                    @endif
                </div>

                {{-- Token String & Copy --}}
                <span class="qrp-token-label">Token Verifikasi Loker</span>
                <div class="qrp-token-box">
                    <span class="qrp-token-code" id="qrTokenText">{{ $borrowing->token }}</span>
                    <button type="button" class="qrp-copy-btn" id="copyQrTokenBtn">Salin</button>
                </div>
            </div>

            {{-- Ticket Perforation --}}
            <div class="qrp-perforation" aria-hidden="true">
                <div class="qrp-dash-line"></div>
            </div>

            {{-- Footer Guide --}}
            <div class="qrp-ticket-foot">
                <div class="qrp-info-row">
                    <div class="qrp-info-ico" aria-hidden="true">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><path d="M14 14h3v3h-3zM18 18h3v3h-3z"/></svg>
                    </div>
                    <div>
                        <strong>Cara Menggunakan Tiket QR</strong>
                        <small>Tunjukkan kode QR ini kepada petugas laboratorium di depan kabinet Smart Locker Gedung FTI UNSAP untuk verifikasi dan pembukaan kunci servo.</small>
                    </div>
                </div>

                <div class="qrp-actions">
                    <a href="{{ Route::has('borrow.index') ? route('borrow.index') : url('/peminjaman') }}" class="qrp-btn-primary">
                        <span>Kembali ke Halaman Peminjaman</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const copyBtn = document.getElementById('copyQrTokenBtn');
    const tokenEl = document.getElementById('qrTokenText');

    if (copyBtn && tokenEl) {
        copyBtn.addEventListener('click', async function () {
            const text = tokenEl.textContent.trim();
            try {
                await navigator.clipboard.writeText(text);
                copyBtn.textContent = 'Tersalin!';
                copyBtn.style.color = '#059669';
                copyBtn.style.borderColor = '#A7F3D0';
                copyBtn.style.background = '#ECFDF5';
                setTimeout(() => {
                    copyBtn.textContent = 'Salin';
                    copyBtn.style.color = '';
                    copyBtn.style.borderColor = '';
                    copyBtn.style.background = '';
                }, 1800);
            } catch (_) {
                copyBtn.textContent = 'Gagal';
            }
        });
    }
});
</script>
@endsection