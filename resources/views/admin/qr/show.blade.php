@extends('layouts.admin')
@section('title','Scan QR Peminjaman | IoT Project Hub')
@section('content')
<section class="container py-4" style="max-width:680px">
    <h1>Scan QR peminjaman</h1>
    <p>Pindai tiket peminjam saat menyerahkan perangkat. Setiap tiket hanya bisa digunakan sekali.</p>
    @if(session('success'))<div role="status" class="alert alert-success">{{ session('success') }}</div>@endif
    @if(session('error') || $errors->any())<div role="alert" class="alert alert-danger">{{ session('error') ?? $errors->first() }}</div>@endif
    <div class="card p-3 mb-3">
        <div id="camera" style="width:100%"></div>
        <button type="button" class="btn btn-primary" id="start-camera">Aktifkan kamera</button>
        <p id="camera-status" aria-live="polite"></p>
    </div>
    <form method="post" action="{{ route('admin.qr.scan') }}" id="pickup" class="card p-3">
        @csrf
        <label for="pickup-token">Token dari tiket atau pemindai USB</label>
        <input id="pickup-token" class="form-control my-2" name="token" required maxlength="255" autocomplete="off">
        <button class="btn btn-success">Catat pengambilan</button>
    </form>
</section>
@endsection
@push('scripts')
<script defer src="{{ asset('js/pickup-scanner.js') }}"></script>
@endpush
