@extends('layouts.app')

@section('title', 'Masuk — IoT Project Hub')

@section('content')
<style>
    /* ================= MODERN & UNIFIED LOGIN PAGE ================= */
    .auth-shell {
        --au-primary: #2563EB;
        --au-primary-dark: #1D4ED8;
        --au-accent: #0EA5E9;
        --au-ink: #0F172A;
        --au-muted: #64748B;
        --au-border: #E2E8F0;
        --au-bg: #F8FAFC;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        min-height: calc(100vh - 72px);
        background:
            radial-gradient(circle at 12% 14%, rgba(37, 99, 235, 0.11), transparent 42%),
            radial-gradient(circle at 88% 84%, rgba(14, 165, 233, 0.10), transparent 44%),
            var(--au-bg);
        padding: 28px 24px 48px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        color: var(--au-ink);
    }

    .auth-wrapper {
        max-width: 1140px;
        width: 100%;
        margin: 0 auto;
    }

    /* Top Bar */
    .auth-topbar {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 22px;
    }

    .auth-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 16px;
        border-radius: 12px;
        background: #FFFFFF;
        border: 1px solid var(--au-border);
        color: var(--au-ink);
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
        transition: all 0.2s ease;
    }

    .auth-back-btn:hover {
        border-color: #93C5FD;
        color: var(--au-primary);
        background: #EFF6FF;
        transform: translateX(-2px);
    }

    .auth-top-badges {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }

    .auth-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 14px;
        border-radius: 999px;
        background: #FFFFFF;
        border: 1px solid #DBEAFE;
        color: var(--au-primary);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.05em;
    }

    .auth-pill-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #10B981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.22);
        animation: auPulse 2s infinite;
    }

    @keyframes auPulse {
        0%, 100% { transform: scale(0.95); opacity: 0.9; }
        50% { transform: scale(1.22); opacity: 1; }
    }

    /* Main 2-Column Card */
    .auth-card {
        display: grid;
        grid-template-columns: 1.02fr 1fr;
        background: #FFFFFF;
        border: 1px solid var(--au-border);
        border-radius: 30px;
        overflow: hidden;
        box-shadow: 0 24px 60px -18px rgba(15, 23, 42, 0.14);
    }

    /* Left Showcase Panel */
    .auth-showcase {
        position: relative;
        overflow: hidden;
        background: linear-gradient(155deg, #091126 0%, #132554 55%, #1E3A8A 100%);
        padding: 40px 38px;
        color: #FFFFFF;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .auth-showcase::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(147, 197, 253, 0.16) 1.2px, transparent 1.2px);
        background-size: 22px 22px;
        pointer-events: none;
    }

    .auth-showcase::after {
        content: "";
        position: absolute;
        width: 320px;
        height: 320px;
        right: -90px;
        bottom: -90px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(14, 165, 233, 0.28), transparent 70%);
        pointer-events: none;
    }

    .auth-showcase-inner {
        position: relative;
        z-index: 2;
    }

    .auth-node-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 24px;
    }

    .auth-node-chip {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 5px 12px;
        border-radius: 8px;
        background: rgba(56, 189, 248, 0.16);
        border: 1px solid rgba(56, 189, 248, 0.35);
        color: #7DD3FC;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.06em;
    }

    .auth-node-id {
        font-size: 11.5px;
        font-weight: 600;
        color: #94A3B8;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    }

    .auth-showcase h1 {
        font-size: clamp(1.85rem, 2.8vw, 2.35rem);
        font-weight: 800;
        line-height: 1.18;
        letter-spacing: -0.025em;
        margin: 0 0 12px;
        color: #FFFFFF;
    }

    .auth-showcase h1 span {
        background: linear-gradient(120deg, #60A5FA 0%, #38BDF8 50%, #34D399 100%);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .auth-showcase-desc {
        font-size: 14px;
        line-height: 1.65;
        color: #CBD5E1;
        margin: 0 0 24px;
    }

    /* Hardware Telemetry Visual Box */
    .auth-hw-box {
        background: rgba(15, 23, 42, 0.65);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(96, 165, 250, 0.28);
        border-radius: 20px;
        padding: 18px 20px;
        margin-bottom: 24px;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08);
    }

    .auth-hw-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 14px;
    }

    .auth-hw-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.05em;
        color: #6EE7B7;
    }

    .auth-hw-proto {
        font-size: 11px;
        font-weight: 700;
        color: #93C5FD;
        background: rgba(37, 99, 235, 0.25);
        padding: 3px 9px;
        border-radius: 6px;
    }

    .auth-hw-chip-row {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 12px 14px;
        border-radius: 14px;
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.22), rgba(14, 165, 233, 0.12));
        border: 1px solid rgba(125, 211, 252, 0.25);
    }

    .auth-mcu-icon {
        width: 46px;
        height: 46px;
        border-radius: 13px;
        background: #2563EB;
        color: #FFFFFF;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.45);
    }

    .auth-hw-chip-row strong {
        display: block;
        font-size: 13.5px;
        font-weight: 800;
        color: #FFFFFF;
        margin-bottom: 2px;
    }

    .auth-hw-chip-row small {
        display: block;
        font-size: 12px;
        color: #94A3B8;
    }

    /* Feature List */
    .auth-features {
        display: grid;
        gap: 11px;
    }

    .auth-feat-item {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 12px 14px;
        border-radius: 15px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.09);
        transition: all 0.22s ease;
    }

    .auth-feat-item:hover {
        background: rgba(255, 255, 255, 0.09);
        border-color: rgba(96, 165, 250, 0.35);
        transform: translateX(4px);
    }

    .auth-feat-ico {
        width: 36px;
        height: 36px;
        border-radius: 11px;
        background: rgba(56, 189, 248, 0.16);
        color: #7DD3FC;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .auth-feat-item strong {
        display: block;
        font-size: 13.5px;
        font-weight: 700;
        color: #F8FAFC;
        margin-bottom: 1px;
    }

    .auth-feat-item small {
        display: block;
        font-size: 12px;
        color: #94A3B8;
    }

    .auth-showcase-foot {
        position: relative;
        z-index: 2;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 20px;
        margin-top: 24px;
        border-top: 1px solid rgba(255, 255, 255, 0.12);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.05em;
        color: #94A3B8;
    }

    /* Right Form Panel */
    .auth-form-panel {
        padding: 42px 44px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        background: #FFFFFF;
    }

    .auth-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.07em;
        color: var(--au-primary);
        margin-bottom: 8px;
    }

    .auth-eyebrow i {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--au-primary);
    }

    .auth-form-panel h2 {
        font-size: 1.75rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--au-ink);
        margin: 0 0 6px;
    }

    .auth-subtitle {
        font-size: 14px;
        color: var(--au-muted);
        margin: 0 0 22px;
    }

    /* SSO Card */
    .auth-sso-box {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 13px 16px;
        border-radius: 16px;
        background: #F8FAFC;
        border: 1px solid var(--au-border);
        margin-bottom: 20px;
    }

    .auth-sso-logo {
        width: 38px;
        height: 38px;
        border-radius: 11px;
        background: linear-gradient(135deg, #2563EB, #0EA5E9);
        color: #FFFFFF;
        font-size: 15px;
        font-weight: 800;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .auth-sso-box strong {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: var(--au-ink);
    }

    .auth-sso-box small {
        display: block;
        font-size: 11.5px;
        color: var(--au-muted);
    }

    .auth-sso-tag {
        margin-left: auto;
        padding: 4px 10px;
        border-radius: 999px;
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        color: var(--au-primary);
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: 0.04em;
    }

    /* Divider */
    .auth-divider {
        position: relative;
        text-align: center;
        margin: 0 0 20px;
    }

    .auth-divider::before {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        top: 50%;
        height: 1px;
        background: #E2E8F0;
    }

    .auth-divider span {
        position: relative;
        background: #FFFFFF;
        padding: 0 12px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.06em;
        color: #94A3B8;
    }

    /* Alerts */
    .auth-alert-success {
        padding: 12px 15px;
        border-radius: 13px;
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        color: #065F46;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 16px;
    }

    .auth-alert-error {
        padding: 12px 15px;
        border-radius: 13px;
        background: #FEF2F2;
        border: 1px solid #FECACA;
        color: #991B1B;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 16px;
    }

    .auth-alert-error p {
        margin: 0;
    }

    /* Form Fields */
    .auth-field {
        margin-bottom: 16px;
    }

    .auth-label-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 7px;
    }

    .auth-field label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: var(--au-ink);
        margin-bottom: 7px;
    }

    .auth-label-row label {
        margin-bottom: 0;
    }

    .auth-field label span {
        color: #EF4444;
    }

    .auth-forgot {
        font-size: 12.5px;
        font-weight: 700;
        color: var(--au-primary);
        text-decoration: none;
    }

    .auth-forgot:hover {
        text-decoration: underline;
    }

    .auth-input-group {
        position: relative;
        display: flex;
        align-items: center;
    }

    .auth-input-ico {
        position: absolute;
        left: 14px;
        color: #94A3B8;
        display: grid;
        place-items: center;
        pointer-events: none;
        transition: color 0.2s ease;
    }

    .auth-input-group input {
        width: 100%;
        height: 48px;
        padding: 0 44px 0 42px;
        border-radius: 14px;
        border: 1.5px solid #CBD5E1;
        background: #F8FAFC;
        font-family: inherit;
        font-size: 14px;
        font-weight: 500;
        color: var(--au-ink);
        transition: all 0.2s ease;
        outline: none;
    }

    .auth-input-group input:focus {
        background: #FFFFFF;
        border-color: var(--au-primary);
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
    }

    .auth-input-group:focus-within .auth-input-ico {
        color: var(--au-primary);
    }

    .auth-eye-btn {
        position: absolute;
        right: 12px;
        background: transparent;
        border: none;
        color: #64748B;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: grid;
        place-items: center;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .auth-eye-btn:hover {
        background: #EFF6FF;
        color: var(--au-primary);
    }

    .auth-remember {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        font-size: 13px;
        font-weight: 600;
        color: #475569;
        cursor: pointer;
        margin: 2px 0 20px;
    }

    .auth-remember input {
        width: 16px;
        height: 16px;
        accent-color: var(--au-primary);
        border-radius: 4px;
        cursor: pointer;
    }

    .auth-submit-btn {
        width: 100%;
        height: 48px;
        border: none;
        border-radius: 14px;
        background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
        color: #FFFFFF;
        font-family: inherit;
        font-size: 14.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        box-shadow: 0 12px 24px -6px rgba(37, 99, 235, 0.45);
        transition: all 0.22s ease;
    }

    .auth-submit-btn:hover {
        background: linear-gradient(135deg, #1D4ED8 0%, #0EA5E9 100%);
        transform: translateY(-2px);
        box-shadow: 0 16px 30px -6px rgba(37, 99, 235, 0.55);
    }

    .auth-register-line {
        text-align: center;
        font-size: 13.5px;
        color: var(--au-muted);
        margin: 18px 0 16px;
    }

    .auth-register-line a {
        color: var(--au-primary);
        font-weight: 700;
        text-decoration: none;
    }

    .auth-register-line a:hover {
        text-decoration: underline;
    }

    .auth-security-note {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 15px;
        border-radius: 14px;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
    }

    .auth-security-ico {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: #EFF6FF;
        color: var(--au-primary);
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .auth-security-note strong {
        display: block;
        font-size: 12.5px;
        font-weight: 700;
        color: var(--au-ink);
    }

    .auth-security-note small {
        display: block;
        font-size: 11.5px;
        color: var(--au-muted);
    }

    .auth-bottom-copy {
        text-align: center;
        font-size: 12px;
        color: #94A3B8;
        margin: 20px 0 0;
    }

    /* Responsive */
    @media (max-width: 920px) {
        .auth-shell {
            justify-content: flex-start;
            padding: 16px 14px 32px;
        }

        .auth-topbar {
            margin-bottom: 14px;
        }

        .auth-card {
            grid-template-columns: 1fr;
            border-radius: 22px;
        }

        .auth-showcase {
            display: none !important;
        }

        .auth-form-panel {
            padding: 26px 22px;
        }
    }

    @media (max-width: 520px) {
        .auth-shell {
            padding: 12px 12px 28px;
        }

        .auth-form-panel {
            padding: 22px 18px;
        }
    }

    /* Mobile Auth Layout (Compact Native-Scale Card + IoT Hub Brand, Hide Blue Showcase) */
    .auth-mobile-brand,
    .auth-mobile-tabs,
    .auth-mobile-quick-wrap,
    .auth-mobile-sec-foot {
        display: none;
    }

    @media (max-width: 900px) {
        .auth-shell {
            padding: 10px 12px 20px !important;
            min-height: 100dvh;
            align-items: flex-start !important;
            background: #f4f8ff !important;
        }

        .auth-wrapper {
            max-width: 390px !important;
            width: 100%;
            margin: 0 auto;
        }

        .auth-topbar {
            margin-bottom: 10px !important;
        }

        .auth-back-btn {
            padding: 5px 10px !important;
            font-size: 11.5px !important;
            min-height: 28px !important;
            border-radius: 9px !important;
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
            gap: 5px !important;
        }

        .auth-back-btn svg {
            width: 13px !important;
            height: 13px !important;
        }

        .auth-mobile-brand {
            display: flex !important;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 3px;
            margin-bottom: 12px;
        }

        .auth-mobile-brand-row {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
        }

        .auth-mobile-brand-row img {
            width: 26px;
            height: 26px;
            border-radius: 7px;
            object-fit: contain;
            display: block;
            box-shadow: 0 3px 8px rgba(37, 99, 235, 0.16);
        }

        .auth-mobile-brand-row strong {
            font-size: 16.5px;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: #0f172a;
            line-height: 1.15;
        }

        .auth-mobile-brand p {
            margin: 0;
            font-size: 11px;
            font-weight: 500;
            color: #64748b;
            line-height: 1.35;
        }

        .auth-showcase {
            display: none !important;
        }

        .auth-card {
            display: block !important;
            grid-template-columns: 1fr !important;
            border-radius: 15px !important;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.07) !important;
            border: 1px solid #e2e8f0 !important;
            overflow: hidden;
            background: #ffffff !important;
        }

        .auth-form-panel {
            padding: 13px 13px 14px !important;
        }

        .auth-form-panel > h2,
        .auth-form-panel > .auth-subtitle,
        .auth-desktop-sso {
            display: none !important;
        }

        .auth-mobile-tabs {
            display: grid !important;
            grid-template-columns: 1fr 1fr;
            gap: 3px;
            padding: 3px;
            background: #f1f5f9;
            border-radius: 999px;
            margin-bottom: 12px;
        }

        .auth-mtab {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 10px;
            min-height: 30px !important;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            color: #64748b;
            text-decoration: none;
        }

        .auth-mtab.is-active {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #ffffff;
            box-shadow: 0 3px 8px rgba(37, 99, 235, 0.26);
        }

        .auth-mobile-quick-wrap {
            display: block !important;
            margin-bottom: 10px;
        }

        .auth-mobile-quick-label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
        }

        .auth-mobile-quick-stack {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .auth-mobile-quick-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 6px;
        }

        .auth-mquick-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            width: 100%;
            min-height: 33px !important;
            padding: 6px 10px !important;
            border-radius: 9px;
            border: 1px solid #dbe4f0;
            background: #ffffff;
            color: #0f172a;
            font-size: 11.5px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
        }

        .auth-mquick-sso {
            background: #eff6ff;
            border-color: #bfdbfe;
            color: #1e3a8a;
        }

        .auth-mquick-u {
            width: 18px;
            height: 18px;
            border-radius: 5px;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #ffffff;
            font-size: 10px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .auth-mquick-btn img {
            width: 15px;
            height: 15px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .auth-divider {
            margin: 10px 0 !important;
        }

        .auth-divider span {
            font-size: 10.5px !important;
            text-transform: none !important;
            letter-spacing: 0 !important;
            color: #94a3b8 !important;
            font-weight: 600 !important;
        }

        .auth-field {
            margin-bottom: 9px !important;
        }

        .auth-field label {
            font-size: 11.5px !important;
            margin-bottom: 4px !important;
        }

        .auth-input-group input {
            height: 36px !important;
            min-height: 36px !important;
            font-size: 12px !important;
            padding: 0 34px 0 32px !important;
            border-radius: 9px !important;
            background: #f8fafc !important;
        }

        .auth-input-ico {
            left: 10px !important;
        }

        .auth-input-ico svg,
        .auth-eye-btn svg {
            width: 14px !important;
            height: 14px !important;
        }

        .auth-eye-btn {
            min-height: 28px !important;
            height: 28px !important;
            width: 28px !important;
            right: 6px !important;
        }

        .auth-forgot {
            font-size: 11px !important;
        }

        .auth-remember {
            margin: 4px 0 10px !important;
            font-size: 11.5px !important;
        }

        .auth-submit-btn {
            height: 36px !important;
            min-height: 36px !important;
            padding: 0 14px !important;
            font-size: 12.5px !important;
            border-radius: 10px !important;
        }

        .auth-submit-btn svg {
            width: 14px !important;
            height: 14px !important;
        }

        .auth-register-line {
            margin-top: 10px !important;
            font-size: 11.5px !important;
        }

        .auth-mobile-sec-foot {
            display: flex !important;
            align-items: center;
            justify-content: center;
            gap: 5px;
            margin-top: 10px;
            padding-top: 9px;
            border-top: 1px solid #f1f5f9;
            font-size: 10px;
            font-weight: 600;
            color: #94a3b8;
        }
    }
</style>

<section class="auth-shell">
    <div class="auth-wrapper">
        {{-- TOP BAR --}}
        <div class="auth-topbar">
            <a class="auth-back-btn" href="{{ route('home') }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                <span>Kembali ke Beranda</span>
            </a>
        </div>

        {{-- MOBILE BRAND HEADER --}}
        <div class="auth-mobile-brand">
            <div class="auth-mobile-brand-row">
                <img src="{{ asset('logo/logo-iot-hub-loker.svg') }}" alt="Logo IoT Hub" width="36" height="36">
                <strong>IoT Hub</strong>
            </div>
            <p>Platform IoT Universitas Sebelas April</p>
        </div>

        {{-- MAIN AUTH CARD --}}
        <div class="auth-card">
            {{-- LEFT PANEL: IOT SHOWCASE (Desktop Only) --}}
            <aside class="auth-showcase">
                <div class="auth-showcase-inner">
                    <h1>Eksplorasi IoT <span>dimulai dari sini.</span></h1>
                    <p class="auth-showcase-desc">Akses Smart Locker, kolaborasi riset, dan portofolio IoT kampus dalam satu portal.</p>

                    {{-- Hardware Status Visual --}}
                    <div class="auth-hw-box">
                        <div class="auth-hw-chip-row">
                            <div class="auth-mcu-icon" style="background:transparent;padding:0;border:none;overflow:hidden;">
                                <img src="{{ asset('logo/logo-iot-hub-loker.svg') }}" alt="Logo IoT Hub" width="36" height="36" style="width:100%;height:100%;object-fit:contain;display:block;border-radius:9px;">
                            </div>
                            <div>
                                <strong>IoT Project Hub — Gedung FTI</strong>
                                <small>Tiket QR • 3 Bank Loker Aktif</small>
                            </div>
                        </div>
                    </div>

                    {{-- Benefits --}}
                    <div class="auth-features">
                        <div class="auth-feat-item">
                            <div class="auth-feat-ico">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M9 3v18"/><circle cx="14.5" cy="12" r="1.5"/></svg>
                            </div>
                            <div>
                                <strong>Akses Smart Locker</strong>
                                <small>Peminjaman modul praktikum via QR.</small>
                            </div>
                        </div>

                        <div class="auth-feat-item">
                            <div class="auth-feat-ico">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            </div>
                            <div>
                                <strong>Kolaborasi &amp; Asisten AI</strong>
                                <small>Rancang skematik dan cek komponen.</small>
                            </div>
                        </div>

                        <div class="auth-feat-item">
                            <div class="auth-feat-ico">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
                            </div>
                            <div>
                                <strong>Portofolio Proyek</strong>
                                <small>Dokumentasi proyek open-hardware.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>

            {{-- RIGHT PANEL: LOGIN FORM --}}
            <section class="auth-form-panel">
                <h2>Masuk</h2>
                <p class="auth-subtitle">Masuk ke akun IoT Project Hub Anda.</p>

                @if (session('status'))
                    <div class="auth-alert-success" role="status">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div class="auth-alert-error" role="alert">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                {{-- MOBILE SEGMENTED TABS --}}
                <div class="auth-mobile-tabs" role="tablist" aria-label="Pilih Masuk atau Daftar">
                    <a href="{{ route('login') }}" class="auth-mtab is-active" aria-current="page">Masuk</a>
                    <a href="{{ route('register') }}" class="auth-mtab">Daftar</a>
                </div>

                {{-- MOBILE QUICK LOGIN ROW --}}
                <div class="auth-mobile-quick-wrap">
                    <span class="auth-mobile-quick-label">Masuk cepat dengan:</span>
                    <div class="auth-mobile-quick-stack">
                        <a class="auth-mquick-btn auth-mquick-sso auth-social" href="{{ route('sso.redirect') }}">
                            <span class="auth-mquick-u">U</span>
                            <span>SSO Universitas Sebelas April</span>
                        </a>
                        <div class="auth-mobile-quick-grid-2">
                            <a class="auth-mquick-btn auth-social" href="{{ route('google.redirect') }}">
                                @if (file_exists(public_path('logo/google.png')))<img src="{{ asset('logo/google.png') }}" alt="Google" width="15" height="15">@else <span class="auth-mquick-u">G</span> @endif
                                <span>Google</span>
                            </a>
                            <a class="auth-mquick-btn auth-social" href="{{ route('github.redirect') }}">
                                @if (file_exists(public_path('logo/github.png')))<img src="{{ asset('logo/github.png') }}" alt="GitHub" width="15" height="15">@else <span class="auth-mquick-u">GH</span> @endif
                                <span>GitHub</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="auth-desktop-sso">
                <a class="auth-sso-box auth-social" href="{{ route('sso.redirect') }}" style="text-decoration:none;color:inherit">
                    <span class="auth-sso-logo">U</span>
                    <div>
                        <strong>Masuk via SSO Universitas</strong>
                        <small>Akun kampus UNSAP</small>
                    </div>
                </a>
                <div class="sw-providers">
                    <a class="auth-sso-box auth-social" href="{{ route('google.redirect') }}" style="text-decoration:none;color:inherit">
                        @if (file_exists(public_path('logo/google.png')))<img src="{{ asset('logo/google.png') }}" alt="Logo Google" width="38" height="38" style="flex:none;object-fit:contain">@else <div class="auth-sso-logo">G</div> @endif
                        <div>
                            <strong>Masuk dengan Google</strong>
                            <small>Email kampus UNSAP</small>
                        </div>
                    </a>
                    <a class="auth-sso-box auth-social" href="{{ route('github.redirect') }}" style="text-decoration:none;color:inherit">
                        @if (file_exists(public_path('logo/github.png')))<img src="{{ asset('logo/github.png') }}" alt="Logo GitHub" width="38" height="38" style="flex:none;object-fit:contain">@else <div class="auth-sso-logo">GH</div> @endif
                        <div>
                            <strong>Masuk dengan GitHub</strong>
                            <small>Masyarakat umum</small>
                        </div>
                    </a>
                </div>
                </div>

                <div class="auth-divider"><span>atau gunakan email</span></div>
                <form method="POST" action="{{ route('login.store') }}">
                    @csrf

                    <div class="auth-field">
                        <label for="email">Email <span>*</span></label>
                        <div class="auth-input-group">
                            <span class="auth-input-ico" aria-hidden="true">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="3"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                            </span>
                            <input id="email" name="email" type="email" autocomplete="username" placeholder="Masukkan email" value="{{ old('email') }}" required>
                        </div>
                    </div>

                    <div class="auth-field">
                        <div class="auth-label-row">
                            <label for="password">Kata sandi <span>*</span></label>
                            <a class="auth-forgot" href="{{ route('password.request') }}">Lupa kata sandi?</a>
                        </div>
                        <div class="auth-input-group">
                            <span class="auth-input-ico" aria-hidden="true">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            </span>
                            <input id="password" name="password" type="password" autocomplete="current-password" placeholder="Masukkan kata sandi" required>
                            <button class="auth-eye-btn" type="button" id="toggleLoginPassword" aria-label="Tampilkan kata sandi">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                    </div>

                    <label class="auth-remember">
                        <input type="checkbox" name="remember" id="remember" value="1" @checked(old('remember'))>
                        <span>Ingat saya</span>
                    </label>

                    <button class="auth-submit-btn" type="submit">
                        <span>Masuk</span>
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </button>
                </form>

                <p class="auth-register-line">
                    Belum punya akun? <a href="{{ route('register') }}">Daftar akun baru</a>
                </p>

                <div class="auth-mobile-sec-foot">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    <span>TLS 1.3 &bull; Smart Locker API: Ready</span>
                </div>
            </section>
        </div>
    </div>
</section>

<script>
document.querySelectorAll('.auth-social').forEach(function (link) {
    link.addEventListener('click', function () {
        const url = new URL(this.href);
        url.searchParams.set('remember', document.getElementById('remember').checked ? '1' : '0');
        this.href = url;
    });
});
document.addEventListener('DOMContentLoaded', function () {
    const passInput = document.getElementById('password');
    const toggleBtn = document.getElementById('toggleLoginPassword');

    if (passInput && toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            const isHidden = passInput.type === 'password';
            passInput.type = isHidden ? 'text' : 'password';
            toggleBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            toggleBtn.innerHTML = isHidden
                ? '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>'
                : '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
        });
    }
});
</script>
@endsection