@extends('layouts.app')

@section('title', 'Daftar Akun — IoT Project Hub')

@section('content')
<style>
    /* ================= MODERN & UNIFIED REGISTER PAGE ================= */
    .reg-shell {
        --rg-primary: #2563EB;
        --rg-primary-dark: #1D4ED8;
        --rg-accent: #0EA5E9;
        --rg-ink: #0F172A;
        --rg-muted: #64748B;
        --rg-border: #E2E8F0;
        --rg-bg: #F8FAFC;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        min-height: calc(100vh - 72px);
        background:
            radial-gradient(circle at 12% 14%, rgba(37, 99, 235, 0.11), transparent 42%),
            radial-gradient(circle at 88% 84%, rgba(14, 165, 233, 0.10), transparent 44%),
            var(--rg-bg);
        padding: 28px 24px 52px;
        color: var(--rg-ink);
    }

    .reg-wrapper {
        max-width: 1220px;
        width: 100%;
        margin: 0 auto;
    }

    /* Top Bar */
    .reg-topbar {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 22px;
    }

    .reg-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 16px;
        border-radius: 12px;
        background: #FFFFFF;
        border: 1px solid var(--rg-border);
        color: var(--rg-ink);
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
        transition: all 0.2s ease;
    }

    .reg-back-btn:hover {
        border-color: #93C5FD;
        color: var(--rg-primary);
        background: #EFF6FF;
        transform: translateX(-2px);
    }

    .reg-top-badges {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }

    .reg-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 14px;
        border-radius: 999px;
        background: #FFFFFF;
        border: 1px solid #DBEAFE;
        color: var(--rg-primary);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.05em;
    }

    .reg-pill-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #10B981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.22);
        animation: rgPulse 2s infinite;
    }

    @keyframes rgPulse {
        0%, 100% { transform: scale(0.95); opacity: 0.9; }
        50% { transform: scale(1.22); opacity: 1; }
    }

    /* Main 2-Column Layout */
    .reg-card {
        display: grid;
        grid-template-columns: 0.88fr 1.18fr;
        background: #FFFFFF;
        border: 1px solid var(--rg-border);
        border-radius: 30px;
        overflow: hidden;
        box-shadow: 0 24px 60px -18px rgba(15, 23, 42, 0.14);
    }

    /* Left Showcase Panel */
    .reg-showcase {
        position: relative;
        overflow: hidden;
        background: linear-gradient(155deg, #091126 0%, #132554 55%, #1E3A8A 100%);
        padding: 40px 36px;
        color: #FFFFFF;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .reg-showcase::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(147, 197, 253, 0.16) 1.2px, transparent 1.2px);
        background-size: 22px 22px;
        pointer-events: none;
    }

    .reg-showcase::after {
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

    .reg-showcase-inner {
        position: relative;
        z-index: 2;
    }

    .reg-node-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 22px;
    }

    .reg-node-chip {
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

    .reg-node-id {
        font-size: 11.5px;
        font-weight: 600;
        color: #94A3B8;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    }

    .reg-showcase h2 {
        font-size: clamp(1.75rem, 2.6vw, 2.2rem);
        font-weight: 800;
        line-height: 1.2;
        letter-spacing: -0.025em;
        margin: 0 0 12px;
        color: #FFFFFF;
    }

    .reg-showcase h2 span {
        background: linear-gradient(120deg, #60A5FA 0%, #38BDF8 50%, #34D399 100%);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .reg-showcase-desc {
        font-size: 13.8px;
        line-height: 1.65;
        color: #CBD5E1;
        margin: 0 0 22px;
    }

    /* Lab Photo Card */
    .reg-photo-card {
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid rgba(125, 211, 252, 0.28);
        margin-bottom: 22px;
        height: 175px;
        background: #0F172A;
    }

    .reg-photo-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0.85;
        display: block;
    }

    .reg-photo-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(9, 17, 38, 0.12) 25%, rgba(9, 17, 38, 0.88) 100%);
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        padding: 14px 16px;
    }

    .reg-photo-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 11.5px;
        font-weight: 700;
        color: #6EE7B7;
    }

    .reg-photo-tag {
        font-size: 11px;
        font-weight: 700;
        color: #93C5FD;
        background: rgba(37, 99, 235, 0.35);
        border: 1px solid rgba(147, 197, 253, 0.3);
        padding: 3px 9px;
        border-radius: 7px;
    }

    /* Feature List */
    .reg-features {
        display: grid;
        gap: 11px;
    }

    .reg-feat-item {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 13px 14px;
        border-radius: 15px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.09);
        transition: all 0.22s ease;
    }

    .reg-feat-item:hover {
        background: rgba(255, 255, 255, 0.09);
        border-color: rgba(96, 165, 250, 0.35);
        transform: translateX(4px);
    }

    .reg-feat-ico {
        width: 36px;
        height: 36px;
        border-radius: 11px;
        background: rgba(56, 189, 248, 0.16);
        color: #7DD3FC;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .reg-feat-item strong {
        display: block;
        font-size: 13.5px;
        font-weight: 700;
        color: #F8FAFC;
        margin-bottom: 2px;
    }

    .reg-feat-item p {
        font-size: 12px;
        line-height: 1.5;
        color: #94A3B8;
        margin: 0;
    }

    .reg-showcase-foot {
        position: relative;
        z-index: 2;
        padding: 13px 16px;
        margin-top: 22px;
        border-radius: 14px;
        background: rgba(15, 23, 42, 0.55);
        border: 1px solid rgba(255, 255, 255, 0.1);
        font-size: 12px;
        color: #CBD5E1;
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .reg-showcase-foot strong {
        color: #7DD3FC;
    }

    /* Right Form Panel */
    .reg-form-panel {
        padding: 38px 42px;
        background: #FFFFFF;
    }

    .reg-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.07em;
        color: var(--rg-primary);
        margin-bottom: 8px;
    }

    .reg-eyebrow i {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--rg-primary);
    }

    .reg-form-panel h1 {
        font-size: 1.7rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--rg-ink);
        margin: 0 0 6px;
    }

    .reg-subtitle {
        font-size: 13.8px;
        line-height: 1.6;
        color: var(--rg-muted);
        margin: 0 0 20px;
    }

    /* Kotak Civitas Kampus */
    .reg-campus-box {
        padding: 16px 18px;
        border-radius: 18px;
        background: linear-gradient(135deg, #EFF6FF 0%, #F0F9FF 100%);
        border: 1px solid #BFDBFE;
        margin-bottom: 18px;
    }

    .reg-campus-head {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        margin-bottom: 14px;
    }

    .reg-campus-ico {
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

    .reg-campus-head strong {
        display: block;
        font-size: 13.5px;
        font-weight: 800;
        color: var(--rg-ink);
        margin-bottom: 3px;
    }

    .reg-campus-head small {
        display: block;
        font-size: 12px;
        line-height: 1.55;
        color: #475569;
    }

    .reg-campus-head small b {
        color: var(--rg-primary-dark);
        font-weight: 700;
    }

    .reg-campus-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        min-height: 46px;
        border-radius: 13px;
        background: #FFFFFF;
        border: 1.5px solid #93C5FD;
        color: var(--rg-primary-dark);
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .reg-campus-btn:hover {
        background: var(--rg-primary);
        border-color: var(--rg-primary);
        color: #FFFFFF;
    }

    /* Divider */
    .reg-divider {
        position: relative;
        text-align: center;
        margin: 0 0 20px;
    }

    .reg-divider::before {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        top: 50%;
        height: 1px;
        background: #E2E8F0;
    }

    .reg-divider span {
        position: relative;
        background: #FFFFFF;
        padding: 0 12px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.06em;
        color: #94A3B8;
    }

    /* Grid Fields */
    .reg-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px 16px;
        margin-bottom: 18px;
    }

    .reg-field {
        display: flex;
        flex-direction: column;
    }

    .reg-field.full {
        grid-column: 1 / -1;
    }

    .reg-field label {
        font-size: 12.5px;
        font-weight: 700;
        color: var(--rg-ink);
        margin-bottom: 6px;
    }

    .reg-field label b {
        color: #EF4444;
    }

    .reg-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .reg-input-ico {
        position: absolute;
        left: 13px;
        color: #94A3B8;
        display: grid;
        place-items: center;
        pointer-events: none;
        transition: color 0.2s ease;
    }

    .reg-input-wrap input,
    .reg-input-wrap select {
        width: 100%;
        height: 45px;
        padding: 0 38px 0 39px;
        border-radius: 13px;
        border: 1.5px solid #CBD5E1;
        background: #F8FAFC;
        font-family: inherit;
        font-size: 13.5px;
        font-weight: 500;
        color: var(--rg-ink);
        outline: none;
        transition: all 0.2s ease;
        appearance: none;
        -webkit-appearance: none;
    }

    .reg-input-wrap select {
        cursor: pointer;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2364748B' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 13px center;
    }

    .reg-input-wrap input:focus,
    .reg-input-wrap select:focus {
        background-color: #FFFFFF;
        border-color: var(--rg-primary);
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
    }

    .reg-input-wrap:focus-within .reg-input-ico {
        color: var(--rg-primary);
    }

    .reg-eye-btn {
        position: absolute;
        right: 10px;
        background: transparent;
        border: none;
        color: #64748B;
        width: 30px;
        height: 30px;
        border-radius: 8px;
        display: grid;
        place-items: center;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .reg-eye-btn:hover {
        background: #EFF6FF;
        color: var(--rg-primary);
    }

    .reg-hint {
        font-size: 11.5px;
        color: var(--rg-muted);
        margin-top: 5px;
    }

    .reg-error {
        font-size: 11.5px;
        font-weight: 600;
        color: #DC2626;
        margin-top: 5px;
    }

    .reg-valid {
        font-size: 11.5px;
        font-weight: 600;
        color: #059669;
        margin-top: 5px;
    }

    /* Terms */
    .reg-terms {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 12.5px;
        line-height: 1.55;
        color: #475569;
        margin-bottom: 18px;
        cursor: pointer;
    }

    .reg-terms input {
        width: 16px;
        height: 16px;
        margin-top: 2px;
        accent-color: var(--rg-primary);
        flex-shrink: 0;
        cursor: pointer;
    }

    .reg-terms a {
        color: var(--rg-primary);
        font-weight: 700;
        text-decoration: none;
    }

    .reg-terms a:hover {
        text-decoration: underline;
    }

    /* Submit Button */
    .reg-submit-btn {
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
        gap: 9px;
        cursor: pointer;
        box-shadow: 0 12px 24px -6px rgba(37, 99, 235, 0.45);
        transition: all 0.22s ease;
    }

    .reg-submit-btn:hover {
        background: linear-gradient(135deg, #1D4ED8 0%, #0EA5E9 100%);
        transform: translateY(-2px);
        box-shadow: 0 16px 30px -6px rgba(37, 99, 235, 0.55);
    }

    .reg-login-line {
        text-align: center;
        font-size: 13.5px;
        color: var(--rg-muted);
        margin: 18px 0 16px;
    }

    .reg-login-line a {
        color: var(--rg-primary);
        font-weight: 700;
        text-decoration: none;
    }

    .reg-login-line a:hover {
        text-decoration: underline;
    }

    .reg-card-foot {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        padding-top: 14px;
        border-top: 1px solid #F1F5F9;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.05em;
        color: #94A3B8;
    }

    .reg-bottom-footer {
        max-width: 1220px;
        margin: 18px auto 0;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        font-size: 12px;
        color: #94A3B8;
    }

    .reg-bottom-footer a {
        color: #64748B;
        font-weight: 600;
        text-decoration: none;
        margin-left: 14px;
    }

    .reg-bottom-footer a:hover {
        color: var(--rg-primary);
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .reg-card {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 640px) {
        .reg-shell {
            padding: 20px 16px 36px;
        }

        .reg-form-panel {
            padding: 28px 20px;
        }

        .reg-showcase {
            padding: 28px 22px;
        }

        .reg-grid {
            grid-template-columns: 1fr;
        }
    }

    /* Mobile Register Layout (Compact Native-Scale Card + IoT Hub Brand, Hide Blue Showcase) */
    .reg-mobile-brand,
    .reg-mobile-tabs,
    .reg-mobile-quick-wrap {
        display: none;
    }

    @media (max-width: 900px) {
        .reg-shell {
            padding: 10px 12px 20px !important;
            background: #f4f8ff !important;
        }

        .reg-wrapper {
            max-width: 390px !important;
            width: 100%;
            margin: 0 auto;
        }

        .reg-topbar {
            margin-bottom: 10px !important;
        }

        .reg-top-badges,
        .reg-showcase,
        .reg-bottom-footer,
        .reg-eyebrow,
        .reg-form-panel > h1,
        .reg-form-panel > .reg-subtitle,
        .reg-campus-box,
        .reg-social-divider,
        .reg-social-grid {
            display: none !important;
        }

        .reg-back-btn {
            padding: 5px 10px !important;
            font-size: 11.5px !important;
            min-height: 28px !important;
            border-radius: 9px !important;
            background: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
            gap: 5px !important;
        }

        .reg-back-btn svg {
            width: 13px !important;
            height: 13px !important;
        }

        .reg-mobile-brand {
            display: flex !important;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 3px;
            margin-bottom: 12px;
        }

        .reg-mobile-brand-row {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
        }

        .reg-mobile-brand-row img {
            width: 26px;
            height: 26px;
            border-radius: 7px;
            object-fit: contain;
            display: block;
            box-shadow: 0 3px 8px rgba(37, 99, 235, 0.16);
        }

        .reg-mobile-brand-row strong {
            font-size: 16.5px;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: #0f172a;
            line-height: 1.15;
        }

        .reg-mobile-brand p {
            margin: 0;
            font-size: 11px;
            font-weight: 500;
            color: #64748b;
            line-height: 1.35;
        }

        .reg-card {
            display: block !important;
            grid-template-columns: 1fr !important;
            border-radius: 15px !important;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.07) !important;
            border: 1px solid #e2e8f0 !important;
            overflow: hidden;
            background: #ffffff !important;
        }

        .reg-form-panel {
            padding: 13px 13px 14px !important;
        }

        .reg-mobile-tabs {
            display: grid !important;
            grid-template-columns: 1fr 1fr;
            gap: 3px;
            padding: 3px;
            background: #f1f5f9;
            border-radius: 999px;
            margin-bottom: 12px;
        }

        .reg-mtab {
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

        .reg-mtab.is-active {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #ffffff;
            box-shadow: 0 3px 8px rgba(37, 99, 235, 0.26);
        }

        .reg-mobile-quick-wrap {
            display: block !important;
            margin-bottom: 10px;
        }

        .reg-mobile-quick-label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
        }

        .reg-mobile-quick-stack {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .reg-mobile-quick-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 6px;
        }

        .reg-mquick-btn {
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

        .reg-mquick-sso {
            background: #eff6ff;
            border-color: #bfdbfe;
            color: #1e3a8a;
        }

        .reg-mquick-u {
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

        .reg-mquick-btn img {
            width: 15px;
            height: 15px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .reg-divider {
            margin: 10px 0 !important;
        }

        .reg-divider span {
            font-size: 10px !important;
            letter-spacing: 0.02em !important;
            color: #94a3b8 !important;
            font-weight: 600 !important;
        }

        .reg-grid {
            gap: 8px !important;
        }

        .reg-field label {
            font-size: 11.5px !important;
            margin-bottom: 4px !important;
        }

        .reg-input-wrap input {
            height: 36px !important;
            min-height: 36px !important;
            font-size: 12px !important;
            padding: 0 34px 0 32px !important;
            border-radius: 9px !important;
            background: #f8fafc !important;
        }

        .reg-input-ico {
            left: 10px !important;
        }

        .reg-input-ico svg,
        .reg-eye-btn svg {
            width: 14px !important;
            height: 14px !important;
        }

        .reg-eye-btn {
            min-height: 28px !important;
            height: 28px !important;
            width: 28px !important;
            right: 6px !important;
        }

        .sw-phone-group {
            border-radius: 9px !important;
            height: 36px !important;
        }

        .sw-phone-prefix {
            padding: 0 10px !important;
            font-size: 12px !important;
        }

        .sw-phone-group input[type="tel"],
        .sw-phone-group input {
            height: 34px !important;
            min-height: 34px !important;
            padding: 0 10px !important;
            font-size: 12px !important;
        }

        .reg-hint {
            font-size: 10px !important;
            margin-top: 3px !important;
        }

        .reg-terms {
            font-size: 10.5px !important;
            line-height: 1.4 !important;
            margin: 9px 0 11px !important;
        }

        .reg-submit-btn {
            height: 36px !important;
            min-height: 36px !important;
            padding: 0 14px !important;
            font-size: 12.5px !important;
            border-radius: 10px !important;
        }

        .reg-submit-btn svg {
            width: 14px !important;
            height: 14px !important;
        }

        .reg-login-line {
            margin-top: 10px !important;
            font-size: 11.5px !important;
        }

        .reg-card-foot {
            margin-top: 10px !important;
            padding-top: 9px !important;
            font-size: 9.5px !important;
            justify-content: center !important;
            gap: 8px !important;
        }
    }
</style>

<section class="reg-shell">
    <div class="reg-wrapper">
        {{-- TOP BAR --}}
        <div class="reg-topbar">
            <a href="{{ route('home') }}" class="reg-back-btn">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                <span>Kembali ke Beranda</span>
            </a>

            <div class="reg-top-badges">
                <span class="reg-pill">
                    <span class="reg-pill-dot"></span>
                    <span>REGISTRASI EKOSISTEM PERANGKAT KERAS KAMPUS</span>
                </span>
                <span class="reg-pill" style="color:#475569; border-color:#E2E8F0;">
                    FTI UNSAP · Node Online (v2.8.4)
                </span>
            </div>
        </div>

        {{-- MOBILE BRAND HEADER --}}
        <div class="reg-mobile-brand">
            <div class="reg-mobile-brand-row">
                <img src="{{ asset('logo/logo-iot-hub-loker.svg') }}" alt="Logo IoT Hub" width="36" height="36">
                <strong>IoT Hub</strong>
            </div>
            <p>Platform IoT Universitas Sebelas April</p>
        </div>

        {{-- MAIN REGISTER CARD --}}
        <div class="reg-card">
            {{-- LEFT PANEL: LAB INFRASTRUCTURE SHOWCASE --}}
            <aside class="reg-showcase">
                <div class="reg-showcase-inner">
                    <div class="reg-node-meta">
                        <span class="reg-node-chip">NEXUS NODE · UNSAP</span>
                        <span class="reg-node-id">SEC-ID: FT-LAB-{{ date('Y') }}</span>
                    </div>

                    <h2>Infrastruktur Lab IoT <span>dalam Genggaman</span></h2>
                    <p class="reg-showcase-desc">Akses cepat instrumen riset, peminjaman modul mikrokontroler real-time di Smart Locker, dan kolaborasi repositori open-hardware lintas program studi.</p>

                    <div class="reg-photo-card">
                        <img src="https://images.unsplash.com/photo-1581092921461-eab62e97a780?auto=format&fit=crop&w=900&q=85" alt="Mahasiswa bekerja dengan perangkat elektronik" loading="lazy">
                        <div class="reg-photo-overlay">
                            <span class="reg-photo-status">● Smart Locker Active: 24 Unit</span>
                            <span class="reg-photo-tag">ESP32 / LoRaWAN</span>
                        </div>
                    </div>

                    <div class="reg-features">
                        <div class="reg-feat-item">
                            <div class="reg-feat-ico">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M9 3v18"/><circle cx="14.5" cy="12" r="1.5"/></svg>
                            </div>
                            <div>
                                <strong>Akses Terjadwal Smart Locker</strong>
                                <p>Ajukan peminjaman mikrokontroler &amp; sensor dari dashboard, lalu ambil di loker dengan verifikasi QR petugas lab.</p>
                            </div>
                        </div>

                        <div class="reg-feat-item">
                            <div class="reg-feat-ico">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
                            </div>
                            <div>
                                <strong>Asisten AI &amp; Komponen Terkurasi</strong>
                                <p>Konsultasikan rancangan skematik dengan Asisten AI dan pilih kit praktikum teruji standar laboratorium.</p>
                            </div>
                        </div>

                        <div class="reg-feat-item">
                            <div class="reg-feat-ico">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
                            </div>
                            <div>
                                <strong>Portofolio Riset Terindeks</strong>
                                <p>Publikasikan prototipe tugas akhir Anda, bagikan skematik open-hardware, dan bangun portofolio kampus.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="reg-showcase-foot">
                    <span>●</span>
                    <span>Terintegrasi dengan Ekosistem Akademik <strong>FTI UNSAP.</strong></span>
                </div>
            </aside>

            {{-- RIGHT PANEL: REGISTRATION FORM --}}
            <div class="reg-form-panel">
                {{-- MOBILE SEGMENTED TABS --}}
                <div class="reg-mobile-tabs" role="tablist" aria-label="Pilih Masuk atau Daftar">
                    <a href="{{ route('login') }}" class="reg-mtab">Masuk</a>
                    <a href="{{ route('register') }}" class="reg-mtab is-active" aria-current="page">Daftar</a>
                </div>

                {{-- MOBILE QUICK REGISTER ROW --}}
                <div class="reg-mobile-quick-wrap">
                    <span class="reg-mobile-quick-label">Daftar cepat dengan:</span>
                    <div class="reg-mobile-quick-stack">
                        <a class="reg-mquick-btn reg-mquick-sso" href="{{ route('sso.redirect') }}">
                            <span class="reg-mquick-u">U</span>
                            <span>SSO Universitas Sebelas April</span>
                        </a>
                        <div class="reg-mobile-quick-grid-2">
                            <a class="reg-mquick-btn" href="{{ route('google.redirect') }}">
                                @if (file_exists(public_path('logo/google.png')))<img src="{{ asset('logo/google.png') }}" alt="Google" width="15" height="15">@else <span class="reg-mquick-u">G</span> @endif
                                <span>Google</span>
                            </a>
                            <a class="reg-mquick-btn" href="{{ route('github.redirect') }}">
                                @if (file_exists(public_path('logo/github.png')))<img src="{{ asset('logo/github.png') }}" alt="GitHub" width="15" height="15">@else <span class="reg-mquick-u">GH</span> @endif
                                <span>GitHub</span>
                            </a>
                        </div>
                    </div>
                </div>

                <span class="reg-eyebrow"><i></i> PENDAFTARAN PENGGUNA UMUM</span>
                <h1>Buat Akun Pengguna Umum</h1>
                <p class="reg-subtitle">Akun umum bisa melihat proyek, memakai Asisten AI, dan membeli komponen. Peminjaman Smart Locker khusus civitas UNSAP.</p>

                <div class="reg-campus-box">
                    <div class="reg-campus-head">
                        <div class="reg-campus-ico">U</div>
                        <div>
                            <strong>Mahasiswa &amp; dosen UNSAP?</strong>
                            <small>Tidak perlu mengisi formulir. Masuk dengan Google memakai email kampus: <b>@student.unsap.ac.id</b> (mahasiswa) atau <b>@unsap.ac.id</b> (dosen).</small>
                        </div>
                    </div>
                    <a href="{{ route('sso.redirect') }}" class="reg-campus-btn">
                        <img src="{{ asset('logo/google.png') }}" alt="" width="20" height="20" style="object-fit:contain">
                        <span>Masuk dengan Google Kampus</span>
                    </a>
                </div>

                <div class="reg-divider"><span>ATAU DAFTAR SEBAGAI PENGGUNA UMUM</span></div>

                <form method="POST" action="{{ route('register.store') }}" class="signup-form">
                    @csrf

                    <div class="reg-grid">
                        {{-- Nama Lengkap --}}
                        <div class="reg-field">
                            <label for="name">Nama Lengkap <b>*</b></label>
                            <div class="reg-input-wrap">
                                <span class="reg-input-ico" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                </span>
                                <input id="name" name="name" type="text" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required autocomplete="name">
                            </div>
                            @error('name')<small class="reg-error">{{ $message }}</small>@enderror
                        </div>

                        {{-- Email --}}
                        <div class="reg-field">
                            <label for="email">Email <b>*</b></label>
                            <div class="reg-input-wrap">
                                <span class="reg-input-ico" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="3"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                                </span>
                                <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="Masukkan email" required autocomplete="email">
                            </div>
                            @error('email')<small class="reg-error">{{ $message }}</small>@enderror
                        </div>

                        {{-- WhatsApp --}}
                        <div class="reg-field">
                            <label for="phone">Nomor WhatsApp Aktif <b>*</b></label>
                            <div class="sw-phone-group">
                                <span class="sw-phone-prefix">+62</span>
                                <input id="phone" name="phone" type="tel" inputmode="numeric" value="{{ old('phone') }}" placeholder="81234567890" data-phone-62 required autocomplete="tel">
                            </div>
                            <small class="reg-hint">Masukkan mulai dari angka 8 (contoh: 81234567890).</small>
                            @error('phone')<small class="reg-error">{{ $message }}</small>@enderror
                        </div>

                        {{-- Kata Sandi --}}
                        <div class="reg-field">
                            <label for="password">Kata Sandi <b>*</b></label>
                            <div class="reg-input-wrap">
                                <span class="reg-input-ico" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                </span>
                                <input id="password" name="password" type="password" placeholder="Minimal 8 karakter" required autocomplete="new-password">
                                <button class="reg-eye-btn password-toggle" type="button" data-target="password" aria-label="Tampilkan kata sandi">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>
                            <small id="password-hint" class="reg-hint" aria-live="polite">Minimal 8 karakter.</small>
                            @error('password')<small class="reg-error">{{ $message }}</small>@enderror
                        </div>

                        {{-- Konfirmasi Kata Sandi --}}
                        <div class="reg-field full">
                            <label for="password_confirmation">Konfirmasi Kata Sandi <b>*</b></label>
                            <div class="reg-input-wrap">
                                <span class="reg-input-ico" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                                </span>
                                <input id="password_confirmation" name="password_confirmation" type="password" placeholder="Ulangi kata sandi yang sama" required autocomplete="new-password">
                                <button class="reg-eye-btn password-toggle" type="button" data-target="password_confirmation" aria-label="Tampilkan konfirmasi kata sandi">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>
                            <small id="password-confirmation-hint" class="reg-hint" aria-live="polite">Masukkan ulang kata sandi yang sama.</small>
                        </div>
                    </div>

                    {{-- Persetujuan --}}
                    <label class="reg-terms">
                        <input type="checkbox" name="terms" value="1" required>
                        <span>Saya menyetujui <a href="{{ Route::has('service.info') ? route('service.info') . '#peminjaman' : '#terms' }}">Ketentuan Peminjaman Hardware Smart Locker</a>, Standar Lisensi Open-Hardware (OSHWA), dan <a href="{{ Route::has('service.info') ? route('service.info') . '#data' : '#privacy' }}">Kebijakan Privasi Kampus</a>.</span>
                    </label>
                    @error('terms')<small class="reg-error" style="display:block; margin:-10px 0 14px;">{{ $message }}</small>@enderror

                    <button class="reg-submit-btn" type="submit">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                        <span>Daftar &amp; Masuk Sekarang</span>
                    </button>
                </form>

                <div class="reg-social-divider"><span>Atau daftar cepat dengan</span></div>
                <div class="rg-inline-two reg-social-grid">
                    <a href="{{ route('google.redirect') }}" class="reg-social-btn">
                        <img src="{{ asset('logo/google.png') }}" alt="" width="19" height="19">
                        <span>Google</span>
                    </a>
                    <a href="{{ route('github.redirect') }}" class="reg-social-btn">
                        <img src="{{ asset('logo/github.png') }}" alt="" width="19" height="19">
                        <span>GitHub</span>
                    </a>
                </div>

                <p class="reg-login-line">
                    Sudah memiliki akun terdaftar? <a href="{{ route('login') }}">Masuk ke Akun Anda</a>
                </p>

                <div class="reg-card-foot">
                    <span>TLS 1.3 · 256-BIT ENCRYPTION</span>
                    <span>SMART LOCKER API: READY</span>
                </div>
            </div>
        </div>

        <div class="reg-bottom-footer">
            <span>© {{ date('Y') }} IoT Project Hub — Sawangun Digital. Platform Kolaborasi &amp; Peminjaman Hardware Mahasiswa.</span>
            <div>
                <a href="{{ Route::has('service.info') ? route('service.info') . '#data' : '#privacy' }}">Privasi</a>
                <a href="{{ Route::has('service.info') ? route('service.info') . '#peminjaman' : '#terms' }}">Ketentuan</a>
            </div>
        </div>
    </div>
</section>

<script>
const passwordInput = document.getElementById('password');
const confirmationInput = document.getElementById('password_confirmation');
const passwordHint = document.getElementById('password-hint');
const confirmationHint = document.getElementById('password-confirmation-hint');
const registerForm = document.querySelector('.signup-form');

function validatePasswords() {
    const password = passwordInput.value;
    const confirmation = confirmationInput.value;
    const longEnough = password.length >= 8;

    passwordInput.setCustomValidity(password && !longEnough ? 'Kata sandi minimal 8 karakter.' : '');
    passwordHint.textContent = password && !longEnough
        ? 'Kata sandi masih kurang dari 8 karakter.'
        : (longEnough ? '✓ Panjang kata sandi sudah cukup.' : 'Minimal 8 karakter.');
    passwordHint.className = password && !longEnough
        ? 'reg-error'
        : (longEnough ? 'reg-valid' : 'reg-hint');

    const matches = confirmation.length > 0 && password === confirmation;
    confirmationInput.setCustomValidity(confirmation && !matches ? 'Konfirmasi kata sandi tidak cocok.' : '');
    confirmationHint.textContent = !confirmation
        ? 'Masukkan ulang kata sandi yang sama.'
        : (matches ? '✓ Kata sandi cocok.' : 'Kata sandi belum cocok.');
    confirmationHint.className = !confirmation
        ? 'reg-hint'
        : (matches ? 'reg-valid' : 'reg-error');
}

passwordInput.addEventListener('input', validatePasswords);
confirmationInput.addEventListener('input', validatePasswords);
registerForm.addEventListener('submit', event => {
    validatePasswords();
    if (!registerForm.checkValidity()) {
        event.preventDefault();
        registerForm.reportValidity();
    }
});

document.querySelectorAll('.password-toggle').forEach(button => {
    button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.target);
        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        button.innerHTML = isHidden
            ? '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>'
            : '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
    });
});
</script>
@endsection