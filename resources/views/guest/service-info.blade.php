@extends('layouts.app')
@section('title', 'Informasi Layanan | IoT Project Hub')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/guest.css') }}">
@endpush

@section('content')
<style>
    /* ================= UNIFIED SERVICE INFO PAGE STYLING ================= */
    .si-page {
        --si-primary: #2563EB;
        --si-primary-dark: #1D4ED8;
        --si-accent: #0EA5E9;
        --si-ink: #0F172A;
        --si-muted: #64748B;
        --si-border: #E2E8F0;
        --si-bg: #F8FAFC;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        background: var(--si-bg);
        color: var(--si-ink);
        scroll-behavior: smooth;
    }

    .si-container {
        max-width: 1120px;
        margin: 0 auto;
        padding: 0 24px;
    }

    /* Hero Header */
    .si-hero {
        position: relative;
        overflow: hidden;
        padding: 40px 0 48px;
        background:
            radial-gradient(circle at 88% 15%, rgba(37, 99, 235, 0.12), transparent 45%),
            radial-gradient(circle at 12% 80%, rgba(14, 165, 233, 0.08), transparent 42%),
            linear-gradient(180deg, #F1F6FF 0%, #F8FAFC 100%);
        border-bottom: 1px solid rgba(226, 232, 240, 0.85);
    }

    .si-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(37, 99, 235, 0.1) 1.2px, transparent 1.2px);
        background-size: 22px 22px;
        mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.55) 0%, transparent 92%);
        -webkit-mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.55) 0%, transparent 92%);
        pointer-events: none;
    }

    .si-hero .si-container {
        position: relative;
        z-index: 2;
    }

    .si-breadcrumb {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--si-muted);
        margin-bottom: 18px;
    }

    .si-breadcrumb a {
        color: var(--si-muted);
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .si-breadcrumb a:hover {
        color: var(--si-primary);
    }

    .si-breadcrumb .current {
        color: var(--si-primary);
        font-weight: 700;
    }

    .si-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.92);
        border: 1px solid #BFDBFE;
        color: var(--si-primary);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        margin-bottom: 14px;
    }

    .si-hero-row {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: flex-end;
        gap: 24px;
    }

    .si-hero-copy {
        max-width: 680px;
    }

    .si-hero-copy h1 {
        font-size: clamp(1.9rem, 3.2vw, 2.5rem);
        font-weight: 800;
        letter-spacing: -0.025em;
        line-height: 1.18;
        color: var(--si-ink);
        margin: 0 0 12px;
    }

    .si-hero-copy p {
        font-size: 14.5px;
        line-height: 1.65;
        color: var(--si-muted);
        margin: 0;
    }

    .si-quick-nav {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .si-pill-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 16px;
        border-radius: 13px;
        background: #FFFFFF;
        border: 1px solid var(--si-border);
        color: var(--si-ink);
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
        transition: all 0.2s ease;
    }

    .si-pill-link:hover {
        border-color: #93C5FD;
        color: var(--si-primary);
        background: #EFF6FF;
        transform: translateY(-2px);
    }

    /* Main Content Layout */
    .si-main {
        padding: 44px 0 80px;
    }

    .si-layout-grid {
        display: grid;
        grid-template-columns: 270px 1fr;
        gap: 32px;
        align-items: start;
    }

    /* Sticky Sidebar */
    .si-sidebar {
        position: sticky;
        top: 92px;
        background: #FFFFFF;
        border: 1px solid var(--si-border);
        border-radius: 22px;
        padding: 20px;
        box-shadow: 0 8px 24px -12px rgba(15, 23, 42, 0.05);
    }

    .si-sidebar-title {
        font-size: 11.5px;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: var(--si-muted);
        margin: 0 0 12px;
        padding: 0 10px;
    }

    .si-toc-list {
        display: grid;
        gap: 4px;
        margin-bottom: 18px;
    }

    .si-toc-list a {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 10px 12px;
        border-radius: 12px;
        font-size: 13.5px;
        font-weight: 600;
        color: #334155;
        text-decoration: none;
        transition: all 0.18s ease;
    }

    .si-toc-list a:hover {
        background: #EFF6FF;
        color: var(--si-primary);
    }

    .si-sidebar-note {
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        padding: 14px;
    }

    .si-sidebar-note strong {
        display: block;
        font-size: 12.5px;
        font-weight: 800;
        color: var(--si-ink);
        margin-bottom: 4px;
    }

    .si-sidebar-note p {
        font-size: 12px;
        line-height: 1.55;
        color: var(--si-muted);
        margin: 0;
    }

    /* Content Cards */
    .si-cards-stack {
        display: grid;
        gap: 24px;
    }

    .si-card {
        background: #FFFFFF;
        border: 1px solid var(--si-border);
        border-radius: 26px;
        padding: 32px 34px;
        box-shadow: 0 10px 28px -14px rgba(15, 23, 42, 0.06);
        scroll-margin-top: 96px;
    }

    .si-card-head {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 18px;
        padding-bottom: 18px;
        border-bottom: 1px solid #F1F5F9;
    }

    .si-card-icon {
        width: 46px;
        height: 46px;
        border-radius: 15px;
        background: #EFF6FF;
        color: var(--si-primary);
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .si-card-icon.emerald {
        background: #ECFDF5;
        color: #059669;
    }

    .si-card-icon.indigo {
        background: #EEF2FF;
        color: #4F46E5;
    }

    .si-card-head small {
        display: block;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: var(--si-primary);
        margin-bottom: 2px;
    }

    .si-card-head h2 {
        font-size: 1.35rem;
        font-weight: 800;
        color: var(--si-ink);
        margin: 0;
    }

    .si-card > p {
        font-size: 14.5px;
        line-height: 1.7;
        color: #334155;
        margin: 0 0 20px;
    }

    /* Structured Rules & Points */
    .si-points-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
        margin-bottom: 22px;
    }

    .si-point-box {
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 16px;
        padding: 16px 18px;
    }

    .si-point-box strong {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13.5px;
        font-weight: 800;
        color: var(--si-ink);
        margin-bottom: 6px;
    }

    .si-point-box p {
        font-size: 13px;
        line-height: 1.6;
        color: var(--si-muted);
        margin: 0;
    }

    /* Ordered Steps List */
    .si-rules-list {
        list-style: none;
        padding: 0;
        margin: 0 0 24px;
        display: grid;
        gap: 12px;
    }

    .si-rules-list li {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 14px 16px;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 16px;
    }

    .si-step-badge {
        width: 28px;
        height: 28px;
        border-radius: 9px;
        background: #2563EB;
        color: #FFFFFF;
        font-size: 12px;
        font-weight: 800;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .si-rules-list li div strong {
        display: block;
        font-size: 14px;
        font-weight: 800;
        color: var(--si-ink);
        margin-bottom: 3px;
    }

    .si-rules-list li div span {
        display: block;
        font-size: 13.5px;
        line-height: 1.6;
        color: #475569;
    }

    /* Card Action Footer */
    .si-card-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
        padding-top: 18px;
        border-top: 1px solid #F1F5F9;
    }

    .si-btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 20px;
        border-radius: 13px;
        background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
        color: #FFFFFF;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 8px 20px -6px rgba(37, 99, 235, 0.45);
        transition: all 0.2s ease;
    }

    .si-btn-primary:hover {
        background: linear-gradient(135deg, #1D4ED8 0%, #0EA5E9 100%);
        transform: translateY(-2px);
    }

    .si-btn-outline {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 18px;
        border-radius: 13px;
        background: #FFFFFF;
        border: 1px solid #CBD5E1;
        color: var(--si-ink);
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .si-btn-outline:hover {
        border-color: #93C5FD;
        color: var(--si-primary);
        background: #EFF6FF;
    }

    /* Responsive */
    @media (max-width: 920px) {
        .si-layout-grid {
            grid-template-columns: 1fr;
        }

        .si-sidebar {
            position: static;
        }
    }

    @media (max-width: 640px) {
        .si-card {
            padding: 24px 20px;
        }

        .si-points-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="si-page">
    {{-- HERO HEADER --}}
    <section class="si-hero">
        <div class="si-container">
            <nav class="si-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ Route::has('home') ? route('home') : url('/') }}">Beranda</a>
                <span>/</span>
                <span class="current">Informasi Layanan</span>
            </nav>

            <div class="si-hero-row">
                <div class="si-hero-copy">
                    <span class="si-kicker">KEBIJAKAN &amp; TATA TERTIB LABORATORIUM</span>
                    <h1>Informasi Layanan &amp; Panduan Peminjaman</h1>
                    <p>Standar operasional pengelolaan data mahasiswa, prosedur verifikasi QR Smart Locker, serta ketentuan peminjaman dan sanksi keterlambatan di Fakultas Teknologi Informasi UNSAP.</p>
                </div>

                <div class="si-quick-nav">
                    <a href="#data" class="si-pill-link">Penggunaan Data</a>
                    <a href="#peminjaman" class="si-pill-link">Ketentuan Peminjaman</a>
                    <a href="#tanggung-jawab" class="si-pill-link">Keterlambatan &amp; Sanksi</a>
                </div>
            </div>
        </div>
    </section>

    {{-- MAIN CONTENT --}}
    <main class="si-main">
        <div class="si-container si-layout-grid">
            {{-- SIDEBAR NAVIGASI --}}
            <aside class="si-sidebar">
                <p class="si-sidebar-title">Daftar Bagian</p>
                <nav class="si-toc-list">
                    <a href="#data">
                        <span>01.</span>
                        <span>Penggunaan Data</span>
                    </a>
                    <a href="#peminjaman">
                        <span>02.</span>
                        <span>Ketentuan Peminjaman</span>
                    </a>
                    <a href="#tanggung-jawab">
                        <span>03.</span>
                        <span>Keterlambatan &amp; Sanksi</span>
                    </a>
                </nav>

                <div class="si-sidebar-note">
                    <strong>Lokasi Smart Locker</strong>
                    <p>Gedung FTI UNSAP • Jl. Angkrek Situ No. 19, Sumedang Utara (Senin–Jumat, 08.00–17.00 WIB).</p>
                </div>
            </aside>

            {{-- CONTENT CARDS --}}
            <div class="si-cards-stack">
                {{-- 1. PENGGUNAAN DATA --}}
                <section class="si-card" id="data">
                    <div class="si-card-head">
                        <div class="si-card-icon">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                                <path d="m9 12 2 2 4-4"/>
                            </svg>
                        </div>
                        <div>
                            <small>BAGIAN 01 · PRIVASI &amp; AUDIT LOG</small>
                            <h2>Penggunaan Data</h2>
                        </div>
                    </div>

                    <p>Admin laboratorium menggunakan data profil mahasiswa, unit kit/komponen yang dipilih, tujuan riset atau praktikum, serta jadwal pengembalian untuk memverifikasi kelayakan pengajuan peminjaman. Seluruh pencatatan ditujukan semata-mata untuk transparansi inventaris perangkat keras kampus.</p>

                    <div class="si-points-grid" style="margin-bottom: 0;">
                        <div class="si-point-box">
                            <strong>Verifikasi Identitas Akademik</strong>
                            <p>Nama lengkap, NIM/akun mahasiswa, dan program studi digunakan untuk memastikan peminjam merupakan sivitas akademika aktif UNSAP.</p>
                        </div>
                        <div class="si-point-box">
                            <strong>Log Akses &amp; Tiket QR Loker</strong>
                            <p>Sistem merekam waktu persetujuan admin, pemindaian QR kabinet loker oleh petugas, dan status penguncian kompartemen.</p>
                        </div>
                        <div class="si-point-box">
                            <strong>Dokumentasi Foto Pengembalian</strong>
                            <p>Saat pengembalian, aplikasi mencatat foto kondisi perangkat di dalam loker, kelengkapan modul, dan waktu penerimaan laporan.</p>
                        </div>
                        <div class="si-point-box">
                            <strong>Riwayat Konsultasi Asisten AI</strong>
                            <p>Pertanyaan teknis dan rekomendasi daftar komponen (BOM) disimpan untuk mempermudah mahasiswa melanjutkan rancangan proyek.</p>
                        </div>
                    </div>
                </section>

                {{-- 2. KETENTUAN PEMINJAMAN --}}
                <section class="si-card" id="peminjaman">
                    <div class="si-card-head">
                        <div class="si-card-icon emerald">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                                <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                                <rect x="3" y="14" width="7" height="7"/><path d="M14 14h3v3h-3zM18 18h3v3h-3z"/>
                            </svg>
                        </div>
                        <div>
                            <small>BAGIAN 02 · PROSEDUR SMART LOCKER</small>
                            <h2>Ketentuan Peminjaman</h2>
                        </div>
                    </div>

                    <p>Peminjaman kit proyek maupun komponen satuan dilakukan secara daring melalui dashboard IoT Project Hub dan divalidasi langsung di Smart Locker Fakultas Teknologi Informasi.</p>

                    <ul class="si-rules-list">
                        <li>
                            <span class="si-step-badge">1</span>
                            <div>
                                <strong>Durasi Peminjaman Maksimal 30 Hari</strong>
                                <span>Pilih unit kit atau komponen yang berstatus tersedia, isi tujuan kegiatan riset/praktikum, dan tentukan tanggal pengembalian maksimal 30 hari ke depan.</span>
                            </div>
                        </li>
                        <li>
                            <span class="si-step-badge">2</span>
                            <div>
                                <strong>Pengambilan dengan Tiket QR di Smart Locker</strong>
                                <span>Setelah pengajuan disetujui admin lab, buka tiket QR di halaman Peminjaman dan tunjukkan kepada petugas lab untuk memindai QR kabinet loker agar kunci servo terbuka.</span>
                            </div>
                        </li>
                        <li>
                            <span class="si-step-badge">3</span>
                            <div>
                                <strong>Pengembalian &amp; Bukti Foto di Loker</strong>
                                <span>Periksa kembali kelengkapan kabel jumper, board, dan sensor, letakkan unit ke kompartemen loker semula, ambil foto kondisi alat, lalu kirim bukti melalui formulir pengembalian.</span>
                            </div>
                        </li>
                    </ul>

                    <div class="si-card-actions">
                        <a href="{{ Route::has('borrow.index') ? route('borrow.index') : url('/peminjaman') }}" class="si-btn-primary">
                            <span>Buka Peminjaman Saya</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                        <a href="{{ Route::has('catalog.index') ? route('catalog.index') : url('/kits-komponen') }}" class="si-btn-outline">
                            <span>Lihat Katalog Kit &amp; Komponen</span>
                        </a>
                    </div>
                </section>

                {{-- 3. KELENGKAPAN, KETERLAMBATAN & SANKSI --}}
                <section class="si-card" id="tanggung-jawab">
                    <div class="si-card-head">
                        <div class="si-card-icon indigo">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                            </svg>
                        </div>
                        <div>
                            <small>BAGIAN 03 · PEMELIHARAAN &amp; KETENTUAN DENDA</small>
                            <h2>Kelengkapan, Keterlambatan &amp; Sanksi</h2>
                        </div>
                    </div>

                    <p>Untuk menjaga ketersediaan kit bagi mahasiswa lain di lingkungan Fakultas Teknologi Informasi UNSAP, setiap peminjam wajib mematuhi batas waktu pengembalian serta menjaga keutuhan perangkat selama masa peminjaman.</p>

                    <div class="si-points-grid" style="margin-bottom: 0;">
                        <div class="si-point-box">
                            <strong>Keterlambatan &amp; Denda</strong>
                            <p>Pengembalian melewati tanggal jatuh tempo dikenakan denda keterlambatan sesuai ketentuan laboratorium (Rp5.000/hari per unit atau pembekuan sementara akses peminjaman hingga administrasi diselesaikan di lab).</p>
                        </div>
                        <div class="si-point-box">
                            <strong>Perpanjangan Sebelum Jatuh Tempo</strong>
                            <p>Jika riset belum selesai, mahasiswa wajib mengajukan perpanjangan atau konfirmasi ke admin laboratorium minimal 1 hari sebelum batas waktu berakhir agar tidak terhitung terlambat.</p>
                        </div>
                        <div class="si-point-box">
                            <strong>Pengecekan Tegangan &amp; Wiring</strong>
                            <p>Pastikan rangkaian sesuai datasheet (3.3V / 5V) sebelum menghubungkan catu daya agar mikrokontroler ESP32 dan modul sensor tidak mengalami korsleting.</p>
                        </div>
                        <div class="si-point-box">
                            <strong>Kerusakan atau Kehilangan Unit</strong>
                            <p>Komponen yang hilang atau rusak akibat kelalaian penggunaan wajib diganti dengan tipe dan spesifikasi yang setara setelah diverifikasi oleh petugas laboratorium.</p>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main>
</div>
@endsection