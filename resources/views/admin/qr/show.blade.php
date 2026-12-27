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

@if($pickup = session('pickup'))
    <dialog id="pickup-done" aria-labelledby="pickup-done-title" style="border:0;border-radius:18px;padding:26px;width:min(92vw,420px);box-shadow:0 24px 60px rgba(15,23,42,.3)">
        <h2 id="pickup-done-title" style="margin:0 0 8px">Loker {{ $pickup['locker_code'] }} terbuka</h2>
        <p style="margin:0 0 6px">Serahkan unit <strong>{{ $pickup['serial_code'] }}</strong> kepada <strong>{{ $pickup['name'] }}</strong>.</p>
        <p style="margin:0 0 18px;color:#64748b;font-size:14px">Setelah barang dikeluarkan, tekan tombol di bawah untuk mengunci loker.@if(config('locker.auto_lock_seconds') > 0) Kalau tidak ditekan, loker terkunci sendiri setelah {{ config('locker.auto_lock_seconds') }} detik.@endif</p>
        <form method="POST" action="{{ route('admin.lockers.door', $pickup['locker_id']) }}">
            @csrf
            <input type="hidden" name="door" value="closed">
            <button class="scan-btn" type="submit" style="width:100%">Barang sudah diambil, kunci loker</button>
        </form>
        <form method="dialog" style="margin-top:8px;text-align:center">
            <button style="border:0;background:none;color:#64748b;cursor:pointer;padding:8px">Tutup tanpa mengunci</button>
        </form>
    </dialog>
    <script>document.getElementById('pickup-done').showModal();</script>
@endif
@endsection
@push('scripts')
<script defer src="{{ asset('js/pickup-scanner.js') }}"></script>
@endpush
