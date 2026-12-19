@extends('layouts.admin')
@section('title','Panduan admin | IoT Hub')
@section('content')
<div class="hub-page">
    <h1>Panduan admin</h1>
    @include('partials.hub-feedback')
    <section class="hub-card">
        <h2>Proyek dan inventaris</h2>
        <p>Gunakan Proyek untuk membuat atau mengedit konten. Pada Verifikasi proyek, periksa identitas pengaju, deskripsi, repositori, dan catatan verifikasi dosen. Setujui untuk menerbitkan atau tolak bila tidak memenuhi kebutuhan lab.</p>
        <p>Catat setiap alat pinjaman di Unit perangkat dengan nomor seri unik dan kondisi fisik. Pada Kit &amp; Komponen, isi harga rupiah dan stok yang dikonfirmasi CNC. Pisahkan jumlah tersebut dari unit pinjaman lab.</p>
    </section>
    <section class="hub-card">
        <h2>Persetujuan dan serah terima</h2>
        <ol>
            <li>Buka Antrean &amp; Perpanjangan untuk memilih peminjam saat unit tersedia. Pemohon terpilih atau yang didaftarkan admin perlu melengkapi dokumen dari detail pengajuan.</li>
            <li>Di Persetujuan peminjaman, periksa nama, nomor identitas, kartu kampus, tujuan, surat bila diperlukan dan tenggat. Jangan menyimpan salinan dokumen. Keputusan akan menghapus lampiran.</li>
            <li>Pastikan unit dan loker tersedia, lalu setujui untuk menerbitkan tiket atau tolak jika tidak sesuai. Di Scan QR Peminjaman izinkan kamera, cocokkan identitas dan pindai tiket sekali. Jika gagal, periksa masa berlaku dan status tiket.</li>
            <li>Bila perlu, setelah verifikasi langsung, gunakan Buka via remote pada kartu Smart Locker. Aksi ini memakai tiket. Pastikan nomor kompartemen benar dan cek kondisi fisik pintu sebelum meninggalkan lokasi.</li>
            <li>Periksa alasan dan jadwal peminjam lain sebelum menyetujui perpanjangan. Tolak bila unit dibutuhkan sesuai jadwal awal.</li>
        </ol>
    </section>
    <section class="hub-card">
        <h2>Pengembalian</h2>
        <p>Buka pintu dari kartu loker yang sesuai. Minta peminjam mengirim bukti. Di Peminjaman, buka foto, cocokkan nomor seri, aksesori dan laporan kondisi dengan hasil pemeriksaan langsung. Pilih kondisi lalu konfirmasi sekali. Unit baik tersedia kembali. Unit rusak atau perlu perbaikan masuk pemeliharaan. Periksa pintu dan perbarui status setelah perbaikan.</p>
    </section>
    <section class="hub-card">
        <h2>Pesanan CNC</h2>
        <p>Buka Pesanan pembelian. Tunggu status lunas dari Meldapay. Jangan memakai tangkapan layar sebagai konfirmasi tunggal. Buka detail pengiriman dan pastikan nomor mitra benar. Pilih Buka WhatsApp CNC, cek alamat dan jumlah per item, kirim pesan, lalu tandai diteruskan. Jangan mengirim dua kali. Minta resi dan konfirmasi penerimaan sebelum menyelesaikan pesanan.</p>
        <p>Jika tombol tidak tersedia, periksa status pembayaran dan konfigurasi nomor CNC. Untuk pembayaran bermasalah, cocokkan ID pesanan dan invoice dengan catatan merchant.</p>
    </section>
    <section class="hub-card">
        <h2>Akun dan audit</h2>
        <p>Periksa peran dan status akun melalui Pengguna. Gunakan Laporan dan Log aktivitas untuk menelusuri kendala. Buka profil di kanan atas untuk mengakses pengaturan, panduan atau keluar dari perangkat bersama.</p>
    </section>
</div>
@endsection
