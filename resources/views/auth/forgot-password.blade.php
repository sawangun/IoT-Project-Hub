@extends('layouts.app')

@section('title', 'Lupa Kata Sandi — IoT Project Hub')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/hub-recovery.css') }}?v=2">
@endpush

@section('content')
<div id="recovery">
    <div class="recovery-brand">
        <a href="{{ route('home') }}">← &nbsp; Kembali ke Beranda</a>
        <div><img src="{{ asset('logo/logo-iot-hub-loker.svg') }}" width="28" height="28" alt=""> IoT Hub</div>
        <p>Platform IoT Universitas Sebelas April</p>
    </div>
    <section aria-labelledby="recovery-title">
        <div class="recovery-icon" aria-hidden="true">
            <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <rect x="2" y="4" width="20" height="16" rx="3"/><path d="m3 6 9 6 9-6"/>
            </svg>
        </div>
        <h1 id="recovery-title">Lupa Kata Sandi?</h1>
        <p>Masukkan email terdaftar untuk menerima tautan pemulihan. Tautan berlaku {{ config('services.supabase.recovery_link_minutes', 60) }} menit.</p>
        @if(session('status'))
            <div role="status">{{ session('status') }} Periksa juga folder spam atau promosi.</div>
        @endif
        @if ($errors->any())
            <div class="fp-alert-error" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="fp-field">
                <label for="email">Email terdaftar <span>*</span></label>
                <div class="fp-input-group">
                    <span class="fp-input-ico" aria-hidden="true">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="3"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                    </span>
                    <input id="email" name="email" type="email" autocomplete="email" placeholder="Masukkan email Anda" value="{{ old('email') }}" required maxlength="255">
                </div>
            </div>

            <button class="fp-submit-btn" type="submit">
                <span>Kirim Tautan Pemulihan</span>
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </button>
        </form>

        <nav>
            <a href="{{ route('login') }}">← Kembali ke Masuk</a>
            <span>Belum punya akun? <a href="{{ route('register') }}">Daftar akun baru</a></span>
        </nav>
    </section>
</div>
@endsection
