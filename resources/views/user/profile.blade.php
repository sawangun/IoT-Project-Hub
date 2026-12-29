@extends('layouts.app')
@section('title', 'Profil Saya | IoT Project Hub')

@section('content')
<style>
    /* ================= PREMIUM IOT USER PROFILE STYLING ================= */
    .up-wrapper {
        --up-primary: #2563EB;
        --up-primary-dark: #1D4ED8;
        --up-accent: #0EA5E9;
        --up-ink: #0F172A;
        --up-muted: #64748B;
        --up-border: #E2E8F0;
        --up-surface: #FFFFFF;
        --up-bg: #F8FAFC;
        max-width: 1180px;
        margin: 0 auto;
        padding: 28px 24px 80px;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        color: var(--up-ink);
        scroll-behavior: smooth;
    }

    /* Breadcrumb */
    .up-breadcrumb {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 600;
        color: var(--up-muted);
        margin-bottom: 16px;
    }

    .up-breadcrumb a {
        color: var(--up-primary);
        text-decoration: none;
    }

    .up-breadcrumb a:hover {
        text-decoration: underline;
    }

    /* Alert */
    .up-alert {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 14px 18px;
        border-radius: 16px;
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        color: #065F46;
        font-size: 0.9rem;
        font-weight: 700;
        margin-bottom: 20px;
        box-shadow: 0 8px 20px -10px rgba(5, 150, 105, 0.25);
    }

    /* ================= HERO COVER WITH CIRCUIT & LOCKER PASS ================= */
    .up-cover-card {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #0F172A 0%, #1E293B 58%, #1E3A8A 100%);
        border: 1px solid rgba(148, 163, 184, 0.24);
        border-radius: 26px;
        padding: 34px 36px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 28px;
        color: #FFFFFF;
        box-shadow: 0 22px 44px -16px rgba(15, 23, 42, 0.32);
    }

    /* Circuit dot matrix decoration */
    .up-cover-card::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(96, 165, 250, 0.18) 1.2px, transparent 1.2px);
        background-size: 18px 18px;
        pointer-events: none;
    }

    /* Glowing orb decoration */
    .up-cover-card::after {
        content: "";
        position: absolute;
        width: 320px;
        height: 320px;
        right: -60px;
        top: -110px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(14, 165, 233, 0.32), transparent 68%);
        pointer-events: none;
    }

    .up-cover-left {
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        gap: 24px;
    }

    .up-avatar-wrap {
        position: relative;
        flex-shrink: 0;
    }

    .up-avatar {
        width: 84px;
        height: 84px;
        border-radius: 24px;
        background: linear-gradient(135deg, #3B82F6 0%, #06B6D4 100%);
        border: 3px solid rgba(255, 255, 255, 0.24);
        color: #FFFFFF;
        font-size: 2.15rem;
        font-weight: 800;
        display: grid;
        place-items: center;
        box-shadow: 0 16px 32px -8px rgba(14, 165, 233, 0.5);
    }

    .up-online-dot {
        position: absolute;
        bottom: -2px;
        right: -2px;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #10B981;
        border: 3px solid #0F172A;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.25);
    }

    .up-name-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-bottom: 5px;
    }

    .up-name-row h1 {
        font-size: clamp(1.55rem, 2.6vw, 2.05rem);
        font-weight: 800;
        letter-spacing: -0.02em;
        color: #FFFFFF;
        margin: 0;
    }

    .up-role-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        border-radius: 999px;
        background: rgba(56, 189, 248, 0.18);
        border: 1px solid rgba(56, 189, 248, 0.42);
        color: #7DD3FC;
        font-size: 11.5px;
        font-weight: 800;
        letter-spacing: 0.03em;
    }

    .up-email {
        font-size: 0.92rem;
        color: #CBD5E1;
        margin: 0 0 14px;
    }

    .up-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .up-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
        background: rgba(16, 185, 129, 0.16);
        border: 1px solid rgba(16, 185, 129, 0.38);
        color: #6EE7B7;
    }

    .up-tag.warn {
        background: rgba(245, 158, 11, 0.16);
        border-color: rgba(245, 158, 11, 0.4);
        color: #FCD34D;
    }

    /* Right side ID Pass + Edit button in Hero */
    .up-cover-right {
        position: relative;
        z-index: 2;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 12px;
        flex-shrink: 0;
    }

    .up-campus-pass {
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 16px;
        padding: 12px 16px;
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 230px;
    }

    .up-pass-chip {
        width: 38px;
        height: 38px;
        border-radius: 11px;
        background: rgba(37, 99, 235, 0.35);
        border: 1px solid rgba(96, 165, 250, 0.45);
        color: #93C5FD;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .up-campus-pass small {
        display: block;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.06em;
        color: #94A3B8;
        text-transform: uppercase;
    }

    .up-campus-pass strong {
        display: block;
        font-size: 0.92rem;
        font-weight: 800;
        color: #F8FAFC;
        letter-spacing: 0.03em;
    }

    /* Buttons */
    .up-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 20px;
        border-radius: 12px;
        font-family: inherit;
        font-size: 0.9rem;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        border: 1px solid transparent;
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .up-btn-white {
        background: #FFFFFF;
        color: var(--up-ink);
        box-shadow: 0 10px 20px -6px rgba(0, 0, 0, 0.25);
    }

    .up-btn-white:hover {
        background: #F1F5F9;
        transform: translateY(-2px);
    }

    .up-btn-primary {
        background: var(--up-primary);
        color: #FFFFFF;
        box-shadow: 0 10px 20px -6px rgba(37, 99, 235, 0.42);
    }

    .up-btn-primary:hover {
        background: var(--up-primary-dark);
        transform: translateY(-2px);
    }

    .up-btn-secondary {
        background: #FFFFFF;
        color: #475569;
        border-color: var(--up-border);
    }

    .up-btn-secondary:hover {
        background: #F8FAFC;
        color: var(--up-ink);
        border-color: #CBD5E1;
    }

    /* ================= 3 INTERACTIVE STAT CARDS ================= */
    .up-stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-bottom: 26px;
    }

    .up-stat-card {
        background: #FFFFFF;
        border: 1px solid var(--up-border);
        border-radius: 20px;
        padding: 22px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        position: relative;
        overflow: hidden;
        text-decoration: none;
        color: inherit;
        transition: transform 0.24s ease, box-shadow 0.24s ease, border-color 0.24s ease;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
    }

    .up-stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 18px 34px -12px rgba(15, 23, 42, 0.12);
        border-color: #BFDBFE;
    }

    .up-stat-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
    }

    .up-stat-card.rose::before { background: linear-gradient(90deg, #F43F5E, #FB7185); }
    .up-stat-card.blue::before { background: linear-gradient(90deg, #2563EB, #38BDF8); }
    .up-stat-card.indigo::before { background: linear-gradient(90deg, #4F46E5, #818CF8); }

    .up-stat-left {
        display: flex;
        align-items: center;
        gap: 16px;
        position: relative;
        z-index: 2;
    }

    .up-stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 15px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .up-stat-icon.rose { background: #FFF1F2; color: #E11D48; }
    .up-stat-icon.blue { background: #EFF6FF; color: #2563EB; }
    .up-stat-icon.indigo { background: #EEF2FF; color: #4F46E5; }

    .up-stat-info strong {
        display: block;
        font-size: 1.75rem;
        font-weight: 800;
        line-height: 1.1;
        color: var(--up-ink);
    }

    .up-stat-info span {
        display: block;
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--up-muted);
        margin-top: 3px;
    }

    .up-stat-arrow {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #F8FAFC;
        color: #64748B;
        display: grid;
        place-items: center;
        transition: all 0.2s ease;
    }

    .up-stat-card:hover .up-stat-arrow {
        background: #EFF6FF;
        color: var(--up-primary);
        transform: translateX(3px);
    }

    /* ================= 2 COLUMNS: SIDEBAR & MAIN ================= */
    .up-columns {
        display: grid;
        grid-template-columns: 275px 1fr;
        gap: 24px;
        align-items: start;
    }

    /* Sidebar Navigation */
    .up-sidebar {
        background: #FFFFFF;
        border: 1px solid var(--up-border);
        border-radius: 22px;
        padding: 14px;
        display: grid;
        gap: 6px;
        position: sticky;
        top: 88px;
        box-shadow: 0 6px 20px -10px rgba(15, 23, 42, 0.05);
    }

    .up-side-label {
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: 0.07em;
        color: #94A3B8;
        text-transform: uppercase;
        padding: 6px 12px 2px;
    }

    .up-side-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 11px 14px;
        border-radius: 13px;
        text-decoration: none;
        font-size: 0.88rem;
        font-weight: 700;
        color: #475569;
        transition: all 0.18s ease;
    }

    .up-side-link-left {
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .up-side-link:hover {
        background: #F8FAFC;
        color: var(--up-primary);
    }

    .up-side-link.active {
        background: var(--up-primary);
        color: #FFFFFF;
        box-shadow: 0 8px 18px -6px rgba(37, 99, 235, 0.45);
    }

    .up-side-count {
        font-size: 11px;
        font-weight: 800;
        padding: 2px 8px;
        border-radius: 999px;
        background: #F1F5F9;
        color: #475569;
    }

    .up-side-link.active .up-side-count {
        background: rgba(255, 255, 255, 0.22);
        color: #FFFFFF;
    }

    .up-side-banner {
        position: relative;
        overflow: hidden;
        margin-top: 8px;
        padding: 18px;
        border-radius: 16px;
        background: linear-gradient(145deg, #0F172A 0%, #1E3A8A 100%);
        color: #FFFFFF;
    }

    .up-side-banner::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(96, 165, 250, 0.2) 1px, transparent 1px);
        background-size: 12px 12px;
        pointer-events: none;
    }

    .up-side-banner b {
        position: relative;
        display: block;
        font-size: 0.94rem;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .up-side-banner p {
        position: relative;
        font-size: 0.78rem;
        line-height: 1.5;
        color: #CBD5E1;
        margin: 0;
    }

    /* Main Content Panels */
    .up-main {
        display: grid;
        gap: 22px;
    }

    .up-panel {
        background: #FFFFFF;
        border: 1px solid var(--up-border);
        border-radius: 22px;
        padding: 28px 30px;
        box-shadow: 0 6px 20px -10px rgba(15, 23, 42, 0.05);
        scroll-margin-top: 90px;
    }

    .up-panel-head {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        padding-bottom: 18px;
        margin-bottom: 22px;
        border-bottom: 1px solid #F1F5F9;
    }

    .up-panel-title {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .up-panel-icon {
        width: 44px;
        height: 44px;
        border-radius: 13px;
        background: #EFF6FF;
        border: 1px solid #DBEAFE;
        color: var(--up-primary);
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .up-panel-title h2 {
        font-size: 1.18rem;
        font-weight: 800;
        color: var(--up-ink);
        margin: 0 0 2px;
    }

    .up-panel-title p {
        font-size: 0.84rem;
        color: var(--up-muted);
        margin: 0;
    }

    .up-link {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--up-primary);
        text-decoration: none;
        white-space: nowrap;
    }

    .up-link:hover {
        text-decoration: underline;
    }

    /* Profile Completion Meter */
    .up-completeness-box {
        background: #F8FAFC;
        border: 1px solid var(--up-border);
        border-radius: 15px;
        padding: 14px 18px;
        margin-bottom: 18px;
    }

    .up-comp-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px 14px;
        font-size: 12.5px;
        font-weight: 700;
        margin-bottom: 10px;
        line-height: 1.4;
    }

    .up-comp-top span {
        color: #334155;
        min-width: 0;
    }

    .up-comp-top strong {
        color: var(--up-primary);
        white-space: nowrap;
        flex-shrink: 0;
        margin-left: auto;
    }

    .up-comp-track {
        height: 7px;
        background: #E2E8F0;
        border-radius: 999px;
        overflow: hidden;
    }

    .up-comp-fill {
        height: 100%;
        background: linear-gradient(90deg, #2563EB, #0EA5E9);
        border-radius: 999px;
        transition: width 0.4s ease;
    }

    /* Account Info Grid */
    .up-info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
    }

    .up-info-box {
        background: #F8FAFC;
        border: 1px solid var(--up-border);
        border-radius: 15px;
        padding: 15px 17px;
        transition: border-color 0.2s ease, background 0.2s ease;
    }

    .up-info-box:hover {
        background: #FFFFFF;
        border-color: #BFDBFE;
    }

    .up-info-box small {
        display: block;
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: 0.06em;
        color: var(--up-muted);
        text-transform: uppercase;
        margin-bottom: 5px;
    }

    .up-info-box b {
        display: block;
        font-size: 0.96rem;
        font-weight: 700;
        color: var(--up-ink);
        word-break: break-word;
    }

    /* Edit Profile Form */
    .up-form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
    }

    .up-field {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }

    .up-field span.up-field-label {
        font-size: 0.86rem;
        font-weight: 700;
        color: var(--up-ink);
    }

    .up-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .up-input-ico {
        position: absolute;
        left: 14px;
        color: #94A3B8;
        display: grid;
        place-items: center;
        pointer-events: none;
    }

    .up-input {
        width: 100%;
        box-sizing: border-box;
        padding: 12px 15px 12px 40px;
        border: 1.5px solid var(--up-border);
        border-radius: 13px;
        font-family: inherit;
        font-size: 0.92rem;
        color: var(--up-ink);
        background: #F8FAFC;
        outline: none;
        transition: all 0.2s ease;
    }

    .up-input:focus:not(:disabled) {
        background: #FFFFFF;
        border-color: var(--up-primary);
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
    }

    .up-input:disabled {
        background: #F1F5F9;
        color: #64748B;
        cursor: not-allowed;
    }

    .up-field small {
        font-size: 0.78rem;
        color: var(--up-muted);
    }

    .up-field small.field-error {
        color: #DC2626;
        font-weight: 600;
    }

    .up-form-actions {
        grid-column: 1 / -1;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 6px;
        padding-top: 18px;
        border-top: 1px solid #F1F5F9;
    }

    /* Saved Projects List */
    .up-saved-list {
        display: grid;
        gap: 12px;
    }

    .up-saved-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 16px 18px;
        border: 1px solid var(--up-border);
        border-radius: 16px;
        background: #F8FAFC;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .up-saved-row:hover {
        background: #FFFFFF;
        border-color: #93C5FD;
        transform: translateY(-2px);
        box-shadow: 0 12px 24px -12px rgba(37, 99, 235, 0.2);
    }

    .up-saved-left {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .up-heart-badge {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: #FFF1F2;
        border: 1px solid #FECDD3;
        color: #E11D48;
        display: grid;
        place-items: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    .up-saved-title-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        margin-bottom: 3px;
    }

    .up-saved-title-row b {
        font-size: 0.96rem;
        font-weight: 800;
        color: var(--up-ink);
    }

    .up-diff-badge {
        font-size: 10.5px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 999px;
        background: #EFF6FF;
        color: var(--up-primary);
    }

    .up-saved-left small {
        display: block;
        font-size: 0.82rem;
        color: var(--up-muted);
    }

    .up-empty {
        border: 1.5px dashed #CBD5E1;
        border-radius: 16px;
        padding: 32px 20px;
        text-align: center;
        background: #F8FAFC;
        font-size: 0.88rem;
        color: var(--up-muted);
    }

    /* Responsive */
    @media (max-width: 960px) {
        .up-columns {
            grid-template-columns: 1fr;
        }

        .up-sidebar {
            position: static;
        }

        .up-cover-card {
            flex-direction: column;
            align-items: flex-start;
        }

        .up-cover-right {
            align-items: flex-start;
            width: 100%;
        }
    }

    @media (max-width: 640px) {
        .up-stats-grid,
        .up-info-grid,
        .up-form-grid {
            grid-template-columns: 1fr;
        }

        .up-cover-left {
            flex-direction: column;
            align-items: flex-start;
        }
    }

    /* Sawangun Responsive Polish */
    .up-sidebar {
        overflow: visible !important;
        height: auto !important;
        max-height: none !important;
    }

    .up-stat-info {
        min-width: 0;
        flex: 1 1 auto;
    }

    .up-stat-info strong,
    .up-stat-info span {
        word-break: normal !important;
        overflow-wrap: break-word !important;
    }

    @media (max-width: 768px) {
        .up-wrapper {
            width: calc(100% - 24px) !important;
        }

        .up-stats-grid {
            grid-template-columns: 1fr !important;
            gap: 12px !important;
        }

        .up-stat-card {
            padding: 16px 18px !important;
        }

        .up-panel {
            padding: 18px 16px !important;
        }

        .up-completeness-box {
            padding: 14px !important;
        }

        .up-comp-top {
            gap: 6px 16px !important;
        }

        .up-info-grid,
        .up-form-grid {
            grid-template-columns: 1fr !important;
            gap: 12px !important;
        }

        .up-actions,
        .up-form-actions {
            display: flex !important;
            flex-direction: column !important;
            align-items: stretch !important;
            justify-content: flex-start !important;
            gap: 10px !important;
            width: 100% !important;
            height: auto !important;
            overflow: visible !important;
        }

        .up-actions > a,
        .up-actions > button,
        .up-form-actions > a,
        .up-form-actions > button {
            flex: 0 0 auto !important;
            width: 100% !important;
            height: auto !important;
            min-height: 44px !important;
            margin: 0 !important;
            justify-content: center !important;
            box-sizing: border-box !important;
        }
    }

    @media (max-width: 420px) {
        .up-comp-top {
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 4px !important;
        }

        .up-comp-top strong {
            margin-left: 0 !important;
        }
    }

</style>

@php
    $filledFields = 0;
    if (!empty($user->name)) $filledFields++;
    if (!empty($user->email)) $filledFields++;
    if (!empty($user->nim)) $filledFields++;
    if (!empty($user->phone)) $filledFields++;
    $completenessPct = (int) round(($filledFields / 4) * 100);
@endphp

<div class="up-wrapper">
    {{-- BREADCRUMB --}}
    <div class="up-breadcrumb">
        <a href="{{ route('dashboard') }}">Beranda</a>
        <span>/</span>
        <b>Profil Saya</b>
    </div>

    {{-- FLASH ALERT --}}
    @if(session('success'))
        <div class="up-alert">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- HERO PROFILE COVER --}}
    <section class="up-cover-card">
        <div class="up-cover-left">
            <div class="up-avatar-wrap">
                <div class="up-avatar">{{ strtoupper(mb_substr($user->name ?? 'P', 0, 1)) }}</div>
                <span class="up-online-dot" title="Akun Aktif"></span>
            </div>

            <div>
                <div class="up-name-row">
                    <h1>{{ $user->name }}</h1>
                    <span class="up-role-badge">{{ ucfirst($user->role ?? 'pengguna') }}</span>
                </div>
                <p class="up-email">{{ $user->email }}</p>

                <div class="up-tags">
                    <span class="up-tag">● Akun aktif</span>
                    <span class="up-tag {{ $user->is_verified ? '' : 'warn' }}">
                        {{ $user->is_verified ? '✓ Terverifikasi Kampus' : '● Belum terverifikasi' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="up-cover-right">
            <div class="up-campus-pass">
                <div class="up-pass-chip">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="4" y="4" width="16" height="16" rx="3"/>
                        <rect x="9" y="9" width="6" height="6" rx="1"/>
                    </svg>
                </div>
                <div>
                    <small>SMART LOCKER PASS</small>
                    <strong>{{ $user->nim ?: 'ID BELUM DIISI' }}</strong>
                </div>
            </div>

            <a class="up-btn up-btn-white" href="#edit-profile">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                <span>Edit Profil</span>
            </a>
        </div>
    </section>

    {{-- 3 INTERACTIVE STAT CARDS --}}
    <section class="up-stats-grid">
        <a href="{{ route('projects.saved') }}" class="up-stat-card rose">
            <div class="up-stat-left">
                <div class="up-stat-icon rose">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                </div>
                <div class="up-stat-info">
                    <strong>{{ $savedCount }}</strong>
                    <span>Proyek disukai</span>
                </div>
            </div>
            <span class="up-stat-arrow" aria-hidden="true"><svg class="sw-ico-inline" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg></span>
        </a>

        <a href="{{ route('borrow.index') }}" class="up-stat-card blue">
            <div class="up-stat-left">
                <div class="up-stat-icon blue">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M9 3v18"/></svg>
                </div>
                <div class="up-stat-info">
                    <strong>{{ $borrowingCount }}</strong>
                    <span>Total peminjaman</span>
                </div>
            </div>
            <span class="up-stat-arrow" aria-hidden="true"><svg class="sw-ico-inline" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg></span>
        </a>

        <a href="{{ route('projects.index') }}" class="up-stat-card indigo">
            <div class="up-stat-left">
                <div class="up-stat-icon indigo">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/></svg>
                </div>
                <div class="up-stat-info">
                    <strong>{{ $projectCount }}</strong>
                    <span>Proyek dibuat</span>
                </div>
            </div>
            <span class="up-stat-arrow" aria-hidden="true"><svg class="sw-ico-inline" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg></span>
        </a>
    </section>

    {{-- 2 COLUMNS: SIDEBAR & MAIN CONTENT --}}
    <div class="up-columns">
        <aside class="up-sidebar">
            <div class="up-side-label">MENU AKUN</div>

            <a class="up-side-link active" href="#academic">
                <span class="up-side-link-left">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M9 9h6v6H9z"/></svg>
                    <span>Informasi Akun</span>
                </span>
            </a>

            <a class="up-side-link" href="#edit-profile">
                <span class="up-side-link-left">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                    <span>Edit Profil</span>
                </span>
            </a>

            <div class="up-side-label" style="margin-top:6px;">AKTIVITAS RISET</div>

            <a class="up-side-link" href="{{ route('projects.saved') }}">
                <span class="up-side-link-left">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                    <span>Proyek Disukai</span>
                </span>
                <span class="up-side-count">{{ $savedCount }}</span>
            </a>

            <a class="up-side-link" href="{{ route('user.history') }}">
                <span class="up-side-link-left">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    <span>Riwayat Transaksi</span>
                </span>
            </a>

            <a class="up-side-link" href="{{ route('borrow.index') }}">
                <span class="up-side-link-left">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M9 3v18"/></svg>
                    <span>Peminjaman Saya</span>
                </span>
            </a>

            @if($user->role !== 'umum')
            <a class="up-side-link" href="{{ route('proposals') }}">
                <span class="up-side-link-left">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M4 4h16v16H4z"/><path d="M8 9h8M8 13h5"/></svg>
                    <span>Pengajuan Proyek</span>
                </span>
            </a>
            @endif

            <div class="up-side-banner">
                <b>IoT Project Hub</b>
                <p>Kelola informasi akun kampus dan pantau aktivitas riset serta peminjaman kit loker.</p>
            </div>
        </aside>

        <main class="up-main">
            {{-- INFORMASI AKUN --}}
            <section class="up-panel" id="academic">
                <div class="up-panel-head">
                    <div class="up-panel-title">
                        <div class="up-panel-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        </div>
                        <div>
                            <h2>Informasi Akun</h2>
                            <p>Informasi dasar yang terhubung dengan akun pengguna.</p>
                        </div>
                    </div>
                </div>

                {{-- Profile Completeness Bar --}}
                <div class="up-completeness-box">
                    <div class="up-comp-top">
                        <span>Kelengkapan Profil Kampus</span>
                        <strong>{{ $completenessPct }}% Lengkap</strong>
                    </div>
                    <div class="up-comp-track">
                        <div class="up-comp-fill" style="width: {{ $completenessPct }}%;"></div>
                    </div>
                </div>

                <div class="up-info-grid">
                    <div class="up-info-box">
                        <small>NAMA LENGKAP</small>
                        <b>{{ $user->name }}</b>
                    </div>
                    <div class="up-info-box">
                        <small>EMAIL</small>
                        <b>{{ $user->email }}</b>
                    </div>
                    <div class="up-info-box">
                        <small>NIM / IDENTITAS</small>
                        <b>{{ $user->nim ?: 'Belum diisi' }}</b>
                    </div>
                    <div class="up-info-box">
                        <small>NOMOR TELEPON</small>
                        <b>{{ $user->phone ?: 'Belum diisi' }}</b>
                    </div>
                    <div class="up-info-box">
                        <small>ROLE AKUN</small>
                        <b>{{ ucfirst($user->role ?? 'pengguna') }}</b>
                    </div>
                    <div class="up-info-box">
                        <small>STATUS VERIFIKASI</small>
                        <b>{{ $user->is_verified ? 'Terverifikasi' : 'Belum terverifikasi' }}</b>
                    </div>
                </div>
            </section>

            {{-- EDIT PROFIL --}}
            <section class="up-panel" id="edit-profile">
                <div class="up-panel-head">
                    <div class="up-panel-title">
                        <div class="up-panel-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                        </div>
                        <div>
                            <h2>Edit Profil</h2>
                            <p>Perbarui nama, identitas kampus, dan nomor kontak aktif.</p>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('user.profile.update') }}" class="up-form-grid">
                    @csrf
                    @method('PUT')

                    <label class="up-field">
                        <span class="up-field-label">Nama lengkap</span>
                        <div class="up-input-wrap">
                            <span class="up-input-ico">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            </span>
                            <input class="up-input" name="name" value="{{ old('name', $user->name) }}" required maxlength="255">
                        </div>
                        @error('name')<small class="field-error">{{ $message }}</small>@enderror
                    </label>

                    <label class="up-field">
                        <span class="up-field-label">Email</span>
                        <div class="up-input-wrap">
                            <span class="up-input-ico">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                            </span>
                            <input class="up-input" value="{{ $user->email }}" disabled>
                        </div>
                        <small>Email dikelola melalui autentikasi akun.</small>
                    </label>

                    @php
                        $autoNpmProfile = '';
                        if (preg_match('/^(\d+)@student\.unsap\.ac\.id$/i', (string) ($user->email ?? ''), $npmProfMatch)) {
                            $autoNpmProfile = $npmProfMatch[1];
                        }
                        $resolvedProfNpm = old('nim', $user->nim ?: $autoNpmProfile);
                    @endphp
                    @if($user->role !== 'umum')
                    <label class="up-field">
                        <span class="up-field-label">NPM / NIM</span>
                        <div class="up-input-wrap">
                            <span class="up-input-ico">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"/><line x1="7" y1="9" x2="17" y2="9"/><line x1="7" y1="14" x2="13" y2="14"/></svg>
                            </span>
                            <input class="up-input" name="nim" value="{{ $resolvedProfNpm }}" {{ $autoNpmProfile !== '' ? 'readonly' : '' }} maxlength="50" placeholder="Otomatis dari email UNSAP">
                        </div>
                        @if($autoNpmProfile !== '')
                            <span class="sw-npm-badge">✓ NPM otomatis diambil dari email UNSAP</span>
                        @endif
                        @error('nim')<small class="field-error">{{ $message }}</small>@enderror
                    </label>
                    @endif

                    <label class="up-field">
                        <span class="up-field-label">Nomor telepon / WhatsApp</span>
                        <div class="sw-phone-group">
                            <span class="sw-phone-prefix">+62</span>
                            <input name="phone" type="tel" inputmode="numeric" value="{{ old('phone', $user->phone) }}" maxlength="20" placeholder="81234567890" data-phone-62 required>
                        </div>
                        @error('phone')<small class="field-error">{{ $message }}</small>@enderror
                    </label>

                    <div class="up-form-actions">
                        <button type="reset" class="up-btn up-btn-secondary">Reset</button>
                        <button type="submit" class="up-btn up-btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </section>

            {{-- PROYEK DISUKAI --}}
            <section class="up-panel">
                <div class="up-panel-head">
                    <div class="up-panel-title">
                        <div class="up-panel-icon" style="background:#FFF1F2;border-color:#FECDD3;color:#E11D48;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                        </div>
                        <div>
                            <h2>Proyek Disukai</h2>
                            <p>Proyek yang kamu tandai untuk referensi riset.</p>
                        </div>
                    </div>
                    <a class="up-link sw-ico-link" href="{{ route('projects.saved') }}"><svg class="sw-ico-inline" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg><span>Lihat semua</span></a>
                </div>

                @if($savedProjects->isEmpty())
                    <div class="up-empty">
                        Belum ada proyek disukai. Jelajahi katalog proyek dan tekan ikon hati untuk menyimpannya.
                    </div>
                @else
                    <div class="up-saved-list">
                        @foreach($savedProjects as $project)
                            <a class="up-saved-row" href="{{ route('projects.show', $project->id) }}">
                                <div class="up-saved-left">
                                    <span class="up-heart-badge">♥</span>
                                    <div>
                                        <div class="up-saved-title-row">
                                            <b>{{ $project->title }}</b>
                                            <span class="up-diff-badge">Level {{ ucfirst($project->difficulty) }}</span>
                                        </div>
                                        <small>{{ \Illuminate\Support\Str::limit($project->description, 88) }}</small>
                                    </div>
                                </div>
                                <span class="sw-ico-link" style="color:#2563EB;font-weight:700;font-size:13px;white-space:nowrap;"><svg class="sw-ico-inline" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg><span>Buka</span></span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </section>
        </main>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const sideLinks = document.querySelectorAll('.up-side-link[href^="#"]');
    sideLinks.forEach(link => {
        link.addEventListener('click', () => {
            sideLinks.forEach(l => l.classList.remove('active'));
            link.classList.add('active');
        });
    });

    // Scroll spy sederhana untuk Informasi Akun & Edit Profil
    const academicSec = document.getElementById('academic');
    const editSec = document.getElementById('edit-profile');
    if (academicSec && editSec) {
        window.addEventListener('scroll', () => {
            const editTop = editSec.getBoundingClientRect().top;
            sideLinks.forEach(l => l.classList.remove('active'));
            if (editTop <= 180) {
                document.querySelector('.up-side-link[href="#edit-profile"]')?.classList.add('active');
            } else {
                document.querySelector('.up-side-link[href="#academic"]')?.classList.add('active');
            }
        }, { passive: true });
    }
});
</script>
@endsection