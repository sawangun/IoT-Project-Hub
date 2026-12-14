@extends('layouts.app')
@section('title', 'Tentang Kami | IoT Project Hub')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/guest.css') }}">
@endpush

@section('content')
<style>
    /* ================= ORGANIC & UNIFIED ABOUT US STYLING ================= */
    .ab-page {
        --ab-primary: #2563EB;
        --ab-primary-dark: #1D4ED8;
        --ab-accent: #0EA5E9;
        --ab-ink: #0F172A;
        --ab-muted: #64748B;
        --ab-border: #E2E8F0;
        --ab-surface: #FFFFFF;
        --ab-bg: #F8FAFC;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        background: var(--ab-bg);
        color: var(--ab-ink);
        scroll-behavior: smooth;
    }

    .ab-container {
        max-width: 1180px;
        margin: 0 auto;
        padding: 0 24px;
    }

    /* ================= 1. HERO SECTION (UNIFIED LIGHT & CIRCUIT) ================= */
    .ab-hero {
        position: relative;
        overflow: hidden;
        padding: 40px 0 56px;
        background:
            radial-gradient(circle at 86% 14%, rgba(37, 99, 235, 0.14), transparent 44%),
            radial-gradient(circle at 10% 72%, rgba(14, 165, 233, 0.10), transparent 42%),
            linear-gradient(180deg, #F1F6FF 0%, #F8FAFC 100%);
        border-bottom: 1px solid rgba(226, 232, 240, 0.85);
    }

    .ab-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(37, 99, 235, 0.11) 1.2px, transparent 1.2px);
        background-size: 22px 22px;
        mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.6) 0%, transparent 92%);
        -webkit-mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.6) 0%, transparent 92%);
        pointer-events: none;
    }

    .ab-hero .ab-container {
        position: relative;
        z-index: 2;
    }

    .ab-breadcrumb {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--ab-muted);
        margin-bottom: 22px;
    }

    .ab-breadcrumb a:hover {
        color: var(--ab-primary);
    }

    .ab-breadcrumb .current {
        color: var(--ab-primary);
        font-weight: 700;
    }

    .ab-hero-top {
        display: grid;
        grid-template-columns: 1.25fr 0.85fr;
        gap: 40px;
        align-items: center;
        margin-bottom: 40px;
    }

    .ab-kicker {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 15px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.92);
        border: 1px solid #BFDBFE;
        color: var(--ab-primary);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        margin-bottom: 16px;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.06);
    }

    .ab-hero-copy h1 {
        font-size: clamp(2.05rem, 3.6vw, 2.9rem);
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -0.025em;
        color: var(--ab-ink);
        margin: 0 0 16px;
    }

    .ab-hero-copy h1 em {
        font-style: normal;
        background: linear-gradient(115deg, #2563EB 0%, #0EA5E9 35%, #6366F1 70%, #10B981 100%);
        background-size: 260% 260%;
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: abGradientShift 5.5s ease-in-out infinite;
    }

    @keyframes abGradientShift {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .ab-hero-copy p {
        font-size: 15px;
        line-height: 1.68;
        color: var(--ab-muted);
        max-width: 580px;
        margin: 0 0 26px;
    }

    .ab-hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    /* Buttons */
    .ab-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 22px;
        border-radius: 14px;
        font-family: inherit;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.25s cubic-bezier(0.22, 1, 0.36, 1);
        border: 1px solid transparent;
        cursor: pointer;
    }

    .ab-btn-primary {
        background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
        color: #FFFFFF;
        box-shadow: 0 10px 24px -6px rgba(37, 99, 235, 0.45);
    }

    .ab-btn-primary:hover {
        background: linear-gradient(135deg, #1D4ED8 0%, #0EA5E9 100%);
        transform: translateY(-2px);
        box-shadow: 0 16px 30px -6px rgba(37, 99, 235, 0.55);
    }

    .ab-btn-outline {
        background: rgba(255, 255, 255, 0.92);
        color: var(--ab-ink);
        border-color: var(--ab-border);
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
    }

    .ab-btn-outline:hover {
        border-color: #93C5FD;
        color: var(--ab-primary);
        background: #EFF6FF;
        transform: translateY(-2px);
    }

    .ab-btn-white {
        background: #FFFFFF;
        color: var(--ab-ink);
        box-shadow: 0 12px 24px -8px rgba(15, 23, 42, 0.25);
    }

    .ab-btn-white:hover {
        background: #F8FAFC;
        transform: translateY(-2px);
    }

    /* Telemetry Status Card inside Hero */
    .ab-status-card {
        background: linear-gradient(150deg, #0B132B 0%, #172554 58%, #1E293B 100%);
        border: 1px solid rgba(96, 165, 250, 0.3);
        border-radius: 26px;
        padding: 28px 30px;
        color: #FFFFFF;
        box-shadow: 0 24px 48px -14px rgba(15, 23, 42, 0.28);
        transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .ab-status-card:hover {
        transform: translateY(-4px);
    }

    .ab-online-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.06em;
        color: #6EE7B7;
        background: rgba(16, 185, 129, 0.18);
        border: 1px solid rgba(16, 185, 129, 0.4);
        padding: 5px 13px;
        border-radius: 999px;
        margin-bottom: 14px;
    }

    .ab-pulse-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #10B981;
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.28);
        animation: abPulse 2s infinite;
    }

    @keyframes abPulse {
        0%, 100% { transform: scale(0.95); opacity: 0.9; }
        50% { transform: scale(1.22); opacity: 1; }
    }

    .ab-status-card h3 {
        font-size: 1.35rem;
        font-weight: 800;
        color: #FFFFFF;
        margin: 0 0 8px;
    }

    .ab-status-card p {
        font-size: 13.5px;
        line-height: 1.62;
        color: #CBD5E1;
        margin: 0 0 18px;
    }

    .ab-status-foot {
        display: flex;
        align-items: center;
        gap: 8px;
        padding-top: 14px;
        border-top: 1px solid rgba(255, 255, 255, 0.14);
        font-size: 11.5px;
        font-weight: 600;
        color: #93C5FD;
    }

    /* 4 Metrics Cards */
    .ab-metrics-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
    }

    .ab-metric-box {
        background: rgba(255, 255, 255, 0.94);
        backdrop-filter: blur(10px);
        border: 1px solid var(--ab-border);
        border-radius: 22px;
        padding: 20px 22px;
        box-shadow: 0 8px 24px -10px rgba(15, 23, 42, 0.05);
        transition: all 0.25s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .ab-metric-box:hover {
        transform: translateY(-5px);
        border-color: #93C5FD;
        background: #FFFFFF;
        box-shadow: 0 20px 36px -14px rgba(37, 99, 235, 0.16);
    }

    .ab-metric-box small {
        display: block;
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: 0.07em;
        color: var(--ab-primary);
        margin-bottom: 6px;
    }

    .ab-metric-box strong {
        display: block;
        font-size: 1.9rem;
        font-weight: 800;
        line-height: 1.1;
        color: var(--ab-ink);
        margin-bottom: 6px;
    }

    .ab-metric-box span {
        display: block;
        font-size: 13.5px;
        font-weight: 700;
        color: #1E293B;
        margin-bottom: 4px;
    }

    .ab-metric-box p {
        font-size: 12px;
        line-height: 1.5;
        color: var(--ab-muted);
        margin: 0;
    }

    /* ================= MAIN CONTENT BODY ================= */
    .ab-main {
        padding: 56px 0 88px;
    }

    .ab-section {
        margin-bottom: 62px;
    }

    .ab-heading-center {
        text-align: center;
        max-width: 680px;
        margin: 0 auto 36px;
    }

    .ab-heading-center h2 {
        font-size: clamp(1.6rem, 2.5vw, 2.1rem);
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--ab-ink);
        margin: 0 0 10px;
    }

    .ab-heading-center p {
        font-size: 14.5px;
        line-height: 1.65;
        color: var(--ab-muted);
        margin: 0;
    }

    /* ================= 3 CARDS: WHY PROJECT HUB ================= */
    .ab-three-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
    }

    .ab-feature-card {
        background: #FFFFFF;
        border: 1px solid var(--ab-border);
        border-radius: 24px;
        padding: 30px 28px;
        position: relative;
        overflow: hidden;
        transition: all 0.28s cubic-bezier(0.22, 1, 0.36, 1);
        box-shadow: 0 8px 24px -12px rgba(15, 23, 42, 0.05);
    }

    .ab-feature-card:hover {
        transform: translateY(-6px);
        border-color: #93C5FD;
        box-shadow: 0 22px 40px -14px rgba(37, 99, 235, 0.16);
    }

    .ab-num-badge {
        width: 46px;
        height: 46px;
        border-radius: 15px 15px 15px 6px;
        background: linear-gradient(135deg, #EFF6FF, #DBEAFE);
        color: var(--ab-primary);
        font-size: 15px;
        font-weight: 800;
        display: grid;
        place-items: center;
        margin-bottom: 18px;
    }

    .ab-feature-card h3 {
        font-size: 17px;
        font-weight: 800;
        line-height: 1.35;
        color: var(--ab-ink);
        margin: 0 0 10px;
    }

    .ab-feature-card p {
        font-size: 13.5px;
        line-height: 1.65;
        color: var(--ab-muted);
        margin: 0;
    }

    /* ================= INFRASTRUCTURE & ARCHITECTURE ================= */
    .ab-infra-panel {
        background: #FFFFFF;
        border: 1px solid var(--ab-border);
        border-radius: 28px;
        padding: 40px;
        margin-bottom: 62px;
        display: grid;
        grid-template-columns: 1fr 1.15fr;
        gap: 36px;
        align-items: center;
        box-shadow: 0 12px 30px -14px rgba(15, 23, 42, 0.06);
    }

    .ab-infra-copy h2 {
        font-size: 1.7rem;
        font-weight: 800;
        line-height: 1.25;
        color: var(--ab-ink);
        margin: 0 0 12px;
    }

    .ab-infra-copy p {
        font-size: 14px;
        line-height: 1.68;
        color: var(--ab-muted);
        margin: 0 0 24px;
    }

    .ab-infra-visual {
        background: linear-gradient(135deg, #0F172A 0%, #1E3A8A 100%);
        border-radius: 22px;
        padding: 22px 24px;
        color: #FFFFFF;
        display: flex;
        align-items: center;
        gap: 16px;
        box-shadow: 0 16px 32px -12px rgba(30, 58, 138, 0.42);
    }

    .ab-infra-node-icon {
        width: 50px;
        height: 50px;
        border-radius: 16px;
        background: rgba(56, 189, 248, 0.2);
        border: 1px solid rgba(56, 189, 248, 0.45);
        color: #7DD3FC;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .ab-infra-visual-text strong {
        display: block;
        font-size: 15px;
        font-weight: 800;
        margin-bottom: 3px;
    }

    .ab-infra-visual-text small {
        display: block;
        font-size: 12px;
        color: #6EE7B7;
        font-weight: 600;
    }

    .ab-infra-list {
        display: grid;
        gap: 14px;
    }

    .ab-infra-item {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        padding: 18px 20px;
        background: #F8FAFC;
        border: 1px solid var(--ab-border);
        border-radius: 20px;
        transition: all 0.25s ease;
    }

    .ab-infra-item:hover {
        background: #FFFFFF;
        border-color: #93C5FD;
        transform: translateX(6px);
        box-shadow: 0 12px 26px -12px rgba(37, 99, 235, 0.16);
    }

    .ab-infra-item-icon {
        width: 46px;
        height: 46px;
        border-radius: 15px;
        background: #EFF6FF;
        color: var(--ab-primary);
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .ab-infra-item h3 {
        font-size: 15.5px;
        font-weight: 800;
        color: var(--ab-ink);
        margin: 0 0 4px;
    }

    .ab-infra-item p {
        font-size: 13px;
        line-height: 1.58;
        color: var(--ab-muted);
        margin: 0;
    }

    /* ================= INTEGRATED LABS & INTERACTIVE MAP CARD ================= */
    .ab-location-card {
        background: #FFFFFF;
        border: 1px solid #BFDBFE;
        border-radius: 28px;
        overflow: hidden;
        margin-bottom: 26px;
        box-shadow: 0 16px 38px -14px rgba(37, 99, 235, 0.16);
    }

    .ab-location-header {
        background: linear-gradient(135deg, #EFF6FF 0%, #F8FAFC 100%);
        padding: 24px 28px;
        border-bottom: 1px solid #DBEAFE;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 18px;
    }

    .ab-address-left {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        max-width: 680px;
    }

    .ab-address-pin {
        width: 48px;
        height: 48px;
        border-radius: 16px;
        background: linear-gradient(135deg, #2563EB 0%, #0EA5E9 100%);
        color: #FFFFFF;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        box-shadow: 0 10px 20px -6px rgba(37, 99, 235, 0.42);
    }

    .ab-address-text small {
        display: inline-block;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: var(--ab-primary);
        margin-bottom: 4px;
    }

    .ab-address-text strong {
        display: block;
        font-size: 16px;
        font-weight: 800;
        color: var(--ab-ink);
        margin-bottom: 4px;
    }

    .ab-address-text p {
        font-size: 13.5px;
        line-height: 1.55;
        color: #334155;
        margin: 0;
    }

    .ab-address-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        flex-shrink: 0;
    }

    .ab-map-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 16px;
        border-radius: 13px;
        background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
        color: #FFFFFF;
        border: none;
        font-family: inherit;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        box-shadow: 0 8px 18px -6px rgba(37, 99, 235, 0.45);
        transition: all 0.2s ease;
    }

    .ab-map-btn:hover {
        background: linear-gradient(135deg, #1D4ED8 0%, #0EA5E9 100%);
        transform: translateY(-2px);
    }

    .ab-copy-addr-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 15px;
        border-radius: 13px;
        background: #FFFFFF;
        border: 1px solid #CBD5E1;
        color: var(--ab-ink);
        font-family: inherit;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .ab-copy-addr-btn:hover {
        border-color: #93C5FD;
        color: var(--ab-primary);
        background: #F8FAFF;
    }

    /* Interactive Map Embed Container */
    .ab-map-embed-wrap {
        position: relative;
        width: 100%;
        height: 360px;
        background: #E2E8F0;
    }

    .ab-map-embed-wrap iframe {
        width: 100%;
        height: 100%;
        border: 0;
        display: block;
    }

    .ab-map-zoom-badge {
        position: absolute;
        bottom: 14px;
        left: 14px;
        z-index: 3;
        background: rgba(15, 23, 42, 0.86);
        backdrop-filter: blur(8px);
        color: #FFFFFF;
        padding: 7px 14px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }

    .ab-map-zoom-badge i {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #38BDF8;
    }

    .ab-lab-card {
        background: #FFFFFF;
        border: 1px solid var(--ab-border);
        border-radius: 24px;
        padding: 28px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: all 0.25s ease;
        box-shadow: 0 8px 24px -12px rgba(15, 23, 42, 0.05);
    }

    .ab-lab-card:hover {
        transform: translateY(-5px);
        border-color: #93C5FD;
        box-shadow: 0 20px 36px -14px rgba(37, 99, 235, 0.16);
    }

    .ab-lab-loc {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.05em;
        color: var(--ab-primary);
        background: #EFF6FF;
        padding: 5px 12px;
        border-radius: 999px;
        align-self: flex-start;
        margin-bottom: 14px;
    }

    .ab-lab-card h3 {
        font-size: 17px;
        font-weight: 800;
        color: var(--ab-ink);
        margin: 0 0 8px;
    }

    .ab-lab-card p {
        font-size: 13.5px;
        line-height: 1.62;
        color: var(--ab-muted);
        margin: 0 0 18px;
    }

    .ab-lab-hours {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding-top: 14px;
        border-top: 1px dashed var(--ab-border);
        font-size: 12.5px;
        font-weight: 700;
        color: #059669;
    }

    /* ================= TEAM & 4 DEVELOPERS SECTION ================= */
    .ab-mentors-row {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        margin-bottom: 26px;
    }

    .ab-mentor-card {
        background: #FFFFFF;
        border: 1px solid var(--ab-border);
        border-radius: 22px;
        padding: 22px 26px;
        display: flex;
        align-items: center;
        gap: 18px;
        transition: all 0.25s ease;
        box-shadow: 0 6px 20px -10px rgba(15, 23, 42, 0.05);
    }

    .ab-mentor-card:hover {
        transform: translateY(-4px);
        border-color: #93C5FD;
        box-shadow: 0 18px 32px -14px rgba(37, 99, 235, 0.16);
    }

    .ab-mentor-avatar {
        width: 58px;
        height: 58px;
        border-radius: 18px;
        background: linear-gradient(135deg, #0F172A 0%, #1E3A8A 100%);
        color: #FFFFFF;
        font-size: 17px;
        font-weight: 800;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        box-shadow: 0 10px 20px -6px rgba(15, 23, 42, 0.35);
    }

    .ab-mentor-info small {
        display: inline-block;
        font-size: 11px;
        font-weight: 800;
        color: var(--ab-primary);
        background: #EFF6FF;
        padding: 3px 10px;
        border-radius: 999px;
        margin-bottom: 6px;
    }

    .ab-mentor-info strong {
        display: block;
        font-size: 16px;
        font-weight: 800;
        color: var(--ab-ink);
        margin-bottom: 2px;
    }

    .ab-mentor-info span {
        display: block;
        font-size: 12.5px;
        color: var(--ab-muted);
    }

    /* 4 Student Developers Grid */
    .ab-devs-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
    }

    .ab-dev-card {
        position: relative;
        background: #FFFFFF;
        border: 1px solid var(--ab-border);
        border-radius: 24px;
        padding: 26px 20px 22px;
        text-align: center;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: all 0.28s cubic-bezier(0.22, 1, 0.36, 1);
        box-shadow: 0 8px 24px -12px rgba(15, 23, 42, 0.06);
    }

    .ab-dev-card:hover {
        transform: translateY(-7px);
        border-color: #93C5FD;
        box-shadow: 0 22px 40px -14px rgba(37, 99, 235, 0.22);
    }

    .ab-dev-avatar {
        width: 66px;
        height: 66px;
        border-radius: 22px 22px 22px 8px;
        margin: 0 auto 14px;
        color: #FFFFFF;
        font-size: 19px;
        font-weight: 800;
        display: grid;
        place-items: center;
        box-shadow: 0 12px 24px -6px rgba(37, 99, 235, 0.38);
    }

    .ab-dev-card:nth-child(1) .ab-dev-avatar { background: linear-gradient(135deg, #2563EB, #0EA5E9); }
    .ab-dev-card:nth-child(2) .ab-dev-avatar { background: linear-gradient(135deg, #059669, #10B981); box-shadow: 0 12px 24px -6px rgba(5, 150, 105, 0.38); }
    .ab-dev-card:nth-child(3) .ab-dev-avatar { background: linear-gradient(135deg, #7C3AED, #EC4899); box-shadow: 0 12px 24px -6px rgba(124, 58, 237, 0.38); }
    .ab-dev-card:nth-child(4) .ab-dev-avatar { background: linear-gradient(135deg, #D97706, #F59E0B); box-shadow: 0 12px 24px -6px rgba(217, 119, 6, 0.38); }

    .ab-dev-role {
        display: inline-block;
        font-size: 11px;
        font-weight: 800;
        color: var(--ab-primary);
        background: #EFF6FF;
        padding: 4px 11px;
        border-radius: 999px;
        margin-bottom: 10px;
    }

    .ab-dev-card h3 {
        font-size: 16px;
        font-weight: 800;
        color: var(--ab-ink);
        margin: 0 0 8px;
    }

    .ab-dev-academic {
        background: #F8FAFC;
        border: 1px solid #F1F5F9;
        border-radius: 14px;
        padding: 10px 12px;
        margin-bottom: 16px;
    }

    .ab-dev-academic span {
        display: block;
        font-size: 12.5px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 2px;
    }

    .ab-dev-academic small {
        display: block;
        font-size: 11.5px;
        font-weight: 600;
        color: var(--ab-muted);
    }

    .ab-github-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        width: 100%;
        padding: 9px 14px;
        border-radius: 12px;
        background: #0F172A;
        color: #FFFFFF;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .ab-github-btn:hover {
        background: #2563EB;
        transform: translateY(-2px);
    }

    /* ================= BOTTOM CTA ================= */
    .ab-cta-box {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #1E3A8A 0%, #2563EB 55%, #0284C7 100%);
        border-radius: 30px;
        padding: 42px 46px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 24px;
        color: #FFFFFF;
        box-shadow: 0 24px 48px -16px rgba(37, 99, 235, 0.45);
    }

    .ab-cta-kicker {
        display: inline-block;
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.25);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.06em;
        padding: 5px 13px;
        border-radius: 999px;
        margin-bottom: 12px;
    }

    .ab-cta-copy {
        position: relative;
        z-index: 2;
        max-width: 650px;
    }

    .ab-cta-copy h2 {
        font-size: clamp(1.45rem, 2.4vw, 1.95rem);
        font-weight: 800;
        line-height: 1.25;
        margin: 0 0 10px;
    }

    .ab-cta-copy p {
        font-size: 14.5px;
        line-height: 1.62;
        color: #E0F2FE;
        margin: 0;
    }

    .ab-cta-addr {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 14px;
        padding: 8px 14px;
        border-radius: 12px;
        background: rgba(15, 23, 42, 0.28);
        border: 1px solid rgba(255, 255, 255, 0.18);
        font-size: 12.5px;
        font-weight: 600;
        color: #F0F9FF;
    }

    .ab-cta-action {
        position: relative;
        z-index: 2;
        flex-shrink: 0;
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .ab-devs-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 960px) {
        .ab-hero-top,
        .ab-infra-panel,
        .ab-mentors-row {
            grid-template-columns: 1fr;
        }

        .ab-metrics-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .ab-three-grid {
            grid-template-columns: 1fr;
        }

        .ab-cta-box {
            flex-direction: column;
            align-items: flex-start;
        }
    }

    @media (max-width: 560px) {
        .ab-infra-panel,
        .ab-cta-box {
            padding: 26px 22px;
        }

        .ab-metrics-grid,
        .ab-devs-grid {
            grid-template-columns: 1fr;
        }

        .ab-map-embed-wrap {
            height: 290px;
        }
    }
</style>

<div class="ab-page">
    {{-- 1. HERO BANNER & METRICS --}}
    <section class="ab-hero">
        <div class="ab-container">
            <nav class="ab-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ url('/') }}">Beranda</a>
                <span>/</span>
                <span class="current">Tentang Kami</span>
            </nav>

            <div class="ab-hero-top">
                <div class="ab-hero-copy">
                    <span class="ab-kicker">PLATFORM EKOSISTEM PERANGKAT KERAS MAHASISWA</span>
                    <h1>Menghubungkan Ide,<br>Riset, &amp; <em>Perangkat<br>Fisik Mahasiswa</em></h1>
                    <p>IoT Project Hub adalah ekosistem terbuka di kampus yang mengintegrasikan repositori open-hardware, katalog komponen teruji, dan akses smart locker untuk mempercepat siklus prototipe mahasiswa tanpa hambatan birokrasi.</p>

                    <div class="ab-hero-actions">
                        <a class="ab-btn ab-btn-primary" href="{{ route('projects.index') }}">
                            <span>Jelajahi Ekosistem</span>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                        <a class="ab-btn ab-btn-outline" href="#lokasi-kampus">Peta &amp; Alamat Kampus</a>
                        <a class="ab-btn ab-btn-outline" href="#team">Tim Pengembang</a>
                    </div>
                </div>

                <div class="ab-status-card">
                    <div class="ab-online-pill">
                        <span class="ab-pulse-dot"></span>
                        <span>STATUS JARINGAN LAB · ONLINE</span>
                    </div>
                    <h3>3 Bank Locker Terhubung</h3>
                    <p>Sinkronisasi telemetri real-time MQTT TLS dengan latensi rata-rata di bawah 150 ms untuk kontrol kunci servo kompartemen dan monitoring unit.</p>
                    <div class="ab-status-foot">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        <span>Kampus UNSAP · Sumedang Utara, Jawa Barat</span>
                    </div>
                </div>
            </div>

            <div class="ab-metrics-grid">
                <article class="ab-metric-box">
                    <small>METRIK 01</small>
                    <strong>240+</strong>
                    <span>Prototipe Aktif Terdata</span>
                    <p>Dari miniatur agriculture, monitoring energi, hingga robotika.</p>
                </article>

                <article class="ab-metric-box">
                    <small>METRIK 02</small>
                    <strong>1.450+</strong>
                    <span>Mahasiswa &amp; Peneliti</span>
                    <p>Kolaborasi lintas program studi informatika, sistem informasi, dan elektro.</p>
                </article>

                <article class="ab-metric-box">
                    <small>METRIK 03</small>
                    <strong>100%</strong>
                    <span>Akses Terintegrasi QR</span>
                    <p>Validasi QR statis loker dan pemantauan status pengembalian unit secara digital.</p>
                </article>

                <article class="ab-metric-box">
                    <small>METRIK 04</small>
                    <strong>3 Lab</strong>
                    <span>Fakultas Terintegrasi</span>
                    <p>Lab Sistem Tertanam, Lab Energi, dan Bengkel Mekatronika.</p>
                </article>
            </div>
        </div>
    </section>

    {{-- 2. MAIN SECTIONS --}}
    <main class="ab-main">
        <div class="ab-container">
            {{-- LATAR BELAKANG & SOLUSI --}}
            <section class="ab-section">
                <div class="ab-heading-center">
                    <span class="ab-kicker">LATAR BELAKANG &amp; SOLUSI</span>
                    <h2>Mengapa Project Hub Lahir?</h2>
                    <p>Tantangan riset hardware di tingkat kampus bukan kekurangan ide brilian, melainkan jarak antara ketersediaan modul, fragmentasi repositori, dan birokrasi peminjaman alat.</p>
                </div>

                <div class="ab-three-grid">
                    <article class="ab-feature-card">
                        <div class="ab-num-badge">01</div>
                        <h3>Dari Lemari Kos ke Showcase Kampus</h3>
                        <p>Karya tugas akhir dan skripsi IoT sering terisolasi berakhir di lemari kos setelah bimbingan usai. IoT Project Hub menjadi ruang bersama untuk memamerkan, mengatalogkan, serta menyebarkan prototipe.</p>
                    </article>

                    <article class="ab-feature-card">
                        <div class="ab-num-badge">02</div>
                        <h3>Akses Hardware Tanpa Birokrasi Melelahkan</h3>
                        <p>Mahasiswa sering terbentur form tanda tangan manual dan jam buka laboratorium yang terbatas. Smart Locker memungkinkan akses tervalidasi melalui QR Code.</p>
                    </article>

                    <article class="ab-feature-card">
                        <div class="ab-num-badge">03</div>
                        <h3>Standarisasi &amp; Kompatibilitas Teruji</h3>
                        <p>Beragam modul mikrokontroler mudah tidak kompatibel. Katalog membantu pengguna memeriksa spesifikasi dan kompatibilitas sebelum merakit.</p>
                    </article>
                </div>
            </section>

            {{-- INFRASTRUKTUR & ARSITEKTUR EKOSISTEM --}}
            <section class="ab-infra-panel">
                <div class="ab-infra-copy">
                    <span class="ab-kicker">TOPOLOGI SISTEM &amp; HARDWARE</span>
                    <h2>Infrastruktur &amp; Arsitektur Ekosistem</h2>
                    <p>Integrasi perangkat keras pintar, backend komputasi awan, dan pusat orkestrasi peminjaman serta pemantauan sensor real-time.</p>

                    <div class="ab-infra-visual">
                        <div class="ab-infra-node-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="4" y="4" width="16" height="16" rx="3"/>
                                <rect x="9" y="9" width="6" height="6" rx="1"/>
                                <path d="M9 1v3M15 1v3M9 20v3M15 20v3M20 9h3M20 14h3M1 9h3M1 14h3"/>
                            </svg>
                        </div>
                        <div class="ab-infra-visual-text">
                            <strong>Smart Locker Network</strong>
                            <small>● Locker Bank Alpha · Unit Aktif &amp; Terkalibrasi</small>
                        </div>
                    </div>
                </div>

                <div class="ab-infra-list">
                    <article class="ab-infra-item">
                        <div class="ab-infra-item-icon">
                            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M9 3v18"/><circle cx="14.5" cy="12" r="1.5"/></svg>
                        </div>
                        <div>
                            <h3>Smart Locker Network</h3>
                            <p>Kompartemen modular dengan kunci servo, validasi QR statis petugas, dan sensor pintu untuk mengamankan perangkat.</p>
                        </div>
                    </article>

                    <article class="ab-infra-item">
                        <div class="ab-infra-item-icon">
                            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                        </div>
                        <div>
                            <h3>Repositori &amp; Cloud Telemetry</h3>
                            <p>Pipeline data terhubung ke broker MQTT dan dashboard untuk pemantauan status perangkat serta riwayat aktivitas.</p>
                        </div>
                    </article>

                    <article class="ab-infra-item">
                        <div class="ab-infra-item-icon">
                            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
                        </div>
                        <div>
                            <h3>Standar Lisensi Open-Hardware (OSHWA)</h3>
                            <p>Dokumentasi rancangan dan keterbukaan spesifikasi untuk mendorong replikasi serta kolaborasi.</p>
                        </div>
                    </article>
                </div>
            </section>

            {{-- FASILITAS, LAB TERINTEGRASI & PETA LOKASI INTERAKTIF --}}
            <section id="lokasi-kampus" class="ab-section">
                <div class="ab-heading-center">
                    <span class="ab-kicker">TITIK FISIK &amp; PETA LOKASI KAMPUS</span>
                    <h2>Fasilitas &amp; Lab Terintegrasi</h2>
                    <p>Klik atau perbesar peta di bawah untuk melihat titik detail lokasi Fakultas Teknologi Informasi Universitas Sebelas April (UNSAP).</p>
                </div>

                {{-- Kartu Alamat Lengkap + Peta Google Maps Interaktif --}}
                <div class="ab-location-card">
                    <div class="ab-location-header">
                        <div class="ab-address-left">
                            <div class="ab-address-pin" aria-hidden="true">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                    <circle cx="12" cy="10" r="3"/>
                                </svg>
                            </div>
                            <div class="ab-address-text">
                                <small>ALAMAT RESMI LABORATORIUM &amp; SMART LOCKER</small>
                                <strong>Fakultas Teknologi Informasi — Universitas Sebelas April (UNSAP)</strong>
                                <p id="campusFullAddress">Jl. Angkrek Situ No. 19, Situ, Kec. Sumedang Utara, Kabupaten Sumedang, Jawa Barat 45621</p>
                            </div>
                        </div>

                        <div class="ab-address-actions">
                            <button type="button" class="ab-map-btn" id="zoomDetailMapBtn">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                                <span id="zoomDetailMapLabel">Zoom Detail Lokasi</span>
                            </button>
                            <button type="button" class="ab-copy-addr-btn" id="copyCampusAddrBtn">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                                <span id="copyCampusAddrLabel">Salin Alamat</span>
                            </button>
                            <a class="ab-copy-addr-btn"
                               href="https://www.google.com/maps/search/?api=1&query=Jl.+Angkrek+Situ+No.+19,+Situ,+Kec.+Sumedang+Utara,+Kabupaten+Sumedang,+Jawa+Barat+45621"
                               target="_blank"
                               rel="noopener noreferrer">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                                <span>Buka Maps Penuh</span>
                            </a>
                        </div>
                    </div>

                    <div class="ab-map-embed-wrap">
                        <iframe
                            id="campusGoogleMap"
                            title="Peta Lokasi Universitas Sebelas April (UNSAP) - Jl. Angkrek Situ No. 19"
                            src="https://maps.google.com/maps?q=Jl.%20Angkrek%20Situ%20No.%2019,%20Situ,%20Kec.%20Sumedang%20Utara,%20Kabupaten%20Sumedang,%20Jawa%20Barat%2045621&t=&z=16&ie=UTF8&iwloc=&output=embed"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen>
                        </iframe>
                        <span class="ab-map-zoom-badge">
                            <i></i>
                            <span id="mapZoomStatus">Tampilan Standar · Gunakan tombol Zoom Detail atau scroll pada peta</span>
                        </span>
                    </div>
                </div>

                <div class="ab-three-grid">
                    <article class="ab-lab-card">
                        <div>
                            <span class="ab-lab-loc">📍 GEDUNG LAB TERPADU LT. 2</span>
                            <h3>Lab Sistem Tertanam &amp; IoT</h3>
                            <p>Fokus pada komputasi mikrokontroler ESP32, sistem sensor, dan debugging logika I/O.</p>
                        </div>
                        <span class="ab-lab-hours">🕒 Senin–Jumat · 08.00–17.00</span>
                    </article>

                    <article class="ab-lab-card">
                        <div>
                            <span class="ab-lab-loc">📍 GEDUNG RISET LT. 1</span>
                            <h3>Lab Energi Terbarukan &amp; LoRaWAN</h3>
                            <p>Pengembangan gateway LoRaWAN dan riset komunikasi jarak jauh untuk sistem pemantauan.</p>
                        </div>
                        <span class="ab-lab-hours">🕒 Senin–Jumat · 09.00–16.30</span>
                    </article>

                    <article class="ab-lab-card">
                        <div>
                            <span class="ab-lab-loc">📍 GEDUNG BENGKEL LT. 0</span>
                            <h3>Bengkel Robotika &amp; Fabrikasi Prototipe</h3>
                            <p>Fasilitas cetak 3D, perakitan PCB, dan pengujian mekanik prototipe.</p>
                        </div>
                        <span class="ab-lab-hours">🕒 Setiap hari · 08.30–20.00</span>
                    </article>
                </div>
            </section>

            {{-- TIM PEMBINA & 4 PENGEMBANG PLATFORM --}}
            <section id="team" class="ab-section">
                <div class="ab-heading-center">
                    <span class="ab-kicker">KOLABORASI PENELITI &amp; MAHASISWA</span>
                    <h2>Tim Pembina &amp; Pengembang Platform</h2>
                    <p>Dikembangkan oleh tim mahasiswa lintas spesialisasi bersama dosen pembimbing laboratorium kampus.</p>
                </div>

                {{-- Dosen Pembina --}}
                <div class="ab-mentors-row">
                    <article class="ab-mentor-card">
                        <div class="ab-mentor-avatar">HW</div>
                        <div class="ab-mentor-info">
                            <small>Dosen Pembina</small>
                            <strong>Dr. H. Hendra Wijaya, M.T.</strong>
                            <span>Fakultas Teknologi Informasi · Universitas Sebelas April</span>
                        </div>
                    </article>

                    <article class="ab-mentor-card">
                        <div class="ab-mentor-avatar">RS</div>
                        <div class="ab-mentor-info">
                            <small>Koordinator Riset &amp; Lab</small>
                            <strong>Dr. Eng. Ratna Sulistiawati</strong>
                            <span>Laboratorium Sistem Tertanam &amp; IoT · UNSAP</span>
                        </div>
                    </article>
                </div>

                {{-- 4 Tim Pengembang --}}
                <div class="ab-devs-grid">
                    {{-- Pengembang 1 --}}
                    <article class="ab-dev-card">
                        <div>
                            <div class="ab-dev-avatar">RP</div>
                            <span class="ab-dev-role">Lead Full-Stack Developer</span>
                            <h3>Rafi Pratama</h3>
                            <div class="ab-dev-academic">
                                <span>S1 Teknik Informatika</span>
                                <small>Universitas Sebelas April (UNSAP)</small>
                            </div>
                        </div>
                        <a class="ab-github-btn" href="https://github.com/rafipratama" target="_blank" rel="noopener noreferrer">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0 0 24 12c0-6.63-5.37-12-12-12z"/></svg>
                            <span>@rafipratama</span>
                        </a>
                    </article>

                    {{-- Pengembang 2 --}}
                    <article class="ab-dev-card">
                        <div>
                            <div class="ab-dev-avatar">KA</div>
                            <span class="ab-dev-role">IoT &amp; Firmware Engineer</span>
                            <h3>Kovin Adrian</h3>
                            <div class="ab-dev-academic">
                                <span>S1 Teknik Informatika</span>
                                <small>Universitas Sebelas April (UNSAP)</small>
                            </div>
                        </div>
                        <a class="ab-github-btn" href="https://github.com/kovinadrian" target="_blank" rel="noopener noreferrer">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0 0 24 12c0-6.63-5.37-12-12-12z"/></svg>
                            <span>@kovinadrian</span>
                        </a>
                    </article>

                    {{-- Pengembang 3 --}}
                    <article class="ab-dev-card">
                        <div>
                            <div class="ab-dev-avatar">NA</div>
                            <span class="ab-dev-role">UI/UX &amp; Frontend Developer</span>
                            <h3>Nabila Anindya</h3>
                            <div class="ab-dev-academic">
                                <span>S1 Sistem Informasi</span>
                                <small>Universitas Sebelas April (UNSAP)</small>
                            </div>
                        </div>
                        <a class="ab-github-btn" href="https://github.com/nabilaanindya" target="_blank" rel="noopener noreferrer">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0 0 24 12c0-6.63-5.37-12-12-12z"/></svg>
                            <span>@nabilaanindya</span>
                        </a>
                    </article>

                    {{-- Pengembang 4 --}}
                    <article class="ab-dev-card">
                        <div>
                            <div class="ab-dev-avatar">DM</div>
                            <span class="ab-dev-role">Backend &amp; Smart Locker QA</span>
                            <h3>Dimas Maulana</h3>
                            <div class="ab-dev-academic">
                                <span>S1 Teknik Informatika</span>
                                <small>Universitas Sebelas April (UNSAP)</small>
                            </div>
                        </div>
                        <a class="ab-github-btn" href="https://github.com/dimasmaulana" target="_blank" rel="noopener noreferrer">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0 0 24 12c0-6.63-5.37-12-12-12z"/></svg>
                            <span>@dimasmaulana</span>
                        </a>
                    </article>
                </div>
            </section>

            {{-- BOTTOM CTA --}}
            <section class="ab-cta-box">
                <div class="ab-cta-copy">
                    <span class="ab-cta-kicker">BUAT KOLABORASI KAMPUS</span>
                    <h2>Ingin Berkolaborasi atau<br>Mendaftarkan Riset Tim Kamu?</h2>
                    <p>Dapatkan dukungan kit mikrokontroler, storage hardware, dan kesempatan dokumentasi repositori open-hardware kampus.</p>
                    <div class="ab-cta-addr">
                        <span>📍</span>
                        <span>Jl. Angkrek Situ No. 19, Situ, Kec. Sumedang Utara, Kabupaten Sumedang, Jawa Barat 45621</span>
                    </div>
                </div>

                <div class="ab-cta-action">
                    <a class="ab-btn ab-btn-white" href="{{ route('projects.index') }}">
                        <span>Jelajahi Proyek</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </section>
        </div>
    </main>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Salin Alamat Kampus
    const copyBtn = document.getElementById('copyCampusAddrBtn');
    const copyLabel = document.getElementById('copyCampusAddrLabel');
    const addrEl = document.getElementById('campusFullAddress');

    if (copyBtn && addrEl) {
        copyBtn.addEventListener('click', function () {
            const text = addrEl.textContent.trim();
            if (navigator.clipboard) {
                navigator.clipboard.writeText(text).then(function () {
                    copyLabel.textContent = 'Alamat Tersalin ✓';
                    setTimeout(function () {
                        copyLabel.textContent = 'Salin Alamat';
                    }, 2200);
                });
            }
        });
    }

    // 2. Toggle Zoom Detail Peta Google Maps
    const zoomBtn = document.getElementById('zoomDetailMapBtn');
    const zoomLabel = document.getElementById('zoomDetailMapLabel');
    const mapFrame = document.getElementById('campusGoogleMap');
    const zoomStatus = document.getElementById('mapZoomStatus');
    let isZoomedIn = false;

    const baseMapQuery = 'https://maps.google.com/maps?q=Jl.%20Angkrek%20Situ%20No.%2019,%20Situ,%20Kec.%20Sumedang%20Utara,%20Kabupaten%20Sumedang,%20Jawa%20Barat%2045621&ie=UTF8&iwloc=&output=embed';

    if (zoomBtn && mapFrame) {
        zoomBtn.addEventListener('click', function () {
            isZoomedIn = !isZoomedIn;
            if (isZoomedIn) {
                mapFrame.src = baseMapQuery + '&t=k&z=19';
                zoomLabel.textContent = 'Reset Tampilan Peta';
                if (zoomStatus) {
                    zoomStatus.textContent = 'Mode Zoom Detail Satelit (19x) · Jl. Angkrek Situ No. 19';
                }
            } else {
                mapFrame.src = baseMapQuery + '&t=&z=16';
                zoomLabel.textContent = 'Zoom Detail Lokasi';
                if (zoomStatus) {
                    zoomStatus.textContent = 'Tampilan Standar · Gunakan tombol Zoom Detail atau scroll pada peta';
                }
            }
            mapFrame.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    }
});
</script>
@endsection