@extends('layouts.app')

@section('title', 'IoT Project Hub — Ekosistem Riset & Smart Locker Kampus')

@section('content')
<style>
    /* ================= MODERN & UNIFIED LANDING / HOME PAGE ================= */
    .hm-shell {
        --hm-primary: #2563EB;
        --hm-primary-dark: #1D4ED8;
        --hm-accent: #0EA5E9;
        --hm-ink: #0F172A;
        --hm-muted: #64748B;
        --hm-border: #E2E8F0;
        --hm-bg: #F8FAFC;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        background: var(--hm-bg);
        color: var(--hm-ink);
        overflow-x: hidden;
    }

    .hm-wrap {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
    }

    /* 1. HERO SECTION */
    .hm-hero {
        position: relative;
        overflow: hidden;
        background:
            radial-gradient(circle at 12% 16%, rgba(37, 99, 235, 0.11), transparent 44%),
            radial-gradient(circle at 88% 22%, rgba(14, 165, 233, 0.11), transparent 44%),
            linear-gradient(180deg, #F1F6FF 0%, #F8FAFC 100%);
        padding: 46px 0 84px;
    }

    .hm-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(37, 99, 235, 0.09) 1.2px, transparent 1.2px);
        background-size: 24px 24px;
        pointer-events: none;
    }

    .hm-hero-grid {
        position: relative;
        z-index: 2;
        display: grid;
        grid-template-columns: 1.08fr 0.92fr;
        gap: 48px;
        align-items: center;
    }

    .hm-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 14px;
        border-radius: 999px;
        background: #FFFFFF;
        border: 1px solid #DBEAFE;
        color: var(--hm-primary);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.05em;
        box-shadow: 0 4px 14px rgba(37, 99, 235, 0.08);
    }

    .hm-pill-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #10B981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.22);
        animation: hmPulse 2s infinite;
    }

    @keyframes hmPulse {
        0%, 100% { transform: scale(0.95); opacity: 0.9; }
        50% { transform: scale(1.25); opacity: 1; }
    }

    .hm-hero h1 {
        font-size: clamp(2.1rem, 3.8vw, 3.15rem);
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -0.03em;
        color: var(--hm-ink);
        margin: 20px 0 18px;
    }

    .hm-hero h1 span {
        background: linear-gradient(120deg, #2563EB 0%, #0EA5E9 100%);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .hm-hero-lead {
        font-size: 15.5px;
        line-height: 1.7;
        color: #475569;
        max-width: 560px;
        margin: 0 0 28px;
    }

    .hm-hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .hm-btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 48px;
        padding: 0 24px;
        border-radius: 14px;
        background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
        color: #FFFFFF;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 14px 28px -8px rgba(37, 99, 235, 0.48);
        transition: all 0.22s ease;
    }

    .hm-btn-primary:hover {
        background: linear-gradient(135deg, #1D4ED8 0%, #0EA5E9 100%);
        transform: translateY(-2px);
        box-shadow: 0 18px 34px -8px rgba(37, 99, 235, 0.56);
    }

    .hm-btn-secondary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 48px;
        padding: 0 22px;
        border-radius: 14px;
        background: #FFFFFF;
        border: 1px solid #CBD5E1;
        color: var(--hm-primary);
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 6px 16px -6px rgba(15, 23, 42, 0.06);
        transition: all 0.2s ease;
    }

    .hm-btn-secondary:hover {
        border-color: #93C5FD;
        background: #EFF6FF;
        transform: translateY(-2px);
    }

    /* Hero Stats */
    .hm-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-top: 38px;
        padding-top: 26px;
        border-top: 1px solid rgba(203, 213, 225, 0.7);
    }

    .hm-stat-item dt {
        font-size: 1.45rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--hm-primary);
        margin-bottom: 2px;
    }

    .hm-stat-item dd {
        font-size: 12px;
        font-weight: 600;
        color: var(--hm-muted);
        margin: 0;
    }

    /* Hero Right Visual Frame */
    .hm-visual-wrap {
        position: relative;
    }

    .hm-showcase-card {
        position: relative;
        background: linear-gradient(145deg, #091126 0%, #132554 60%, #1E3A8A 100%);
        border: 1px solid rgba(147, 197, 253, 0.25);
        border-radius: 28px;
        padding: 14px;
        box-shadow: 0 28px 60px -18px rgba(15, 23, 42, 0.28);
    }

    .hm-showcase-img {
        width: 100%;
        height: 365px;
        object-fit: cover;
        border-radius: 20px;
        display: block;
    }

    .hm-showcase-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 10px 4px;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 11px;
        font-weight: 700;
        color: #93C5FD;
    }

    .hm-status-online {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #6EE7B7;
    }

    .hm-float-badge {
        position: absolute;
        background: rgba(255, 255, 255, 0.96);
        backdrop-filter: blur(10px);
        border: 1px solid var(--hm-border);
        border-radius: 16px;
        padding: 12px 16px;
        box-shadow: 0 16px 36px -10px rgba(15, 23, 42, 0.16);
        font-size: 12px;
        z-index: 3;
    }

    .hm-float-top {
        top: -16px;
        right: -12px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .hm-float-bottom {
        bottom: -20px;
        left: -18px;
    }

    .hm-float-ico {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: #EFF6FF;
        color: var(--hm-primary);
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    /* 2. TELEMETRY SECTION */
    .hm-telemetry-wrap {
        margin-top: -36px;
        position: relative;
        z-index: 5;
    }

    .hm-telemetry-card {
        background: #FFFFFF;
        border: 1px solid var(--hm-border);
        border-radius: 24px;
        padding: 22px 26px;
        box-shadow: 0 20px 48px -18px rgba(15, 23, 42, 0.1);
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 18px;
    }

    .hm-tele-head {
        min-width: 240px;
        flex: 0 0 auto;
    }

    .hm-tele-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 15.5px;
        font-weight: 800;
        color: var(--hm-ink);
        margin: 0 0 4px;
    }

    .hm-live-tag {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 2px 8px;
        border-radius: 999px;
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        color: #059669;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 10px;
        font-weight: 800;
    }

    .hm-tele-sub {
        font-size: 12px;
        color: var(--hm-muted);
        margin: 0;
    }

    .hm-tele-nodes {
        flex: 1;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(175px, 1fr));
        gap: 12px;
    }

    .hm-locker-node {
        background: #F8FAFC;
        border: 1px solid var(--hm-border);
        border-radius: 16px;
        padding: 14px 16px;
        transition: border-color 0.2s ease;
    }

    .hm-locker-node:hover {
        border-color: #93C5FD;
    }

    .hm-node-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 12px;
        font-weight: 700;
        color: #334155;
    }

    .hm-node-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #10B981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
    }

    .hm-node-count {
        margin-top: 8px;
        display: flex;
        align-items: baseline;
        gap: 5px;
    }

    .hm-node-count strong {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--hm-ink);
    }

    .hm-node-count span {
        font-size: 12px;
        color: var(--hm-muted);
    }

    .hm-bar-track {
        height: 6px;
        background: #E2E8F0;
        border-radius: 999px;
        overflow: hidden;
        margin-top: 9px;
    }

    .hm-bar-fill {
        height: 100%;
        background: linear-gradient(90deg, #2563EB 0%, #0EA5E9 100%);
        border-radius: 999px;
        transition: width 0.4s ease;
    }

    .hm-tele-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        height: 42px;
        padding: 0 18px;
        border-radius: 12px;
        background: #FFFFFF;
        border: 1px solid #CBD5E1;
        color: var(--hm-ink);
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        transition: all 0.2s ease;
    }

    .hm-tele-btn:hover {
        border-color: #93C5FD;
        color: var(--hm-primary);
        background: #EFF6FF;
    }

    /* COMMON SECTION HEADERS */
    .hm-section {
        padding-top: 84px;
    }

    .hm-sec-center {
        text-align: center;
        max-width: 660px;
        margin: 0 auto 40px;
    }

    .hm-kicker {
        display: inline-block;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--hm-primary);
        margin-bottom: 8px;
    }

    .hm-sec-title {
        font-size: clamp(1.7rem, 2.8vw, 2.2rem);
        font-weight: 800;
        letter-spacing: -0.025em;
        color: var(--hm-ink);
        margin: 0;
    }

    .hm-sec-desc {
        font-size: 14.5px;
        line-height: 1.65;
        color: var(--hm-muted);
        margin: 10px 0 0;
    }

    /* 3. FEATURES GRID */
    .hm-feat-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px;
    }

    .hm-feat-card {
        background: #FFFFFF;
        border: 1px solid var(--hm-border);
        border-radius: 22px;
        padding: 26px 24px;
        box-shadow: 0 8px 24px -14px rgba(15, 23, 42, 0.06);
        transition: transform 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
    }

    .hm-feat-card:hover {
        transform: translateY(-4px);
        border-color: #93C5FD;
        box-shadow: 0 20px 40px -16px rgba(37, 99, 235, 0.14);
    }

    .hm-feat-ico {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%);
        border: 1px solid #BFDBFE;
        color: var(--hm-primary);
        display: grid;
        place-items: center;
        margin-bottom: 18px;
    }

    .hm-feat-card h3 {
        font-size: 1.02rem;
        font-weight: 800;
        color: var(--hm-ink);
        margin: 0 0 8px;
    }

    .hm-feat-card p {
        font-size: 13px;
        line-height: 1.6;
        color: var(--hm-muted);
        margin: 0;
    }

    /* 4. CATALOG SECTION */
    .hm-cat-head {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: flex-end;
        gap: 14px;
        margin-bottom: 28px;
    }

    .hm-cat-badge {
        display: inline-block;
        padding: 3px 9px;
        border-radius: 6px;
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        color: var(--hm-primary);
        font-size: 10.5px;
        font-weight: 700;
        margin-left: 6px;
    }

    .hm-link-all {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13.5px;
        font-weight: 700;
        color: var(--hm-primary);
        text-decoration: none;
    }

    .hm-link-all:hover {
        text-decoration: underline;
    }

    .hm-proj-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px;
    }

    /* 5. WORKFLOW SECTION */
    .hm-workflow-box {
        position: relative;
        overflow: hidden;
        background: linear-gradient(145deg, #091126 0%, #132554 58%, #1E3A8A 100%);
        border-radius: 30px;
        padding: 46px 42px;
        color: #FFFFFF;
        box-shadow: 0 24px 60px -20px rgba(15, 23, 42, 0.25);
    }

    .hm-workflow-box::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(147, 197, 253, 0.14) 1.2px, transparent 1.2px);
        background-size: 22px 22px;
        pointer-events: none;
    }

    .hm-wf-head {
        position: relative;
        z-index: 2;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        align-items: end;
        margin-bottom: 34px;
    }

    .hm-wf-head .hm-kicker {
        color: #7DD3FC;
    }

    .hm-wf-head h2 {
        font-size: clamp(1.7rem, 2.8vw, 2.15rem);
        font-weight: 800;
        letter-spacing: -0.025em;
        color: #FFFFFF;
        margin: 0;
    }

    .hm-wf-head p {
        font-size: 14px;
        line-height: 1.65;
        color: #CBD5E1;
        margin: 0;
    }

    .hm-wf-grid {
        position: relative;
        z-index: 2;
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
    }

    .hm-wf-card {
        background: rgba(255, 255, 255, 0.06);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 20px;
        padding: 24px 22px;
        display: flex;
        flex-direction: column;
        transition: transform 0.22s ease, background 0.22s ease;
    }

    .hm-wf-card:hover {
        transform: translateY(-4px);
        background: rgba(255, 255, 255, 0.1);
        border-color: rgba(125, 211, 252, 0.35);
    }

    .hm-wf-num {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 1.45rem;
        font-weight: 800;
        color: #38BDF8;
    }

    .hm-wf-card h3 {
        font-size: 1.02rem;
        font-weight: 800;
        color: #FFFFFF;
        margin: 18px 0 8px;
    }

    .hm-wf-card p {
        font-size: 13px;
        line-height: 1.6;
        color: #CBD5E1;
        margin: 0;
        flex: 1;
    }

    .hm-wf-note {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 18px;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 11px;
        font-weight: 700;
        color: #7DD3FC;
    }

    /* 6. TESTIMONIALS */
    .hm-testi-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }

    .hm-testi-card {
        background: #FFFFFF;
        border: 1px solid var(--hm-border);
        border-radius: 22px;
        padding: 26px 24px;
        margin: 0;
        display: flex;
        flex-direction: column;
        box-shadow: 0 8px 24px -14px rgba(15, 23, 42, 0.06);
    }

    .hm-testi-stars {
        color: #F59E0B;
        font-size: 14px;
        letter-spacing: 2px;
    }

    .hm-testi-card blockquote {
        font-size: 13.8px;
        line-height: 1.68;
        color: #334155;
        font-style: italic;
        margin: 14px 0 20px;
        flex: 1;
    }

    .hm-testi-author {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-top: 16px;
        border-top: 1px solid #F1F5F9;
    }

    .hm-testi-avatar {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: linear-gradient(135deg, #2563EB 0%, #0EA5E9 100%);
        color: #FFFFFF;
        font-size: 14px;
        font-weight: 800;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .hm-testi-author b {
        display: block;
        font-size: 13.5px;
        font-weight: 800;
        color: var(--hm-ink);
    }

    .hm-testi-author span {
        font-size: 12px;
        color: var(--hm-muted);
    }

    /* 7. BOTTOM CTA BANNER */
    .hm-cta-section {
        padding: 84px 0 76px;
    }

    .hm-cta-card {
        position: relative;
        overflow: hidden;
        border-radius: 30px;
        background: linear-gradient(145deg, #091126 0%, #132554 55%, #1D4ED8 100%);
        padding: 50px 46px;
        color: #FFFFFF;
        box-shadow: 0 28px 60px -20px rgba(37, 99, 235, 0.35);
    }

    .hm-cta-card::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(147, 197, 253, 0.16) 1.2px, transparent 1.2px);
        background-size: 22px 22px;
        pointer-events: none;
    }

    .hm-cta-card::after {
        content: "";
        position: absolute;
        width: 340px;
        height: 340px;
        right: -70px;
        bottom: -90px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(56, 189, 248, 0.3), transparent 70%);
        pointer-events: none;
    }

    .hm-cta-inner {
        position: relative;
        z-index: 2;
        max-width: 680px;
    }

    .hm-cta-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 13px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #7DD3FC;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.05em;
    }

    .hm-cta-card h2 {
        font-size: clamp(1.8rem, 3.2vw, 2.5rem);
        font-weight: 800;
        line-height: 1.18;
        letter-spacing: -0.025em;
        margin: 18px 0 14px;
        color: #FFFFFF;
    }

    .hm-cta-card p {
        font-size: 14.5px;
        line-height: 1.65;
        color: #CBD5E1;
        margin: 0 0 28px;
    }

    .hm-cta-btns {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .hm-btn-white {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        height: 48px;
        padding: 0 24px;
        border-radius: 14px;
        background: #FFFFFF;
        color: #1E3A8A;
        font-size: 14px;
        font-weight: 800;
        text-decoration: none;
        box-shadow: 0 12px 24px -6px rgba(0, 0, 0, 0.25);
        transition: all 0.2s ease;
    }

    .hm-btn-white:hover {
        background: #EFF6FF;
        transform: translateY(-2px);
    }

    .hm-btn-glass {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        height: 48px;
        padding: 0 22px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.24);
        color: #FFFFFF;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .hm-btn-glass:hover {
        background: rgba(255, 255, 255, 0.18);
    }

    /* RESPONSIVE */
    @media (max-width: 1024px) {
        .hm-hero-grid {
            grid-template-columns: 1fr;
            gap: 36px;
        }

        .hm-feat-grid,
        .hm-proj-grid,
        .hm-wf-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .hm-wf-head {
            grid-template-columns: 1fr;
            gap: 10px;
        }
    }

    @media (max-width: 680px) {
        .hm-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .hm-showcase-img {
            height: 260px;
        }

        .hm-float-top {
            right: 8px;
            top: -12px;
        }

        .hm-float-bottom {
            left: 8px;
            bottom: -14px;
        }

        .hm-feat-grid,
        .hm-proj-grid,
        .hm-wf-grid,
        .hm-testi-grid {
            grid-template-columns: 1fr;
        }

        .hm-workflow-box,
        .hm-cta-card {
            padding: 32px 22px;
            border-radius: 24px;
        }
    }

    /* Sawangun Responsive Polish */
    @media (max-width: 640px) {
        .hm-hero-actions, .hm-cta-actions { flex-direction: column !important; align-items: stretch !important; }
        .hm-hero-actions > a, .hm-cta-actions > a { width: 100% !important; justify-content: center !important; }
    }

</style>

<div class="hm-shell">
    {{-- 1. HERO --}}
    <section class="hm-hero">
        <div class="hm-wrap hm-hero-grid">
            <div>
                <span class="hm-pill">
                    <span class="hm-pill-dot"></span>
                    <span>EKOSISTEM IOT KAMPUS TERBUKA + SMART LOCKER 24/7</span>
                </span>

                <h1>Eksplorasi Proyek IoT, Pinjam Hardware Mandiri &amp; <span>Bangun Portofolio Riset</span></h1>

                <p class="hm-hero-lead">Akses ratusan modul mikrokontroler presisi, sensor terkalibrasi, dan repositori skematik open-hardware. Buka kabinet loker lab otomatis menggunakan QR Code tanpa antrean birokrasi manual.</p>

                <div class="hm-hero-actions">
                    <a href="{{ route('projects.index') }}" class="hm-btn-primary">
                        <span>Mulai Eksplorasi Proyek</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                    <a href="{{ route('borrow.index') }}" class="hm-btn-secondary">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                        <span>Lihat Cara Kerja Smart Locker</span>
                    </a>
                </div>

                <dl class="hm-stats">
                    @foreach ($stats as $s)
                        <div class="hm-stat-item">
                            <dt>{{ $s['value'] }}</dt>
                            <dd>{{ $s['label'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            <div class="hm-visual-wrap">
                <div class="hm-float-badge hm-float-top">
                    <div class="hm-float-ico" aria-hidden="true">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><path d="M14 14h3v3h-3zM18 18h3v3h-3z"/></svg>
                    </div>
                    <div>
                        <b style="color:#0F172A; display:block;">Akses 60 Detik</b>
                        <span style="color:#64748B;">Scan QR &amp; Ambil Alat</span>
                    </div>
                </div>

                <div class="hm-showcase-card">
                    <img src="https://images.unsplash.com/photo-1558002038-1055907df827?w=900" alt="Smart Locker Node" class="hm-showcase-img">
                    <div class="hm-showcase-bar">
                        <span class="hm-status-online">● CLUSTER SOLENOID 100% ONLINE</span>
                        <span>PING 12ms</span>
                    </div>
                </div>

                <div class="hm-float-badge hm-float-bottom">
                    <b style="color:#0F172A; display:block;">Loadcell Presisi</b>
                    <span style="font-family:monospace; color:#64748B; display:block; margin:2px 0;">Toleransi Berat ±0.5g</span>
                    <span style="color:#059669; font-weight:800;">✓ Auto-Verified</span>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. TELEMETRI LOKER --}}
    <section class="hm-wrap hm-telemetry-wrap">
        <div id="telemetry" class="hm-telemetry-card">
            <div class="hm-tele-head">
                <h2 class="hm-tele-title">
                    <span>Telemetri Ketersediaan Loker</span>
                    <span class="hm-live-tag">● LIVE</span>
                </h2>
                <p class="hm-tele-sub">Status kompartemen hardware terverifikasi sensor per detik ini</p>
            </div>

            <div class="hm-tele-nodes">
                @foreach ($lockers as $i => $l)
                    <div class="hm-locker-node" data-locker="{{ $i }}">
                        <div class="hm-node-top">
                            <span>{{ $l['name'] }}</span>
                            <span class="hm-node-dot"></span>
                        </div>
                        <div class="hm-node-count">
                            <strong data-ready>{{ $l['ready'] }}</strong>
                            <span>/ <span data-total>{{ $l['total'] }}</span> Kompartemen Siap</span>
                        </div>
                        <div class="hm-bar-track">
                            <div data-bar class="hm-bar-fill" style="width: {{ round($l['ready'] / max(1, $l['total']) * 100) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            <a href="{{ route('lockers.index') }}" class="hm-tele-btn">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <span>Peta Loker</span>
            </a>
        </div>
    </section>

    {{-- 3. KEUNGGULAN --}}
    <section class="hm-wrap hm-section">
        <div class="hm-sec-center">
            <span class="hm-kicker">INTELLIGENT LAB INFRASTRUCTURE</span>
            <h2 class="hm-sec-title">Mengapa Memilih IoT Project Hub?</h2>
            <p class="hm-sec-desc">Kami mereduksi birokrasi perizinan peminjaman alat laboratorium konvensional dari hitungan hari menjadi detik berkat otomasi loker terdesentralisasi dan repositori riset terverifikasi.</p>
        </div>

        <div class="hm-feat-grid">
            @foreach ($features as $f)
                <div class="hm-feat-card">
                    <div class="hm-feat-ico" aria-hidden="true">
                        <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><rect x="4" y="4" width="16" height="16" rx="3"/><rect x="9" y="9" width="6" height="6" rx="1"/><path d="M9 1v3M15 1v3M9 20v3M15 20v3M20 9h3M20 14h3M1 9h3M1 14h3"/></svg>
                    </div>
                    <h3>{{ $f['title'] }}</h3>
                    <p>{{ $f['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 4. KATALOG --}}
    <section class="hm-wrap hm-section">
        <div class="hm-cat-head">
            <div>
                <span class="hm-kicker">PROJECT MARKETPLACE <span class="hm-cat-badge">Tersedia di Kampus</span></span>
                <h2 class="hm-sec-title">Katalog Proyek &amp; Modul Unggulan</h2>
            </div>
            <a href="{{ route('projects.index') }}" class="hm-link-all">
                <span>Lihat Semua 120+ Proyek Terdaftar</span>
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div class="hm-proj-grid">
            @foreach ($projects as $project)
                @include('partials.project-card', ['project' => $project])
            @endforeach
        </div>
    </section>

    {{-- 5. WORKFLOW --}}
    <section class="hm-wrap hm-section">
        <div class="hm-workflow-box">
            <div class="hm-wf-head">
                <div>
                    <span class="hm-kicker">WORKFLOW OTOMASI LAB</span>
                    <h2>4 Langkah Mudah Meminjam Mandiri</h2>
                </div>
                <p>Sistem tersinkronisasi penuh dengan akun mahasiswa dan aplikasi web kami untuk memastikan keamanan aset riset kampus.</p>
            </div>

            <div class="hm-wf-grid">
                @foreach ($steps as $s)
                    <div class="hm-wf-card">
                        <span class="hm-wf-num">{{ $s['no'] }}</span>
                        <h3>{{ $s['title'] }}</h3>
                        <p>{{ $s['desc'] }}</p>
                        <span class="hm-wf-note">● {{ $s['note'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. TESTIMONI --}}
    <section class="hm-wrap hm-section">
        <div class="hm-sec-center">
            <span class="hm-kicker">IMPAK MAHASISWA &amp; RISET</span>
            <h2 class="hm-sec-title">Kisah Sukses Mahasiswa Periset</h2>
            <p class="hm-sec-desc">Membantu ratusan mahasiswa menyelesaikan skripsi rekayasa elektronika dan memenangkan kompetisi nasional tepat waktu.</p>
        </div>

        <div class="hm-testi-grid">
            @foreach ($testimonials as $t)
                <figure class="hm-testi-card">
                    <div class="hm-testi-stars" aria-label="Rating 5 dari 5">★★★★★</div>
                    <blockquote>“{{ $t['quote'] }}”</blockquote>
                    <figcaption class="hm-testi-author">
                        <span class="hm-testi-avatar">{{ substr($t['name'], 0, 1) }}</span>
                        <div>
                            <b>{{ $t['name'] }}</b>
                            <span>{{ $t['role'] }}</span>
                        </div>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </section>

    {{-- 7. CTA --}}
    <section class="hm-wrap hm-cta-section">
        <div class="hm-cta-card">
            <div class="hm-cta-inner">
                <span class="hm-cta-pill">AKSES TERBUKA CIVITAS AKADEMIK</span>
                <h2>Punya Ide Riset IoT atau Butuh Hardware untuk Tugas Akhir?</h2>
                <p>Daftarkan akun mahasiswa Anda sekarang menggunakan akun akademik kampus dan nikmati akses instan ke seluruh ekosistem laboratorium smart locker tanpa biaya tambahan.</p>

                <div class="hm-cta-btns">
                    <a href="{{ route('register') }}" class="hm-btn-white">
                        <span>Daftar Akun Mahasiswa (Gratis)</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                    <a href="{{ route('login') }}" class="hm-btn-glass">
                        <span>Masuk ke Akun</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
// Polling telemetri loker tiap 5 detik
async function refreshLockers() {
    try {
        const res = await fetch('{{ route('lockers.status') }}', {headers: {'Accept': 'application/json'}});
        const data = await res.json();
        data.lockers.forEach((l, i) => {
            const el = document.querySelector(`[data-locker="${i}"]`);
            if (!el) return;
            el.querySelector('[data-ready]').textContent = l.ready;
            el.querySelector('[data-total]').textContent = l.total;
            el.querySelector('[data-bar]').style.width = l.percent + '%';
        });
    } catch (e) { /* abaikan */ }
}
setInterval(refreshLockers, 5000);
</script>
@endpush