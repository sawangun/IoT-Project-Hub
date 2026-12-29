{{-- Sawangun IoT Hub — Global Responsive System, Navbar Polish, Modern Upload, Custom Dropdown & Calendar UI --}}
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
        --sw-shadow-md: 0 18px 38px -18px rgba(15, 23, 42, 0.22);
    }

    /* ========== 1. GLOBAL SAFETY & ANTI-OVERFLOW ========== */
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

    /* Prevent any grid/flex child or card from forcing uneven widths or horizontal overflow */
    [class*="-grid"] > *,
    [class*="-layout"] > *,
    [class*="-row"] > *,
    [class*="-card"],
    [class*="-panel"],
    .hub-card,
    .iot-pcard,
    .project-item-card,
    .catalog-item-card,
    .horizontal-filter-card,
    .featured-kit-banner {
        min-width: 0;
        max-width: 100%;
    }

    .project-item-card h3,
    .catalog-item-card h3,
    .sp-card h3,
    .bp-loan-card h3,
    .bp-unit-card h3,
    .hp-card h3,
    .la-profile-row strong,
    .hub-card h2,
    .hub-card p {
        overflow-wrap: anywhere;
        word-break: break-word;
    }

    /* ========== 2. NAVBAR ICON SPACING, PROPORTIONS & NO RED BADGE ON LOVE ========== */
    .gh-navbar .gh-nav-actions {
        display: flex !important;
        align-items: center !important;
        gap: 10px !important;
        flex-wrap: nowrap !important;
        flex-shrink: 0;
    }

    /* Hilangkan badge merah pada ikon love/proyek disimpan */
    .gh-navbar .nav-love-link .nav-saved-badge,
    .gh-navbar .nav-love-link [data-saved-total] {
        display: none !important;
    }

    /* Ukuran tombol ikon love & lonceng lebih proporsional dan rapi */
    .gh-navbar .gh-icon-btn,
    .gh-navbar .nav-love-link,
    .gh-navbar .nav-bell-link {
        position: relative !important;
        width: 36px !important;
        height: 36px !important;
        min-width: 36px !important;
        padding: 0 !important;
        border-radius: 10px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        border: 1px solid #E2E8F0 !important;
        background: #F8FAFC !important;
        color: #334155 !important;
        flex-shrink: 0 !important;
        transition: background 0.18s ease, border-color 0.18s ease, color 0.18s ease, transform 0.15s ease !important;
    }

    .gh-navbar .gh-icon-btn:hover {
        background: #EFF6FF !important;
        border-color: #BFDBFE !important;
        color: #1D4ED8 !important;
    }

    .gh-navbar .nav-love-link.active {
        background: #FEF2F2 !important;
        border-color: #FECACA !important;
        color: #E11D48 !important;
    }

    .gh-navbar .nav-bell-link.active {
        background: #EFF6FF !important;
        border-color: #93C5FD !important;
        color: #1D4ED8 !important;
    }

    .gh-navbar .gh-icon-btn svg {
        width: 17px !important;
        height: 17px !important;
        flex-shrink: 0;
    }

    /* Badge notifikasi lonceng tetap rapi & tidak kebesaran */
    .gh-navbar .nav-bell-badge {
        position: absolute !important;
        top: -4px !important;
        right: -4px !important;
        min-width: 17px !important;
        height: 17px !important;
        padding: 0 4px !important;
        border-radius: 999px !important;
        background: #EF4444 !important;
        color: #FFFFFF !important;
        border: 2px solid #FFFFFF !important;
        font-size: 9.5px !important;
        font-weight: 800 !important;
        line-height: 1 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        box-shadow: 0 2px 6px rgba(239, 68, 68, 0.35);
    }

    /* Jarak & proporsi profil agar tidak dempet dengan ikon lonceng & love */
    .gh-navbar .gh-profile-wrap {
        margin-left: 4px !important;
        flex-shrink: 0 !important;
    }

    .gh-navbar .gh-profile-trigger {
        height: 38px !important;
        padding: 3px 10px 3px 4px !important;
        gap: 8px !important;
        border-radius: 999px !important;
        border: 1px solid #E2E8F0 !important;
        background: #FFFFFF !important;
        display: inline-flex !important;
        align-items: center !important;
        transition: border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease !important;
    }

    .gh-navbar .gh-profile-trigger:hover {
        border-color: #CBD5E1 !important;
        background: #F8FAFC !important;
        box-shadow: 0 4px 12px -6px rgba(15, 23, 42, 0.16);
    }

    .gh-navbar .gh-profile-avatar {
        width: 30px !important;
        height: 30px !important;
        min-width: 30px !important;
        border-radius: 999px !important;
        font-size: 12px !important;
        font-weight: 800 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        flex-shrink: 0 !important;
    }

    .gh-navbar .gh-profile-info {
        display: flex !important;
        flex-direction: column !important;
        text-align: left !important;
        line-height: 1.15 !important;
    }

    .gh-navbar .gh-profile-info strong {
        font-size: 12.5px !important;
        font-weight: 700 !important;
        color: #0F172A !important;
    }

    .gh-navbar .gh-profile-info small {
        font-size: 10.5px !important;
        color: #64748B !important;
    }

    .gh-navbar .gh-nav-toggle {
        width: 36px !important;
        height: 36px !important;
        min-width: 36px !important;
        border-radius: 10px !important;
        margin-left: 4px !important;
        flex-shrink: 0 !important;
    }

    /* ========== 3. MODERN FILE UPLOAD DROPZONE (ZERO OFFSET) ========== */
    .sw-upload-card {
        border: 1px solid var(--sw-border);
        border-radius: 16px;
        background: #FFFFFF;
        padding: 18px;
        margin: 0;
        min-width: 0;
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 14px;
        box-shadow: var(--sw-shadow-sm);
    }

    .sw-upload-card-head {
        display: flex;
        align-items: center;
        gap: 11px;
        padding-bottom: 12px;
        border-bottom: 1px solid #F1F5F9;
    }

    .sw-upload-card-ico {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        color: var(--sw-primary);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .sw-upload-card-title {
        display: flex;
        flex-direction: column;
        gap: 2px;
        min-width: 0;
    }

    .sw-upload-card-title strong {
        font-size: 13.5px;
        font-weight: 800;
        color: var(--sw-ink);
        line-height: 1.3;
    }

    .sw-upload-card-title small {
        font-size: 11.5px;
        color: var(--sw-muted);
        line-height: 1.35;
    }

    .sw-upload-field {
        display: flex;
        flex-direction: column;
        gap: 7px;
        min-width: 0;
        width: 100%;
    }

    .sw-upload-label {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        font-size: 13px;
        font-weight: 700;
        color: var(--sw-ink);
    }

    .sw-upload-badge {
        display: inline-flex;
        align-items: center;
        padding: 2px 9px;
        border-radius: 999px;
        font-size: 10.5px;
        font-weight: 700;
        background: #EFF6FF;
        color: #1D4ED8;
        border: 1px solid #BFDBFE;
        white-space: nowrap;
    }

    .sw-upload-badge.is-optional {
        background: #F1F5F9;
        color: #475569;
        border-color: #E2E8F0;
    }

    .sw-upload-zone {
        position: relative !important;
        display: block !important;
        width: 100% !important;
        padding: 16px 14px !important;
        margin: 0 !important;
        border: 1.5px dashed #93C5FD !important;
        border-radius: 14px !important;
        background: #F8FAFC !important;
        color: var(--sw-slate) !important;
        cursor: pointer;
        transition: border-color 0.2s ease, background 0.2s ease, box-shadow 0.2s ease !important;
        overflow: hidden !important;
    }

    .sw-upload-zone:hover,
    .sw-upload-zone:focus-within,
    .sw-upload-zone.is-dragover {
        border-color: var(--sw-primary) !important;
        background: #EFF6FF !important;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12) !important;
    }

    .sw-upload-zone.has-file {
        border-style: solid !important;
        border-color: #34D399 !important;
        background: #F0FDF4 !important;
        padding: 12px !important;
    }

    /* Strict isolation so page-level input rules never offset or show raw browser file control */
    .sw-upload-zone input[type="file"],
    .sw-upload-zone input[type="file"].sw-upload-native {
        position: absolute !important;
        inset: 0 !important;
        top: 0 !important;
        left: 0 !important;
        width: 100% !important;
        height: 100% !important;
        min-height: 0 !important;
        opacity: 0 !important;
        margin: 0 !important;
        padding: 0 !important;
        border: 0 !important;
        background: transparent !important;
        cursor: pointer !important;
        z-index: 2 !important;
    }

    .sw-upload-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        gap: 8px;
        pointer-events: none;
    }

    .sw-upload-zone.has-file .sw-upload-empty {
        display: none;
    }

    .sw-upload-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #DBEAFE;
        color: var(--sw-primary);
        flex-shrink: 0;
        transition: transform 0.18s ease, background 0.18s ease;
    }

    .sw-upload-zone:hover .sw-upload-icon {
        transform: translateY(-1px);
        background: #BFDBFE;
    }

    .sw-upload-copy {
        display: flex;
        flex-direction: column;
        gap: 3px;
        align-items: center;
        min-width: 0;
        max-width: 100%;
    }

    .sw-upload-title {
        font-size: 13px;
        font-weight: 600;
        color: var(--sw-ink);
        line-height: 1.4;
    }

    .sw-upload-title strong {
        color: var(--sw-primary);
        font-weight: 700;
    }

    .sw-upload-hint {
        font-size: 11.5px;
        color: var(--sw-muted);
        line-height: 1.45;
        max-width: 38ch;
    }

    .sw-upload-meta {
        display: none;
        align-items: center;
        gap: 10px;
        width: 100%;
        padding: 8px 10px;
        border-radius: 10px;
        background: #FFFFFF;
        border: 1px solid #A7F3D0;
        text-align: left;
        position: relative;
        z-index: 3;
        min-width: 0;
    }

    .sw-upload-zone.has-file .sw-upload-meta {
        display: flex;
    }

    .sw-upload-thumb {
        width: 42px;
        height: 42px;
        border-radius: 8px;
        object-fit: cover;
        border: 1px solid var(--sw-border);
        flex-shrink: 0;
        display: none;
    }

    .sw-upload-thumb.is-visible {
        display: block;
    }

    .sw-upload-fileicon {
        width: 42px;
        height: 42px;
        border-radius: 8px;
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        color: var(--sw-success);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .sw-upload-fileicon.is-hidden {
        display: none;
    }

    .sw-upload-fileinfo {
        min-width: 0;
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .sw-upload-filename {
        display: block;
        font-size: 12.5px;
        font-weight: 700;
        color: var(--sw-ink);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .sw-upload-filesize {
        display: block;
        font-size: 11px;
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
        font-size: 11.5px;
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
        gap: 8px;
        padding: 10px 12px;
        border-radius: 10px;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        font-size: 11.5px;
        color: #475569;
        line-height: 1.5;
    }

    .sw-privacy-note svg {
        flex-shrink: 0;
        color: var(--sw-primary);
        margin-top: 2px;
    }

    /* ========== 4. CUSTOM DROPDOWN UI (SwSelect) ========== */
    .sw-select-native {
        position: absolute !important;
        opacity: 0 !important;
        pointer-events: none !important;
        width: 1px !important;
        height: 1px !important;
        margin: 0 !important;
        padding: 0 !important;
        border: 0 !important;
        overflow: hidden !important;
        clip: rect(0 0 0 0) !important;
    }

    .sw-select {
        position: relative;
        width: 100%;
        min-width: 0;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    .sw-select.is-inline {
        width: auto;
        min-width: 190px;
    }

    .sw-select-trigger {
        width: 100%;
        min-height: 42px;
        padding: 9px 13px;
        border: 1.5px solid var(--sw-border-strong);
        border-radius: var(--sw-radius-control);
        background: #FFFFFF;
        color: var(--sw-ink);
        font-family: inherit;
        font-size: 13.5px;
        font-weight: 600;
        line-height: 1.35;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        cursor: pointer;
        text-align: left;
        transition: border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
    }

    .sw-select.is-inline .sw-select-trigger {
        min-height: 38px;
        padding: 7px 12px;
        font-size: 13px;
        border-radius: 10px;
        background: #F8FAFC;
    }

    .sw-select-trigger:hover:not(:disabled) {
        border-color: #94A3B8;
        background: #FFFFFF;
    }

    .sw-select.is-open .sw-select-trigger,
    .sw-select-trigger:focus-visible {
        outline: none;
        border-color: var(--sw-primary);
        background: #FFFFFF;
        box-shadow: 0 0 0 3.5px rgba(37, 99, 235, 0.14);
    }

    .sw-select-trigger:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        background: #F1F5F9;
    }

    .sw-select-label {
        flex: 1;
        min-width: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .sw-select-label.is-placeholder {
        color: var(--sw-muted);
        font-weight: 500;
    }

    .sw-select-chevron {
        width: 16px;
        height: 16px;
        color: var(--sw-muted);
        flex-shrink: 0;
        transition: transform 0.2s ease, color 0.18s ease;
    }

    .sw-select.is-open .sw-select-chevron {
        transform: rotate(180deg);
        color: var(--sw-primary);
    }

    .sw-select-menu {
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        right: 0;
        min-width: 200px;
        background: #FFFFFF;
        border: 1px solid var(--sw-border);
        border-radius: 14px;
        box-shadow: 0 18px 40px -12px rgba(15, 23, 42, 0.2), 0 4px 12px -4px rgba(15, 23, 42, 0.08);
        padding: 6px;
        z-index: 1200;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-6px) scale(0.985);
        transition: opacity 0.16s ease, transform 0.16s ease, visibility 0.16s ease;
    }

    .sw-select.is-open .sw-select-menu {
        opacity: 1;
        visibility: visible;
        transform: translateY(0) scale(1);
    }

    .sw-select.is-up .sw-select-menu {
        top: auto;
        bottom: calc(100% + 6px);
        transform: translateY(6px) scale(0.985);
    }

    .sw-select.is-open.is-up .sw-select-menu {
        transform: translateY(0) scale(1);
    }

    .sw-select-search-wrap {
        padding: 2px 2px 6px;
        border-bottom: 1px solid #F1F5F9;
        margin-bottom: 4px;
    }

    .sw-select-search {
        width: 100%;
        padding: 8px 10px;
        border: 1px solid var(--sw-border);
        border-radius: 9px;
        font-family: inherit;
        font-size: 12.5px;
        color: var(--sw-ink);
        background: #F8FAFC;
        outline: none;
    }

    .sw-select-search:focus {
        border-color: var(--sw-primary);
        background: #FFFFFF;
    }

    .sw-select-options {
        max-height: 240px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        gap: 2px;
        scrollbar-width: thin;
    }

    .sw-select-option {
        width: 100%;
        border: 0;
        background: transparent;
        color: var(--sw-slate);
        font-family: inherit;
        font-size: 13px;
        font-weight: 500;
        line-height: 1.4;
        padding: 9px 10px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        text-align: left;
        cursor: pointer;
        transition: background 0.12s ease, color 0.12s ease;
    }

    .sw-select-option:hover:not(:disabled),
    .sw-select-option.is-focused:not(:disabled) {
        background: #F1F5F9;
        color: var(--sw-ink);
    }

    .sw-select-option.is-selected {
        background: #EFF6FF;
        color: var(--sw-primary-dark);
        font-weight: 700;
    }

    .sw-select-option:disabled {
        opacity: 0.45;
        cursor: not-allowed;
    }

    .sw-select-check {
        width: 15px;
        height: 15px;
        color: var(--sw-primary);
        flex-shrink: 0;
        opacity: 0;
    }

    .sw-select-option.is-selected .sw-select-check {
        opacity: 1;
    }

    .sw-select-empty {
        padding: 12px 10px;
        text-align: center;
        font-size: 12.5px;
        color: var(--sw-muted);
    }

    /* ========== 5. CUSTOM CALENDAR / DATE PICKER UI (SwDatePicker) ========== */
    .sw-date-native {
        position: absolute !important;
        opacity: 0 !important;
        pointer-events: none !important;
        width: 1px !important;
        height: 1px !important;
        margin: 0 !important;
        padding: 0 !important;
        border: 0 !important;
        overflow: hidden !important;
    }

    .sw-date {
        position: relative;
        width: 100%;
        min-width: 0;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    .sw-date-trigger {
        width: 100%;
        min-height: 44px;
        padding: 10px 13px;
        border: 1.5px solid var(--sw-border-strong);
        border-radius: var(--sw-radius-control);
        background: #FFFFFF;
        color: var(--sw-ink);
        font-family: inherit;
        font-size: 13.5px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        text-align: left;
        transition: border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .sw-date-trigger:hover {
        border-color: #94A3B8;
    }

    .sw-date.is-open .sw-date-trigger,
    .sw-date-trigger:focus-visible {
        outline: none;
        border-color: var(--sw-primary);
        box-shadow: 0 0 0 3.5px rgba(37, 99, 235, 0.14);
    }

    .sw-date-ico {
        width: 17px;
        height: 17px;
        color: var(--sw-primary);
        flex-shrink: 0;
    }

    .sw-date-text {
        flex: 1;
        min-width: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .sw-date-text.is-placeholder {
        color: var(--sw-muted);
        font-weight: 500;
    }

    .sw-cal-popover {
        position: absolute;
        top: calc(100% + 8px);
        left: 0;
        width: 300px;
        max-width: calc(100vw - 28px);
        background: #FFFFFF;
        border: 1px solid var(--sw-border);
        border-radius: 16px;
        box-shadow: 0 20px 44px -14px rgba(15, 23, 42, 0.24), 0 4px 12px -4px rgba(15, 23, 42, 0.08);
        padding: 14px;
        z-index: 1250;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-6px) scale(0.985);
        transition: opacity 0.16s ease, transform 0.16s ease, visibility 0.16s ease;
    }

    .sw-date.is-open .sw-cal-popover {
        opacity: 1;
        visibility: visible;
        transform: translateY(0) scale(1);
    }

    .sw-date.is-up .sw-cal-popover {
        top: auto;
        bottom: calc(100% + 8px);
    }

    .sw-cal-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 10px;
    }

    .sw-cal-title {
        font-size: 13.5px;
        font-weight: 800;
        color: var(--sw-ink);
    }

    .sw-cal-nav {
        width: 30px;
        height: 30px;
        border-radius: 9px;
        border: 1px solid var(--sw-border);
        background: #F8FAFC;
        color: var(--sw-slate);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background 0.15s ease, color 0.15s ease;
    }

    .sw-cal-nav:hover {
        background: #EFF6FF;
        border-color: #BFDBFE;
        color: var(--sw-primary);
    }

    .sw-cal-weekdays {
        display: grid;
        grid-template-columns: repeat(7, minmax(0, 1fr));
        gap: 2px;
        margin-bottom: 6px;
    }

    .sw-cal-weekdays span {
        text-align: center;
        font-size: 11px;
        font-weight: 700;
        color: var(--sw-muted);
        padding: 4px 0;
    }

    .sw-cal-days {
        display: grid;
        grid-template-columns: repeat(7, minmax(0, 1fr));
        gap: 3px;
    }

    .sw-cal-day {
        height: 34px;
        border: 0;
        border-radius: 9px;
        background: transparent;
        color: var(--sw-ink);
        font-family: inherit;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background 0.14s ease, color 0.14s ease;
    }

    .sw-cal-day:hover:not(:disabled):not(.is-selected) {
        background: #EFF6FF;
        color: var(--sw-primary);
    }

    .sw-cal-day.is-today:not(.is-selected) {
        box-shadow: inset 0 0 0 1.5px var(--sw-primary);
        color: var(--sw-primary);
    }

    .sw-cal-day.is-selected {
        background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
        color: #FFFFFF;
        font-weight: 700;
        box-shadow: 0 6px 14px -6px rgba(37, 99, 235, 0.7);
    }

    .sw-cal-day:disabled {
        color: #CBD5E1;
        cursor: not-allowed;
        text-decoration: line-through;
    }

    .sw-cal-foot {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 10px;
        padding-top: 9px;
        border-top: 1px solid #F1F5F9;
        gap: 8px;
    }

    .sw-cal-foot button {
        border: 0;
        background: transparent;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        color: var(--sw-primary);
        cursor: pointer;
        padding: 4px 8px;
        border-radius: 7px;
    }

    .sw-cal-foot button:hover {
        background: #EFF6FF;
    }

    .sw-cal-foot button.is-close {
        color: var(--sw-muted);
    }

    /* ========== 6. HUB PAGES & INLINE PANELS ========== */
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

    .hub-guide-grid { display: grid; gap: 18px; }
    .hub-guide-list { margin: 0; padding: 0; list-style: none; display: grid; gap: 12px; counter-reset: guide-step; }
    .hub-guide-list li { counter-increment: guide-step; display: grid; grid-template-columns: 30px minmax(0, 1fr); gap: 12px; align-items: start; font-size: 14px; line-height: 1.65; color: var(--sw-slate); }
    .hub-guide-list li::before { content: counter(guide-step); width: 28px; height: 28px; border-radius: 9px; background: var(--sw-primary-soft); border: 1px solid #BFDBFE; color: var(--sw-primary-dark); font-size: 12px; font-weight: 800; display: inline-flex; align-items: center; justify-content: center; margin-top: 2px; }

    .sw-inline-panel { margin-top: 18px; display: grid; gap: 12px; min-width: 0; }
    .sw-inline-actions { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; }
    .sw-details-card { border: 1px solid var(--sw-border); border-radius: 14px; background: #F8FAFC; padding: 14px 16px; transition: border-color 0.2s ease, background 0.2s ease; }
    .sw-details-card[open] { background: #FFFFFF; border-color: #93C5FD; box-shadow: var(--sw-shadow-sm); }
    .sw-details-card > summary { list-style: none; cursor: pointer; font-weight: 700; font-size: 14px; color: var(--sw-primary-dark); display: flex; align-items: center; justify-content: space-between; gap: 10px; }
    .sw-details-card > summary::-webkit-details-marker { display: none; }
    .sw-details-form { margin-top: 14px; padding-top: 14px; border-top: 1px solid var(--sw-border); display: grid; gap: 12px; }
    .sw-details-form label { display: grid; gap: 6px; font-size: 13px; font-weight: 700; color: var(--sw-ink); }
    .sw-details-form input, .sw-details-form select, .sw-details-form textarea { width: 100%; padding: 10px 12px; border: 1.5px solid var(--sw-border-strong); border-radius: 10px; background: #FFFFFF; color: var(--sw-ink); font: inherit; font-size: 13.5px; }
    .sw-details-form input:focus, .sw-details-form select:focus, .sw-details-form textarea:focus { outline: none; border-color: var(--sw-primary); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14); }

    /* ========== 7. FILTER CARDS, TABLES & FLEX WRAPPING ========== */
    .pdt-table-wrap,
    .table-wrap,
    .table-responsive {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .horizontal-filter-card {
        border-radius: 18px !important;
        border: 1px solid var(--sw-border) !important;
        box-shadow: var(--sw-shadow-sm) !important;
        overflow: visible !important;
    }

    .filter-field-group {
        min-width: 0;
    }

    .db-cta,
    .db-head,
    .chk-addr-actions,
    .chk-item-controls,
    .chk-pills,
    .bp-actions,
    .bp-hero-actions,
    .pdt-actions,
    .pdt-hero-actions,
    .pdt-header-actions,
    .lst-actions,
    .lst-actions-bar,
    .ret-actions,
    .ret-cam-actions,
    .ret-cam-controls,
    .cat-actions,
    .cat-tabs,
    .pr-actions,
    .hm-hero-actions,
    .hm-cta-btns,
    .ab-hero-actions,
    .ab-address-actions,
    .sp-hero-actions,
    .up-actions,
    .up-form-actions {
        flex-wrap: wrap !important;
    }

    .rg-inline-two {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    /* ========== 8. LAPTOP & TABLET BREAKPOINTS (<= 1280px, <= 1024px) ========== */
    @media (max-width: 1280px) {
        .gh-nav-inner { gap: 12px; }
        .gh-nav-links { gap: 4px; }
        .gh-nav-links > a, .gh-dropdown-trigger { font-size: 13.5px; padding-inline: 10px; }
        .chk-grid { gap: 18px; }
        .db-grid { gap: 16px; }
    }

    @media (max-width: 1024px) {
        .hub-layout,
        .db-grid,
        .chk-grid,
        .la-grid,
        .pdt-grid,
        .ret-grid,
        .lst-ticket-grid {
            grid-template-columns: minmax(0, 1fr) !important;
        }

        .la-aside,
        .chk-sidebar,
        .ret-sidebar,
        .up-sidebar {
            position: static !important;
            width: 100% !important;
        }

        .db-glance {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        }

        .chk-form-grid,
        .filter-dropdowns-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        }

        .gh-dropdown-menu {
            max-width: calc(100vw - 24px);
        }
    }

    /* ========== 9. TABLET & MOBILE BREAKPOINT (<= 768px) ========== */
    @media (max-width: 768px) {
        /* Navbar mobile: proporsional, lega, tidak mepet */
        .gh-navbar .gh-nav-actions {
            gap: 8px !important;
        }

        .gh-navbar .gh-icon-btn,
        .gh-navbar .nav-love-link,
        .gh-navbar .nav-bell-link {
            width: 34px !important;
            height: 34px !important;
            min-width: 34px !important;
        }

        .gh-navbar .gh-icon-btn svg {
            width: 16px !important;
            height: 16px !important;
        }

        .gh-navbar .gh-profile-wrap {
            margin-left: 2px !important;
        }

        .gh-navbar .gh-profile-info {
            display: none !important;
        }

        .gh-navbar .gh-profile-trigger {
            width: 36px !important;
            height: 36px !important;
            padding: 2px !important;
            justify-content: center !important;
        }

        .gh-navbar .gh-profile-avatar {
            width: 30px !important;
            height: 30px !important;
            min-width: 30px !important;
        }

        .hub-page {
            padding: 16px 14px 48px;
        }

        .hub-field-row,
        .chk-form-grid,
        .up-form-grid,
        .up-info-grid {
            grid-template-columns: minmax(0, 1fr) !important;
        }

        .chk-item-row,
        .featured-kit-banner,
        .sort-and-summary-row,
        .filter-card-header,
        .sp-toolbar,
        .bp-unit-toolbar,
        .hp-toolbar,
        .nt-head {
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 12px !important;
        }

        .sort-control-inline {
            width: 100% !important;
            display: flex !important;
            flex-wrap: wrap !important;
            align-items: center !important;
            gap: 8px !important;
        }

        .sort-control-inline .sw-select.is-inline {
            flex: 1 1 180px !important;
            min-width: 0 !important;
            width: 100% !important;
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

        .nt-clear {
            width: 100%;
            justify-content: center;
        }

        .db-hero {
            padding: 20px 18px !important;
        }

        .db-card-foot,
        .db-row,
        .iot-pcard-footer,
        .iot-pcard-actions,
        .project-card-footer,
        .bp-card-footer,
        .bp-unit-footer,
        .sp-card-footer,
        .lkm-card-foot,
        .pdt-action-row,
        .ret-cam-actions {
            flex-wrap: wrap !important;
            gap: 8px !important;
        }
    }

    /* ========== 10. MOBILE PHONE BREAKPOINT (<= 640px) — FIX KARTU & TOMBOL BERANTAKAN ========== */
    @media (max-width: 640px) {
        /* Semua grid multi-kolom turun rapi 1 kolom seragam (tidak ada card panjang sebagian) */
        .projects-cards-grid,
        .catalog-cards-grid,
        .catalog-features-grid,
        .filter-dropdowns-grid,
        .hm-hero-grid,
        .hm-feat-grid,
        .hm-proj-grid,
        .db-glance,
        .sp-grid,
        .bp-units-grid,
        .bp-stats-grid,
        .lkm-grid,
        .lkm-hero-grid,
        .ab-devs-grid,
        .ab-mentors-row,
        .lst-specs-grid,
        .catalog-hero-grid {
            grid-template-columns: minmax(0, 1fr) !important;
            gap: 14px !important;
        }

        /* Grid statistik/preset ringkas 2 kolom simetris agar enak dilihat */
        .la-duration-presets,
        .pdt-dur-grid,
        .hp-metrics-grid,
        .hm-stats,
        .ab-metrics-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 10px !important;
        }

        .la-preset-btn,
        .pdt-dur-btn {
            width: 100% !important;
            justify-content: center !important;
            text-align: center !important;
            white-space: normal !important;
        }

        /* Search box halaman proyek & katalog: tombol Cari tetap di samping input */
        .projects-search-box,
        .catalog-search-box {
            display: flex !important;
            flex-wrap: nowrap !important;
            align-items: center !important;
            padding: 5px 5px 5px 11px !important;
            gap: 6px !important;
            border-radius: 14px !important;
        }

        .projects-search-input,
        .catalog-search-box input {
            min-width: 0 !important;
            flex: 1 1 auto !important;
            width: auto !important;
        }

        .projects-search-submit,
        .catalog-search-box button[type="submit"] {
            width: auto !important;
            flex: 0 0 auto !important;
            white-space: nowrap !important;
            justify-content: center !important;
            text-align: center !important;
        }

        .btn-apply-filter-pill {
            width: 100% !important;
            justify-content: center !important;
            text-align: center !important;
        }

        /* Category pills horizontal scroll halus di HP agar tidak menumpuk tinggi */
        .category-pills-wrapper {
            flex-wrap: nowrap !important;
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch;
            padding-bottom: 6px !important;
            scrollbar-width: none;
        }

        .category-pills-wrapper::-webkit-scrollbar {
            display: none;
        }

        .category-pills-wrapper .cat-pill {
            flex-shrink: 0 !important;
        }

        /* Tombol-tombol aksi seragam full-width di HP agar tidak panjang-pendek berantakan */
        .hm-hero-actions,
        .hm-cta-btns,
        .db-cta,
        .bp-hero-actions,
        .sp-hero-actions,
        .pdt-header-actions,
        .lst-actions-bar,
        .ret-cam-controls,
        .ret-actions,
        .up-form-actions,
        .ab-hero-actions,
        .ab-address-actions,
        .featured-kit-actions {
            display: flex !important;
            flex-direction: column !important;
            align-items: stretch !important;
            width: 100% !important;
            gap: 10px !important;
        }

        .hm-hero-actions > a,
        .hm-hero-actions > button,
        .hm-cta-btns > a,
        .hm-cta-btns > button,
        .db-cta > a,
        .db-cta > button,
        .bp-hero-actions > a,
        .bp-hero-actions > button,
        .sp-hero-actions > a,
        .sp-hero-actions > button,
        .pdt-header-actions > a,
        .pdt-header-actions > button,
        .lst-actions-bar > a,
        .lst-actions-bar > button,
        .ret-cam-controls > button,
        .ret-actions > a,
        .ret-actions > button,
        .up-form-actions > a,
        .up-form-actions > button,
        .ab-hero-actions > a,
        .ab-hero-actions > button,
        .ab-address-actions > a,
        .ab-address-actions > button,
        .hub-btn-primary,
        .chk-pay-submit,
        .chk-add-btn,
        .la-submit-btn,
        .sw-inline-actions > form,
        .sw-inline-actions > form > button,
        .sw-inline-actions > details,
        .sw-details-form button[type="submit"] {
            width: 100% !important;
            justify-content: center !important;
            text-align: center !important;
        }

        /* Footer kartu proyek & katalog rapi sejajar */
        .project-actions-group {
            width: 100% !important;
            display: flex !important;
            align-items: center !important;
            gap: 8px !important;
        }

        .project-actions-group .btn-borrow-project,
        .project-actions-group a:not(.btn-save-heart) {
            flex: 1 1 auto !important;
            justify-content: center !important;
            text-align: center !important;
        }

        .hp-card {
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 12px !important;
        }

        .hp-card-right {
            width: 100% !important;
            display: flex !important;
            flex-direction: row !important;
            flex-wrap: wrap !important;
            justify-content: space-between !important;
            align-items: center !important;
            text-align: left !important;
        }

        /* Padding kartu rapi di layar HP */
        .hub-card,
        .chk-card,
        .db-panel,
        .db-card,
        .la-card,
        .la-profile-card,
        .la-flow-card,
        .pdt-card,
        .ret-card,
        .lst-pass-card,
        .lst-detail-card,
        .horizontal-filter-card,
        .sw-upload-card {
            padding: 16px 14px !important;
            border-radius: 16px !important;
        }

        .sw-upload-zone {
            padding: 15px 12px !important;
        }

        .sw-cal-popover {
            left: 50% !important;
            transform: translateX(-50%) translateY(-6px) scale(0.985) !important;
        }

        .sw-date.is-open .sw-cal-popover {
            transform: translateX(-50%) translateY(0) scale(1) !important;
        }

        .hs-stat {
            font-size: 11.5px;
        }
    }

    /* ========== 11. SMALL PHONE BREAKPOINT (<= 480px) ========== */
    @media (max-width: 480px) {
        .rg-inline-two {
            grid-template-columns: 1fr;
        }

        .hub-hero {
            padding: 18px 16px;
            border-radius: 16px;
        }

        .gh-navbar .gh-brand-text small {
            display: none;
        }

        .sw-upload-title {
            font-size: 12.5px;
        }

        .sw-upload-hint {
            font-size: 11px;
        }
    }
</style>

<script id="sawangun-ui-enhancer">
(function () {
    /* ---------- A. FILE UPLOAD DROPZONE ENHANCER ---------- */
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
            const fileIconEl = zone.querySelector('[data-sw-fileicon]');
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
                    if (fileIconEl) fileIconEl.classList.remove('is-hidden');
                    return;
                }
                zone.classList.add('has-file');
                if (nameEl) nameEl.textContent = file.name;
                if (sizeEl) sizeEl.textContent = formatBytes(file.size) + ' • Siap diunggah';
                if (thumbEl && file.type && file.type.startsWith('image/')) {
                    thumbEl.src = URL.createObjectURL(file);
                    thumbEl.classList.add('is-visible');
                    if (fileIconEl) fileIconEl.classList.add('is-hidden');
                } else {
                    if (thumbEl) {
                        thumbEl.classList.remove('is-visible');
                        thumbEl.removeAttribute('src');
                    }
                    if (fileIconEl) fileIconEl.classList.remove('is-hidden');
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

    /* ---------- B. CUSTOM SELECT DROPDOWN (100% BACKEND-SAFE) ---------- */
    const openPopovers = new Set();
    function closeAllPopovers(except) {
        openPopovers.forEach(function (el) {
            if (el !== except) {
                el.classList.remove('is-open', 'is-up');
                const btn = el.querySelector('[aria-expanded]');
                if (btn) btn.setAttribute('aria-expanded', 'false');
                openPopovers.delete(el);
            }
        });
    }

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.sw-select, .sw-date')) {
            closeAllPopovers(null);
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeAllPopovers(null);
    });

    function enhanceSelect(select) {
        if (!select || select.dataset.swSelectInit === '1' || select.hasAttribute('data-native-select') || select.multiple) return;
        select.dataset.swSelectInit = '1';

        const isInline = select.dataset.inlineSelect === 'true' || !!select.closest('.sort-control-inline');
        const wrapper = document.createElement('div');
        wrapper.className = 'sw-select' + (isInline ? ' is-inline' : '');

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'sw-select-trigger';
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');
        trigger.innerHTML =
            '<span class="sw-select-label"></span>' +
            '<svg class="sw-select-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>';

        const menu = document.createElement('div');
        menu.className = 'sw-select-menu';
        menu.setAttribute('role', 'listbox');

        const searchWrap = document.createElement('div');
        searchWrap.className = 'sw-select-search-wrap';
        const searchInput = document.createElement('input');
        searchInput.type = 'search';
        searchInput.className = 'sw-select-search';
        searchInput.placeholder = 'Cari pilihan...';
        searchWrap.appendChild(searchInput);

        const list = document.createElement('div');
        list.className = 'sw-select-options';

        menu.appendChild(searchWrap);
        menu.appendChild(list);
        wrapper.appendChild(trigger);
        wrapper.appendChild(menu);

        select.parentNode.insertBefore(wrapper, select.nextSibling);
        select.classList.add('sw-select-native');
        select.tabIndex = -1;

        const labelEl = trigger.querySelector('.sw-select-label');

        function renderOptions(filterText) {
            const q = (filterText || '').trim().toLowerCase();
            const opts = Array.from(select.options);
            searchWrap.style.display = opts.length >= 8 ? 'block' : 'none';
            list.innerHTML = '';

            let shown = 0;
            opts.forEach(function (opt, idx) {
                const text = opt.textContent.trim();
                if (q && !text.toLowerCase().includes(q)) return;
                shown++;
                const item = document.createElement('button');
                item.type = 'button';
                item.className = 'sw-select-option' + (opt.selected ? ' is-selected' : '');
                item.setAttribute('role', 'option');
                item.setAttribute('aria-selected', opt.selected ? 'true' : 'false');
                item.disabled = opt.disabled;
                item.innerHTML =
                    '<span></span>' +
                    '<svg class="sw-select-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>';
                item.firstChild.textContent = text;
                item.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    if (opt.disabled) return;
                    const changed = select.selectedIndex !== idx;
                    select.selectedIndex = idx;
                    syncTrigger();
                    closeAllPopovers(null);
                    trigger.focus();
                    if (changed) {
                        select.dispatchEvent(new Event('input', { bubbles: true }));
                        select.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                });
                list.appendChild(item);
            });

            if (shown === 0) {
                const empty = document.createElement('div');
                empty.className = 'sw-select-empty';
                empty.textContent = 'Pilihan tidak ditemukan';
                list.appendChild(empty);
            }
        }

        function syncTrigger() {
            const sel = select.options[select.selectedIndex];
            const txt = sel ? sel.textContent.trim() : 'Pilih...';
            labelEl.textContent = txt;
            labelEl.classList.toggle('is-placeholder', !sel || sel.value === '');
            trigger.disabled = select.disabled;
        }

        function openMenu() {
            if (select.disabled) return;
            closeAllPopovers(wrapper);
            searchInput.value = '';
            renderOptions('');
            const rect = trigger.getBoundingClientRect();
            const spaceBelow = window.innerHeight - rect.bottom;
            wrapper.classList.toggle('is-up', spaceBelow < 270 && rect.top > spaceBelow);
            wrapper.classList.add('is-open');
            trigger.setAttribute('aria-expanded', 'true');
            openPopovers.add(wrapper);
            if (select.options.length >= 8) {
                setTimeout(function () { searchInput.focus(); }, 20);
            }
        }

        trigger.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            if (wrapper.classList.contains('is-open')) {
                closeAllPopovers(null);
            } else {
                openMenu();
            }
        });

        searchInput.addEventListener('input', function () {
            renderOptions(searchInput.value);
        });

        select.addEventListener('change', syncTrigger);

        // Sync programmatic select.value = '...'
        const valDesc = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'value');
        if (valDesc && valDesc.set) {
            Object.defineProperty(select, 'value', {
                get: function () { return valDesc.get.call(this); },
                set: function (v) { valDesc.set.call(this, v); syncTrigger(); }
            });
        }
        const idxDesc = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'selectedIndex');
        if (idxDesc && idxDesc.set) {
            Object.defineProperty(select, 'selectedIndex', {
                get: function () { return idxDesc.get.call(this); },
                set: function (v) { idxDesc.set.call(this, v); syncTrigger(); }
            });
        }

        new MutationObserver(function () {
            syncTrigger();
        }).observe(select, { childList: true, subtree: true, attributes: true, attributeFilter: ['disabled'] });

        syncTrigger();
    }

    /* ---------- C. CUSTOM INDONESIAN CALENDAR / DATE PICKER ---------- */
    const MONTHS_ID = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    const MONTHS_SHORT_ID = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    const DAYS_ID = ['Min','Sen','Sel','Rab','Kam','Jum','Sab'];
    const DAYS_LONG_ID = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];

    function parseISO(str) {
        if (!str || !/^\d{4}-\d{2}-\d{2}$/.test(str)) return null;
        const p = str.split('-').map(Number);
        return new Date(p[0], p[1] - 1, p[2]);
    }

    function toISO(d) {
        return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
    }

    function formatDisplayDate(d) {
        return DAYS_LONG_ID[d.getDay()] + ', ' + d.getDate() + ' ' + MONTHS_SHORT_ID[d.getMonth()] + ' ' + d.getFullYear();
    }

    function enhanceDateInput(input) {
        if (!input || input.dataset.swDateInit === '1' || input.hasAttribute('data-native-date')) return;
        input.dataset.swDateInit = '1';

        const wrapper = document.createElement('div');
        wrapper.className = 'sw-date';

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'sw-date-trigger';
        trigger.setAttribute('aria-haspopup', 'dialog');
        trigger.setAttribute('aria-expanded', 'false');
        trigger.innerHTML =
            '<svg class="sw-date-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="3"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>' +
            '<span class="sw-date-text"></span>' +
            '<svg class="sw-select-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>';

        const popover = document.createElement('div');
        popover.className = 'sw-cal-popover';
        popover.innerHTML =
            '<div class="sw-cal-head">' +
                '<button type="button" class="sw-cal-nav" data-cal-prev aria-label="Bulan sebelumnya"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><polyline points="15 18 9 12 15 6"/></svg></button>' +
                '<span class="sw-cal-title"></span>' +
                '<button type="button" class="sw-cal-nav" data-cal-next aria-label="Bulan berikutnya"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><polyline points="9 18 15 12 9 6"/></svg></button>' +
            '</div>' +
            '<div class="sw-cal-weekdays"><span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span></div>' +
            '<div class="sw-cal-days"></div>' +
            '<div class="sw-cal-foot"><button type="button" data-cal-today>Hari ini</button><button type="button" class="is-close" data-cal-close>Tutup</button></div>';

        wrapper.appendChild(trigger);
        wrapper.appendChild(popover);
        input.parentNode.insertBefore(wrapper, input.nextSibling);
        input.classList.add('sw-date-native');
        input.tabIndex = -1;

        const textEl = trigger.querySelector('.sw-date-text');
        const titleEl = popover.querySelector('.sw-cal-title');
        const daysEl = popover.querySelector('.sw-cal-days');
        const todayBtn = popover.querySelector('[data-cal-today]');

        const initDate = parseISO(input.value) || new Date();
        let viewYear = initDate.getFullYear();
        let viewMonth = initDate.getMonth();

        function isOutOfBounds(iso) {
            if (input.min && iso < input.min) return true;
            if (input.max && iso > input.max) return true;
            return false;
        }

        function syncDisplay() {
            const d = parseISO(input.value);
            if (d) {
                textEl.textContent = formatDisplayDate(d);
                textEl.classList.remove('is-placeholder');
                viewYear = d.getFullYear();
                viewMonth = d.getMonth();
            } else {
                textEl.textContent = 'Pilih tanggal...';
                textEl.classList.add('is-placeholder');
            }
        }

        function renderCalendar() {
            titleEl.textContent = MONTHS_ID[viewMonth] + ' ' + viewYear;
            daysEl.innerHTML = '';

            const firstDay = new Date(viewYear, viewMonth, 1);
            const startOffset = (firstDay.getDay() + 6) % 7; // Monday = 0
            const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();
            const todayISO = toISO(new Date());
            const selectedISO = input.value;

            for (let i = 0; i < startOffset; i++) {
                const spacer = document.createElement('span');
                daysEl.appendChild(spacer);
            }

            for (let day = 1; day <= daysInMonth; day++) {
                const d = new Date(viewYear, viewMonth, day);
                const iso = toISO(d);
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'sw-cal-day';
                btn.textContent = String(day);
                if (iso === todayISO) btn.classList.add('is-today');
                if (iso === selectedISO) btn.classList.add('is-selected');
                if (isOutOfBounds(iso)) btn.disabled = true;

                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    if (btn.disabled) return;
                    input.value = iso;
                    syncDisplay();
                    closeAllPopovers(null);
                    input.dispatchEvent(new Event('input', { bubbles: true }));
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                });
                daysEl.appendChild(btn);
            }

            todayBtn.style.visibility = isOutOfBounds(todayISO) ? 'hidden' : 'visible';
        }

        popover.querySelector('[data-cal-prev]').addEventListener('click', function (e) {
            e.preventDefault(); e.stopPropagation();
            viewMonth--;
            if (viewMonth < 0) { viewMonth = 11; viewYear--; }
            renderCalendar();
        });

        popover.querySelector('[data-cal-next]').addEventListener('click', function (e) {
            e.preventDefault(); e.stopPropagation();
            viewMonth++;
            if (viewMonth > 11) { viewMonth = 0; viewYear++; }
            renderCalendar();
        });

        todayBtn.addEventListener('click', function (e) {
            e.preventDefault(); e.stopPropagation();
            const iso = toISO(new Date());
            if (!isOutOfBounds(iso)) {
                input.value = iso;
                syncDisplay();
                closeAllPopovers(null);
                input.dispatchEvent(new Event('input', { bubbles: true }));
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });

        popover.querySelector('[data-cal-close]').addEventListener('click', function (e) {
            e.preventDefault(); e.stopPropagation();
            closeAllPopovers(null);
        });

        trigger.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            if (wrapper.classList.contains('is-open')) {
                closeAllPopovers(null);
                return;
            }
            closeAllPopovers(wrapper);
            renderCalendar();
            const rect = trigger.getBoundingClientRect();
            const spaceBelow = window.innerHeight - rect.bottom;
            wrapper.classList.toggle('is-up', spaceBelow < 340 && rect.top > spaceBelow);
            wrapper.classList.add('is-open');
            trigger.setAttribute('aria-expanded', 'true');
            openPopovers.add(wrapper);
        });

        input.addEventListener('change', syncDisplay);
        input.addEventListener('input', syncDisplay);

        // Hook programmatic input.value = 'YYYY-MM-DD' (mis. tombol preset durasi di borrow/application)
        const valDesc = Object.getOwnPropertyDescriptor(HTMLInputElement.prototype, 'value');
        if (valDesc && valDesc.set) {
            Object.defineProperty(input, 'value', {
                get: function () { return valDesc.get.call(this); },
                set: function (v) { valDesc.set.call(this, v); syncDisplay(); }
            });
        }

        syncDisplay();
    }

    function initAll() {
        initUploadZones();
        // Custom select ditangani tunggal oleh partials/ui-dialog.blade.php agar tidak pernah double
        document.querySelectorAll('input[type="date"]').forEach(enhanceDateInput);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAll);
    } else {
        initAll();
    }
})();
</script>

<style id="sawangun-ui-polish-layer">
    /* Sticky navbar glassmorphism */
    .gh-navbar {
        background: rgba(255, 255, 255, 0.88) !important;
        backdrop-filter: saturate(180%) blur(14px);
        -webkit-backdrop-filter: saturate(180%) blur(14px);
        transition: box-shadow 0.22s ease, background 0.22s ease, border-color 0.22s ease;
    }
    .gh-navbar.is-scrolled {
        background: rgba(255, 255, 255, 0.96) !important;
        box-shadow: 0 10px 28px -18px rgba(15, 23, 42, 0.28) !important;
        border-bottom-color: #CBD5E1 !important;
    }

    /* Smooth card elevation on desktop hover */
    @media (hover: hover) and (pointer: fine) {
        .project-item-card,
        .catalog-item-card,
        .sp-card,
        .bp-unit-card,
        .hm-feat-card,
        .lkm-card {
            transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.22s ease, border-color 0.22s ease !important;
        }
        .project-item-card:hover,
        .catalog-item-card:hover,
        .sp-card:hover,
        .bp-unit-card:hover,
        .hm-feat-card:hover,
        .lkm-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 18px 34px -18px rgba(15, 23, 42, 0.22) !important;
            border-color: #BFDBFE !important;
        }
    }

    /* Accessible focus-visible rings */
    .gh-navbar a:focus-visible,
    .gh-navbar button:focus-visible,
    .sw-select-trigger:focus-visible,
    .sw-date-trigger:focus-visible,
    .sw-scroll-top:focus-visible,
    .hub-btn-primary:focus-visible,
    .la-submit-btn:focus-visible {
        outline: 2px solid #2563EB;
        outline-offset: 2px;
    }

    /* Anti double-submit loading spinner */
    .sw-btn-loading {
        position: relative !important;
        pointer-events: none !important;
        opacity: 0.85 !important;
    }
    .sw-btn-loading::after {
        content: "";
        width: 14px;
        height: 14px;
        margin-left: 8px;
        border: 2px solid currentColor;
        border-right-color: transparent;
        border-radius: 999px;
        display: inline-block;
        vertical-align: middle;
        animation: sw-spin 0.65s linear infinite;
    }
    @keyframes sw-spin {
        to { transform: rotate(360deg); }
    }

    /* Floating scroll-to-top button */
    .sw-scroll-top {
        position: fixed;
        right: 20px;
        bottom: 22px;
        width: 42px;
        height: 42px;
        border-radius: 999px;
        border: 1px solid #CBD5E1;
        background: rgba(255, 255, 255, 0.94);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        color: #1D4ED8;
        box-shadow: 0 12px 28px -12px rgba(15, 23, 42, 0.3);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 950;
        opacity: 0;
        visibility: hidden;
        transform: translateY(10px) scale(0.94);
        transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s ease, background 0.18s ease, color 0.18s ease;
    }
    .sw-scroll-top.is-visible {
        opacity: 1;
        visibility: visible;
        transform: translateY(0) scale(1);
    }
    .sw-scroll-top:hover {
        background: #2563EB;
        border-color: #2563EB;
        color: #FFFFFF;
    }
    @media (max-width: 640px) {
        .sw-scroll-top {
            right: 14px;
            bottom: 16px;
            width: 38px;
            height: 38px;
        }
    }
</style>
