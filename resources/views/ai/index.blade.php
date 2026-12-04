@extends('layouts.app')
@section('title', 'Asisten AI | IoT Project Hub')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/ai-chat.css') }}?v=1">
@endpush

@section('content')
<div class="portal-page ai-page">
<div class="portal-container">
<div class="ai-shell" id="aiApp"
     data-logged-in="{{ $isLoggedIn ? '1' : '0' }}"
     data-base="{{ route('ai.index', [], false) }}"
     data-login-url="{{ route('login', [], false) }}"
     data-gemini-keys="{{ $aiStatus['gemini_keys'] }}"
     data-gemini-model="{{ $aiStatus['gemini_model'] }}"
     data-groq="{{ $aiStatus['groq'] ? '1' : '0' }}"
     data-groq-model="{{ $aiStatus['groq_model'] }}"
     data-user-name="{{ auth()->check() ? \Illuminate\Support\Str::of(auth()->user()->name ?? '')->words(1, '') : '' }}">

    <aside class="ai-sidebar" id="aiSidebar" aria-label="Riwayat percakapan">
        <div class="ai-sidebar-head">
            <button type="button" class="portal-btn ai-new" id="aiNew">+ Obrolan baru</button>
        </div>
        <div class="ai-history-label">Riwayat obrolan</div>
        <div class="ai-history" id="aiHistory"></div>
        <div class="ai-sidebar-foot">
            @if ($isLoggedIn)
                Obrolan tersimpan otomatis di akunmu. Sematkan yang penting agar selalu di atas.
            @else
                Kamu mengobrol sebagai tamu, jadi obrolan tidak disimpan. <a href="{{ route('login') }}">Masuk</a> untuk menyimpan riwayat dan membeli kit.
            @endif
        </div>
    </aside>
    <div class="ai-backdrop" id="aiBackdrop"></div>

    <section class="ai-main" aria-label="Percakapan dengan IoT Hub AI Assistant">
        <header class="ai-main-head">
            <button type="button" class="ai-sidebar-toggle" id="aiToggle" aria-label="Buka riwayat obrolan" aria-controls="aiSidebar" aria-expanded="false">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
            <div>
                <h1>IoT Hub AI Assistant</h1>
                <p id="aiConvTitle">Obrolan baru</p>
            </div>
            <span class="ai-status" id="aiStatus" data-state="idle" role="status"><i></i><span id="aiStatusText">Memeriksa model…</span></span>
        </header>

        <div class="ai-messages" id="aiMessages" role="log" aria-live="polite" aria-label="Pesan"></div>

        <form class="ai-composer" id="aiForm" autocomplete="off">
            <textarea id="aiInput" rows="1" maxlength="4000" placeholder="Tanya soal proyek IoT, wiring, kode, atau kebutuhan hardware…" aria-label="Tulis pesan"></textarea>
            <button type="submit" class="ai-send" id="aiSend" aria-label="Kirim pesan" disabled>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </button>
        </form>
        <p class="ai-disclaimer">Jawaban AI bisa keliru. Periksa kembali wiring dan tegangan sebelum merangkai.</p>
    </section>
</div>
</div>
</div>
<script src="{{ asset('js/ai-chat.js') }}?v=2" defer></script>
@endsection
