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

    <section>
        <div class="help-section-head">
            <div><h2>Panduan fitur admin</h2><p>Akses langsung ke halaman yang digunakan dalam operasional.</p></div>
        </div>
        <div class="help-grid" id="helpCards">
            <article class="help-card" data-help-item>
                <div class="help-card-top"><span class="help-icon">▦</span><span class="help-tag">Konten</span></div>
                <h3>Manajemen Proyek</h3>
                <p>Kelola informasi proyek, perbarui detail, dan atur konten proyek yang ditampilkan pada katalog.</p>
                <a href="{{ route('admin.projects.index') }}">Buka manajemen proyek <span>→</span></a>
            </article>
            <article class="help-card" data-help-item>
                <div class="help-card-top"><span class="help-icon">✓</span><span class="help-tag">Verifikasi</span></div>
                <h3>Verifikasi Proyek</h3>
                <p>Tinjau pengajuan, periksa informasi dan repositori, lalu berikan keputusan sesuai hasil pemeriksaan.</p>
                <a href="{{ route('admin.approvals.projects') }}">Buka verifikasi proyek <span>→</span></a>
            </article>
            <article class="help-card" data-help-item>
                <div class="help-card-top"><span class="help-icon">⌁</span><span class="help-tag">Peminjaman</span></div>
                <h3>Persetujuan Peminjaman</h3>
                <p>Periksa pengajuan dan dokumen pendukung sebelum menyetujui atau menolak permintaan peminjaman.</p>
                <a href="{{ route('admin.approvals.borrowings') }}">Buka persetujuan <span>→</span></a>
            </article>
            <article class="help-card" data-help-item>
                <div class="help-card-top"><span class="help-icon">▣</span><span class="help-tag">Perangkat</span></div>
                <h3>Unit Perangkat</h3>
                <p>Kelola unit perangkat laboratorium, nomor seri, dan informasi kondisi unit yang digunakan untuk peminjaman.</p>
                <a href="{{ route('admin.inventory.hardware-units') }}">Buka unit perangkat <span>→</span></a>
            </article>
            <article class="help-card" data-help-item>
                <div class="help-card-top"><span class="help-icon">⌗</span><span class="help-tag">Smart Locker</span></div>
                <h3>Smart Locker</h3>
                <p>Pantau data loker dan statusnya. Gunakan kontrol pintu atau remote hanya setelah memastikan unit dan peminjam yang benar.</p>
                <a href="{{ route('admin.inventory.lockers') }}">Buka Smart Locker <span>→</span></a>
            </article>
            <article class="help-card" data-help-item>
                <div class="help-card-top"><span class="help-icon">▤</span><span class="help-tag">Inventaris</span></div>
                <h3>Kit &amp; Komponen</h3>
                <p>Kelola katalog kit dan komponen yang tersedia untuk pembelian, termasuk informasi harga dan stok.</p>
                <a href="{{ route('admin.inventory.kits') }}">Buka inventaris penjualan <span>→</span></a>
            </article>
            <article class="help-card" data-help-item>
                <div class="help-card-top"><span class="help-icon">⌕</span><span class="help-tag">Transaksi</span></div>
                <h3>Pesanan Pembelian CNC</h3>
                <p>Periksa pesanan, status pembayaran, detail penerima, dan proses penerusan pesanan ke mitra CNC.</p>
                <a href="{{ route('admin.purchase-orders.index') }}">Buka pesanan pembelian <span>→</span></a>
            </article>
            <article class="help-card" data-help-item>
                <div class="help-card-top"><span class="help-icon">◎</span><span class="help-tag">Akun</span></div>
                <h3>Manajemen Pengguna</h3>
                <p>Periksa data pengguna dan kelola akun sesuai kewenangan serta kebutuhan operasional.</p>
                <a href="{{ route('admin.users.index') }}">Buka daftar pengguna <span>→</span></a>
            </article>
            <article class="help-card" data-help-item>
                <div class="help-card-top"><span class="help-icon">▥</span><span class="help-tag">Audit</span></div>
                <h3>Laporan &amp; Log Aktivitas</h3>
                <p>Gunakan laporan dan log aktivitas untuk membantu menelusuri kejadian serta perubahan di sistem.</p>
                <a href="{{ route('admin.reports') }}">Buka laporan <span>→</span></a>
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
                <a href="{{ route('admin.activity') }}">Log aktivitas <span>→</span></a>
                <a href="{{ route('admin.reports') }}">Laporan sistem <span>→</span></a>
                <a href="{{ route('admin.settings') }}">Pengaturan sistem <span>→</span></a>
                <a href="{{ route('admin.profile') }}">Profil admin <span>→</span></a>
            </div>
        </aside>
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
