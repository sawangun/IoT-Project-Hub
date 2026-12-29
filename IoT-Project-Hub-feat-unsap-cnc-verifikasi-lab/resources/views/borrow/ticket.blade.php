@extends('layouts.app')

@section('title', 'Status Pengajuan & Tiket QR | IoT Project Hub')

@section('content')
<style>
    /* ================= MODERN & UNIFIED LOAN STATUS & QR TICKET PAGE ================= */
    .lst-shell {
        --ls-primary: #2563EB;
        --ls-primary-dark: #1D4ED8;
        --ls-accent: #0EA5E9;
        --ls-ink: #0F172A;
        --ls-muted: #64748B;
        --ls-border: #E2E8F0;
        --ls-bg: #F8FAFC;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        background:
            radial-gradient(circle at 12% 10%, rgba(37, 99, 235, 0.09), transparent 40%),
            radial-gradient(circle at 88% 85%, rgba(14, 165, 233, 0.09), transparent 44%),
            var(--ls-bg);
        padding: 30px 0 68px;
        min-height: calc(100vh - 72px);
        color: var(--ls-ink);
    }

    .lst-wrap {
        max-width: 1080px;
        margin: 0 auto;
        padding: 0 24px;
    }

    /* Breadcrumb */
    .lst-breadcrumb {
        display: inline-flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--ls-muted);
        margin-bottom: 20px;
    }

    .lst-breadcrumb a {
        color: var(--ls-muted);
        text-decoration: none;
        transition: color 0.18s ease;
    }

    .lst-breadcrumb a:hover {
        color: var(--ls-primary);
    }

    .lst-breadcrumb .current {
        color: var(--ls-primary);
        font-weight: 700;
    }

    /* Status Banner Card (Pending / Returned / Active / Overdue / Rejected / Approved) */
    .lst-status-card {
        background: #FFFFFF;
        border: 1px solid var(--ls-border);
        border-radius: 26px;
        padding: 32px 34px;
        box-shadow: 0 16px 40px -18px rgba(15, 23, 42, 0.08);
        margin-bottom: 22px;
    }

    .lst-status-header {
        display: flex;
        align-items: flex-start;
        gap: 18px;
    }

    .lst-status-ico {
        width: 54px;
        height: 54px;
        border-radius: 17px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .lst-status-ico.amber { background: #FFFBEB; border: 1px solid #FDE68A; color: #D97706; }
    .lst-status-ico.emerald { background: #ECFDF5; border: 1px solid #A7F3D0; color: #059669; }
    .lst-status-ico.blue { background: #EFF6FF; border: 1px solid #BFDBFE; color: #2563EB; }
    .lst-status-ico.red { background: #FEF2F2; border: 1px solid #FECACA; color: #DC2626; }
    .lst-status-ico.slate { background: #F1F5F9; border: 1px solid #CBD5E1; color: #475569; }

    .lst-kicker {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.07em;
        text-transform: uppercase;
        color: var(--ls-primary);
        margin-bottom: 6px;
    }

    .lst-kicker.amber { color: #B45309; }
    .lst-kicker.emerald { color: #047857; }
    .lst-kicker.red { color: #B91C1C; }

    .lst-status-card h1 {
        font-size: clamp(1.45rem, 2.5vw, 1.9rem);
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--ls-ink);
        margin: 0 0 8px;
    }

    .lst-status-card p {
        font-size: 14.2px;
        line-height: 1.65;
        color: #475569;
        max-width: 720px;
        margin: 0;
    }

    .lst-status-banner {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin-top: 20px;
        padding: 12px 18px;
        border-radius: 13px;
        font-size: 12.5px;
        font-weight: 800;
        letter-spacing: 0.04em;
    }

    .lst-status-banner.amber {
        background: #FFFBEB;
        border: 1px solid #FDE68A;
        color: #92400E;
    }

    .lst-status-banner.red {
        background: #FEF2F2;
        border: 1px solid #FECACA;
        color: #991B1B;
    }

    .lst-status-banner.blue {
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        color: #1E40AF;
    }

    .lst-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: currentColor;
    }

    .lst-meta-strip {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 18px;
    }

    .lst-meta-chip {
        padding: 8px 13px;
        border-radius: 11px;
        background: #F8FAFC;
        border: 1px solid var(--ls-border);
        font-size: 12.5px;
        font-weight: 600;
        color: #334155;
    }

    .lst-meta-chip strong {
        color: var(--ls-ink);
        font-weight: 800;
    }

    /* Approved Ticket 2-Column Grid */
    .lst-ticket-grid {
        display: grid;
        grid-template-columns: 390px minmax(0, 1fr);
        gap: 24px;
        align-items: start;
    }

    /* Left Boarding-Pass Ticket Card */
    .lst-pass-card {
        background: #FFFFFF;
        border: 1px solid var(--ls-border);
        border-radius: 26px;
        overflow: hidden;
        box-shadow: 0 20px 50px -18px rgba(15, 23, 42, 0.12);
    }

    .lst-pass-head {
        position: relative;
        overflow: hidden;
        background: linear-gradient(145deg, #091126 0%, #132554 58%, #1E3A8A 100%);
        padding: 24px 26px;
        color: #FFFFFF;
    }

    .lst-pass-head::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(147, 197, 253, 0.16) 1.2px, transparent 1.2px);
        background-size: 20px 20px;
        pointer-events: none;
    }

    .lst-pass-head-inner {
        position: relative;
        z-index: 2;
    }

    .lst-pass-head small {
        display: inline-block;
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: 0.07em;
        color: #7DD3FC;
        background: rgba(56, 189, 248, 0.15);
        border: 1px solid rgba(56, 189, 248, 0.3);
        padding: 4px 10px;
        border-radius: 7px;
        margin-bottom: 10px;
    }

    .lst-pass-head h2 {
        font-size: 1.35rem;
        font-weight: 800;
        color: #FFFFFF;
        margin: 0 0 6px;
    }

    .lst-pass-sub {
        font-size: 12.5px;
        font-weight: 600;
        color: #CBD5E1;
    }

    .lst-pass-body {
        padding: 24px 26px 20px;
        text-align: center;
    }

    .lst-pass-body h3 {
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: var(--ls-muted);
        margin: 0 0 14px;
    }

    .lst-qr-stage {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 18px;
        border-radius: 22px;
        background: #F8FAFC;
        border: 1.5px dashed #CBD5E1;
        margin-bottom: 14px;
    }

    .lst-corner {
        position: absolute;
        width: 16px;
        height: 16px;
        border-color: var(--ls-primary);
        border-style: solid;
        pointer-events: none;
    }

    .lst-corner.tl { top: 9px; left: 9px; border-width: 3px 0 0 3px; border-top-left-radius: 7px; }
    .lst-corner.tr { top: 9px; right: 9px; border-width: 3px 3px 0 0; border-top-right-radius: 7px; }
    .lst-corner.bl { bottom: 9px; left: 9px; border-width: 0 0 3px 3px; border-bottom-left-radius: 7px; }
    .lst-corner.br { bottom: 9px; right: 9px; border-width: 0 3px 3px 0; border-bottom-right-radius: 7px; }

    .lst-qr-canvas-box {
        background: #FFFFFF;
        padding: 12px;
        border-radius: 14px;
        box-shadow: 0 8px 20px -8px rgba(15, 23, 42, 0.12);
        display: grid;
        place-items: center;
    }

    .lst-qr-canvas-box canvas {
        max-width: 100%;
        height: auto;
        display: block;
    }

    .lst-pass-hint {
        font-size: 13px;
        color: var(--ls-muted);
        margin: 0 0 14px;
    }

    /* Token Details Accordion */
    .lst-token-details {
        text-align: left;
        background: #F8FAFC;
        border: 1px solid var(--ls-border);
        border-radius: 13px;
        padding: 10px 14px;
        margin-bottom: 16px;
    }

    .lst-token-details summary {
        font-size: 12.5px;
        font-weight: 700;
        color: var(--ls-primary);
        cursor: pointer;
        user-select: none;
    }

    .lst-token-details code {
        display: block;
        margin-top: 8px;
        padding-top: 8px;
        border-top: 1px solid #E2E8F0;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 11.5px;
        color: #334155;
        overflow-wrap: anywhere;
    }

    /* Ticket Perforation */
    .lst-perforation {
        position: relative;
        height: 22px;
        display: flex;
        align-items: center;
        padding: 0 20px;
    }

    .lst-perforation::before,
    .lst-perforation::after {
        content: "";
        position: absolute;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: var(--ls-bg);
        border: 1px solid var(--ls-border);
    }

    .lst-perforation::before { left: -12px; }
    .lst-perforation::after { right: -12px; }

    .lst-dash-line {
        width: 100%;
        border-top: 2px dashed #E2E8F0;
    }

    .lst-pass-expiry {
        padding: 12px 26px 22px;
        text-align: center;
    }

    .lst-expiry-pill {
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        width: 100%;
        padding: 11px 14px;
        border-radius: 13px;
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        color: #1E40AF;
        font-size: 12.5px;
    }

    .lst-expiry-pill small {
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #3B82F6;
        margin-bottom: 2px;
    }

    .lst-expiry-pill strong {
        font-size: 14px;
        font-weight: 800;
    }

    /* Right Detail & Steps Card */
    .lst-detail-card {
        background: #FFFFFF;
        border: 1px solid var(--ls-border);
        border-radius: 26px;
        padding: 30px 32px;
        box-shadow: 0 16px 40px -18px rgba(15, 23, 42, 0.08);
    }

    .lst-detail-card h2 {
        font-size: 1.45rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--ls-ink);
        margin: 4px 0 18px;
    }

    .lst-specs-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        margin-bottom: 24px;
    }

    .lst-spec-box {
        background: #F8FAFC;
        border: 1px solid var(--ls-border);
        border-radius: 15px;
        padding: 14px 16px;
    }

    .lst-spec-box small {
        display: block;
        font-size: 11px;
        font-weight: 700;
        color: var(--ls-muted);
        margin-bottom: 4px;
    }

    .lst-spec-box strong {
        display: block;
        font-size: 13.5px;
        font-weight: 800;
        color: var(--ls-ink);
    }

    .lst-divider {
        border: 0;
        border-top: 1px solid #F1F5F9;
        margin: 0 0 22px;
    }

    .lst-detail-card h3 {
        font-size: 1.05rem;
        font-weight: 800;
        color: var(--ls-ink);
        margin: 0 0 14px;
    }

    .lst-pickup-steps {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        gap: 12px;
    }

    .lst-pickup-steps li {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 13px 15px;
        border-radius: 14px;
        background: #F8FAFC;
        border: 1px solid var(--ls-border);
        font-size: 13.5px;
        font-weight: 600;
        color: #334155;
    }

    .lst-step-num {
        width: 28px;
        height: 28px;
        border-radius: 9px;
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        color: var(--ls-primary);
        font-size: 12px;
        font-weight: 800;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    /* Buttons */
    .lst-actions-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
        margin-top: 24px;
    }

    .lst-btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 46px;
        padding: 0 22px;
        border-radius: 13px;
        background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
        color: #FFFFFF;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 10px 22px -6px rgba(37, 99, 235, 0.45);
        transition: all 0.2s ease;
    }

    .lst-btn-primary:hover {
        background: linear-gradient(135deg, #1D4ED8 0%, #0EA5E9 100%);
        transform: translateY(-2px);
    }

    .lst-btn-outline {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 46px;
        padding: 0 20px;
        border-radius: 13px;
        background: #FFFFFF;
        border: 1px solid #CBD5E1;
        color: var(--ls-ink);
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .lst-btn-outline:hover {
        border-color: #93C5FD;
        color: var(--ls-primary);
        background: #EFF6FF;
    }

    .lst-flash {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 13px 16px;
        border-radius: 14px;
        margin-bottom: 18px;
        font-size: 13.5px;
        font-weight: 600;
        line-height: 1.45;
    }
    .lst-flash.success {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
    }
    .lst-flash.error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }

    /* Responsive */
    @media (max-width: 920px) {
        .lst-ticket-grid {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    @media (max-width: 640px) {
        .lst-shell {
            padding: 18px 14px 56px;
        }

        .lst-status-card,
        .lst-detail-card {
            padding: 22px 18px;
            border-radius: 20px;
        }

        .lst-status-header {
            flex-direction: column;
            gap: 12px;
        }

        .lst-specs-grid {
            grid-template-columns: minmax(0, 1fr);
        }

        .lst-btn-primary,
        .lst-btn-outline,
        .lst-actions-bar .lst-btn-outline,
        .lst-actions-bar .lst-btn-primary {
            width: 100%;
            justify-content: center;
            text-align: center;
            box-sizing: border-box;
        }
    }

    /* Dokumen Verifikasi di Status Pending */
    .lst-doc-panel {
        margin-top: 20px;
        padding: 18px 20px;
        border-radius: 16px;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
    }

    .lst-doc-panel.done {
        background: #ECFDF5;
        border-color: #A7F3D0;
        color: #065F46;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13.5px;
        font-weight: 700;
    }

    .lst-doc-panel h3 {
        font-size: 14.5px;
        font-weight: 800;
        color: #0F172A;
        margin: 0 0 6px;
    }

    .lst-doc-panel p {
        font-size: 13px;
        color: #475569;
        margin: 0 0 14px;
    }

    .lst-doc-fields {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 14px;
    }

    .lst-doc-field {
        display: flex;
        flex-direction: column;
        gap: 6px;
        background: #FFFFFF;
        border: 1px solid #CBD5E1;
        border-radius: 12px;
        padding: 12px;
    }

    .lst-doc-field label {
        font-size: 12.5px;
        font-weight: 700;
        color: #0F172A;
    }

    .lst-doc-field input[type="file"] {
        font-size: 12px;
        color: #334155;
        width: 100%;
    }

    .lst-doc-field input[type="file"]::file-selector-button {
        margin-right: 8px;
        padding: 5px 10px;
        border: 0;
        border-radius: 7px;
        background: #2563EB;
        color: #FFFFFF;
        font-size: 11.5px;
        font-weight: 700;
        cursor: pointer;
    }

    .lst-doc-field small {
        font-size: 11.5px;
        color: #64748B;
    }

    @media (max-width: 640px) {
        .lst-doc-fields {
            grid-template-columns: minmax(0, 1fr);
        }
    }
</style>

<div class="lst-shell">
    <div class="lst-wrap">
        {{-- BREADCRUMB --}}
        <nav class="lst-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('dashboard') }}">Beranda</a>
            <span>/</span>
            <a href="{{ route('borrow.index') }}">Peminjaman</a>
            <span>/</span>
            <span class="current">Status Pengajuan</span>
        </nav>

        @if(session('success'))
            <div class="lst-flash success">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="lst-flash error">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="lst-flash error">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        {{-- 1. STATUS: PENDING --}}
        @if($loan->status === 'pending')
            <section class="lst-status-card">
                <div class="lst-status-header">
                    <div class="lst-status-ico amber" aria-hidden="true">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12 6 12 12 16 14"/>
                        </svg>
                    </div>
                    <div>
                        <span class="lst-kicker amber">PENGAJUAN #BRW-{{ str_pad($loan->id, 6, '0', STR_PAD_LEFT) }}</span>
                        <h1>Pengajuan berhasil dikirim!</h1>
                        <p>Permohonan peminjaman <strong>{{ $loan->project_title }}</strong> sedang menunggu pemeriksaan dan persetujuan admin laboratorium. Tiket QR Smart Locker akan diterbitkan otomatis setelah pengajuan disetujui.</p>

                        <div class="lst-meta-strip">
                            <span class="lst-meta-chip">Unit: <strong>{{ $loan->serial_code }}</strong></span>
                            <span class="lst-meta-chip">Target Kembali: <strong>{{ \Illuminate\Support\Carbon::parse($loan->due_date)->format('d M Y') }}</strong></span>
                        </div>

                        <div class="lst-status-banner amber">
                            <span class="lst-dot"></span>
                            <span>STATUS: MENUNGGU PERSETUJUAN ADMIN</span>
                        </div>

                        @if(!empty($hasDocuments))
                            <div class="lst-doc-panel done">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                <span>Dokumen identitas sudah diterima dan siap diperiksa admin laboratorium.</span>
                            </div>
                        @else
                            <div class="lst-doc-panel">
                                <h3>Lengkapi Dokumen Verifikasi</h3>
                                <p>Unggah foto kartu identitas (KTM/KTP) agar pengajuan kamu bisa segera disetujui admin.</p>
                                <form method="POST" action="{{ route('borrow.documents', $loan->id) }}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="lst-doc-fields">
                                        <div class="lst-doc-field">
                                            <label for="ticket_identity_file">Foto KTM / KTP (Wajib)</label>
                                            <input id="ticket_identity_file" type="file" name="identity_file" accept=".jpg,.jpeg,.png,image/jpeg,image/png" required>
                                            <small>JPG/PNG, maks. 2 MB</small>
                                        </div>
                                        <div class="lst-doc-field">
                                            <label for="ticket_letter">Surat Izin / Pengantar (Opsional)</label>
                                            <input id="ticket_letter" type="file" name="letter" accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf">
                                            <small>JPG/PNG/PDF, maks. 3 MB</small>
                                        </div>
                                    </div>
                                    <button type="submit" class="lst-btn-primary" style="border:0;cursor:pointer;">
                                        <span>Unggah Dokumen Verifikasi</span>
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </section>

        {{-- 2. STATUS: RETURNED --}}
        @elseif($loan->status === 'returned')
            <section class="lst-status-card">
                <div class="lst-status-header">
                    <div class="lst-status-ico emerald" aria-hidden="true">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                    </div>
                    <div>
                        <span class="lst-kicker emerald">TRANSAKSI SELESAI</span>
                        <h1>Perangkat sudah dikembalikan</h1>
                        <p>Terima kasih telah mengembalikan perangkat ke Smart Locker dengan tertib. Laporan inspeksi dan foto pengembalian telah tercatat dalam riwayat peminjaman Anda.</p>

                        <div class="lst-meta-strip">
                            <span class="lst-meta-chip">Proyek: <strong>{{ $loan->project_title }}</strong></span>
                            <span class="lst-meta-chip">Unit: <strong>{{ $loan->serial_code }}</strong></span>
                        </div>
                    </div>
                </div>
            </section>

        {{-- MENUNGGU VERIFIKASI PENGEMBALIAN --}}
        @elseif(in_array($loan->status, ['active', 'overdue']) && ! empty($loan->return_photo_path))
            <section class="lst-status-card">
                <div class="lst-status-header">
                    <div>
                        <span class="lst-kicker">SEDANG DITINJAU</span>
                        <h1>Pengembalian sedang diperiksa</h1>
                        <p>Bukti foto sudah kami terima. Peminjaman akan selesai setelah admin memverifikasinya.</p>
                        <div class="lst-meta-strip">
                            <span class="lst-meta-chip">Proyek: <strong>{{ $loan->project_title }}</strong></span>
                            <span class="lst-meta-chip">Unit: <strong>{{ $loan->serial_code }}</strong></span>
                        </div>
                    </div>
                </div>
            </section>

        {{-- 3. STATUS: ACTIVE / OVERDUE --}}
        @elseif(in_array($loan->status, ['active', 'overdue']))
            @php $isOverdue = $loan->status === 'overdue'; @endphp
            <section class="lst-status-card">
                <div class="lst-status-header">
                    <div class="lst-status-ico {{ $isOverdue ? 'red' : 'blue' }}" aria-hidden="true">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                            <rect x="4" y="4" width="16" height="16" rx="3"/>
                            <rect x="9" y="9" width="6" height="6" rx="1"/>
                        </svg>
                    </div>
                    <div>
                        <span class="lst-kicker {{ $isOverdue ? 'red' : '' }}">
                            {{ $isOverdue ? 'PERINGATAN JATUH TEMPO' : 'PEMINJAMAN BERLANGSUNG' }}
                        </span>
                        <h1>Perangkat sudah diambil</h1>
                        <p>Unit perangkat keras sedang berada dalam masa peminjaman Anda. Setelah selesai digunakan, letakkan kembali di kompartemen loker semula dan kirimkan bukti foto pengembalian.</p>

                        <div class="lst-meta-strip">
                            <span class="lst-meta-chip">Proyek: <strong>{{ $loan->project_title }}</strong></span>
                            <span class="lst-meta-chip">Unit: <strong>{{ $loan->serial_code }}</strong></span>
                            <span class="lst-meta-chip">Jatuh Tempo: <strong>{{ \Illuminate\Support\Carbon::parse($loan->due_date)->format('d M Y') }}</strong></span>
                        </div>

                        <div class="lst-status-banner {{ $isOverdue ? 'red' : 'blue' }}">
                            <span class="lst-dot"></span>
                            <span>{{ $isOverdue ? 'MELEWATI BATAS PENGEMBALIAN — SEGERA KEMBALIKAN KE LOKER' : 'SEDANG DIPINJAM' }}</span>
                        </div>

                        @if(\App\Support\Waitlist::ready())
                            @include('partials.extension-form')
                        @endif

                        <div style="margin-top: 20px;">
                            <a class="lst-btn-primary" href="{{ route('borrow.return.form', $loan->id) }}">
                                <span>Buka Form Pengembalian</span>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </section>

        {{-- 4. STATUS: APPROVED TAPI QR EXPIRED / TIDAK AKTIF --}}
        @elseif($loan->status === 'approved' && ($loan->qr_status !== 'active' || \Illuminate\Support\Carbon::parse($loan->qr_expires_at)->isPast()))
            <section class="lst-status-card">
                <div class="lst-status-header">
                    <div class="lst-status-ico red" aria-hidden="true">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="15" y1="9" x2="9" y2="15"/>
                            <line x1="9" y1="9" x2="15" y2="15"/>
                        </svg>
                    </div>
                    <div>
                        <span class="lst-kicker red">TIKET KEDALUWARSA</span>
                        <h1>Tiket QR tidak berlaku</h1>
                        <p>Masa berlaku tiket pengambilan QR telah habis atau dinonaktifkan. Silakan hubungi admin laboratorium FTI UNSAP untuk penerbitan ulang tiket unit <strong>{{ $loan->serial_code }}</strong>.</p>
                    </div>
                </div>
            </section>

        {{-- 5. STATUS: APPROVED & TIKET QR AKTIF --}}
        @elseif($loan->status === 'approved' && $loan->token)
            <section class="lst-status-card">
                <div class="lst-status-header">
                    <div class="lst-status-ico emerald" aria-hidden="true">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                    </div>
                    <div>
                        <span class="lst-kicker emerald">VERIFIED PASS</span>
                        <h1>Pengajuan Disetujui! Tiket QR Siap Digunakan</h1>
                        <p>Tunjukkan tiket digital di bawah ini kepada petugas laboratorium saat mengambil perangkat di kabinet Smart Locker.</p>
                    </div>
                </div>
            </section>

            <div class="lst-ticket-grid">
                {{-- LEFT: BOARDING PASS QR TICKET --}}
                <section class="lst-pass-card">
                    <div class="lst-pass-head">
                        <div class="lst-pass-head-inner">
                            <small>TIKET RESMI PEMINJAMAN LAB IOT</small>
                            <h2>{{ auth()->user()->name }}</h2>
                            <div class="lst-pass-sub">{{ $loan->serial_code }} · Loker {{ $loan->locker_code ?? 'Menunggu alokasi' }}</div>
                        </div>
                    </div>

                    <div class="lst-pass-body">
                        <h3>QR Pickup Token</h3>

                        <div class="lst-qr-stage">
                            <span class="lst-corner tl"></span>
                            <span class="lst-corner tr"></span>
                            <span class="lst-corner bl"></span>
                            <span class="lst-corner br"></span>

                            <div class="lst-qr-canvas-box">
                                <canvas id="pickup-qr" data-token="{{ \App\Support\LockerAccess::code($loan->id, $loan->token) }}" data-url="{{ route('borrow.code', $loan->id) }}" aria-label="QR pengambilan perangkat" role="img"></canvas>
                            </div>
                        </div>
                        <script defer src="{{ asset('js/pickup-ticket.js') }}?v=2"></script>

                        <p class="lst-pass-hint">Tunjukkan QR ini ke admin. Kodenya berganti otomatis, jadi screenshot tidak berlaku.</p>

                        
                    </div>

                    <div class="lst-perforation" aria-hidden="true">
                        <div class="lst-dash-line"></div>
                    </div>

                    <div class="lst-pass-expiry">
                        <div class="lst-expiry-pill">
                            <small>Berlaku Sampai</small>
                            <strong>{{ $loan->qr_expires_at ? \Illuminate\Support\Carbon::parse($loan->qr_expires_at)->format('d M Y, H:i') . ' WIB' : '—' }}</strong>
                        </div>
                    </div>
                </section>

                {{-- RIGHT: LOCKER LOCATION & PICKUP STEPS --}}
                <section class="lst-detail-card">
                    <span class="lst-kicker">DETAIL LOKASI SMART LOCKER</span>
                    <h2>{{ $loan->project_title }}</h2>

                    <div class="lst-specs-grid">
                        <div class="lst-spec-box">
                            <small>Kode Unit</small>
                            <strong>{{ $loan->serial_code }}</strong>
                        </div>
                        <div class="lst-spec-box">
                            <small>Lokasi Loker</small>
                            <strong>{{ $loan->locker_code ?? 'Akan diinformasikan admin' }}</strong>
                        </div>
                        <div class="lst-spec-box">
                            <small>Tanggal Kembali</small>
                            <strong>{{ \Illuminate\Support\Carbon::parse($loan->due_date)->format('d M Y') }}</strong>
                        </div>
                    </div>

                    <hr class="lst-divider">

                    <h3>Langkah Pengambilan di Smart Locker</h3>
                    <ol class="lst-pickup-steps">
                        <li>
                            <span class="lst-step-num">01</span>
                            <span>Datang ke lokasi kabinet Smart Locker yang tertera pada tiket (Gedung FTI UNSAP).</span>
                        </li>
                        <li>
                            <span class="lst-step-num">02</span>
                            <span>Tunjukkan tiket QR ini kepada admin atau petugas laboratorium untuk dipindai.</span>
                        </li>
                        <li>
                            <span class="lst-step-num">03</span>
                            <span>Ambil paket perangkat keras setelah petugas memvalidasi tiket dan membuka kunci servo.</span>
                        </li>
                        <li>
                            <span class="lst-step-num">04</span>
                            <span>Pastikan pintu kompartemen loker ditutup kembali dengan rapat setelah pengambilan.</span>
                        </li>
                    </ol>
                </section>
            </div>

        {{-- 6. STATUS: REJECTED / LAINNYA --}}
        @elseif($loan->status === 'cancelled')
            <section class="lst-status-card">
                <div class="lst-status-header">
                    <div class="lst-status-ico slate" aria-hidden="true">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                    </div>
                    <div>
                        <span class="lst-kicker red">PEMINJAMAN DIBATALKAN</span>
                        <h1>Tiket tidak lagi berlaku</h1>
                        <p>Peminjaman ini dibatalkan, biasanya karena perangkat tidak diambil sebelum tiket QR kedaluwarsa. Kamu bisa mengajukan peminjaman lagi kapan saja selama unitnya tersedia.</p>
                        <p style="margin-top:10px"><a href="{{ route('projects.index') }}" style="font-weight:700;color:#2563EB">Jelajahi proyek</a></p>
                    </div>
                </div>
            </section>
        @else
            <section class="lst-status-card">
                <div class="lst-status-header">
                    <div class="lst-status-ico slate" aria-hidden="true">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                    </div>
                    <div>
                        <span class="lst-kicker red">PENGAJUAN TIDAK DISETUJUI</span>
                        <h1>Pengajuan tidak disetujui</h1>
                        <p>Status pengajuan: <strong>{{ ucfirst($loan->status) }}</strong>. Silakan hubungi admin laboratorium atau ajukan ulang dengan memilih unit perangkat lain yang tersedia.</p>
                    </div>
                </div>
            </section>
        @endif

        {{-- BOTTOM NAVIGATION --}}
        <div class="lst-actions-bar">
            <a class="lst-btn-outline" href="{{ route('borrow.index') }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                <span>Kembali ke Peminjaman Saya</span>
            </a>
        </div>
    </div>
</div>
@endsection