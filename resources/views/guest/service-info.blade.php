@extends('layouts.app')
@section('title', 'Informasi layanan | IoT Project Hub')
@section('content')
<article class="loan-application">
    <div class="gh-container">
        <header class="loan-intro"><a href="{{ route('home') }}">Beranda</a><h1>Informasi layanan</h1></header>
        <section class="loan-card" id="data">
            <h2>Penggunaan data</h2>
            <p>Admin laboratorium menggunakan profil peminjam, unit yang dipilih, tujuan kegiatan, dan jadwal pengembalian untuk memeriksa pengajuan. Saat pengembalian, aplikasi mencatat foto perangkat, kondisi, dan waktu penerimaan laporan.</p>
        </section>
        <section class="loan-card" id="peminjaman">
            <h2>Ketentuan peminjaman</h2>
            <p>Pilih unit yang tersedia dan ajukan tanggal pengembalian dalam 30 hari ke depan. Setelah pengajuan disetujui, buka tiket QR di halaman peminjaman dan tunjukkan kepada admin saat mengambil perangkat.</p>
            <p>Saat mengembalikan perangkat, periksa kelengkapan dan kondisi alat, ambil foto di loker, lalu kirim bukti melalui formulir pengembalian.</p>
            <a href="{{ route('borrow.index') }}">Buka peminjaman saya</a>
        </section>
    </div>
</article>
@endsection
