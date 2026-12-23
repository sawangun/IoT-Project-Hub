{{-- Sawangun Admin Panel — Global Responsive System, Card/Button Polish & Styled Upload Dropzone --}}
<style id="sawangun-admin-responsive-ui">
    :root {
        --adm-primary: #2563EB;
        --adm-primary-dark: #1D4ED8;
        --adm-accent: #0EA5E9;
        --adm-ink: #0F172A;
        --adm-slate: #334155;
        --adm-muted: #64748B;
        --adm-border: #E2E8F0;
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

    /* Prevent grid/flex cards from stretching horizontally */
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
    .panel {
        min-width: 0;
    }

    /* ========== 2. RESPONSIVE TABLES (ALWAYS SCROLLABLE) ========== */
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

    /* ========== 3. STYLED FILE UPLOAD DROPZONE (ADMIN THEME) ========== */
    .sw-upload-zone {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        gap: 10px;
        padding: 20px 16px;
        border: 1.75px dashed #93C5FD;
        border-radius: 14px;
        background: linear-gradient(180deg, #F8FAFC 0%, #EFF6FF 100%);
        color: var(--adm-slate);
        cursor: pointer;
        transition: border-color 0.2s ease, background 0.2s ease, box-shadow 0.2s ease;
        overflow: hidden;
        margin-top: 4px;
    }

    .sw-upload-zone:hover,
    .sw-upload-zone:focus-within,
    .sw-upload-zone.is-dragover {
        border-color: var(--adm-primary);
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
        width: 44px;
        height: 44px;
        border-radius: 13px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #2563EB 0%, #0EA5E9 100%);
        color: #FFFFFF;
        box-shadow: 0 10px 20px -10px rgba(37, 99, 235, 0.55);
        flex-shrink: 0;
    }

    .sw-upload-zone.has-file .sw-upload-icon {
        background: linear-gradient(135deg, #059669 0%, #10B981 100%);
    }

    .sw-upload-title {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--adm-ink);
        line-height: 1.4;
    }

    .sw-upload-title strong {
        color: var(--adm-primary);
        text-decoration: underline;
        text-underline-offset: 2px;
    }

    .sw-upload-hint {
        font-size: 12px;
        color: var(--adm-muted);
        line-height: 1.45;
    }

    .sw-upload-meta {
        display: none;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        width: 100%;
        padding: 9px 12px;
        border-radius: 11px;
        background: #FFFFFF;
        border: 1px solid #A7F3D0;
        text-align: left;
        position: relative;
        z-index: 3;
    }

    .sw-upload-zone.has-file .sw-upload-meta {
        display: flex;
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

    /* ========== 4. FLEXIBLE ACTION BARS & BUTTON WRAPPING ========== */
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
    .tabs,
    .setting-tabs,
    .savebar,
    .actions {
        flex-wrap: wrap;
        gap: 10px;
    }

    /* ========== 5. LAPTOP BREAKPOINT (<= 1280px) ========== */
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
        .br-overview {
            grid-template-columns: minmax(0, 1fr) !important;
        }

        .pm-form-aside,
        .br-form-aside {
            position: static !important;
        }

        .bottom-grid,
        .detail-grid,
        .security-grid,
        .settings-grid,
        .sw-split {
            grid-template-columns: minmax(0, 1fr) !important;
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

    /* ========== 6. TABLET & SMALL LAPTOP (<= 960px) ========== */
    @media (max-width: 960px) {
        .pm-form-row,
        .pm-form-row.three,
        .br-field-row,
        .inv-form-grid,
        .twocol,
        .scan-grid,
        .policy-cards,
        .baycards {
            grid-template-columns: 1fr !important;
        }

        .pm-publish-options {
            grid-template-columns: 1fr !important;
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

    /* ========== 7. MOBILE BREAKPOINT (<= 640px) ========== */
    @media (max-width: 640px) {
        .admin-content {
            padding: 14px 12px 32px !important;
        }

        .stats-grid,
        .workflow-stats,
        .inv-stats,
        .metric-grid {
            grid-template-columns: 1fr !important;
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

        /* Stack heading CTA buttons & form actions full-width on mobile */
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
        .filterbar > select,
        .filterbar > button,
        .inv-filters > input,
        .inv-filters > select,
        .inv-filters > button {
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

        .sw-upload-meta {
            flex-wrap: wrap;
        }

        .sw-upload-clear {
            width: 100%;
            text-align: center;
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

<script id="sawangun-admin-upload-enhancer">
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
            const clearBtn = zone.querySelector('[data-sw-clear]');
            if (!input) return;

            function sync() {
                const file = input.files && input.files[0];
                if (!file) {
                    zone.classList.remove('has-file');
                    if (nameEl) nameEl.textContent = '';
                    if (sizeEl) sizeEl.textContent = '';
                    return;
                }
                zone.classList.add('has-file');
                if (nameEl) nameEl.textContent = file.name;
                if (sizeEl) sizeEl.textContent = formatBytes(file.size) + ' • Siap diunggah';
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
        document.addEventListener('DOMContentLoaded', initAdminUploadZones);
    } else {
        initAdminUploadZones();
    }
})();
</script>
