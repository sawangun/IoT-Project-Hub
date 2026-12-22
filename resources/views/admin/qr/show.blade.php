@extends('layouts.admin')
@section('title','Scan QR Peminjaman | IoT Project Hub')
@section('content')
<section class="scan-page">
    <h1>Smart Locker Pass · Pindai Tiket QR</h1>
    <p>Pindai tiket peminjam saat menyerahkan perangkat. Setiap tiket hanya bisa digunakan sekali.</p>
    @if(session('success'))<div role="status" class="scan-msg">{{ session('success') }}</div>@endif
    @if(session('error') || $errors->any())<div role="alert" class="scan-msg err">{{ session('error') ?? $errors->first() }}</div>@endif
    <div class="sw-band"><h2>Verifikasi pengambilan</h2>
        <ol><li>Periksa identitas peminjam.</li><li>Cocokkan unit dan nomor loker.</li><li>Pindai QR atau masukkan token satu kali.</li></ol>
    </div>
    <div class="scan-grid">
        <div class="panel">
            <h2>Pindai dengan kamera</h2>
            <div id="camera"><div class="scan-frame">Kamera belum aktif</div></div>
            <button type="button" class="scan-btn" id="start-camera">Aktifkan kamera</button>
            <p id="camera-status" aria-live="polite"></p>
        </div>
        <form method="post" action="{{ route('admin.qr.scan') }}" id="pickup" class="panel">
            @csrf
            <h2>Masukkan token</h2>
            <p>Pakai ini kalau kamera bermasalah atau memakai pemindai USB.</p>
            <label for="pickup-token">Token tiket</label>
            <input id="pickup-token" name="token" required maxlength="255" autocomplete="off">
            <button class="scan-btn alt">Catat pengambilan</button>
        </form>
    </div>
</section>
@endsection
@push('scripts')
<script defer src="{{ asset('js/pickup-scanner.js') }}"></script>
@endpush
