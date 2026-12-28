@extends('layouts.app')
@section('title', 'Asisten AI | IoT Project Hub')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/guest.css') }}">
<link rel="stylesheet" href="{{ asset('css/ai-chat.css') }}?v=4">
<style>
    /* ================= ORGANIC & MODERN AI WORKSPACE OVERRIDE ================= */
    .portal-page.ai-page {
        --ai-primary: #2563EB;
        --ai-primary-dark: #1D4ED8;
        --ai-accent: #0EA5E9;
        --ai-ink: #0F172A;
        --ai-muted: #64748B;
        --ai-border: #E2E8F0;
        position: relative;
        min-height: calc(100vh - 70px);
        padding: 24px 0 36px;
        background:
            radial-gradient(circle at 88% 12%, rgba(37, 99, 235, 0.12), transparent 42%),
            radial-gradient(circle at 12% 85%, rgba(14, 165, 233, 0.09), transparent 42%),
            linear-gradient(180deg, #F1F6FF 0%, #F8FAFC 100%);
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        color: var(--ai-ink);
    }

    .portal-page.ai-page::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(37, 99, 235, 0.09) 1.2px, transparent 1.2px);
        background-size: 24px 24px;
        pointer-events: none;
    }

    .portal-page.ai-page .portal-container {
        position: relative;
        z-index: 2;
        max-width: 1260px;
        margin: 0 auto;
        padding: 0 24px;
    }

    /* SHELL UTAMA */
    .ai-shell {
        display: grid;
        grid-template-columns: 290px 1fr;
        min-height: 76vh;
        max-height: 82vh;
        background: rgba(255, 255, 255, 0.94);
        backdrop-filter: blur(16px);
        border: 1px solid rgba(203, 213, 225, 0.85);
        border-radius: 28px;
        overflow: hidden;
        box-shadow: 0 24px 54px -16px rgba(15, 23, 42, 0.12);
    }

    /* ================= SIDEBAR RIWAYAT ================= */
    .ai-sidebar {
        background: linear-gradient(180deg, #F8FAFC 0%, #F1F5F9 100%);
        border-right: 1px solid var(--ai-border);
        display: flex;
        flex-direction: column;
        padding: 18px 16px;
        overflow: hidden;
    }

    .ai-sidebar-head {
        margin-bottom: 16px;
    }

    .portal-btn.ai-new {
        width: 100%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 16px;
        border: none;
        border-radius: 15px;
        background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
        color: #FFFFFF;
        font-family: inherit;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 10px 22px -6px rgba(37, 99, 235, 0.48);
        transition: all 0.22s ease;
    }

    .portal-btn.ai-new:hover {
        background: linear-gradient(135deg, #1D4ED8 0%, #0EA5E9 100%);
        transform: translateY(-2px);
    }

    .ai-history-label {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: var(--ai-muted);
        padding: 0 6px;
        margin-bottom: 10px;
    }

    .ai-history {
        flex: 1;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 6px;
        padding-right: 2px;
    }

    .ai-history::-webkit-scrollbar,
    .ai-messages::-webkit-scrollbar {
        width: 6px;
    }

    .ai-history::-webkit-scrollbar-thumb,
    .ai-messages::-webkit-scrollbar-thumb {
        background: #CBD5E1;
        border-radius: 999px;
    }

    /* Item riwayat obrolan yang di-render ai-chat.js */
    .ai-history-empty {
        background: rgba(255, 255, 255, 0.8);
        border: 1px dashed #CBD5E1;
        border-radius: 16px;
        padding: 16px 14px;
        font-size: 12.5px;
        line-height: 1.55;
        color: var(--ai-muted);
        text-align: center;
    }

    .ai-hist-item,
    .ai-conv-item {
        border-radius: 13px;
        transition: all 0.18s ease;
    }

    .ai-hist-item:hover,
    .ai-conv-item:hover {
        background: #FFFFFF;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
    }

    .ai-hist-item.active,
    .ai-conv-item.active {
        background: #EFF6FF;
        border-color: #BFDBFE;
        color: var(--ai-primary);
    }

    .ai-sidebar-foot {
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px solid var(--ai-border);
        font-size: 11.5px;
        line-height: 1.5;
        color: var(--ai-muted);
    }

    .ai-sidebar-foot a {
        color: var(--ai-primary);
        font-weight: 700;
        text-decoration: underline;
    }

    /* ================= AREA PERCAKAPAN UTAMA ================= */
    .ai-main {
        display: flex;
        flex-direction: column;
        background: #FFFFFF;
        overflow: hidden;
        position: relative;
    }

    .ai-main-head {
        padding: 16px 26px;
        border-bottom: 1px solid #F1F5F9;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
    }

    .ai-head-left {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .ai-bot-avatar {
        width: 40px;
        height: 40px;
        border-radius: 14px;
        background: linear-gradient(135deg, #2563EB 0%, #0EA5E9 100%);
        color: #FFFFFF;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        box-shadow: 0 8px 18px -4px rgba(37, 99, 235, 0.42);
    }

    .ai-main-head h1 {
        font-size: 16px;
        font-weight: 800;
        color: var(--ai-ink);
        margin: 0;
        line-height: 1.25;
    }

    .ai-main-head p#aiConvTitle {
        font-size: 12.5px;
        font-weight: 500;
        color: var(--ai-muted);
        margin: 2px 0 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 380px;
    }

    /* Status Pill Model */
    .ai-status {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        border-radius: 999px;
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        color: #059669;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .ai-status i {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #10B981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.22);
    }

    /* MESSAGES & EMPTY WELCOME STATE */
    .ai-messages {
        flex: 1;
        overflow-y: auto;
        padding: 28px 32px;
        display: flex;
        flex-direction: column;
        gap: 18px;
        background: radial-gradient(circle at 50% 0%, rgba(239, 246, 255, 0.55), transparent 65%);
    }

    /* Styling halaman selamat datang yang di-inject oleh ai-chat.js */
    .ai-empty {
        margin: auto;
        max-width: 720px;
        width: 100%;
        text-align: center;
        padding: 12px 0;
    }

    .ai-empty h2 {
        font-size: clamp(1.55rem, 2.6vw, 2.05rem);
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        background: linear-gradient(115deg, #0F172A 0%, #2563EB 45%, #0EA5E9 80%, #10B981 100%);
        background-size: 240% 240%;
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: aiTitleFlow 6s ease-in-out infinite;
    }

    @keyframes aiTitleFlow {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .ai-empty > p {
        font-size: 14px;
        line-height: 1.65;
        color: var(--ai-muted);
        max-width: 580px;
        margin: 0 auto 26px;
    }

    .ai-suggestions {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        text-align: left;
    }

    .ai-suggestions button,
    .ai-suggestion-btn {
        background: #FFFFFF;
        border: 1px solid var(--ai-border);
        border-radius: 18px;
        padding: 15px 18px;
        font-family: inherit;
        font-size: 13.2px;
        font-weight: 600;
        line-height: 1.48;
        color: #1E293B;
        cursor: pointer;
        box-shadow: 0 6px 18px -10px rgba(15, 23, 42, 0.06);
        transition: all 0.24s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .ai-suggestions button:hover,
    .ai-suggestion-btn:hover {
        border-color: #93C5FD;
        background: #F8FAFF;
        color: var(--ai-primary);
        transform: translateY(-3px);
        box-shadow: 0 14px 28px -12px rgba(37, 99, 235, 0.22);
    }

    /* COMPOSER INPUT BOX */
    .ai-composer-wrap {
        padding: 8px 24px 14px;
        background: #FFFFFF;
        border-top: 1px solid #F1F5F9;
    }

    .ai-composer {
        display: flex !important;
        align-items: center !important;
        gap: 10px;
        margin: 0 !important;
        background: #F8FAFC;
        border: 1.5px solid #CBD5E1;
        border-radius: 18px;
        padding: 8px 10px 8px 16px;
        box-shadow: 0 8px 22px -12px rgba(15, 23, 42, 0.08);
        transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        box-sizing: border-box;
    }

    .ai-composer:focus-within {
        background: #FFFFFF;
        border-color: var(--ai-primary);
        box-shadow: 0 10px 26px -12px rgba(37, 99, 235, 0.22), 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    .ai-composer textarea,
    #aiInput {
        flex: 1 1 auto;
        min-width: 0;
        width: 100%;
        min-height: 24px;
        max-height: 140px;
        margin: 0 !important;
        padding: 6px 2px !important;
        border: 0 !important;
        border-radius: 0 !important;
        background: transparent !important;
        outline: none !important;
        box-shadow: none !important;
        -webkit-appearance: none;
        appearance: none;
        resize: none;
        font-family: inherit;
        font-size: 14px;
        line-height: 1.5;
        color: var(--ai-ink);
        box-sizing: border-box;
    }

    .ai-composer textarea:focus,
    .ai-composer textarea:focus-visible,
    .ai-composer textarea:active,
    #aiInput:focus,
    #aiInput:focus-visible,
    #aiInput:active {
        outline: none !important;
        outline-offset: 0 !important;
        border: 0 !important;
        box-shadow: none !important;
        background: transparent !important;
    }

    .ai-composer textarea::placeholder {
        color: #94A3B8;
    }

    .ai-send {
        width: 42px;
        height: 42px;
        border-radius: 14px;
        border: none;
        background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
        color: #FFFFFF;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
        box-shadow: 0 8px 18px -6px rgba(37, 99, 235, 0.45);
        transition: all 0.2s ease;
    }

    .ai-send:disabled {
        background: #CBD5E1;
        box-shadow: none;
        cursor: not-allowed;
        opacity: 0.75;
    }

    .ai-send:not(:disabled):hover {
        background: linear-gradient(135deg, #1D4ED8 0%, #0EA5E9 100%);
        transform: translateY(-2px);
    }

    .ai-send svg {
        width: 18px;
        height: 18px;
    }

    .ai-disclaimer {
        text-align: center;
        font-size: 11.5px;
        color: #94A3B8;
        margin: 8px 0 0;
    }

    /* PATCH: posisi welcome AI tidak lagi tenggelam di tengah ruang kosong */
    .ai-shell,
    .ai-main,
    .ai-messages { min-width: 0; }
    .ai-main { min-height: 0; }
    .ai-messages { justify-content: flex-start; }
    .ai-empty { margin: 12px auto 18px; }

    /* RESPONSIVE */
    @media (max-width: 900px) {
        .ai-shell {
            grid-template-columns: 1fr;
            max-height: none;
            min-height: 80vh;
        }

        .ai-suggestions {
            grid-template-columns: 1fr;
        }
    }
    @media (max-width: 640px) {
        .portal-page.ai-page { padding: 10px 0 18px; min-height: 0; }
        .portal-page.ai-page .portal-container { width: 100%; padding: 0 10px; }
        .ai-shell {
            display: flex;
            flex-direction: column;
            height: calc(100dvh - 94px);
            min-height: 500px;
            max-height: none;
            border-radius: 18px;
        }
        .ai-main { flex: 1 1 auto; min-height: 0; }
        .ai-main-head { flex: 0 0 auto; padding: 11px 12px; gap: 8px; }
        .ai-main-head h1 { font-size: 14px; }
        .ai-main-head p#aiConvTitle { font-size: 11px; max-width: 180px; }
        .ai-messages {
            flex: 1 1 auto;
            min-height: 0;
            padding: 14px 12px;
            justify-content: flex-start;
            gap: 13px;
        }
        .ai-empty { margin: 10px auto 16px; padding: 0; }
        .ai-empty h2 { font-size: clamp(19px, 5.5vw, 24px); line-height: 1.25; }
        .ai-empty > p { font-size: 12.5px; margin-bottom: 16px; }
        .ai-composer-wrap { flex: 0 0 auto; padding-bottom: 4px; }
        .ai-composer { margin: 0 !important; padding: 7px 8px 7px 14px !important; gap: 8px; border-radius: 16px; }
        .ai-composer textarea { font-size: 12px; }
        .ai-disclaimer { margin: 6px 10px 9px; font-size: 9.5px; }
        .ai-status { padding: 7px 9px; }
        .ai-bot-avatar { width: 34px; height: 34px; border-radius: 10px; }
    }

    /* Riwayat selalu terlihat di desktop dan menjadi panel geser di layar kecil. */
    .ai-backdrop, .ai-sidebar-toggle { display:none }
    @media (max-width:900px) {
        .portal-page.ai-page .ai-shell {
            display: grid !important;
            grid-template-columns: minmax(0, 1fr) !important;
            position: relative;
            min-width: 0;
            overflow: hidden;
            isolation: isolate;
        }
        .portal-page.ai-page .ai-sidebar {
            position: absolute !important;
            inset: 0 auto 0 0 !important;
            width: min(320px, 84vw) !important;
            height: 100% !important;
            max-height: 100%;
            min-width: 0;
            display: flex !important;
            flex-direction: column;
            transform: translateX(-105%) !important;
            transition: transform .24s ease, box-shadow .24s ease;
            z-index: 30 !important;
            background: linear-gradient(180deg, #F8FAFC 0%, #F1F5F9 100%);
            border-right: 1px solid var(--ai-border);
            border-bottom: 0;
            box-shadow: 14px 0 34px rgba(15, 23, 42, .18);
        }
        .portal-page.ai-page .ai-shell.sidebar-open .ai-sidebar {
            transform: translateX(0) !important;
        }
        .portal-page.ai-page .ai-main { min-width: 0; min-height: 0; width: 100%; grid-column: 1; }
        .portal-page.ai-page .ai-sidebar-toggle {
            display: grid !important;
            flex: 0 0 40px;
            width: 40px;
            height: 40px;
            place-items: center;
        }
        .portal-page.ai-page .ai-backdrop { display: none; }
        .portal-page.ai-page .ai-shell.sidebar-open .ai-backdrop {
            display: block !important;
            position: absolute;
            inset: 0;
            z-index: 20;
            background: rgba(15, 23, 42, .42);
            cursor: pointer;
        }
    }
    .portal-page.ai-page .ai-conv-actions { opacity: 1; }
    .portal-page.ai-page .ai-main-head { flex: 0 0 auto; }

    @media (max-width: 900px) {
        .portal-page.ai-page .ai-shell {
            height: calc(100dvh - 128px) !important;
            min-height: 520px !important;
            max-height: none !important;
        }
        .portal-page.ai-page .ai-suggestions { grid-template-columns: 1fr; }
    }
    @media (max-width: 640px) {
        .portal-page.ai-page { padding: 10px 0 14px; min-height: 0; }
        .portal-page.ai-page .portal-container { width: 100%; padding: 0 8px; }
        .portal-page.ai-page .ai-shell {
            height: calc(100dvh - 108px) !important;
            min-height: 460px !important;
            border-radius: 18px;
        }
        .portal-page.ai-page .ai-sidebar { width: min(300px, 88vw) !important; padding: 14px 12px; }
        .portal-page.ai-page .ai-main { height: 100%; }
        .portal-page.ai-page .ai-main-head { padding: 10px 11px; gap: 8px; }
        .portal-page.ai-page .ai-messages { min-height: 0; overflow-y: auto; padding: 14px 12px; }
        .portal-page.ai-page .ai-composer-wrap { padding: 0 8px 8px; }
        .portal-page.ai-page .ai-composer { margin: 0; }
        .portal-page.ai-page .ai-status { padding: 7px 9px; }
        .portal-page.ai-page .ai-status span { display: none; }
    }
    @media (prefers-reduced-motion: reduce) {
        .portal-page.ai-page .ai-sidebar { transition: none !important; }
    }
</style>
@endpush

@section('content')
@php
    // Deteksi status login secara menyeluruh (Laravel Auth maupun custom session)
    $sessionUser = session('user');
    $detectedLoggedIn = (bool) (
        ($isLoggedIn ?? false)
        || auth()->check()
        || !empty($sessionUser)
        || session()->has('user_id')
        || session()->has('supabase_user')
    );

    $rawUserName = '';
    if (auth()->check() && !empty(auth()->user()->name)) {
        $rawUserName = auth()->user()->name;
    } elseif (is_array($sessionUser) && !empty($sessionUser['name'])) {
        $rawUserName = $sessionUser['name'];
    } elseif (is_object($sessionUser) && !empty($sessionUser->name)) {
        $rawUserName = $sessionUser->name;
    }

    $firstUserName = $rawUserName !== ''
        ? (string) \Illuminate\Support\Str::of($rawUserName)->words(1, '')
        : '';
@endphp

<div class="portal-page ai-page">
    <div class="portal-container">
        <div class="ai-shell" id="aiApp"
             data-logged-in="{{ $detectedLoggedIn ? '1' : '0' }}"
             data-base="{{ route('ai.index', [], false) }}"
             data-login-url="{{ route('login', [], false) }}"
             data-gemini-keys="{{ $aiStatus['gemini_keys'] ?? 1 }}"
             data-gemini-model="{{ $aiStatus['gemini_model'] ?? 'gemini-2.5-flash' }}"
             data-groq="{{ ($aiStatus['groq'] ?? false) ? '1' : '0' }}"
             data-groq-model="{{ $aiStatus['groq_model'] ?? '' }}"
             data-user-name="{{ $firstUserName }}">

            <aside class="ai-sidebar" id="aiSidebar" aria-label="Riwayat percakapan">
                <div class="ai-sidebar-head">
                    <button type="button" class="portal-btn ai-new" id="aiNew">+ Obrolan baru</button>
                </div>
                <div class="ai-history-label">Riwayat obrolan</div>
                <div class="ai-history" id="aiHistory"></div>
                <div class="ai-sidebar-foot">
                    @if ($detectedLoggedIn)
                        Obrolan tersimpan otomatis di akunmu. Sematkan yang penting agar selalu di atas.
                    @else
                        Kamu mengobrol sebagai tamu, jadi obrolan tidak disimpan. <a href="{{ route('login') }}">Masuk</a> untuk menyimpan riwayat dan membeli kit.
                    @endif
                </div>
            </aside>
            <div class="ai-backdrop" id="aiBackdrop"></div>

            <section class="ai-main" aria-label="Percakapan dengan IoT Hub AI Assistant">
                <header class="ai-main-head">
                    <div class="ai-head-left">
                        <button type="button" class="ai-sidebar-toggle" id="aiToggle" title="Sembunyikan / tampilkan riwayat obrolan" aria-label="Sembunyikan atau tampilkan riwayat obrolan" aria-controls="aiSidebar" aria-expanded="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2.5"/><line x1="9" y1="4" x2="9" y2="20"/></svg>
                        </button>
                        <div class="ai-bot-avatar" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="4" y="4" width="16" height="16" rx="3"/>
                                <rect x="9" y="9" width="6" height="6" rx="1"/>
                                <path d="M9 1v3M15 1v3M9 20v3M15 20v3M20 9h3M20 14h3M1 9h3M1 14h3"/>
                            </svg>
                        </div>
                        <div>
                            <h1>IoT Hub AI Assistant</h1>
                            <p id="aiConvTitle">Obrolan baru</p>
                        </div>
                    </div>
                    <span class="ai-status" id="aiStatus" data-state="idle" role="status"><i></i><span id="aiStatusText">Memeriksa model…</span></span>
                </header>

                <div class="ai-messages" id="aiMessages" role="log" aria-live="polite" aria-label="Pesan"></div>

                <div class="ai-composer-wrap">
                    <form class="ai-composer" id="aiForm" autocomplete="off">
                        <textarea id="aiInput" rows="1" maxlength="4000" placeholder="Tanya soal proyek IoT, wiring, kode, atau kebutuhan hardware…" aria-label="Tulis pesan"></textarea>
                        <button type="submit" class="ai-send" id="aiSend" aria-label="Kirim pesan" disabled>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        </button>
                    </form>
                    <p class="ai-disclaimer">Jawaban AI bisa keliru. Periksa kembali wiring dan tegangan sebelum merangkai.</p>
                </div>
            </section>
        </div>
    </div>
</div>
<script src="{{ asset('js/ai-chat.js') }}?v=3" defer></script>
@endsection