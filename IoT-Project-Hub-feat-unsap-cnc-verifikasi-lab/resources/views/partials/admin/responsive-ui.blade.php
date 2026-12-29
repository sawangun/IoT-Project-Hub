{{-- Sawangun Admin Panel — Global Responsive System, Topbar Polish, Modern Upload, Custom Dropdown & Calendar UI --}}
<style id="sawangun-admin-responsive-ui">
    :root {
        --adm-primary: #2563EB;
        --adm-primary-dark: #1D4ED8;
        --adm-accent: #0EA5E9;
        --adm-ink: #0F172A;
        --adm-slate: #334155;
        --adm-muted: #64748B;
        --adm-border: #E2E8F0;
        --adm-border-strong: #CBD5E1;
        --adm-surface: #FFFFFF;
        --adm-bg: #F8FAFC;
    }

    /* ========== 1. GLOBAL ADMIN OVERFLOW & BOX-SIZING SAFETY ========== */
    *, *::before, *::after {
        box-sizing: border-box;
    }

    html, body.admin-body {
        overflow-x: clip;
        max-width: 100%;
    }

    .admin-shell,
    .admin-main,
    .admin-content {
        min-width: 0;
        max-width: 100%;
    }

    .admin-content img,
    .admin-content svg,
    .admin-content video,
    .admin-content canvas {
        max-width: 100%;
    }

    .stats-grid > *,
    .bottom-grid > *,
    .workflow-stats > *,
    .inv-stats > *,
    .metric-grid > *,
    .settings-grid > *,
    .detail-grid > *,
    .security-grid > *,
    .scan-grid > *,
    .pm-grid > *,
    .pm-create-form > *,
    .br-overview > *,
    .br-create-layout > *,
    .inv-form-layout > *,
    .sw-split > *,
    .locker-cards > *,
    .panel {
        min-width: 0;
        max-width: 100%;
    }

    /* ========== 2. ADMIN TOPBAR ICON & PROFILE PROPORTION ========== */
    .admin-header-actions {
        display: flex !important;
        align-items: center !important;
        gap: 10px !important;
    }

    .admin-notification {
        width: 36px !important;
        height: 36px !important;
        min-width: 36px !important;
        border-radius: 10px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
    }

    .admin-notification svg {
        width: 17px !important;
        height: 17px !important;
    }

    .admin-profile-trigger {
        height: 38px !important;
        padding: 3px 10px 3px 4px !important;
        gap: 8px !important;
        border-radius: 999px !important;
    }

    .admin-profile-trigger .admin-avatar {
        width: 30px !important;
        height: 30px !important;
        min-width: 30px !important;
        font-size: 11.5px !important;
    }

    /* ========== 3. RESPONSIVE TABLES (ALWAYS SCROLLABLE) ========== */
    .table-wrap,
    .table-responsive,
    .workflow-table-wrap,
    .br-table-wrap,
    .inv-table-wrap {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        border-radius: 12px;
    }

    .admin-table,
    .workflow-table,
    .br-table,
    .inv-table,
    .table {
        width: 100%;
        border-collapse: collapse;
    }

    /* ========== 4. MODERN FILE UPLOAD DROPZONE (ADMIN THEME, ZERO OFFSET) ========== */
    .sw-upload-zone {
        position: relative !important;
        display: block !important;
        width: 100% !important;
        padding: 16px 14px !important;
        margin: 4px 0 0 !important;
        border: 1.5px dashed #93C5FD !important;
        border-radius: 14px !important;
        background: #F8FAFC !important;
        color: var(--adm-slate) !important;
        cursor: pointer;
        transition: border-color 0.2s ease, background 0.2s ease, box-shadow 0.2s ease !important;
        overflow: hidden !important;
    }

    .sw-upload-zone:hover,
    .sw-upload-zone:focus-within,
    .sw-upload-zone.is-dragover {
        border-color: var(--adm-primary) !important;
        background: #EFF6FF !important;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12) !important;
    }

    .sw-upload-zone.has-file {
        border-style: solid !important;
        border-color: #34D399 !important;
        background: #F0FDF4 !important;
        padding: 12px !important;
    }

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
        color: var(--adm-primary);
        flex-shrink: 0;
    }

    .sw-upload-copy {
        display: flex;
        flex-direction: column;
        gap: 3px;
        align-items: center;
    }

    .sw-upload-title {
        font-size: 13px;
        font-weight: 600;
        color: var(--adm-ink);
        line-height: 1.4;
    }

    .sw-upload-title strong {
        color: var(--adm-primary);
        font-weight: 700;
    }

    .sw-upload-hint {
        font-size: 11.5px;
        color: var(--adm-muted);
        line-height: 1.45;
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
        border: 1px solid var(--adm-border);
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
        font-size: 12.5px;
        font-weight: 700;
        color: var(--adm-ink);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .sw-upload-filesize {
        display: block;
        font-size: 11px;
        color: #059669;
        font-weight: 600;
    }

    .sw-upload-clear {
        position: relative;
        z-index: 4;
        border: 1px solid #FECACA;
        background: #FEF2F2;
        color: #B91C1C;
        border-radius: 8px;
        padding: 5px 10px;
        font-size: 11.5px;
        font-weight: 700;
        cursor: pointer;
        flex-shrink: 0;
    }

    .pm-upload-preview,
    .pm-current-image img {
        width: 100%;
        max-height: 220px;
        object-fit: cover;
        border-radius: 12px;
        border: 1px solid var(--adm-border);
        margin-top: 8px;
    }

    /* ========== 5. CUSTOM DROPDOWN UI (SwSelect) ========== */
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

    .sw-select.is-compact {
        width: auto;
        min-width: 132px;
    }

    .sw-select-trigger {
        width: 100%;
        min-height: 40px;
        padding: 8px 12px;
        border: 1.5px solid var(--adm-border-strong);
        border-radius: 11px;
        background: #FFFFFF;
        color: var(--adm-ink);
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.35;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        cursor: pointer;
        text-align: left;
        transition: border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .sw-select.is-compact .sw-select-trigger {
        min-height: 34px;
        padding: 6px 10px;
        font-size: 12.5px;
        border-radius: 9px;
    }

    .sw-select-trigger:hover:not(:disabled) {
        border-color: #94A3B8;
    }

    .sw-select.is-open .sw-select-trigger,
    .sw-select-trigger:focus-visible {
        outline: none;
        border-color: var(--adm-primary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
    }

    .sw-select-label {
        flex: 1;
        min-width: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .sw-select-label.is-placeholder {
        color: var(--adm-muted);
        font-weight: 500;
    }

    .sw-select-chevron {
        width: 15px;
        height: 15px;
        color: var(--adm-muted);
        flex-shrink: 0;
        transition: transform 0.2s ease, color 0.18s ease;
    }

    .sw-select.is-open .sw-select-chevron {
        transform: rotate(180deg);
        color: var(--adm-primary);
    }

    .sw-select-menu {
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        right: 0;
        min-width: 190px;
        background: #FFFFFF;
        border: 1px solid var(--adm-border);
        border-radius: 13px;
        box-shadow: 0 18px 38px -12px rgba(15, 23, 42, 0.22);
        padding: 5px;
        z-index: 1200;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-6px) scale(0.985);
        transition: opacity 0.15s ease, transform 0.15s ease, visibility 0.15s ease;
    }

    .sw-select.is-open .sw-select-menu {
        opacity: 1;
        visibility: visible;
        transform: translateY(0) scale(1);
    }

    .sw-select.is-up .sw-select-menu {
        top: auto;
        bottom: calc(100% + 6px);
    }

    .sw-select-search-wrap {
        padding: 2px 2px 6px;
        border-bottom: 1px solid #F1F5F9;
        margin-bottom: 4px;
    }

    .sw-select-search {
        width: 100%;
        padding: 7px 10px;
        border: 1px solid var(--adm-border);
        border-radius: 8px;
        font-family: inherit;
        font-size: 12.5px;
        color: var(--adm-ink);
        background: #F8FAFC;
        outline: none;
    }

    .sw-select-search:focus {
        border-color: var(--adm-primary);
        background: #FFFFFF;
    }

    .sw-select-options {
        max-height: 230px;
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
        color: var(--adm-slate);
        font-family: inherit;
        font-size: 12.5px;
        font-weight: 500;
        padding: 8px 10px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        text-align: left;
        cursor: pointer;
    }

    .sw-select-option:hover:not(:disabled) {
        background: #F1F5F9;
        color: var(--adm-ink);
    }

    .sw-select-option.is-selected {
        background: #EFF6FF;
        color: var(--adm-primary-dark);
        font-weight: 700;
    }

    .sw-select-check {
        width: 14px;
        height: 14px;
        color: var(--adm-primary);
        flex-shrink: 0;
        opacity: 0;
    }

    .sw-select-option.is-selected .sw-select-check {
        opacity: 1;
    }

    .sw-select-empty {
        padding: 10px;
        text-align: center;
        font-size: 12px;
        color: var(--adm-muted);
    }

    /* ========== 6. CUSTOM CALENDAR / DATE PICKER UI (SwDatePicker) ========== */
    .sw-date-native {
        position: absolute !important;
        opacity: 0 !important;
        pointer-events: none !important;
        width: 1px !important;
        height: 1px !important;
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
        min-height: 40px;
        padding: 8px 12px;
        border: 1.5px solid var(--adm-border-strong);
        border-radius: 11px;
        background: #FFFFFF;
        color: var(--adm-ink);
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 9px;
        cursor: pointer;
        text-align: left;
    }

    .sw-date.is-open .sw-date-trigger,
    .sw-date-trigger:focus-visible {
        outline: none;
        border-color: var(--adm-primary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
    }

    .sw-date-ico { width: 16px; height: 16px; color: var(--adm-primary); flex-shrink: 0; }
    .sw-date-text { flex: 1; min-width: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .sw-date-text.is-placeholder { color: var(--adm-muted); font-weight: 500; }

    .sw-cal-popover {
        position: absolute;
        top: calc(100% + 8px);
        left: 0;
        width: 296px;
        max-width: calc(100vw - 28px);
        background: #FFFFFF;
        border: 1px solid var(--adm-border);
        border-radius: 15px;
        box-shadow: 0 20px 42px -14px rgba(15, 23, 42, 0.24);
        padding: 13px;
        z-index: 1250;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-6px) scale(0.985);
        transition: opacity 0.15s ease, transform 0.15s ease, visibility 0.15s ease;
    }

    .sw-date.is-open .sw-cal-popover { opacity: 1; visibility: visible; transform: translateY(0) scale(1); }
    .sw-date.is-up .sw-cal-popover { top: auto; bottom: calc(100% + 8px); }
    .sw-cal-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; }
    .sw-cal-title { font-size: 13px; font-weight: 800; color: var(--adm-ink); }
    .sw-cal-nav { width: 29px; height: 29px; border-radius: 8px; border: 1px solid var(--adm-border); background: #F8FAFC; color: var(--adm-slate); display: inline-flex; align-items: center; justify-content: center; cursor: pointer; }
    .sw-cal-nav:hover { background: #EFF6FF; color: var(--adm-primary); border-color: #BFDBFE; }
    .sw-cal-weekdays { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 2px; margin-bottom: 5px; }
    .sw-cal-weekdays span { text-align: center; font-size: 11px; font-weight: 700; color: var(--adm-muted); padding: 3px 0; }
    .sw-cal-days { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 3px; }
    .sw-cal-day { height: 33px; border: 0; border-radius: 8px; background: transparent; color: var(--adm-ink); font-family: inherit; font-size: 12.5px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; }
    .sw-cal-day:hover:not(:disabled):not(.is-selected) { background: #EFF6FF; color: var(--adm-primary); }
    .sw-cal-day.is-today:not(.is-selected) { box-shadow: inset 0 0 0 1.5px var(--adm-primary); color: var(--adm-primary); }
    .sw-cal-day.is-selected { background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%); color: #FFFFFF; font-weight: 700; }
    .sw-cal-day:disabled { color: #CBD5E1; cursor: not-allowed; text-decoration: line-through; }
    .sw-cal-foot { display: flex; align-items: center; justify-content: space-between; margin-top: 9px; padding-top: 8px; border-top: 1px solid #F1F5F9; }
    .sw-cal-foot button { border: 0; background: transparent; font-family: inherit; font-size: 12px; font-weight: 700; color: var(--adm-primary); cursor: pointer; padding: 4px 8px; border-radius: 7px; }
    .sw-cal-foot button:hover { background: #EFF6FF; }
    .sw-cal-foot button.is-close { color: var(--adm-muted); }

    /* ========== 7. FLEXIBLE ACTION BARS & BUTTON WRAPPING ========== */
    .workflow-heading,
    .br-heading,
    .inv-heading,
    .pm-heading,
    .u-head,
    .welcome-row,
    .inv-panel-head,
    .workflow-card-heading,
    .br-heading-actions,
    .inv-heading-actions,
    .pm-form-actions,
    .br-form-actions,
    .inv-form-actions,
    .workflow-actions,
    .br-actions,
    .u-actions,
    .filterbar,
    .inv-filters,
    .br-filters,
    .pm-filters,
    .tabs,
    .setting-tabs,
    .savebar,
    .actions {
        flex-wrap: wrap;
        gap: 10px;
    }

    /* ========== 8. LAPTOP & TABLET BREAKPOINTS ========== */
    @media (max-width: 1280px) {
        .stats-grid,
        .workflow-stats,
        .inv-stats,
        .metric-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        }

        .pm-create-form,
        .br-create-layout,
        .inv-form-layout,
        .br-overview,
        .bottom-grid,
        .detail-grid,
        .security-grid,
        .settings-grid,
        .sw-split {
            grid-template-columns: minmax(0, 1fr) !important;
        }

        .pm-form-aside,
        .br-form-aside {
            position: static !important;
        }

        .admin-topbar-unified {
            flex-wrap: wrap;
            gap: 12px;
        }

        .admin-global-search {
            min-width: 220px;
            flex: 1 1 260px;
        }
    }

    @media (max-width: 960px) {
        .pm-form-row,
        .pm-form-row.three,
        .br-field-row,
        .inv-form-grid,
        .twocol,
        .scan-grid,
        .policy-cards,
        .baycards,
        .pm-publish-options {
            grid-template-columns: minmax(0, 1fr) !important;
        }

        .profile-hero {
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 16px !important;
        }

        .hero-stats {
            width: 100%;
            flex-wrap: wrap;
        }

        .admin-footer {
            flex-direction: column;
            align-items: flex-start;
            gap: 6px;
        }
    }

    /* ========== 9. MOBILE BREAKPOINT (<= 640px) ========== */
    @media (max-width: 640px) {
        .admin-content {
            padding: 14px 12px 32px !important;
        }

        .stats-grid,
        .workflow-stats,
        .inv-stats,
        .metric-grid,
        .locker-cards {
            grid-template-columns: minmax(0, 1fr) !important;
        }

        .admin-global-search {
            order: 3;
            width: 100%;
            flex: 1 1 100%;
            min-width: 0;
        }

        .admin-global-search kbd {
            display: none;
        }

        .workflow-heading > a,
        .br-heading-actions,
        .inv-heading-actions,
        .pm-form-actions,
        .br-form-actions,
        .inv-form-actions,
        .savebar {
            width: 100%;
        }

        .br-heading-actions > a,
        .br-heading-actions > button,
        .inv-heading-actions > a,
        .inv-heading-actions > button,
        .pm-form-actions > a,
        .pm-form-actions > button,
        .br-form-actions > a,
        .br-form-actions > button,
        .inv-form-actions > a,
        .inv-form-actions > button,
        .scan-btn,
        .filterbar > input,
        .filterbar > .sw-select,
        .filterbar > button,
        .inv-filters > input,
        .inv-filters > .sw-select,
        .inv-filters > button,
        .inv-filters > a {
            width: 100% !important;
            justify-content: center;
        }

        .panel,
        .pm-form-card,
        .br-form-card,
        .inv-panel {
            padding: 16px 14px !important;
            border-radius: 14px !important;
        }

        .admin-table th,
        .admin-table td,
        .workflow-table th,
        .workflow-table td,
        .br-table th,
        .br-table td,
        .inv-table th,
        .inv-table td,
        .table th,
        .table td {
            padding: 10px 10px;
            font-size: 13px;
        }
    }
</style>

<script id="sawangun-admin-ui-enhancer">
(function () {
    function formatBytes(bytes) {
        if (!bytes) return '0 B';
        const units = ['B', 'KB', 'MB', 'GB'];
        const i = Math.min(units.length - 1, Math.floor(Math.log(bytes) / Math.log(1024)));
        return (bytes / Math.pow(1024, i)).toFixed(i === 0 ? 0 : 1) + ' ' + units[i];
    }

    function initAdminUploadZones() {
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
                    if (thumbEl) { thumbEl.classList.remove('is-visible'); thumbEl.removeAttribute('src'); }
                    return;
                }
                zone.classList.add('has-file');
                if (nameEl) nameEl.textContent = file.name;
                if (sizeEl) sizeEl.textContent = formatBytes(file.size) + ' • Siap diunggah';
                if (thumbEl && file.type && file.type.startsWith('image/')) {
                    thumbEl.src = URL.createObjectURL(file);
                    thumbEl.classList.add('is-visible');
                }
            }

            input.addEventListener('change', sync);
            ['dragenter', 'dragover'].forEach(function (ev) {
                zone.addEventListener(ev, function (e) { e.preventDefault(); zone.classList.add('is-dragover'); });
            });
            ['dragleave', 'drop'].forEach(function (ev) {
                zone.addEventListener(ev, function () { zone.classList.remove('is-dragover'); });
            });
            if (clearBtn) {
                clearBtn.addEventListener('click', function (e) {
                    e.preventDefault(); e.stopPropagation();
                    input.value = '';
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                });
            }
            sync();
        });
    }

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
        if (!e.target.closest('.sw-select, .sw-date')) closeAllPopovers(null);
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeAllPopovers(null);
    });

    function enhanceSelect(select) {
        if (!select || select.dataset.swSelectInit === '1' || select.hasAttribute('data-native-select') || select.multiple) return;
        select.dataset.swSelectInit = '1';

        const isCompact = !!select.closest('td, .br-actions');
        const wrapper = document.createElement('div');
        wrapper.className = 'sw-select' + (isCompact ? ' is-compact' : '');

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
                item.disabled = opt.disabled;
                item.innerHTML = '<span></span><svg class="sw-select-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"><polyline points="20 6 9 17 4 12"/></svg>';
                item.firstChild.textContent = text;
                item.addEventListener('click', function (e) {
                    e.preventDefault(); e.stopPropagation();
                    if (opt.disabled) return;
                    const changed = select.selectedIndex !== idx;
                    select.selectedIndex = idx;
                    syncTrigger();
                    closeAllPopovers(null);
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
            labelEl.textContent = sel ? sel.textContent.trim() : 'Pilih...';
            labelEl.classList.toggle('is-placeholder', !sel || sel.value === '');
            trigger.disabled = select.disabled;
        }

        trigger.addEventListener('click', function (e) {
            e.preventDefault(); e.stopPropagation();
            if (wrapper.classList.contains('is-open')) { closeAllPopovers(null); return; }
            closeAllPopovers(wrapper);
            searchInput.value = '';
            renderOptions('');
            const rect = trigger.getBoundingClientRect();
            const spaceBelow = window.innerHeight - rect.bottom;
            wrapper.classList.toggle('is-up', spaceBelow < 260 && rect.top > spaceBelow);
            wrapper.classList.add('is-open');
            trigger.setAttribute('aria-expanded', 'true');
            openPopovers.add(wrapper);
            if (select.options.length >= 8) setTimeout(function () { searchInput.focus(); }, 20);
        });

        searchInput.addEventListener('input', function () { renderOptions(searchInput.value); });
        select.addEventListener('change', syncTrigger);
        syncTrigger();
    }

    const MONTHS_ID = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    const MONTHS_SHORT_ID = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    const DAYS_LONG_ID = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];

    function parseISO(str) {
        if (!str || !/^\d{4}-\d{2}-\d{2}$/.test(str)) return null;
        const p = str.split('-').map(Number);
        return new Date(p[0], p[1] - 1, p[2]);
    }
    function toISO(d) {
        return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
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
            '<svg class="sw-date-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="3"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>' +
            '<span class="sw-date-text"></span>' +
            '<svg class="sw-select-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><polyline points="6 9 12 15 18 9"/></svg>';

        const popover = document.createElement('div');
        popover.className = 'sw-cal-popover';
        popover.innerHTML =
            '<div class="sw-cal-head"><button type="button" class="sw-cal-nav" data-cal-prev><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><polyline points="15 18 9 12 15 6"/></svg></button><span class="sw-cal-title"></span><button type="button" class="sw-cal-nav" data-cal-next><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><polyline points="9 18 15 12 9 6"/></svg></button></div>' +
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
                textEl.textContent = DAYS_LONG_ID[d.getDay()] + ', ' + d.getDate() + ' ' + MONTHS_SHORT_ID[d.getMonth()] + ' ' + d.getFullYear();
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
            const startOffset = (firstDay.getDay() + 6) % 7;
            const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();
            const todayISO = toISO(new Date());

            for (let i = 0; i < startOffset; i++) daysEl.appendChild(document.createElement('span'));
            for (let day = 1; day <= daysInMonth; day++) {
                const iso = toISO(new Date(viewYear, viewMonth, day));
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'sw-cal-day';
                btn.textContent = String(day);
                if (iso === todayISO) btn.classList.add('is-today');
                if (iso === input.value) btn.classList.add('is-selected');
                if (isOutOfBounds(iso)) btn.disabled = true;
                btn.addEventListener('click', function (e) {
                    e.preventDefault(); e.stopPropagation();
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

        popover.querySelector('[data-cal-prev]').addEventListener('click', function (e) { e.preventDefault(); e.stopPropagation(); if (--viewMonth < 0) { viewMonth = 11; viewYear--; } renderCalendar(); });
        popover.querySelector('[data-cal-next]').addEventListener('click', function (e) { e.preventDefault(); e.stopPropagation(); if (++viewMonth > 11) { viewMonth = 0; viewYear++; } renderCalendar(); });
        todayBtn.addEventListener('click', function (e) { e.preventDefault(); e.stopPropagation(); const iso = toISO(new Date()); if (!isOutOfBounds(iso)) { input.value = iso; syncDisplay(); closeAllPopovers(null); input.dispatchEvent(new Event('change', { bubbles: true })); } });
        popover.querySelector('[data-cal-close]').addEventListener('click', function (e) { e.preventDefault(); e.stopPropagation(); closeAllPopovers(null); });

        trigger.addEventListener('click', function (e) {
            e.preventDefault(); e.stopPropagation();
            if (wrapper.classList.contains('is-open')) { closeAllPopovers(null); return; }
            closeAllPopovers(wrapper);
            renderCalendar();
            const rect = trigger.getBoundingClientRect();
            const spaceBelow = window.innerHeight - rect.bottom;
            wrapper.classList.toggle('is-up', spaceBelow < 330 && rect.top > spaceBelow);
            wrapper.classList.add('is-open');
            trigger.setAttribute('aria-expanded', 'true');
            openPopovers.add(wrapper);
        });

        input.addEventListener('change', syncDisplay);
        syncDisplay();
    }

    function initAll() {
        initAdminUploadZones();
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

<style id="sawangun-admin-ui-polish-layer">
    .admin-topbar-unified {
        transition: box-shadow 0.2s ease, background 0.2s ease;
    }
    .admin-topbar-unified.is-scrolled {
        background: rgba(255, 255, 255, 0.94) !important;
        backdrop-filter: saturate(180%) blur(12px);
        -webkit-backdrop-filter: saturate(180%) blur(12px);
        box-shadow: 0 10px 26px -18px rgba(15, 23, 42, 0.25) !important;
    }
    .sw-btn-loading {
        position: relative !important;
        pointer-events: none !important;
        opacity: 0.85 !important;
    }
    .sw-btn-loading::after {
        content: "";
        width: 13px;
        height: 13px;
        margin-left: 7px;
        border: 2px solid currentColor;
        border-right-color: transparent;
        border-radius: 999px;
        display: inline-block;
        vertical-align: middle;
        animation: sw-adm-spin 0.65s linear infinite;
    }
    @keyframes sw-adm-spin {
        to { transform: rotate(360deg); }
    }
    .sw-scroll-top {
        position: fixed;
        right: 18px;
        bottom: 20px;
        width: 40px;
        height: 40px;
        border-radius: 999px;
        border: 1px solid #CBD5E1;
        background: rgba(255, 255, 255, 0.94);
        color: #1D4ED8;
        box-shadow: 0 12px 26px -12px rgba(15, 23, 42, 0.28);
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
    .sw-scroll-top.is-visible { opacity: 1; visibility: visible; transform: translateY(0) scale(1); }
    .sw-scroll-top:hover { background: #2563EB; border-color: #2563EB; color: #FFFFFF; }
</style>
