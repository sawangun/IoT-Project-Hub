@extends('layouts.admin')
@section('title', 'Pusat Bantuan | Sawangun IoT Hub')

@push('styles')
<style>
    .help-center [hidden]{display:none!important}
    .help-center{--help-ink:#17233b;--help-muted:#718096;--help-line:#e7edf5;--help-primary:#4169e1;color:var(--help-ink);display:grid;gap:24px}
    .help-hero{position:relative;overflow:hidden;padding:clamp(24px,4vw,42px);border-radius:24px;background:linear-gradient(120deg,#172b55 0%,#294b83 58%,#4268a8 100%);color:#fff;box-shadow:0 16px 40px rgba(29,57,105,.16)}
    .help-hero:after{content:"";position:absolute;width:280px;height:280px;border:1px solid rgba(255,255,255,.13);border-radius:50%;right:-70px;top:-120px;box-shadow:0 0 0 34px rgba(255,255,255,.035),0 0 0 70px rgba(255,255,255,.025)}
    .help-kicker{display:inline-flex;align-items:center;gap:8px;font-size:11px;font-weight:800;letter-spacing:.13em;text-transform:uppercase;color:#c8d8ff}
    .help-hero h1{position:relative;z-index:1;margin:13px 0 10px;font-size:clamp(25px,3vw,36px);line-height:1.18;font-weight:800;max-width:720px}
    .help-hero p{position:relative;z-index:1;max-width:690px;margin:0;color:#dbe6fb;line-height:1.75;font-size:14px}
    .help-search{position:relative;z-index:2;display:flex;gap:10px;max-width:680px;margin-top:24px;padding:7px;background:#fff;border-radius:13px;box-shadow:0 8px 24px rgba(8,20,45,.15)}
    .help-search input{width:100%;min-width:0;border:0;outline:0;padding:10px 12px;color:#24324a;background:transparent;font:inherit;font-size:13px}
    .help-search button{border:0;border-radius:9px;padding:0 18px;background:#4169e1;color:#fff;font-weight:700;cursor:pointer}
    .help-search button:hover{background:#3156c6}
    .help-popular{position:relative;z-index:1;display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-top:16px;color:#dbe6fb;font-size:11px}
    .help-popular a{color:#fff;text-decoration:none;border:1px solid rgba(255,255,255,.25);border-radius:30px;padding:5px 10px}
    .help-popular a:hover{background:rgba(255,255,255,.12)}
    .help-section-head{display:flex;justify-content:space-between;align-items:end;gap:12px;margin-bottom:13px}
    .help-section-head h2{margin:0;font-size:19px;font-weight:800;color:var(--help-ink)}
    .help-section-head p{margin:5px 0 0;color:var(--help-muted);font-size:12px}
    .help-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}
    .help-card{display:flex;flex-direction:column;min-width:0;padding:19px;border:1px solid var(--help-line);border-radius:17px;background:#fff;box-shadow:0 5px 18px rgba(26,45,78,.035);transition:transform .18s ease,box-shadow .18s ease,border-color .18s ease}
    .help-card:hover{transform:translateY(-3px);border-color:#cbd8f5;box-shadow:0 12px 26px rgba(26,45,78,.08)}
    .help-card-top{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:15px}
    .help-icon{display:grid;place-items:center;width:42px;height:42px;border-radius:13px;background:#edf2ff;color:#3d61c8;font-size:19px;font-weight:800}
    .help-tag{font-size:10px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:#6c7b94;background:#f2f5fa;border-radius:30px;padding:6px 9px}
    .help-card h3{margin:0 0 7px;font-size:15px;font-weight:800;color:#1c2b45}
    .help-card p{margin:0 0 16px;color:#6d7b90;font-size:12px;line-height:1.7}
    .help-card a{margin-top:auto;display:inline-flex;align-items:center;gap:7px;color:#3e62ce;text-decoration:none;font-size:12px;font-weight:800}
    .help-card a:hover{text-decoration:underline}
    .help-workflow{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:0;border:1px solid var(--help-line);border-radius:17px;background:#fff;overflow:hidden}
    .help-step{position:relative;padding:19px;border-right:1px solid var(--help-line)}
    .help-step:last-child{border-right:0}
    .help-step-num{display:grid;place-items:center;width:30px;height:30px;border-radius:10px;background:#edf2ff;color:#3d61c8;font-size:12px;font-weight:800;margin-bottom:12px}
    .help-step h3{font-size:13px;margin:0 0 6px;font-weight:800}
    .help-step p{font-size:11px;line-height:1.65;color:#748198;margin:0}
    .help-bottom{display:grid;grid-template-columns:1.2fr .8fr;gap:15px}
    .help-panel{padding:20px;border:1px solid var(--help-line);border-radius:17px;background:#fff}
    .help-panel h2{font-size:16px;margin:0 0 5px;font-weight:800}
    .help-panel-intro{font-size:12px;color:var(--help-muted);margin:0 0 15px;line-height:1.6}
    .help-issue{display:grid;grid-template-columns:105px 1fr;gap:10px;padding:13px 0;border-top:1px solid #edf1f6}
    .help-issue:first-of-type{border-top:0}
    .help-issue code{align-self:start;color:#4565bd;background:#eff3ff;padding:5px 7px;border-radius:7px;font-size:10px;font-weight:800}
    .help-issue b{display:block;font-size:12px;margin-bottom:4px}
    .help-issue p{font-size:11px;line-height:1.65;color:#738096;margin:0}
    .help-link-list{display:grid;gap:9px}
    .help-link-list a{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:11px 12px;border:1px solid #edf1f6;border-radius:11px;color:#34445f;text-decoration:none;font-size:12px;font-weight:700}
    .help-link-list a:hover{border-color:#cbd8f5;background:#f8faff;color:#365bc7}
    .help-link-list span{color:#8b98aa;font-size:11px}
    .help-no-results{display:none;padding:18px;border:1px dashed #cbd5e1;border-radius:12px;color:#718096;text-align:center;font-size:13px}
    @media(max-width:1050px){.help-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.help-workflow{grid-template-columns:repeat(2,minmax(0,1fr))}.help-step:nth-child(2){border-right:0}.help-step:nth-child(-n+2){border-bottom:1px solid var(--help-line)}}
    @media(max-width:700px){.help-center{gap:19px}.help-grid{grid-template-columns:1fr}.help-bottom{grid-template-columns:1fr}.help-section-head{align-items:start;flex-direction:column}.help-hero{border-radius:18px}.help-search{gap:4px}.help-search button{padding:0 12px}.help-workflow{grid-template-columns:1fr}.help-step{border-right:0;border-bottom:1px solid var(--help-line)}.help-step:last-child{border-bottom:0}.help-issue{grid-template-columns:1fr;gap:7px}}

    .help-stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:13px}
    .help-stat{padding:17px 18px;border:1px solid var(--help-line);border-radius:15px;background:#fff;box-shadow:0 5px 18px rgba(26,45,78,.035)}
    .help-stat small{display:block;font-size:10px;font-weight:800;letter-spacing:.08em;color:#8793a6;text-transform:uppercase}
    .help-stat strong{display:block;margin:7px 0 4px;font-size:22px;font-weight:800;color:#1d2e4b}
    .help-stat p{margin:0;font-size:11px;line-height:1.55;color:#718096}
    .help-state{display:inline-flex;align-items:center;gap:6px;font-size:11px;font-weight:800}
    .help-state:before{content:"";width:7px;height:7px;border-radius:50%;background:currentColor}
    .help-state.online{color:#16865d}.help-state.offline{color:#c24141}.help-state.pending{color:#a36a12}
    .help-doc-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:13px}
    .help-doc{padding:17px;border:1px solid var(--help-line);border-radius:15px;background:#fff;display:flex;flex-direction:column;min-height:155px}
    .help-doc small{font-size:10px;font-weight:800;letter-spacing:.08em;color:#7c8ba3;text-transform:uppercase}
    .help-doc h3{font-size:14px;margin:9px 0 6px;color:#20304c}
    .help-doc p{font-size:11px;line-height:1.6;color:#718096;margin:0 0 14px}
    .help-doc a{margin-top:auto;color:#3e62ce;text-decoration:none;font-size:12px;font-weight:800}
    .help-doc a:hover{text-decoration:underline}
    .help-tech-note{padding:16px 18px;border:1px solid #dce6f8;border-radius:14px;background:#f7f9fe;color:#526581;font-size:12px;line-height:1.7}
    .help-ticket-layout{display:grid;grid-template-columns:.9fr 1.1fr;gap:15px;align-items:start}
    .help-ticket-form{display:grid;gap:12px}
    .help-form-grid{display:grid;grid-template-columns:1fr 1fr;gap:11px}
    .help-field{display:grid;gap:6px;min-width:0}
    .help-field.wide{grid-column:1/-1}
    .help-field label{font-size:11px;font-weight:800;color:#53627a}
    .help-field input,.help-field select,.help-field textarea{width:100%;min-width:0;border:1px solid #dfe6ef;border-radius:9px;padding:10px 11px;background:#fff;color:#263750;font:inherit;font-size:12px;outline:none}
    .help-field input:focus,.help-field select:focus,.help-field textarea:focus{border-color:#8aa6ed;box-shadow:0 0 0 3px rgba(65,105,225,.1)}
    .help-field textarea{min-height:112px;resize:vertical}
    .help-submit{border:0;border-radius:10px;padding:11px 15px;background:#4169e1;color:#fff;font-size:12px;font-weight:800;cursor:pointer}
    .help-submit:hover{background:#3156c6}
    .help-ticket-counts{display:flex;flex-wrap:wrap;gap:7px}
    .help-ticket-counts span{padding:6px 9px;border-radius:30px;background:#f1f4f9;color:#65748b;font-size:10px;font-weight:800}
    .help-ticket-list{display:grid;gap:11px}
    .help-ticket{padding:15px;border:1px solid var(--help-line);border-radius:13px;background:#fff}
    .help-ticket-head{display:flex;justify-content:space-between;gap:10px;align-items:start}
    .help-ticket-head b{font-size:12px;color:#23334f}
    .help-ticket-meta{font-size:10px;color:#8290a4;margin-top:5px;line-height:1.6}
    .help-ticket-body{white-space:pre-wrap;overflow-wrap:anywhere;font-size:11px;color:#5d6c83;line-height:1.65;margin:11px 0}
    .help-ticket-badge{font-size:10px;font-weight:800;padding:5px 8px;border-radius:30px;background:#f1f4f9;color:#64748b;white-space:nowrap}
    .help-ticket-badge.open{background:#fff4df;color:#9a6700}.help-ticket-badge.in_progress{background:#eaf1ff;color:#365bc7}.help-ticket-badge.resolved,.help-ticket-badge.closed{background:#e8f7ef;color:#18764f}
    .help-ticket-actions{display:grid;grid-template-columns:150px 1fr auto;gap:8px;align-items:end}
    .help-ticket-actions .help-field textarea{min-height:58px}
    .help-ticket-actions .help-submit{white-space:nowrap}
    .help-contact{display:grid;gap:10px}
    .help-contact-item{padding:12px;border:1px solid #edf1f6;border-radius:11px}
    .help-contact-item b{display:block;font-size:12px;color:#33445e;margin-bottom:4px}
    .help-contact-item p{font-size:11px;line-height:1.6;color:#748198;margin:0}
    .help-contact-item a{display:inline-block;margin-top:7px;color:#3e62ce;font-size:12px;font-weight:800;text-decoration:none}
    .help-contact-item a:hover{text-decoration:underline}
    .help-setup-note{padding:14px;border:1px solid #f1dfb7;border-radius:12px;background:#fffbf1;color:#816022;font-size:11px;line-height:1.7}
    @media(max-width:1050px){.help-stats{grid-template-columns:repeat(2,minmax(0,1fr))}.help-doc-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.help-ticket-layout{grid-template-columns:1fr}}
    @media(max-width:700px){.help-stats{grid-template-columns:1fr 1fr}.help-doc-grid{grid-template-columns:1fr}.help-form-grid{grid-template-columns:1fr}.help-field.wide{grid-column:auto}.help-ticket-actions{grid-template-columns:1fr}.help-ticket-head{flex-direction:column}.help-stat{padding:14px}.help-stat strong{font-size:19px}}

</style>
@endpush

@section('content')
<div class="help-center">
    @include('partials.hub-feedback')

    <section class="help-hero">
        <span class="help-kicker">✦ KNOWLEDGE CENTER · ADMIN GUIDE</span>
        <h1>Pusat Bantuan<br>Pengelolaan Sawangun IoT Hub</h1>
        <p>Panduan singkat untuk mengelola proyek, verifikasi, peminjaman perangkat, Smart Locker, inventaris, hingga pesanan kit dan komponen. Pilih topik atau cari kendala yang sedang kamu hadapi.</p>
        <form class="help-search" id="helpSearchForm" role="search">
            <input id="helpSearchInput" type="search" placeholder="Cari panduan, misalnya: QR tidak terbaca, pesanan CNC..." aria-label="Cari panduan bantuan">
            <button type="submit">Cari panduan</button>
        </form>
        <div class="help-popular">
            <span>Topik populer:</span>
            <a href="#panduan-peminjaman">Peminjaman</a>
            <a href="#panduan-locker">Smart Locker</a>
            <a href="#panduan-cnc">Pesanan CNC</a>
            <a href="#troubleshooting">Troubleshooting</a>
        </div>
    </section>

    <section class="help-stats" aria-label="Status sistem terkini">
        <article class="help-stat">
            <small>Database · Aktif</small>
            <strong class="help-state {{ $databaseConnected ? 'online' : 'offline' }}">{{ $databaseConnected ? 'Terhubung' : 'Tidak terhubung' }}</strong>
            <p>Pemeriksaan koneksi database PostgreSQL saat halaman ini dibuka.</p>
        </article>
        <article class="help-stat">
            <small>Smart Locker · ESP32</small>
            @if(!$databaseConnected)
                <strong>Data tidak tersedia</strong>
                <p><span class="help-state pending">Periksa koneksi database</span></p>
            @elseif($hasHeartbeat)
                <strong>{{ $lockerOnline }} / {{ $lockerTotal }}</strong>
                <p><span class="help-state {{ $lockerOnline > 0 ? 'online' : 'offline' }}">{{ $lockerOnline > 0 ? 'Perangkat terdeteksi online' : 'Belum ada perangkat online' }}</span><br>Offline bila heartbeat lebih dari {{ $offlineAfterSeconds }} detik.</p>
            @else
                <strong>Belum aktif</strong>
                <p><span class="help-state pending">Heartbeat belum tersedia</span><br>Jalankan migration kolom <code>last_seen_at</code> dan hubungkan ESP32.</p>
            @endif
        </article>
        <article class="help-stat">
            <small>Token QR Peminjaman</small>
            <strong>{{ $qrTokenLifetimeHours }} jam</strong>
            <p>Token kedaluwarsa {{ $qrTokenLifetimeHours }} jam setelah persetujuan. Tampilan QR dinamis berganti setiap {{ $qrRefreshSeconds }} detik.</p>
        </article>
        <article class="help-stat">
            <small>Peminjaman Terlambat</small>
            <strong>{{ $overdueBorrowings }}</strong>
            <p>Jumlah peminjaman dengan status <code>overdue</code>. Angka ini belum dikonversi menjadi jam kompensasi.</p>
        </article>
        <article class="help-stat">
            <small>Tiket Bantuan</small>
            @if(!$databaseConnected)
                <strong>—</strong>
                <p>Data tiket tidak dapat dibaca karena database belum terhubung.</p>
            @elseif($ticketTableReady)
                <strong>{{ $ticketStats['open'] + $ticketStats['in_progress'] }}</strong>
                <p>Tiket belum selesai · {{ $ticketStats['open'] }} baru, {{ $ticketStats['in_progress'] }} sedang ditangani.</p>
            @else
                <strong>Belum aktif</strong>
                <p>Tabel tiket bantuan belum tersedia di database.</p>
            @endif
        </article>
    </section>

    <section>
        <div class="help-section-head">
            <div><h2>Panduan fitur admin</h2><p>Akses langsung ke halaman yang digunakan dalam operasional.</p></div>
        </div>
        <div class="help-grid" id="helpCards">
            <article class="help-card" data-help-item>
                <div class="help-card-top"><span class="help-icon">▦</span><span class="help-tag">Konten</span></div>
                <h3>Manajemen Proyek</h3>
                <p>Kelola informasi proyek, perbarui detail, dan atur konten proyek yang ditampilkan pada katalog.</p>
                <a href="{{ route('admin.projects.index') }}">Buka manajemen proyek <span style="display:inline-flex;align-items:center"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></span></a>
            </article>
            <article class="help-card" data-help-item>
                <div class="help-card-top"><span class="help-icon">✓</span><span class="help-tag">Verifikasi</span></div>
                <h3>Verifikasi Proyek</h3>
                <p>Tinjau pengajuan, periksa informasi dan repositori, lalu berikan keputusan sesuai hasil pemeriksaan.</p>
                <a href="{{ route('admin.approvals.projects') }}">Buka verifikasi proyek <span style="display:inline-flex;align-items:center"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></span></a>
            </article>
            <article class="help-card" data-help-item>
                <div class="help-card-top"><span class="help-icon">⌁</span><span class="help-tag">Peminjaman</span></div>
                <h3>Persetujuan Peminjaman</h3>
                <p>Periksa pengajuan dan dokumen pendukung sebelum menyetujui atau menolak permintaan peminjaman.</p>
                <a href="{{ route('admin.approvals.borrowings') }}">Buka persetujuan <span style="display:inline-flex;align-items:center"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></span></a>
            </article>
            <article class="help-card" data-help-item>
                <div class="help-card-top"><span class="help-icon">▣</span><span class="help-tag">Perangkat</span></div>
                <h3>Unit Perangkat</h3>
                <p>Kelola unit perangkat laboratorium, nomor seri, dan informasi kondisi unit yang digunakan untuk peminjaman.</p>
                <a href="{{ route('admin.inventory.hardware-units') }}">Buka unit perangkat <span style="display:inline-flex;align-items:center"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></span></a>
            </article>
            <article class="help-card" data-help-item>
                <div class="help-card-top"><span class="help-icon">⌗</span><span class="help-tag">Smart Locker</span></div>
                <h3>Smart Locker</h3>
                <p>Pantau data loker dan statusnya. Gunakan kontrol pintu atau remote hanya setelah memastikan unit dan peminjam yang benar.</p>
                <a href="{{ route('admin.inventory.lockers') }}">Buka Smart Locker <span style="display:inline-flex;align-items:center"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></span></a>
            </article>
            <article class="help-card" data-help-item>
                <div class="help-card-top"><span class="help-icon">▤</span><span class="help-tag">Inventaris</span></div>
                <h3>Kit &amp; Komponen</h3>
                <p>Kelola katalog kit dan komponen yang tersedia untuk pembelian, termasuk informasi harga dan stok.</p>
                <a href="{{ route('admin.inventory.kits') }}">Buka inventaris penjualan <span style="display:inline-flex;align-items:center"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></span></a>
            </article>
            <article class="help-card" data-help-item>
                <div class="help-card-top"><span class="help-icon">⌕</span><span class="help-tag">Transaksi</span></div>
                <h3>Pesanan Pembelian CNC</h3>
                <p>Periksa pesanan, status pembayaran, detail penerima, dan proses penerusan pesanan ke mitra CNC.</p>
                <a href="{{ route('admin.purchase-orders.index') }}">Buka pesanan pembelian <span style="display:inline-flex;align-items:center"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></span></a>
            </article>
            <article class="help-card" data-help-item>
                <div class="help-card-top"><span class="help-icon">◎</span><span class="help-tag">Akun</span></div>
                <h3>Manajemen Pengguna</h3>
                <p>Periksa data pengguna dan kelola akun sesuai kewenangan serta kebutuhan operasional.</p>
                <a href="{{ route('admin.users.index') }}">Buka daftar pengguna <span style="display:inline-flex;align-items:center"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></span></a>
            </article>
            <article class="help-card" data-help-item>
                <div class="help-card-top"><span class="help-icon">▥</span><span class="help-tag">Audit</span></div>
                <h3>Laporan &amp; Log Aktivitas</h3>
                <p>Gunakan laporan dan log aktivitas untuk membantu menelusuri kejadian serta perubahan di sistem.</p>
                <a href="{{ route('admin.reports') }}">Buka laporan <span style="display:inline-flex;align-items:center"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></span></a>
            </article>
        </div>
        <div class="help-no-results" id="helpNoResults">Tidak ada panduan yang cocok. Coba kata kunci lain.</div>
    </section>

    <section id="panduan-peminjaman">
        <div class="help-section-head"><div><h2>Alur operasional peminjaman</h2><p>Urutan umum untuk memproses peminjaman perangkat laboratorium.</p></div></div>
        <div class="help-workflow">
            <article class="help-step" data-help-item><span class="help-step-num">01</span><h3>Periksa pengajuan</h3><p>Buka persetujuan peminjaman. Cocokkan identitas, tujuan penggunaan, jadwal, dan dokumen yang disyaratkan.</p></article>
            <article class="help-step" data-help-item><span class="help-step-num">02</span><h3>Putuskan permintaan</h3><p>Setujui hanya jika data dan ketersediaan perangkat sesuai. Jika tidak sesuai, gunakan keputusan penolakan.</p></article>
            <article class="help-step" data-help-item><span class="help-step-num">03</span><h3>Verifikasi pengambilan</h3><p>Buka halaman QR Peminjaman, cocokkan tiket dengan peminjam, dan gunakan pemindaian atau input token manual.</p></article>
            <article class="help-step" data-help-item><span class="help-step-num">04</span><h3>Proses pengembalian</h3><p>Periksa perangkat dan bukti pengembalian. Pastikan kondisi unit sesuai sebelum status peminjaman diselesaikan.</p></article>
        </div>
    </section>

    <section id="panduan-locker">
        <div class="help-section-head"><div><h2>Catatan penggunaan Smart Locker</h2><p>Hal penting sebelum menjalankan kontrol perangkat fisik.</p></div></div>
        <div class="help-panel">
            <div class="help-issue" data-help-item><code>LOCKER · 01</code><div><b>Pastikan loker dan unit sesuai</b><p>Periksa nomor loker, kompartemen, dan peminjaman terkait sebelum menjalankan perintah buka pintu.</p></div></div>
            <div class="help-issue" data-help-item><code>LOCKER · 02</code><div><b>Kontrol remote tidak menggantikan pemeriksaan fisik</b><p>Setelah perintah dijalankan, pastikan kondisi pintu dan perangkat secara langsung. Jangan menganggap pintu berhasil terbuka hanya dari klik tombol.</p></div></div>
            <div class="help-issue" data-help-item><code>LOCKER · 03</code><div><b>Status perangkat belum berubah</b><p>Periksa koneksi perangkat, kode loker, dan pembaruan status terakhir. Jika kendala berlanjut, catat waktu kejadian serta identitas perangkat untuk penelusuran.</p></div></div>
        </div>
    </section>

    <section id="panduan-cnc">
        <div class="help-section-head"><div><h2>Alur pesanan kit &amp; komponen</h2><p>Pastikan setiap pesanan diteruskan dengan data yang benar.</p></div></div>
        <div class="help-panel">
            <div class="help-issue" data-help-item><code>ORDER · 01</code><div><b>Periksa status pembayaran</b><p>Buka detail pesanan dan pastikan status pembayaran telah terkonfirmasi pada sistem. Jangan menjadikan tangkapan layar pelanggan sebagai satu-satunya bukti pembayaran.</p></div></div>
            <div class="help-issue" data-help-item><code>ORDER · 02</code><div><b>Validasi detail pengiriman</b><p>Cocokkan nama penerima, nomor kontak, alamat, serta jumlah dan varian item sebelum meneruskan pesanan.</p></div></div>
            <div class="help-issue" data-help-item><code>ORDER · 03</code><div><b>Teruskan ke mitra CNC</b><p>Gunakan aksi WhatsApp yang tersedia pada detail pesanan. Periksa isi pesan sebelum dikirim dan hindari meneruskan pesanan yang sama berulang kali.</p></div></div>
            <div class="help-issue" data-help-item><code>ORDER · 04</code><div><b>Perbarui status secara akurat</b><p>Ubah status pesanan hanya setelah ada konfirmasi sesuai tahapan proses. Jika pembayaran atau pengiriman bermasalah, telusuri berdasarkan ID pesanan.</p></div></div>
        </div>
    </section>

    <section class="help-bottom" id="troubleshooting">
        <article class="help-panel">
            <h2>Troubleshooting cepat</h2>
            <p class="help-panel-intro">Pemeriksaan awal untuk kendala yang umum ditemui saat operasional.</p>
            <div class="help-issue" data-help-item><code>QR · SCAN</code><div><b>QR tidak terbaca atau token ditolak</b><p>Pastikan token berasal dari tiket yang benar, belum kedaluwarsa, dan belum digunakan. Coba input token manual jika kamera tidak dapat memindai.</p></div></div>
            <div class="help-issue" data-help-item><code>LOCKER</code><div><b>Pintu loker tidak merespons</b><p>Pastikan perangkat terhubung dan pilih loker yang benar. Periksa status fisik pintu; jangan mengulang perintah tanpa memastikan kondisi sebelumnya.</p></div></div>
            <div class="help-issue" data-help-item><code>PAYMENT</code><div><b>Status pembayaran belum diperbarui</b><p>Periksa kembali ID pesanan dan status transaksi melalui halaman pesanan. Hindari mengubah status secara manual berdasarkan bukti yang belum terverifikasi.</p></div></div>
            <div class="help-issue" data-help-item><code>ORDER</code><div><b>Data pesanan tidak lengkap</b><p>Periksa detail alamat dan item pesanan. Jika data sumber belum lengkap, jangan teruskan pesanan ke mitra sebelum dikonfirmasi.</p></div></div>
        </article>
        <aside class="help-panel">
            <h2>Butuh penelusuran lebih lanjut?</h2>
            <p class="help-panel-intro">Gunakan halaman berikut untuk menelusuri data operasional. Sertakan ID transaksi, unit, atau waktu kejadian saat melaporkan kendala kepada pengelola sistem.</p>
            <div class="help-link-list">
                <a href="{{ route('admin.activity') }}">Log aktivitas <span style="display:inline-flex;align-items:center"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></span></a>
                <a href="{{ route('admin.reports') }}">Laporan sistem <span style="display:inline-flex;align-items:center"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></span></a>
                <a href="{{ route('admin.settings') }}">Pengaturan sistem <span style="display:inline-flex;align-items:center"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></span></a>
                <a href="{{ route('admin.profile') }}">Profil admin <span style="display:inline-flex;align-items:center"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></span></a>
            </div>
        </aside>
    </section>

    <section id="dokumentasi">
        <div class="help-section-head"><div><h2>Buku pedoman &amp; dokumentasi teknis</h2><p>File diambil dari dokumentasi proyek yang tersedia di repository dan bisa diunduh langsung.</p></div></div>
        <div class="help-doc-grid">
            <article class="help-doc" data-help-item><small>OPERASIONAL · MARKDOWN</small><h3>Panduan Admin Peminjaman</h3><p>Route peminjaman, persetujuan pengajuan, dan penerbitan token QR.</p><a href="{{ route('admin.help.documents', 'borrowings') }}">Unduh panduan <span>↓</span></a></article>
            <article class="help-doc" data-help-item><small>HARDWARE · MARKDOWN</small><h3>Unit Perangkat Laboratorium</h3><p>Serial number, kondisi, status unit, dan hubungan unit dengan proyek.</p><a href="{{ route('admin.help.documents', 'hardware-units') }}">Unduh panduan <span>↓</span></a></article>
            <article class="help-doc" data-help-item><small>INVENTARIS · MARKDOWN</small><h3>Kit, Komponen &amp; Loker</h3><p>Struktur tabel inventaris dan pengelolaan stok perangkat.</p><a href="{{ route('admin.help.documents', 'inventory') }}">Unduh panduan <span>↓</span></a></article>
            <article class="help-doc" data-help-item><small>ESP32 · HTTP API</small><h3>Smart Locker ESP32</h3><p>Protokol polling HTTP, heartbeat, reed switch, solenoid, dan konfigurasi perangkat.</p><a href="{{ route('admin.help.documents', 'smart-locker') }}">Unduh panduan <span>↓</span></a></article>
            <article class="help-doc" data-help-item><small>QRIS · MELDAPAY</small><h3>Pemindaian QR &amp; Pembayaran</h3><p>Petunjuk scan QR peminjaman dan verifikasi invoice QRIS Meldapay.</p><a href="{{ route('admin.help.documents', 'qr-meldapay') }}">Unduh panduan <span>↓</span></a></article>
            <article class="help-doc" data-help-item><small>TELEGRAM · CNC</small><h3>Integrasi Pesanan Telegram</h3><p>Konfigurasi bot, grup privat, webhook, dan status proses pesanan mitra.</p><a href="{{ route('admin.help.documents', 'telegram-orders') }}">Unduh panduan <span>↓</span></a></article>
        </div>
    </section>

    <section>
        <div class="help-section-head"><div><h2>Status integrasi perangkat</h2><p>Informasi berdasarkan implementasi aktual pada branch aplikasi saat ini.</p></div></div>
        <div class="help-tech-note">
            <strong>Catatan telemetri:</strong> integrasi Smart Locker yang tersedia saat ini menggunakan polling HTTP dari ESP32 melalui endpoint <code>/perangkat/loker/{code}</code> dan <code>/perangkat/loker/{code}/status</code>, dengan header <code>X-Device-Key</code>. Repository ini belum menunjukkan konfigurasi broker MQTT/EMQX, sehingga uptime broker dan latensi MQTT tidak ditampilkan sebagai angka. Modul denda/kompensasi akademik juga belum tersedia pada branch ini; kartu status hanya menampilkan jumlah peminjaman berstatus overdue, bukan jam kompen. Contoh sketsa ESP32 dalam dokumentasi juga masih perlu diuji pada perangkat fisik sebelum dipakai di laboratorium.
        </div>
    </section>

    <section id="tickets">
        <div class="help-section-head">
            <div><h2>Kirim tiket kendala operasional</h2><p>Tiket tersimpan di database agar admin dapat memperbarui status dan menambahkan catatan penanganan.</p></div>
            @if($ticketTableReady)
                <div class="help-ticket-counts"><span>{{ $ticketStats['open'] }} Baru</span><span>{{ $ticketStats['in_progress'] }} Diproses</span><span>{{ $ticketStats['resolved'] + $ticketStats['closed'] }} Selesai</span></div>
            @endif
        </div>
        @if(!$databaseConnected)
            <div class="help-setup-note"><strong>Database belum dapat diakses.</strong><br>Periksa koneksi database pada konfigurasi server dan log aplikasi. Fitur tiket baru dapat digunakan setelah koneksi pulih.</div>
        @elseif(!$ticketTableReady)
            <div class="help-setup-note">
                <strong>Fitur tiket belum diaktifkan pada database.</strong><br>
                Jalankan skrip migrasi tabel tiket bantuan pada database server, lalu muat ulang halaman ini.
            </div>
        @else
            <div class="help-ticket-layout">
                <article class="help-panel">
                    <h2>Buat tiket baru</h2>
                    <p class="help-panel-intro">Masukkan detail yang cukup agar kendala dapat ditelusuri. Jangan sertakan password, API key, atau secret.</p>
                    <form class="help-ticket-form" method="POST" action="{{ route('admin.help.tickets.store') }}">
                        @csrf
                        <div class="help-form-grid">
                            <div class="help-field">
                                <label for="ticketCategory">Kategori</label>
                                <select id="ticketCategory" name="category" required>
                                    <option value="locker">Smart Locker / perangkat</option>
                                    <option value="borrowing">Peminjaman &amp; pengembalian</option>
                                    <option value="project">Proyek &amp; verifikasi</option>
                                    <option value="purchase">Pesanan &amp; pembayaran</option>
                                    <option value="account">Akun pengguna</option>
                                    <option value="other">Lainnya</option>
                                </select>
                            </div>
                            <div class="help-field">
                                <label for="ticketPriority">Tingkat urgensi</label>
                                <select id="ticketPriority" name="priority" required>
                                    <option value="low">Rendah</option>
                                    <option value="normal" selected>Normal</option>
                                    <option value="high">Tinggi</option>
                                    <option value="urgent">Darurat</option>
                                </select>
                            </div>
                            <div class="help-field wide">
                                <label for="ticketReference">Kode loker / ID perangkat / ID transaksi (opsional)</label>
                                <input id="ticketReference" name="device_reference" maxlength="120" placeholder="Contoh: LKR-01 atau ID pesanan">
                            </div>
                            <div class="help-field wide">
                                <label for="ticketDescription">Jelaskan kendala</label>
                                <textarea id="ticketDescription" name="description" minlength="10" maxlength="5000" required placeholder="Tuliskan gejala, langkah yang dilakukan, waktu kejadian, dan hasil yang muncul...">{{ old('description') }}</textarea>
                            </div>
                        </div>
                        <button class="help-submit" type="submit">Kirim tiket bantuan</button>
                    </form>
                </article>

                <article class="help-panel">
                    <h2>Tiket terbaru</h2>
                    <p class="help-panel-intro">20 tiket terbaru dari admin. Perbarui status setelah melakukan tindak lanjut.</p>
                    <div class="help-ticket-list">
                        @forelse($tickets as $ticket)
                            @php
                                $ticketStatusLabels = ['open' => 'Baru', 'in_progress' => 'Sedang ditangani', 'resolved' => 'Selesai', 'closed' => 'Ditutup'];
                                $ticketPriorityLabels = ['low' => 'Rendah', 'normal' => 'Normal', 'high' => 'Tinggi', 'urgent' => 'Darurat'];
                                $ticketCategoryLabels = ['locker' => 'Smart Locker', 'borrowing' => 'Peminjaman', 'project' => 'Proyek', 'purchase' => 'Pesanan', 'account' => 'Akun', 'other' => 'Lainnya'];
                            @endphp
                            <div class="help-ticket">
                                <div class="help-ticket-head">
                                    <div>
                                        <b>#{{ $ticket->id }} · {{ $ticketCategoryLabels[$ticket->category] ?? ucfirst($ticket->category) }}</b>
                                        <div class="help-ticket-meta">{{ $ticket->reporter_name ?: 'Admin tidak ditemukan' }} · {{ $ticket->reporter_email ?: '—' }}<br>{{ \Illuminate\Support\Carbon::parse($ticket->created_at)->format('d M Y, H:i') }} · Prioritas {{ $ticketPriorityLabels[$ticket->priority] ?? $ticket->priority }} · {{ $ticket->device_reference ?: 'Tanpa kode referensi' }}</div>
                                    </div>
                                    <span class="help-ticket-badge {{ $ticket->status }}">{{ $ticketStatusLabels[$ticket->status] ?? $ticket->status }}</span>
                                </div>
                                <p class="help-ticket-body">{{ $ticket->description }}</p>
                                <form method="POST" action="{{ route('admin.help.tickets.update', $ticket->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <div class="help-ticket-actions">
                                        <div class="help-field">
                                            <label for="ticketStatus{{ $ticket->id }}">Status</label>
                                            <select id="ticketStatus{{ $ticket->id }}" name="status">
                                                @foreach($ticketStatusLabels as $value => $label)
                                                    <option value="{{ $value }}" @selected($ticket->status === $value)>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="help-field">
                                            <label for="ticketResponse{{ $ticket->id }}">Catatan / balasan admin</label>
                                            <textarea id="ticketResponse{{ $ticket->id }}" name="admin_response" maxlength="3000" placeholder="Tulis tindak lanjut atau solusi...">{{ $ticket->admin_response }}</textarea>
                                        </div>
                                        <button class="help-submit" type="submit">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        @empty
                            <div class="help-setup-note">Belum ada tiket bantuan. Tiket yang dikirim melalui formulir akan muncul di sini.</div>
                        @endforelse
                    </div>
                </article>
            </div>
        @endif
    </section>

    <section id="kontak">
        <div class="help-section-head"><div><h2>Kontak teknis &amp; jam layanan</h2><p>Kontak menggunakan konfigurasi nomor admin pada environment hosting.</p></div></div>
        <div class="help-panel help-contact">
            <div class="help-contact-item">
                <b>Kontak WhatsApp Admin</b>
                @if($adminWhatsappUrl)
                    <p>Nomor bantuan admin telah dikonfigurasi. Gunakan tautan berikut untuk menghubungi pengelola.</p>
                    <a href="{{ $adminWhatsappUrl }}" target="_blank" rel="noopener noreferrer"><span>Hubungi Admin via WhatsApp</span> <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg></a>
                @else
                    <p>Nomor WhatsApp belum dikonfigurasi. Tambahkan <code>ADMIN_WHATSAPP_NUMBER</code> pada Environment Render dengan format internasional tanpa tanda plus, lalu jalankan ulang deployment.</p>
                @endif
            </div>
            <div class="help-contact-item">
                <b>Jam layanan</b>
                <p>{{ $adminSupportHours !== '' ? $adminSupportHours : 'Jam layanan belum ditetapkan. Isi ADMIN_SUPPORT_HOURS di Environment Render bila jadwal layanan sudah diputuskan.' }}</p>
            </div>
            <div class="help-contact-item">
                <b>Informasi keamanan</b>
                <p>Jangan kirim password, service-role key, device key, atau data rahasia melalui tiket maupun WhatsApp. Untuk gangguan perangkat, sertakan kode loker dan waktu kejadian.</p>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('helpSearchInput');
    const form = document.getElementById('helpSearchForm');
    const items = Array.from(document.querySelectorAll('[data-help-item]'));
    const empty = document.getElementById('helpNoResults');

    if (!input || !form) return;

    function filterHelp() {
        const query = input.value.trim().toLocaleLowerCase('id');
        let visible = 0;

        items.forEach(function (item) {
            const match = !query || item.textContent.toLocaleLowerCase('id').includes(query);
            item.hidden = !match;
            if (match) visible++;
        });

        if (empty) empty.style.display = visible ? 'none' : 'block';
    }

    input.addEventListener('input', filterHelp);
    form.addEventListener('submit', function (event) {
        event.preventDefault();
        filterHelp();
        const firstVisible = items.find(function (item) { return !item.hidden; });
        if (firstVisible && input.value.trim()) {
            firstVisible.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });
});
</script>
@endpush
