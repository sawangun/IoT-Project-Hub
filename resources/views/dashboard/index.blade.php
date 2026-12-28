@extends('layouts.app')

@section('title', 'Beranda — IoT Project Hub')

@php
    $user = auth()->user();
    $bisaPinjam = in_array($user->role, ['mahasiswa', 'dosen', 'admin'], true);
    $roleBadge = match ($user->role ?? 'umum') {
        'mahasiswa' => 'AKUN MAHASISWA',
        'dosen' => 'AKUN DOSEN',
        'admin' => 'AKUN ADMIN',
        default => 'DASHBOARD PENGGUNA',
    };
    $now = now('Asia/Jakarta');
    $sapaan = $now->hour < 11 ? 'Selamat pagi' : ($now->hour < 15 ? 'Selamat siang' : ($now->hour < 18 ? 'Selamat sore' : 'Selamat malam'));
    $firstName = \Illuminate\Support\Str::of($user->name ?? 'Pengguna')->trim()->explode(' ')->first();
    $tanggal = $now->locale('id')->translatedFormat('l, j F Y');

    $labelStatus = [
        'pending' => ['Menunggu persetujuan', 'is-wait'],
        'approved' => ['Siap diambil', 'is-ok'],
        'active' => ['Sedang dipinjam', ''],
        'overdue' => ['Terlambat', 'is-late'],
        'returned' => ['Dikembalikan', 'is-done'],
        'rejected' => ['Ditolak', 'is-late'],
        'cancelled' => ['Dibatalkan', 'is-done'],
    ];

    $img = function ($raw) {
        $raw = trim((string) $raw);
        if ($raw === '') return '';
        return preg_match('/^https?:\/\//i', $raw) ? $raw : asset(ltrim($raw, '/'));
    };
    $rupiah = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
    $maxBuys = max(1, (int) ($topItems->max('buys') ?? 1));

    $ico = [
        'chip' => '<rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/><path d="M9 1v3M15 1v3M9 20v3M15 20v3M20 9h3M20 14h3M1 9h3M1 14h3"/>',
        'box' => '<path d="M21 8 12 3 3 8v8l9 5 9-5z"/><path d="m3 8 9 5 9-5M12 13v8"/>',
        'heart' => '<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>',
        'bell' => '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.7 21a2 2 0 0 1-3.4 0"/>',
        'chat' => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'search' => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
        'cart' => '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>',
        'arrow' => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
        'chevron' => '<path d="m9 18 6-6-6-6"/>',
    ];
    $svg = fn ($k, $s = 20) => '<svg width="'.$s.'" height="'.$s.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$ico[$k].'</svg>';
@endphp

@push('styles')
<style>
/* ================= DASHBOARD HOME (GUEST-STYLE MODERN) ================= */
.db-modern {
    --dbm-primary: #2563EB;
    --dbm-primary-dark: #1D4ED8;
    --dbm-ink: #0F172A;
    --dbm-muted: #64748B;
    --dbm-border: #E2E8F0;
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
    color: var(--dbm-ink);
    padding-bottom: 64px;
    overflow-x: hidden;
}

.db-modern .dbm-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 24px;
}

/* ---------- 1. HERO ALA GUEST ---------- */
.dbm-hero-wrap {
    position: relative;
    padding: 40px 0 44px;
    margin-bottom: 32px;
    background:
        radial-gradient(circle at 86% 16%, rgba(37, 99, 235, 0.13), transparent 44%),
        radial-gradient(circle at 10% 72%, rgba(16, 185, 129, 0.08), transparent 40%),
        radial-gradient(rgba(37, 99, 235, 0.09) 1.2px, transparent 1.2px),
        linear-gradient(180deg, #F3F7FF 0%, #F8FAFC 100%);
    background-size: auto, auto, 22px 22px, 100% 100%;
    border-bottom: 1px solid #E2E8F0;
}

.dbm-hero-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.85fr);
    gap: 38px;
    align-items: center;
}

.dbm-date-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 14px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.96);
    border: 1px solid #DBEAFE;
    font-size: 11.5px;
    font-weight: 800;
    letter-spacing: 0.02em;
    color: #1E3A8A;
    margin-bottom: 18px;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
}

.dbm-live-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #10B981;
    box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.2);
    flex-shrink: 0;
}

.dbm-hero-title {
    font-size: clamp(1.85rem, 3.6vw, 2.85rem);
    font-weight: 800;
    line-height: 1.14;
    letter-spacing: -0.025em;
    color: var(--dbm-ink);
    margin: 0 0 14px;
}

.dbm-gradient-text {
    background: linear-gradient(115deg, #2563EB 0%, #6366F1 52%, #10B981 100%);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
}

.dbm-hero-desc {
    font-size: 15px;
    line-height: 1.65;
    color: var(--dbm-muted);
    max-width: 540px;
    margin: 0 0 26px;
}

/* ---------- UPGRADED HERO BUTTONS ---------- */
.dbm-cta-group {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}

.dbm-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    min-height: 44px;
    padding: 11px 22px;
    border-radius: 14px;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    border: 1.5px solid transparent;
    box-sizing: border-box;
    transition: all 0.22s cubic-bezier(0.22, 1, 0.36, 1);
    white-space: nowrap;
}

.dbm-btn svg {
    transition: transform 0.2s ease;
    flex-shrink: 0;
}

.dbm-btn--primary {
    background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
    color: #FFFFFF;
    box-shadow: 0 10px 22px -6px rgba(37, 99, 235, 0.5);
}

.dbm-btn--primary:hover {
    background: linear-gradient(135deg, #1D4ED8 0%, #0EA5E9 100%);
    transform: translateY(-2px);
    box-shadow: 0 14px 26px -6px rgba(37, 99, 235, 0.55);
}

.dbm-btn--primary:hover .ico-arrow {
    transform: translateX(3px);
}

.dbm-btn--secondary {
    background: #FFFFFF;
    color: var(--dbm-ink);
    border-color: #CBD5E1;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
}

.dbm-btn--secondary:hover {
    border-color: #60A5FA;
    color: var(--dbm-primary-dark);
    background: #F8FAFC;
    transform: translateY(-2px);
    box-shadow: 0 8px 18px -6px rgba(37, 99, 235, 0.16);
}

/* ---------- RIGHT: DARK NAVY SHOWCASE CARD ---------- */
.dbm-hero-right {
    position: relative;
    min-width: 0;
}

.dbm-showcase {
    background: linear-gradient(155deg, #0F172A 0%, #172554 100%);
    border: 1px solid rgba(147, 197, 253, 0.18);
    border-radius: 26px;
    padding: 24px;
    color: #FFFFFF;
    box-shadow: 0 28px 50px -18px rgba(15, 23, 42, 0.42);
}

.dbm-showcase-chip {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-size: 10.5px;
    font-weight: 800;
    letter-spacing: 0.05em;
    color: #6EE7B7;
    background: rgba(16, 185, 129, 0.14);
    border: 1px solid rgba(16, 185, 129, 0.35);
    padding: 5px 12px;
    border-radius: 999px;
    margin-bottom: 16px;
}

.dbm-glance-grid {
    display: grid;
    gap: 10px;
}

.dbm-glance-card {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 14px 16px;
    border-radius: 16px;
    background: rgba(255, 255, 255, 0.07);
    border: 1px solid rgba(255, 255, 255, 0.12);
    color: #FFFFFF;
    text-decoration: none;
    transition: background 0.2s ease, transform 0.2s ease;
}

.dbm-glance-card:hover {
    background: rgba(255, 255, 255, 0.11);
}

.dbm-glance-card b {
    font-size: 24px;
    font-weight: 800;
    line-height: 1;
    color: #FFFFFF;
    min-width: 34px;
    font-variant-numeric: tabular-nums;
}

.dbm-glance-card span {
    font-size: 13px;
    color: #CBD5E1;
    font-weight: 500;
}

.dbm-glance-card.is-warn {
    background: rgba(245, 158, 11, 0.18);
    border-color: rgba(251, 191, 36, 0.4);
}

.dbm-glance-card.is-warn:hover {
    background: rgba(245, 158, 11, 0.26);
    transform: translateY(-1px);
}

.dbm-glance-card.is-warn b { color: #FCD34D; }
.dbm-glance-card.is-warn span { color: #FEF3C7; }

/* ---------- 2. SECTION HEADERS & PILL ACTION BUTTONS ---------- */
.dbm-section {
    margin-bottom: 36px;
}

.dbm-cols {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 24px;
    align-items: start;
}

.dbm-panel {
    background: #FFFFFF;
    border: 1px solid var(--dbm-border);
    border-radius: 24px;
    padding: 24px;
    box-shadow: 0 8px 24px -12px rgba(15, 23, 42, 0.06);
    min-width: 0;
}

.dbm-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 14px;
    margin-bottom: 18px;
    padding-bottom: 14px;
    border-bottom: 1px dashed #E2E8F0;
}

.dbm-head h2 {
    margin: 0;
    font-size: 19px;
    font-weight: 800;
    color: var(--dbm-ink);
    letter-spacing: -0.015em;
}

.dbm-head p {
    margin: 3px 0 0;
    font-size: 13px;
    color: var(--dbm-muted);
}

.dbm-more-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    min-height: 36px;
    padding: 7px 14px;
    border-radius: 999px;
    background: #EFF6FF;
    border: 1px solid #BFDBFE;
    color: #1D4ED8;
    font-size: 12.5px;
    font-weight: 700;
    text-decoration: none;
    white-space: nowrap;
    flex-shrink: 0;
    transition: all 0.2s cubic-bezier(0.22, 1, 0.36, 1);
}

.dbm-more-btn svg { transition: transform 0.2s ease; }

.dbm-more-btn:hover {
    background: #2563EB;
    border-color: #2563EB;
    color: #FFFFFF;
    transform: translateY(-1px);
    box-shadow: 0 8px 18px -6px rgba(37, 99, 235, 0.45);
}

.dbm-more-btn:hover svg { transform: translateX(3px); }

/* ---------- 3. LIST ROWS ---------- */
.dbm-list {
    display: grid;
    gap: 10px;
}

.dbm-row {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 12px 14px;
    border-radius: 16px;
    background: #F8FAFC;
    border: 1px solid #F1F5F9;
    color: inherit;
    text-decoration: none;
    transition: all 0.2s ease;
    min-width: 0;
}

.dbm-row:hover {
    background: #FFFFFF;
    border-color: #93C5FD;
    transform: translateY(-2px);
    box-shadow: 0 12px 24px -14px rgba(37, 99, 235, 0.22);
}

.dbm-row-ico,
.dbm-thumb {
    width: 48px;
    height: 48px;
    border-radius: 13px;
    flex-shrink: 0;
    object-fit: cover;
}

.dbm-row-ico,
.dbm-thumb--ph {
    display: grid;
    place-items: center;
    background: #EFF6FF;
    color: #2563EB;
}

.dbm-row-body {
    flex: 1;
    min-width: 0;
}

.dbm-row-body strong {
    display: block;
    font-size: 14px;
    font-weight: 700;
    color: var(--dbm-ink);
    margin-bottom: 2px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.dbm-row-body small {
    display: block;
    font-size: 12px;
    color: var(--dbm-muted);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.dbm-row-chevron {
    color: #94A3B8;
    flex-shrink: 0;
    transition: transform 0.2s ease, color 0.2s ease;
}

.dbm-row:hover .dbm-row-chevron {
    color: #2563EB;
    transform: translateX(3px);
}

/* Status Pills */
.dbm-pill {
    font-size: 11px;
    font-weight: 700;
    padding: 5px 11px;
    border-radius: 999px;
    background: #EFF6FF;
    color: #1D4ED8;
    white-space: nowrap;
    flex-shrink: 0;
}
.dbm-pill.is-wait { background: #FFFBEB; color: #B45309; }
.dbm-pill.is-ok   { background: #ECFDF5; color: #047857; }
.dbm-pill.is-late { background: #FEF2F2; color: #B91C1C; }
.dbm-pill.is-done { background: #F1F5F9; color: #475569; }

/* Empty State */
.dbm-empty {
    padding: 32px 20px;
    text-align: center;
    border-radius: 18px;
    border: 1.5px dashed #CBD5E1;
    background: #F8FAFC;
}

.dbm-empty-ico {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    background: #EFF6FF;
    color: #2563EB;
    display: inline-grid;
    place-items: center;
    margin-bottom: 12px;
}

.dbm-empty strong {
    display: block;
    font-size: 15px;
    font-weight: 800;
    color: var(--dbm-ink);
    margin-bottom: 4px;
}

.dbm-empty p {
    font-size: 13px;
    color: var(--dbm-muted);
    margin: 0 0 16px;
}

/* ---------- 4. PROYEK TERPOPULER GRID ---------- */
.dbm-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
}

.dbm-card {
    background: #FFFFFF;
    border: 1px solid var(--dbm-border);
    border-radius: 22px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    text-decoration: none;
    color: inherit;
    box-shadow: 0 8px 24px -12px rgba(15, 23, 42, 0.06);
    transition: all 0.25s cubic-bezier(0.22, 1, 0.36, 1);
}

.dbm-card:hover {
    transform: translateY(-6px);
    border-color: #93C5FD;
    box-shadow: 0 22px 40px -14px rgba(37, 99, 235, 0.2);
}

.dbm-card-art {
    position: relative;
    height: 172px;
    background: linear-gradient(135deg, #0F172A 0%, #1E3A8A 100%);
    display: grid;
    place-items: center;
    color: #93C5FD;
    overflow: hidden;
}

.dbm-card-art img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.dbm-card:hover .dbm-card-art img { transform: scale(1.06); }

.dbm-rank {
    position: absolute;
    top: 12px;
    left: 12px;
    z-index: 2;
    min-width: 28px;
    height: 28px;
    padding: 0 8px;
    border-radius: 999px;
    background: rgba(15, 23, 42, 0.85);
    backdrop-filter: blur(6px);
    color: #FFFFFF;
    font-size: 12px;
    font-weight: 800;
    display: inline-grid;
    place-items: center;
}

.dbm-card-body {
    padding: 18px 20px;
    display: flex;
    flex-direction: column;
    flex: 1;
}

.dbm-card-body h3 {
    margin: 0 0 6px;
    font-size: 16px;
    font-weight: 800;
    line-height: 1.35;
    color: var(--dbm-ink);
}

.dbm-card-body p {
    margin: 0 0 14px;
    font-size: 13px;
    line-height: 1.55;
    color: var(--dbm-muted);
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.dbm-card-foot {
    margin-top: auto;
    padding-top: 12px;
    border-top: 1px dashed #F1F5F9;
}

/* ---------- 5. KIT & KOMPONEN TERLARIS ---------- */
.dbm-top {
    display: grid;
    gap: 12px;
}

.dbm-top-item {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 14px 18px;
    border-radius: 18px;
    background: #FFFFFF;
    border: 1px solid var(--dbm-border);
    color: inherit;
    text-decoration: none;
    transition: all 0.2s ease;
}

.dbm-top-item:hover {
    border-color: #93C5FD;
    transform: translateY(-2px);
    box-shadow: 0 12px 26px -14px rgba(37, 99, 235, 0.22);
}

.dbm-top-no {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background: #EFF6FF;
    color: #1D4ED8;
    font-size: 14px;
    font-weight: 800;
    display: grid;
    place-items: center;
    flex-shrink: 0;
}

.dbm-top-body {
    flex: 1;
    min-width: 0;
}

.dbm-top-body strong {
    display: block;
    font-size: 14.5px;
    font-weight: 700;
    color: var(--dbm-ink);
    margin-bottom: 2px;
}

.dbm-top-body small {
    display: block;
    font-size: 12px;
    color: var(--dbm-muted);
    margin-bottom: 8px;
}

.dbm-bar {
    display: block;
    height: 6px;
    border-radius: 999px;
    background: #E2E8F0;
    overflow: hidden;
}

.dbm-bar i {
    display: block;
    height: 100%;
    border-radius: 999px;
    background: linear-gradient(90deg, #2563EB 0%, #0EA5E9 100%);
}

/* ---------- RESPONSIF TABLET & HP ---------- */
@media (max-width: 1024px) {
    .dbm-hero-grid {
        grid-template-columns: minmax(0, 1fr);
        gap: 28px;
    }
    .dbm-cols {
        grid-template-columns: minmax(0, 1fr);
    }
    .dbm-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 640px) {
    .db-modern .dbm-container {
        padding: 0 16px;
    }
    .dbm-hero-wrap {
        padding: 26px 0 32px;
    }
    .dbm-showcase {
        padding: 18px;
        border-radius: 22px;
    }
    .dbm-cta-group {
        flex-direction: column;
    }
    .dbm-btn {
        width: 100%;
    }
    .dbm-panel {
        padding: 18px;
        border-radius: 20px;
    }
    .dbm-head {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    .dbm-more-btn {
        width: 100%;
    }
    .dbm-grid {
        grid-template-columns: minmax(0, 1fr);
    }
    .dbm-row {
        flex-wrap: wrap;
        gap: 10px;
    }
    .dbm-row-body strong,
    .dbm-row-body small {
        white-space: normal;
    }
    .dbm-top-item {
        flex-wrap: wrap;
        gap: 12px;
    }
}
</style>
@endpush

@section('content')
<div class="db-modern">

    {{-- 1. HERO (GAYA GUEST) --}}
    <section class="dbm-hero-wrap">
        <div class="dbm-container">
            <div class="dbm-hero-grid">
                <div>
                    <span class="dbm-date-pill">
                        <span class="dbm-live-dot"></span>
                        {!! $svg('clock', 14) !!}
                        {{ $tanggal }}
                    </span>

                    <h1 class="dbm-hero-title">
                        {{ $sapaan }}, <span class="dbm-gradient-text">{{ $firstName }}!</span>
                    </h1>

                    <p class="dbm-hero-desc">
                        @if($bisaPinjam && $activeBorrowingCount > 0)
                            Kamu punya {{ $activeBorrowingCount }} peminjaman yang sedang berjalan. Cek batas pengembaliannya di bawah.
                        @elseif($bisaPinjam)
                            Mau mulai proyek IoT berikutnya? Pilih proyek, ajukan kitnya, lalu ambil di Smart Locker.
                        @else
                            Jelajahi proyek IoT kampus, simpan yang menarik, dan beli kit atau komponennya.
                        @endif
                    </p>

                    <div class="dbm-cta-group">
                        <a href="{{ route('projects.index') }}" class="dbm-btn dbm-btn--primary">
                            {!! $svg('search', 16) !!}
                            Cari proyek
                            <span class="ico-arrow" style="display:inline-flex">{!! $svg('arrow', 15) !!}</span>
                        </a>
                        <a href="{{ route('catalog.index') }}" class="dbm-btn dbm-btn--secondary">
                            {!! $svg('cart', 16) !!}
                            Kit &amp; komponen
                        </a>
                    </div>
                </div>

                {{-- KARTU RINGKASAN DARK NAVY --}}
                <div class="dbm-hero-right">
                    <div class="dbm-showcase">
                        <span class="dbm-showcase-chip">
                            <span class="dbm-live-dot"></span>
                            TERHUBUNG &bull; {{ $roleBadge }}
                        </span>

                        <div class="dbm-glance-grid">
                            @if($bisaPinjam)
                                <div class="dbm-glance-card">
                                    <b>{{ $availableUnits }}</b>
                                    <span>unit kit siap dipinjam</span>
                                </div>
                                <div class="dbm-glance-card">
                                    <b>{{ $availableLockers }}</b>
                                    <span>loker tersedia di Smart Locker</span>
                                </div>
                            @else
                                <div class="dbm-glance-card">
                                    <b>{{ $projectCount }}</b>
                                    <span>proyek siap dijelajahi</span>
                                </div>
                                <div class="dbm-glance-card">
                                    <b>{{ $kitCount }}</b>
                                    <span>kit paket tersedia untuk dibeli</span>
                                </div>
                            @endif

                            @if($unreadNotifications > 0)
                                <a class="dbm-glance-card is-warn" href="{{ route('notifications.index') }}">
                                    <b>{{ $unreadNotifications }}</b>
                                    <span>notifikasi belum dibaca</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="dbm-container">
        {{-- 2. PEMINJAMAN / PROYEK TERBARU + SIMPANANMU --}}
        <section class="dbm-section dbm-cols">
            <div class="dbm-panel">
                <div class="dbm-head">
                    <div>
                        <h2>{{ $bisaPinjam ? 'Peminjaman terakhir' : 'Proyek terbaru' }}</h2>
                        <p>{{ $bisaPinjam ? 'Pantau status kit yang sedang kamu pinjam.' : 'Referensi IoT terbaru yang siap dijelajahi.' }}</p>
                    </div>
                    <a class="dbm-more-btn" href="{{ $bisaPinjam ? route('user.history') : route('projects.index') }}">
                        {{ $bisaPinjam ? 'Lihat riwayat' : 'Semua proyek' }}
                        {!! $svg('arrow', 14) !!}
                    </a>
                </div>

                <div class="dbm-list">
                    @if($bisaPinjam)
                        @forelse($myBorrowings as $loan)
                            @php
                                $telat = $loan->status === 'overdue'
                                    || ($loan->status === 'active' && $loan->due_date && \Illuminate\Support\Carbon::parse($loan->due_date)->lt(today()));
                                [$lbl, $cls] = $telat ? ['Terlambat', 'is-late'] : ($labelStatus[$loan->status] ?? [$loan->status, '']);
                                if (in_array($loan->status, ['active', 'overdue']) && ! empty($loan->return_photo_path)) [$lbl, $cls] = ['Sedang ditinjau', ''];
                            @endphp
                            <a class="dbm-row" href="{{ route('borrow.ticket', $loan->id) }}">
                                <span class="dbm-row-ico">{!! $svg('box') !!}</span>
                                <span class="dbm-row-body">
                                    <strong>{{ $loan->project_title ?? $loan->serial_code ?? 'Kit IoT' }}</strong>
                                    <small>{{ $loan->status === 'returned' ? 'Tenggat' : 'Batas kembali' }} {{ $loan->due_date ? \Illuminate\Support\Carbon::parse($loan->due_date)->locale('id')->translatedFormat('j F Y') : 'belum ditentukan' }}{{ $loan->locker_code ? ' · Loker ' . $loan->locker_code : '' }}</small>
                                </span>
                                <span class="dbm-pill {{ $cls }}">{{ $lbl }}</span>
                            </a>
                        @empty
                            <div class="dbm-empty">
                                <span class="dbm-empty-ico">{!! $svg('box', 24) !!}</span>
                                <strong>Belum ada peminjaman</strong>
                                <p>Pilih proyek yang kamu suka, lalu ajukan peminjaman kitnya.</p>
                                <a class="dbm-btn dbm-btn--primary" href="{{ route('projects.index') }}">
                                    Pilih proyek {!! $svg('arrow', 15) !!}
                                </a>
                            </div>
                        @endforelse
                    @else
                        @forelse($publishedProjects as $project)
                            @php $thumb = $img($project->image_url ?? $project->thumbnail_url ?? ''); @endphp
                            <a class="dbm-row" href="{{ route('projects.show', $project->id) }}">
                                @if($thumb !== '')
                                    <img class="dbm-thumb" src="{{ $thumb }}" alt="" loading="lazy">
                                @else
                                    <span class="dbm-thumb dbm-thumb--ph">{!! $svg('chip') !!}</span>
                                @endif
                                <span class="dbm-row-body">
                                    <strong>{{ $project->title }}</strong>
                                    <small>{{ \Illuminate\Support\Str::limit($project->description ?? '', 70) }}</small>
                                </span>
                                <span class="dbm-row-chevron">{!! $svg('chevron', 18) !!}</span>
                            </a>
                        @empty
                            <div class="dbm-empty">
                                <strong>Belum ada proyek diterbitkan</strong>
                                <p>Coba lagi sebentar lagi.</p>
                            </div>
                        @endforelse
                    @endif
                </div>
            </div>

            <div class="dbm-panel">
                <div class="dbm-head">
                    <div>
                        <h2>Simpananmu</h2>
                        <p><span data-saved-total-text>{{ $savedCount }} proyek tersimpan</span></p>
                    </div>
                    <a class="dbm-more-btn" href="{{ route('projects.saved') }}">
                        Lihat semua
                        {!! $svg('arrow', 14) !!}
                    </a>
                </div>

                <div class="dbm-list">
                    @forelse($savedProjects as $project)
                        @php $thumb = $img($project->image_url ?? $project->thumbnail_url ?? ''); @endphp
                        <a class="dbm-row" href="{{ route('projects.show', $project->id) }}">
                            @if($thumb !== '')
                                <img class="dbm-thumb" src="{{ $thumb }}" alt="" loading="lazy">
                            @else
                                <span class="dbm-thumb dbm-thumb--ph">{!! $svg('chip') !!}</span>
                            @endif
                            <span class="dbm-row-body">
                                <strong>{{ $project->title }}</strong>
                                <small>Disimpan {{ \Illuminate\Support\Carbon::parse($project->saved_at)->locale('id')->diffForHumans() }}</small>
                            </span>
                            <span class="dbm-row-chevron">{!! $svg('chevron', 18) !!}</span>
                        </a>
                    @empty
                        <div class="dbm-empty">
                            <span class="dbm-empty-ico">{!! $svg('heart', 24) !!}</span>
                            <strong>Belum ada simpanan</strong>
                            <p>Tekan ikon hati di kartu proyek untuk menyimpannya di sini.</p>
                            <a class="dbm-btn dbm-btn--primary" href="{{ route('projects.index') }}">
                                Cari proyek {!! $svg('arrow', 15) !!}
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- 3. PROYEK TERPOPULER --}}
        @if($popularProjects->isNotEmpty())
        <section class="dbm-section">
            <div class="dbm-head" style="border-bottom: none; padding-bottom: 0;">
                <div>
                    <h2>Proyek terpopuler</h2>
                    <p>Paling banyak disimpan dan dilihat mahasiswa lain.</p>
                </div>
                <a class="dbm-more-btn" href="{{ route('projects.index', ['sort' => 'saved']) }}">
                    Lihat semua
                    {!! $svg('arrow', 14) !!}
                </a>
            </div>
            <div class="dbm-grid">
                @foreach($popularProjects as $project)
                    @php $thumb = $img($project->image_url ?? $project->thumbnail_url ?? ''); @endphp
                    <a class="dbm-card" href="{{ route('projects.show', $project->id) }}">
                        <div class="dbm-card-art">
                            <span class="dbm-rank">{{ $loop->iteration }}</span>
                            @if($thumb !== '')
                                <img src="{{ $thumb }}" alt="" loading="lazy" onerror="this.style.display='none'">
                            @else
                                {!! $svg('chip', 36) !!}
                            @endif
                        </div>
                        <div class="dbm-card-body">
                            <h3>{{ $project->title }}</h3>
                            <p>{{ $project->description ?: 'Belum ada deskripsi untuk proyek ini.' }}</p>
                            <div class="dbm-card-foot hs-stat-row">
                                @include('partials.stat-chip', ['type' => 'save', 'value' => $project->saves_count ?? 0, 'id' => $project->id])
                                @include('partials.stat-chip', ['type' => 'view', 'value' => $project->views_count ?? 0])
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
        @endif

        {{-- 4. KIT & KOMPONEN TERLARIS --}}
        @if($topItems->isNotEmpty())
        <section class="dbm-section">
            <div class="dbm-head" style="border-bottom: none; padding-bottom: 0;">
                <div>
                    <h2>Kit &amp; komponen terlaris</h2>
                    <p>Yang paling sering dibeli.</p>
                </div>
                <a class="dbm-more-btn" href="{{ route('catalog.index') }}">
                    Ke katalog
                    {!! $svg('arrow', 14) !!}
                </a>
            </div>
            <div class="dbm-top">
                @foreach($topItems as $item)
                    <a class="dbm-top-item" href="{{ route('catalog.index', ['q' => $item->name]) }}">
                        <span class="dbm-top-no">{{ $loop->iteration }}</span>
                        <span class="dbm-top-body">
                            <strong>{{ $item->name }}</strong>
                            <small>{{ $item->type }} · {{ $item->price > 0 ? $rupiah($item->price) : 'Pinjam lab' }}</small>
                            <span class="dbm-bar"><i style="width: {{ max(6, (int) round($item->buys / $maxBuys * 100)) }}%"></i></span>
                        </span>
                        <span class="hs-stat hs-stat--buy">{!! $svg('cart', 14) !!}<b>{{ $item->buys }}</b><span>kali dibeli</span></span>
                    </a>
                @endforeach
            </div>
        </section>
        @endif
    </div>
</div>
@endsection
