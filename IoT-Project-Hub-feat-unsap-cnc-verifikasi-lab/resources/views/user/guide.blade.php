@extends('layouts.app')
@section('title','Panduan pengguna | IoT Hub')
@section('content')
<div class="hub-page">
    <section class="hub-hero">
        <div>
            <span class="hub-hero-eyebrow">PUSAT BANTUAN PENGGUNA</span>
            <h1>Panduan Pengguna IoT Hub</h1>
            <p>Langkah ringkas untuk mengelola akun, berbelanja kit dan komponen, meminjam perangkat lab, hingga mengajukan proyek baru.</p>
        </div>
    </section>

    @include('partials.hub-feedback')

    <div class="hub-guide-grid">
        <section class="hub-card">
            <h2>Akun, proyek, dan asisten AI</h2>
            <p>Buka <a href="{{ route('user.profile') }}">Profil Saya</a>. Periksa nama, nomor WhatsApp dan NIM untuk mahasiswa. Status pemesan di checkout tidak mengubah peran akun.</p>
            <p>Di <a href="{{ route('projects.index') }}">Jelajahi Project</a>, pilih proyek dan buka panduan perakitan. Simpan proyek untuk membukanya lagi dari profil. Di Asisten AI, jelaskan tujuan, anggaran, dan alat yang tersedia. Di riwayat, pilih ikon pensil untuk mengganti judul atau pin untuk menyematkan obrolan.</p>
        </section>

        <section class="hub-card">
            <h2>Membeli kit atau komponen</h2>
            <ol class="hub-guide-list">
                <li>Gunakan akun terverifikasi. Pilih produk di <a href="{{ route('catalog.index') }}">katalog</a>. Tambahkan barang lain dan atur jumlah di checkout.</li>
                <li>Pilih alamat atau tambahkan alamat baru. Isi nomor penerima yang aktif, alamat sampai nomor rumah, kecamatan, kota, provinsi dan kode pos. Centang alamat utama jika ingin memilihnya otomatis pada pesanan berikutnya.</li>
                <li>Periksa nama pemesan, jumlah, total dan persetujuan pengiriman data ke CNC. Ongkir Rp0. Periksa biaya layanan pada invoice QRIS sebelum membayar.</li>
                <li>Bayar satu kali sebelum kedaluwarsa. Jika sudah membayar, gunakan cek pembayaran atau buka <a href="{{ route('user.history') }}">Riwayat transaksi</a>. Jika saldo terpotong dan status belum berubah, hubungi admin dengan ID pesanan. Jangan membayar ulang.</li>
                <li>Admin meneruskan pesanan lunas ke CNC. Paket dikirim langsung ke alamat penerima tanpa COD.</li>
            </ol>
        </section>

        @if(auth()->user()->role !== 'umum')
            <section class="hub-card">
                <h2>Meminjam, memperpanjang dan mengembalikan</h2>
                <ol class="hub-guide-list">
                    <li>Pilih proyek dan unit tersedia. Isi tujuan, jenis kegiatan dan tenggat. Unggah foto KTM atau kartu pegawai yang terbaca. Sertakan surat pengantar bila diminta lab.</li>
                    <li>Jika semua unit dipakai, ikuti antrean. Setelah terpilih, buka detail pengajuan di <a href="{{ route('borrow.index') }}">Peminjaman Saya</a> dan lengkapi dokumen.</li>
                    <li>Sesudah disetujui, buka tiket dan tunjukkan QR kepada petugas sebelum kedaluwarsa. Jangan membagikan QR. Cocokkan kode unit dan periksa kelengkapan sebelum meninggalkan lab.</li>
                    <li>Jika butuh waktu tambahan, buka detail pinjaman aktif, pilih tanggal baru dan isi alasan. Tenggat lama tetap berlaku selama menunggu persetujuan.</li>
                    <li>Untuk mengembalikan, minta petugas membuka loker. Matikan daya, rapikan kabel, letakkan unit dan aksesori, lalu buka formulir pengembalian. Laporkan kerusakan, centang pemeriksaan yang benar dan ambil foto lewat kamera. Kirim bukti dan tunggu pemeriksaan admin.</li>
                </ol>
            </section>

            <section class="hub-card">
                <h2>Pengajuan proyek</h2>
                <p>Buka <a href="{{ route('proposals') }}">Pengajuan proyek</a>. Isi deskripsi, perangkat dan tingkat kesulitan. Tambahkan foto dan tautan HTTPS ke repositori yang aman untuk dibagikan. Kirim dan pantau keputusan di Proyek saya.</p>
                @if(auth()->user()->role === 'dosen')
                    <p>Pada Verifikasi dosen, buka judul pengajuan orang lain. Periksa deskripsi, perangkat dan repositori. Pilih Verifikasi untuk admin bila sesuai. Admin mengambil keputusan akhir.</p>
                @endif
            </section>
        @else
            <section class="hub-card">
                <h2>Akses masyarakat umum</h2>
                <p>Kamu dapat menjelajahi proyek, memakai AI dan berbelanja. Peminjaman, antrean dan pengajuan proyek saat ini hanya tersedia untuk sivitas UNSAP.</p>
            </section>
        @endif
    </div>
</div>
@endsection
