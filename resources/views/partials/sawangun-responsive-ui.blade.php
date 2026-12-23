{{-- Sawangun IoT Hub — Global Responsive, Card/Button Polish & Styled File Upload System --}}
<style id="sawangun-responsive-ui">
    :root {
        --sw-primary: #2563EB;
        --sw-primary-dark: #1D4ED8;
        --sw-primary-soft: #EFF6FF;
        --sw-accent: #0EA5E9;
        --sw-ink: #0F172A;
        --sw-slate: #334155;
        --sw-muted: #64748B;
        --sw-border: #E2E8F0;
        --sw-border-strong: #CBD5E1;
        --sw-surface: #FFFFFF;
        --sw-bg: #F8FAFC;
        --sw-success: #059669;
        --sw-success-bg: #ECFDF5;
        --sw-danger: #DC2626;
        --sw-danger-bg: #FEF2F2;
        --sw-warning: #D97706;
        --sw-warning-bg: #FFFBEB;
        --sw-radius-card: 18px;
        --sw-radius-control: 12px;
        --sw-shadow-sm: 0 6px 20px -12px rgba(15, 23, 42, 0.12);
        --sw-shadow-md: 0 18px 38px -18px rgba(37, 99, 235, 0.18);
    }

    /* ========== 1. GLOBAL SAFETY & FLUIDITY ========== */
    *, *::before, *::after {
        box-sizing: border-box;
    }

    html {
        overflow-x: clip;
        -webkit-text-size-adjust: 100%;
    }

    body {
        overflow-x: clip;
        max-width: 100%;
        min-height: 100dvh;
    }

    main {
        width: 100%;
        max-width: 100%;
        min-width: 0;
    }

    img, video, canvas, svg {
        max-width: 100%;
    }

    img {
        height: auto;
    }

    /* Prevent grid/flex children from forcing horizontal overflow */
    [class*="-grid"] > *,
    [class*="-layout"] > *,
    [class*="-row"] > *,
    [class*="-card"],
    .hub-card,
    .iot-pcard {
        min-width: 0;
    }

    /* ========== 2. STYLED FILE UPLOAD DROPZONE (THEME-MATCHED) ========== */
    .sw-fieldset {
        border: 1px solid var(--sw-border);
        border-radius: var(--sw-radius-card);
        background: linear-gradient(180deg, #FFFFFF 0%, #F8FAFC 100%);
        padding: 20px;
        margin: 0;
        min-width: 0;
        display: grid;
        gap: 16px;
        box-shadow: var(--sw-shadow-sm);
    }

    .sw-fieldset-legend {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 4px 12px;
        border-radius: 999px;
        background: var(--sw-primary-soft);
        border: 1px solid #BFDBFE;
        color: var(--sw-primary-dark);
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    .sw-upload-field {
        display: grid;
        gap: 8px;
        min-width: 0;
    }

    .sw-upload-label {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        font-size: 13.5px;
        font-weight: 700;
        color: var(--sw-ink);
    }

    .sw-upload-badge {
        display: inline-flex;
        align-items: center;
        padding: 2px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        background: #EFF6FF;
        color: #1D4ED8;
        border: 1px solid #BFDBFE;
    }

    .sw-upload-badge.is-optional {
        background: #F1F5F9;
        color: #475569;
        border-color: #E2E8F0;
    }

    .sw-upload-zone {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        gap: 10px;
        padding: 22px 18px;
        border: 1.75px dashed #93C5FD;
        border-radius: 14px;
        background: linear-gradient(180deg, #F8FAFC 0%, #EFF6FF 100%);
        color: var(--sw-slate);
        cursor: pointer;
        transition: border-color 0.2s ease, background 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
        overflow: hidden;
    }

    .sw-upload-zone:hover,
    .sw-upload-zone:focus-within,
    .sw-upload-zone.is-dragover {
        border-color: var(--sw-primary);
        background: linear-gradient(180deg, #EFF6FF 0%, #DBEAFE 100%);
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
    }

    .sw-upload-zone.has-file {
        border-style: solid;
        border-color: #34D399;
        background: linear-gradient(180deg, #FFFFFF 0%, #ECFDF5 100%);
    }

    .sw-upload-zone input[type="file"] {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
        z-index: 2;
        margin: 0;
        padding: 0;
    }

    .sw-upload-icon {
        width: 46px;
        height: 46px;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #2563EB 0%, #0EA5E9 100%);
        color: #FFFFFF;
        box-shadow: 0 10px 22px -10px rgba(37, 99, 235, 0.55);
        flex-shrink: 0;
    }

    .sw-upload-zone.has-file .sw-upload-icon {
        background: linear-gradient(135deg, #059669 0%, #10B981 100%);
        box-shadow: 0 10px 22px -10px rgba(5, 150, 105, 0.45);
    }

    .sw-upload-title {
        font-size: 14px;
        font-weight: 700;
        color: var(--sw-ink);
        line-height: 1.4;
    }

    .sw-upload-title strong {
        color: var(--sw-primary);
        text-decoration: underline;
        text-underline-offset: 2px;
    }

    .sw-upload-hint {
        font-size: 12px;
        color: var(--sw-muted);
        line-height: 1.45;
        max-width: 44ch;
    }

    .sw-upload-meta {
        display: none;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        width: 100%;
        padding: 10px 12px;
        border-radius: 12px;
        background: #FFFFFF;
        border: 1px solid #A7F3D0;
        text-align: left;
        position: relative;
        z-index: 3;
    }

    .sw-upload-zone.has-file .sw-upload-meta {
        display: flex;
    }

    .sw-upload-thumb {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        object-fit: cover;
        border: 1px solid var(--sw-border);
        flex-shrink: 0;
        display: none;
    }

    .sw-upload-thumb.is-visible {
        display: block;
    }

    .sw-upload-fileinfo {
        min-width: 0;
        flex: 1;
    }

    .sw-upload-filename {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: var(--sw-ink);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .sw-upload-filesize {
        display: block;
        font-size: 11.5px;
        color: var(--sw-success);
        font-weight: 600;
    }

    .sw-upload-clear {
        position: relative;
        z-index: 4;
        border: 1px solid #FECACA;
        background: #FEF2F2;
        color: #B91C1C;
        border-radius: 8px;
        padding: 6px 10px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        flex-shrink: 0;
        transition: background 0.15s ease;
    }

    .sw-upload-clear:hover {
        background: #FEE2E2;
    }

    .sw-privacy-note {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        padding: 11px 13px;
        border-radius: 12px;
        background: #F1F5F9;
        border: 1px solid #E2E8F0;
        font-size: 12px;
        color: #475569;
        line-height: 1.5;
    }

    .sw-privacy-note svg {
        flex-shrink: 0;
        color: var(--sw-primary);
        margin-top: 1px;
    }

    /* Fallback polish for any remaining raw file input */
    input[type="file"]:not(.sw-upload-native) {
        max-width: 100%;
        font-family: inherit;
        font-size: 13px;
        color: var(--sw-slate);
    }

    /* ========== 3. HUB PAGES (PROPOSALS, GUIDE, FEEDBACK, INLINE FORMS) ========== */
    .hub-page {
        width: 100%;
        max-width: 1180px;
        margin: 0 auto;
        padding: clamp(20px, 3vw, 36px) clamp(16px, 3vw, 28px) 64px;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        color: var(--sw-ink);
    }

    .hub-hero {
        background: linear-gradient(135deg, #0F172A 0%, #1E3A8A 62%, #0284C7 100%);
        color: #FFFFFF;
        border-radius: 22px;
        padding: clamp(22px, 3.2vw, 34px);
        margin-bottom: 24px;
        box-shadow: 0 20px 42px -24px rgba(15, 23, 42, 0.45);
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
    }

    .hub-hero-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.22);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .hub-hero h1 {
        margin: 0 0 6px;
        font-size: clamp(22px, 3vw, 30px);
        font-weight: 800;
        letter-spacing: -0.02em;
        line-height: 1.2;
        color: #FFFFFF;
    }

    .hub-hero p {
        margin: 0;
        color: rgba(226, 232, 240, 0.92);
        font-size: 14px;
        line-height: 1.6;
        max-width: 62ch;
    }

    .hub-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.35fr) minmax(0, 0.95fr);
        gap: 22px;
        align-items: start;
    }

    .hub-stack {
        display: grid;
        gap: 20px;
        min-width: 0;
    }

    .hub-card {
        background: var(--sw-surface);
        border: 1px solid var(--sw-border);
        border-radius: var(--sw-radius-card);
        padding: clamp(18px, 2.5vw, 26px);
        box-shadow: var(--sw-shadow-sm);
        display: grid;
        gap: 14px;
        min-width: 0;
    }

    .hub-card h2 {
        margin: 0;
        font-size: 18px;
        font-weight: 800;
        color: var(--sw-ink);
        letter-spacing: -0.01em;
    }

    .hub-card p {
        margin: 0;
        font-size: 14px;
        line-height: 1.65;
        color: var(--sw-slate);
    }

    .hub-card a {
        color: var(--sw-primary);
        font-weight: 600;
        text-decoration: none;
    }

    .hub-card a:hover {
        text-decoration: underline;
    }

    .hub-field {
        display: grid;
        gap: 6px;
        min-width: 0;
    }

    .hub-field-row {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .hub-field > span,
    .hub-card label {
        font-size: 13px;
        font-weight: 700;
        color: var(--sw-ink);
        display: grid;
        gap: 6px;
    }

    .hub-card input:not([type="file"]):not([type="checkbox"]):not([type="radio"]),
    .hub-card select,
    .hub-card textarea {
        width: 100%;
        min-width: 0;
        padding: 11px 14px;
        border: 1.5px solid var(--sw-border-strong);
        border-radius: var(--sw-radius-control);
        background: #FFFFFF;
        color: var(--sw-ink);
        font-family: inherit;
        font-size: 14px;
        line-height: 1.45;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .hub-card input:focus,
    .hub-card select:focus,
    .hub-card textarea:focus {
        outline: none;
        border-color: var(--sw-primary);
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.14);
    }

    .hub-btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 20px;
        min-height: 44px;
        border: none;
        border-radius: var(--sw-radius-control);
        background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
        color: #FFFFFF;
        font-family: inherit;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 10px 22px -12px rgba(37, 99, 235, 0.7);
        transition: transform 0.18s ease, box-shadow 0.18s ease, filter 0.18s ease;
    }

    .hub-btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 14px 26px -12px rgba(37, 99, 235, 0.8);
        filter: brightness(1.04);
    }

    .hub-alert {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px 16px;
        border-radius: 14px;
        margin-bottom: 18px;
        font-size: 13.5px;
        line-height: 1.5;
        font-weight: 600;
    }

    .hub-alert.is-success {
        background: var(--sw-success-bg);
        border: 1px solid #A7F3D0;
        color: #065F46;
    }

    .hub-alert.is-error {
        background: var(--sw-danger-bg);
        border: 1px solid #FECACA;
        color: #991B1B;
    }

    .hub-proposal-item {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 13px 15px;
        border-radius: 14px;
        background: #F8FAFC;
        border: 1px solid var(--sw-border);
    }

    .hub-proposal-item strong {
        font-size: 14px;
        color: var(--sw-ink);
        word-break: break-word;
    }

    .hub-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 11px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
        white-space: nowrap;
    }

    .hub-status-pill.is-pending { background: #FFFBEB; color: #B45309; border: 1px solid #FDE68A; }
    .hub-status-pill.is-published { background: #ECFDF5; color: #047857; border: 1px solid #A7F3D0; }
    .hub-status-pill.is-rejected { background: #FEF2F2; color: #B91C1C; border: 1px solid #FECACA; }

    .hub-guide-grid {
        display: grid;
        gap: 18px;
    }

    .hub-guide-list {
        margin: 0;
        padding: 0;
        list-style: none;
        display: grid;
        gap: 12px;
        counter-reset: guide-step;
    }

    .hub-guide-list li {
        counter-increment: guide-step;
        display: grid;
        grid-template-columns: 30px minmax(0, 1fr);
        gap: 12px;
        align-items: start;
        font-size: 14px;
        line-height: 1.65;
        color: var(--sw-slate);
    }

    .hub-guide-list li::before {
        content: counter(guide-step);
        width: 28px;
        height: 28px;
        border-radius: 9px;
        background: var(--sw-primary-soft);
        border: 1px solid #BFDBFE;
        color: var(--sw-primary-dark);
        font-size: 12px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-top: 2px;
    }

    /* Inline Extension & Waitlist Cards */
    .sw-inline-panel {
        margin-top: 18px;
        display: grid;
        gap: 12px;
        min-width: 0;
    }

    .sw-inline-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
    }

    .sw-details-card {
        border: 1px solid var(--sw-border);
        border-radius: 14px;
        background: #F8FAFC;
        padding: 14px 16px;
        transition: border-color 0.2s ease, background 0.2s ease;
    }

    .sw-details-card[open] {
        background: #FFFFFF;
        border-color: #93C5FD;
        box-shadow: var(--sw-shadow-sm);
    }

    .sw-details-card > summary {
        list-style: none;
        cursor: pointer;
        font-weight: 700;
        font-size: 14px;
        color: var(--sw-primary-dark);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .sw-details-card > summary::-webkit-details-marker {
        display: none;
    }

    .sw-details-form {
        margin-top: 14px;
        padding-top: 14px;
        border-top: 1px solid var(--sw-border);
        display: grid;
        gap: 12px;
    }

    .sw-details-form label {
        display: grid;
        gap: 6px;
        font-size: 13px;
        font-weight: 700;
        color: var(--sw-ink);
    }

    .sw-details-form input,
    .sw-details-form select,
    .sw-details-form textarea {
        width: 100%;
        padding: 10px 12px;
        border: 1.5px solid var(--sw-border-strong);
        border-radius: 10px;
        background: #FFFFFF;
        color: var(--sw-ink);
        font: inherit;
        font-size: 13.5px;
    }

    .sw-details-form input:focus,
    .sw-details-form select:focus,
    .sw-details-form textarea:focus {
        outline: none;
        border-color: var(--sw-primary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
    }

    /* ========== 4. RESPONSIVE TABLES & BUTTON WRAPPING ========== */
    .pdt-table-wrap,
    .table-wrap,
    .table-responsive {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    /* Ensure action bars and button groups wrap cleanly on laptop & mobile */
    .gh-nav-actions,
    .db-cta,
    .db-head,
    .chk-addr-actions,
    .chk-item-controls,
    .chk-pills,
    .bp-actions,
    .pdt-actions,
    .pdt-hero-actions,
    .lst-actions,
    .ret-actions,
    .ret-cam-actions,
    .cat-actions,
    .cat-tabs,
    .pr-actions,
    .hm-hero-actions,
    .ab-hero-actions,
    .up-actions {
        flex-wrap: wrap;
    }

    /* Responsive grid helper for auth/register inline 2-col row */
    .rg-inline-two {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    /* ========== 5. LAPTOP BREAKPOINT (<= 1280px & <= 1024px) ========== */
    @media (max-width: 1280px) {
        .gh-nav-inner {
            gap: 12px;
        }
        .gh-nav-links {
            gap: 4px;
        }
        .gh-nav-links > a,
        .gh-dropdown-trigger {
            font-size: 13.5px;
            padding-inline: 10px;
        }
        .chk-grid {
            gap: 18px;
        }
        .db-grid {
            gap: 16px;
        }
    }

    @media (max-width: 1024px) {
        .hub-layout {
            grid-template-columns: 1fr;
        }

        /* Dashboard & Checkout laptop/tablet stacking */
        .db-grid,
        .chk-grid {
            grid-template-columns: 1fr !important;
        }

        .db-glance {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        }

        .chk-form-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        }

        /* Navbar dropdown safe positioning */
        .gh-dropdown-menu {
            max-width: calc(100vw - 24px);
        }
    }

    /* ========== 6. TABLET & MOBILE BREAKPOINT (<= 768px) ========== */
    @media (max-width: 768px) {
        .hub-page {
            padding: 16px 14px 48px;
        }

        .hub-field-row {
            grid-template-columns: 1fr;
        }

        .chk-form-grid {
            grid-template-columns: 1fr !important;
        }

        .chk-item-row {
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 12px !important;
        }

        .chk-item-right {
            width: 100% !important;
            justify-content: space-between !important;
            align-items: center !important;
            flex-wrap: wrap !important;
        }

        .chk-add-row {
            flex-direction: column !important;
            align-items: stretch !important;
        }

        .chk-add-row > * {
            width: 100% !important;
        }

        .nt-head {
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 12px !important;
        }

        .nt-clear {
            width: 100%;
            justify-content: center;
        }

        .db-hero {
            padding: 20px 18px !important;
        }

        .db-card-foot,
        .db-row {
            flex-wrap: wrap !important;
            gap: 10px !important;
        }

        /* Prevent card footers and button bars from overflowing */
        .iot-pcard-footer,
        .iot-pcard-actions,
        .bp-card-footer,
        .pdt-action-row,
        .ret-cam-actions {
            flex-wrap: wrap !important;
            gap: 8px !important;
        }
    }

    /* ========== 7. MOBILE PHONE BREAKPOINT (<= 640px) ========== */
    @media (max-width: 640px) {
        .db-glance {
            grid-template-columns: 1fr !important;
        }

        .sw-fieldset {
            padding: 15px 14px;
            border-radius: 14px;
        }

        .sw-upload-zone {
            padding: 18px 14px;
        }

        .sw-upload-meta {
            flex-wrap: wrap;
        }

        .sw-upload-clear {
            width: 100%;
            text-align: center;
        }

        /* Tap-friendly full-width primary action buttons on mobile */
        .hub-btn-primary,
        .chk-pay-submit,
        .chk-add-btn,
        .sw-inline-actions > form,
        .sw-inline-actions > form > button,
        .sw-inline-actions > details,
        .sw-details-form button[type="submit"] {
            width: 100%;
        }

        /* Cards padding optimization on small screens */
        .hub-card,
        .chk-card,
        .db-panel,
        .db-card {
            border-radius: 16px;
        }

        /* Keep inline stats and pills from breaking layout */
        .hs-stat {
            font-size: 11.5px;
        }
    }

    /* ========== 8. SMALL PHONE BREAKPOINT (<= 480px) ========== */
    @media (max-width: 480px) {
        .rg-inline-two {
            grid-template-columns: 1fr;
        }

        .hub-hero {
            padding: 18px 16px;
            border-radius: 16px;
        }

        .sw-upload-title {
            font-size: 13px;
        }

        .sw-upload-hint {
            font-size: 11.5px;
        }
    }
</style>

<script id="sawangun-upload-enhancer">
(function () {
    function formatBytes(bytes) {
        if (!bytes) return '0 B';
        const units = ['B', 'KB', 'MB', 'GB'];
        const i = Math.min(units.length - 1, Math.floor(Math.log(bytes) / Math.log(1024)));
        return (bytes / Math.pow(1024, i)).toFixed(i === 0 ? 0 : 1) + ' ' + units[i];
    }

    function initUploadZones() {
        document.querySelectorAll('[data-sw-upload]').forEach(function (zone) {
            if (zone.dataset.swInit === '1') return;
            zone.dataset.swInit = '1';

            const input = zone.querySelector('input[type="file"]');
            const nameEl = zone.querySelector('[data-sw-filename]');
            const sizeEl = zone.querySelector('[data-sw-filesize]');
            const thumbEl = zone.querySelector('[data-sw-thumb]');
            const clearBtn = zone.querySelector('[data-sw-clear]');
            if (!input) return;

            function sync() {
                const file = input.files && input.files[0];
                if (!file) {
                    zone.classList.remove('has-file');
                    if (nameEl) nameEl.textContent = '';
                    if (sizeEl) sizeEl.textContent = '';
                    if (thumbEl) {
                        thumbEl.classList.remove('is-visible');
                        thumbEl.removeAttribute('src');
                    }
                    return;
                }
                zone.classList.add('has-file');
                if (nameEl) nameEl.textContent = file.name;
                if (sizeEl) sizeEl.textContent = formatBytes(file.size) + ' • Siap diunggah';
                if (thumbEl) {
                    if (file.type && file.type.startsWith('image/')) {
                        thumbEl.src = URL.createObjectURL(file);
                        thumbEl.classList.add('is-visible');
                    } else {
                        thumbEl.classList.remove('is-visible');
                        thumbEl.removeAttribute('src');
                    }
                }
            }

            input.addEventListener('change', sync);

            ['dragenter', 'dragover'].forEach(function (ev) {
                zone.addEventListener(ev, function (e) {
                    e.preventDefault();
                    zone.classList.add('is-dragover');
                });
            });
            ['dragleave', 'drop'].forEach(function (ev) {
                zone.addEventListener(ev, function () {
                    zone.classList.remove('is-dragover');
                });
            });

            if (clearBtn) {
                clearBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    input.value = '';
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                });
            }

            sync();
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initUploadZones);
    } else {
        initUploadZones();
    }
})();
</script>
