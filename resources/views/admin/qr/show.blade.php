@extends('layouts.admin')
@section('title','Scan QR Peminjaman | IoT Project Hub')
@section('content')
<section class="scan-page">
    <h1>Smart Locker Pass · Pindai Tiket QR</h1>
    <p>Pindai tiket peminjam saat menyerahkan perangkat. Setiap tiket hanya bisa digunakan sekali.</p>
    @if(session('success'))<div role="status" class="scan-msg">{{ session('success') }}</div>@endif
    @if(session('error') || $errors->any())<div role="alert" class="scan-msg err">{{ session('error') ?? $errors->first() }}</div>@endif
    <div class="sw-band"><h2>Verifikasi pengambilan</h2>
        <ol><li>Periksa identitas peminjam.</li><li>Cocokkan unit dan nomor loker.</li><li>Pindai QR pada tiket.</li></ol>
    </div>
    <div class="scan-grid" style="grid-template-columns:minmax(0,1fr)">
        <div class="panel">
            <h2>Pindai dengan kamera</h2>
            <div id="camera"><div class="scan-frame">Kamera belum aktif</div></div>
            <button type="button" class="scan-btn" id="start-camera">Aktifkan kamera</button>
            <p id="camera-status" aria-live="polite"></p>
        </div>
        <form method="post" action="{{ route('admin.qr.scan') }}" id="pickup" hidden>
            @csrf
            <input type="hidden" id="pickup-token" name="token">
        </form>
    </div>
</section>
@endsection
@push('scripts')
<script defer src="{{ asset('js/pickup-scanner.js') }}"></script>
@endpush
