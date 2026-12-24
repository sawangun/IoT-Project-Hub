{{-- Sawangun Custom Confirm Dialog, Toast Notification & Universal Custom Select --}}
<style>
/* ==========================================================================
   1. Custom Confirmation Dialog
   ========================================================================== */
.sw-confirm-dialog {
    padding: 0;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    max-width: 420px;
    width: calc(100% - 32px);
    background: #ffffff;
    color: #0f172a;
    box-shadow: 0 24px 60px -12px rgba(15, 23, 42, 0.28), 0 4px 16px rgba(15, 23, 42, 0.08);
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
    overflow: hidden;
    margin: auto;
}
.sw-confirm-dialog::backdrop {
    background: rgba(15, 23, 42, 0.52);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
}
.sw-confirm-dialog[open] {
    animation: swDialogIn 0.18s cubic-bezier(0.16, 1, 0.3, 1);
}
@keyframes swDialogIn {
    from { opacity: 0; transform: translateY(8px) scale(0.97); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}
.sw-cd-body {
    padding: 24px 24px 18px;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 12px;
}
.sw-cd-icon {
    width: 44px;
    height: 44px;
    border-radius: 13px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #eff6ff;
    color: #2563eb;
    flex-shrink: 0;
}
.sw-confirm-dialog.is-danger .sw-cd-icon {
    background: #fef2f2;
    color: #dc2626;
}
.sw-cd-title {
    margin: 0;
    font-size: 17px;
    font-weight: 800;
    line-height: 1.3;
    letter-spacing: -0.02em;
    color: #0f172a;
}
.sw-cd-msg {
    margin: 0;
    font-size: 13.5px;
    line-height: 1.6;
    color: #475569;
}
.sw-cd-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding: 14px 24px 20px;
    background: #f8fafc;
    border-top: 1px solid #f1f5f9;
}
.sw-cd-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    min-height: 40px;
    padding: 9px 18px;
    border-radius: 11px;
    font-family: inherit;
    font-size: 13.5px;
    font-weight: 700;
    cursor: pointer;
    border: 1px solid transparent;
    transition: background 0.15s ease, border-color 0.15s ease, transform 0.12s ease;
}
.sw-cd-btn:active { transform: scale(0.98); }
.sw-cd-cancel {
    background: #ffffff;
    border-color: #cbd5e1;
    color: #334155;
}
.sw-cd-cancel:hover {
    background: #f1f5f9;
    border-color: #94a3b8;
}
.sw-cd-ok {
    background: #2563eb;
    color: #ffffff;
    box-shadow: 0 6px 16px -6px rgba(37, 99, 235, 0.55);
}
.sw-cd-ok:hover { background: #1d4ed8; }
.sw-confirm-dialog.is-danger .sw-cd-ok {
    background: #dc2626;
    box-shadow: 0 6px 16px -6px rgba(220, 38, 38, 0.5);
}
.sw-confirm-dialog.is-danger .sw-cd-ok:hover { background: #b91c1c; }

@media (max-width: 480px) {
    .sw-cd-actions {
        flex-direction: column-reverse;
    }
    .sw-cd-btn {
        width: 100%;
    }
}

/* ==========================================================================
   2. Global Toast Stack
   ========================================================================== */
.sw-toast-stack {
    position: fixed;
    right: 20px;
    bottom: 20px;
    z-index: 99999;
    display: flex;
    flex-direction: column;
    gap: 10px;
    max-width: 380px;
    width: calc(100% - 32px);
    pointer-events: none;
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
}
.sw-toast {
    pointer-events: auto;
    display: flex;
    align-items: flex-start;
    gap: 11px;
    padding: 13px 15px;
    border-radius: 14px;
    background: #0f172a;
    color: #f8fafc;
    font-size: 13.5px;
    line-height: 1.45;
    font-weight: 500;
    box-shadow: 0 14px 36px -8px rgba(15, 23, 42, 0.35);
    border: 1px solid rgba(255, 255, 255, 0.1);
    animation: swToastIn 0.2s cubic-bezier(0.16, 1, 0.3, 1);
}
.sw-toast.is-success { background: #064e3b; border-color: #10b98144; }
.sw-toast.is-warning { background: #78350f; border-color: #f59e0b55; }
.sw-toast.is-error   { background: #7f1d1d; border-color: #ef444455; }
.sw-toast-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    margin-top: 6px;
    flex-shrink: 0;
    background: #38bdf8;
}
.sw-toast.is-success .sw-toast-dot { background: #34d399; }
.sw-toast.is-warning .sw-toast-dot { background: #fbbf24; }
.sw-toast.is-error   .sw-toast-dot { background: #f87171; }
.sw-toast-text { flex: 1; min-width: 0; }
.sw-toast-close {
    background: transparent;
    border: 0;
    color: rgba(248, 250, 252, 0.72);
    cursor: pointer;
    font-size: 16px;
    line-height: 1;
    padding: 2px 4px;
    border-radius: 6px;
}
.sw-toast-close:hover { color: #fff; background: rgba(255, 255, 255, 0.12); }
@keyframes swToastIn {
    from { opacity: 0; transform: translateY(10px) scale(0.98); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}
@media (max-width: 640px) {
    .sw-toast-stack {
        right: 16px;
        left: 16px;
        bottom: 16px;
        width: auto;
        max-width: none;
    }
}

/* ==========================================================================
   3. Universal Sawangun Custom Select (replaces native browser dropdowns)
   ========================================================================== */
.sw-select {
    position: relative;
    display: inline-flex;
    align-items: center;
    width: 100%;
    min-width: 0;
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
}
.sw-select-native {
    position: absolute !important;
    opacity: 0 !important;
    pointer-events: none !important;
    width: 1px !important;
    height: 1px !important;
    min-width: 0 !important;
    min-height: 0 !important;
    margin: 0 !important;
    padding: 0 !important;
    border: 0 !important;
    overflow: hidden !important;
    clip: rect(0, 0, 0, 0) !important;
}
.sw-select-trigger {
    width: 100%;
    min-height: 42px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 9px 12px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    background: #ffffff;
    color: #0f172a;
    font-family: inherit;
    font-size: 13.5px;
    font-weight: 600;
    line-height: 1.35;
    text-align: left;
    cursor: pointer;
    box-sizing: border-box;
    transition: border-color 0.15s ease, box-shadow 0.15s ease, background 0.15s ease;
}
.sw-select-trigger:hover:not(:disabled) {
    border-color: #94a3b8;
    background: #f8fafc;
}
.sw-select-trigger:focus-visible,
.sw-select.is-open .sw-select-trigger {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    outline: none;
    background: #ffffff;
}
.sw-select-trigger:disabled {
    opacity: 0.55;
    cursor: not-allowed;
    background: #f1f5f9;
}
.sw-select-label {
    flex: 1;
    min-width: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.sw-select-label.is-placeholder {
    color: #64748b;
    font-weight: 500;
}
.sw-select-chevron {
    width: 16px;
    height: 16px;
    flex-shrink: 0;
    color: #64748b;
    transition: transform 0.18s ease, color 0.15s ease;
}
.sw-select.is-open .sw-select-chevron {
    transform: rotate(180deg);
    color: #2563eb;
}

/* Backdrop & Popover Portal */
.sw-select-backdrop {
    position: fixed;
    inset: 0;
    z-index: 99997;
    background: rgba(15, 23, 42, 0.42);
    backdrop-filter: blur(2px);
    -webkit-backdrop-filter: blur(2px);
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.16s ease;
}
.sw-select-backdrop.is-open {
    opacity: 1;
    pointer-events: auto;
}
@media (min-width: 641px) {
    .sw-select-backdrop {
        background: transparent;
        backdrop-filter: none;
        -webkit-backdrop-filter: none;
    }
}

.sw-select-popover {
    position: fixed;
    z-index: 99998;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    box-shadow: 0 20px 44px -12px rgba(15, 23, 42, 0.22), 0 4px 14px rgba(15, 23, 42, 0.06);
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    box-sizing: border-box;
    animation: swPopIn 0.14s cubic-bezier(0.16, 1, 0.3, 1);
}
@keyframes swPopIn {
    from { opacity: 0; transform: translateY(-4px) scale(0.98); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}
.sw-select-sheet-head {
    display: none;
}
.sw-select-search-wrap {
    padding: 10px 10px 6px;
    border-bottom: 1px solid #f1f5f9;
    background: #ffffff;
}
.sw-select-search {
    width: 100%;
    box-sizing: border-box;
    min-height: 36px;
    padding: 7px 11px;
    border: 1px solid #e2e8f0;
    border-radius: 9px;
    background: #f8fafc;
    color: #0f172a;
    font-family: inherit;
    font-size: 13px;
    outline: none;
}
.sw-select-search:focus {
    border-color: #2563eb;
    background: #ffffff;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
}
.sw-select-list {
    overflow-y: auto;
    -webkit-overflow-scrolling: touch;
    max-height: 270px;
    padding: 6px;
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.sw-select-option {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 9px 11px;
    border: 0;
    border-radius: 9px;
    background: transparent;
    color: #1e293b;
    font-family: inherit;
    font-size: 13.5px;
    font-weight: 500;
    line-height: 1.35;
    text-align: left;
    cursor: pointer;
    transition: background 0.12s ease, color 0.12s ease;
}
.sw-select-option:hover:not(:disabled) {
    background: #f1f5f9;
}
.sw-select-option.is-selected {
    background: #eff6ff;
    color: #1d4ed8;
    font-weight: 700;
}
.sw-select-option:disabled {
    opacity: 0.45;
    cursor: not-allowed;
}
.sw-select-check {
    width: 16px;
    height: 16px;
    flex-shrink: 0;
    color: #2563eb;
    opacity: 0;
}
.sw-select-option.is-selected .sw-select-check {
    opacity: 1;
}
.sw-select-empty {
    padding: 16px 12px;
    text-align: center;
    font-size: 13px;
    color: #64748b;
}

/* Mobile Bottom Sheet mode for Select Popover */
@media (max-width: 640px) {
    .sw-select-popover {
        left: 0 !important;
        right: 0 !important;
        bottom: 0 !important;
        top: auto !important;
        width: 100% !important;
        max-width: 100% !important;
        border-radius: 22px 22px 0 0;
        border-left: 0;
        border-right: 0;
        border-bottom: 0;
        max-height: 76vh;
        padding-bottom: max(12px, env(safe-area-inset-bottom));
        animation: swSheetUp 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    }
    @keyframes swSheetUp {
        from { opacity: 0; transform: translateY(24px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .sw-select-sheet-head {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 10px 16px 10px;
        border-bottom: 1px solid #f1f5f9;
        gap: 8px;
    }
    .sw-select-sheet-handle {
        width: 38px;
        height: 4px;
        border-radius: 999px;
        background: #cbd5e1;
    }
    .sw-select-sheet-bar {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .sw-select-sheet-title {
        font-size: 14.5px;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
    }
    .sw-select-sheet-close {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        border: 0;
        background: #f1f5f9;
        color: #475569;
        font-size: 18px;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    .sw-select-list {
        max-height: 54vh;
        padding: 8px 10px;
    }
    .sw-select-option {
        min-height: 46px;
        padding: 11px 14px;
        font-size: 14.5px;
        border-radius: 12px;
    }
}
</style>

<dialog id="swConfirmDialog" class="sw-confirm-dialog" aria-labelledby="swConfirmTitle" aria-describedby="swConfirmMsg">
    <div class="sw-cd-body">
        <div class="sw-cd-icon" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <path d="M12 8v4"/>
                <path d="M12 16h.01"/>
            </svg>
        </div>
        <h3 id="swConfirmTitle" class="sw-cd-title">Konfirmasi tindakan</h3>
        <p id="swConfirmMsg" class="sw-cd-msg"></p>
    </div>
    <div class="sw-cd-actions">
        <button type="button" class="sw-cd-btn sw-cd-cancel" data-sw-cancel>Batal</button>
        <button type="button" class="sw-cd-btn sw-cd-ok" data-sw-ok>Ya, Lanjutkan</button>
    </div>
</dialog>

<div id="swToastStack" class="sw-toast-stack" aria-live="polite" aria-atomic="true"></div>
<div id="swSelectBackdrop" class="sw-select-backdrop" aria-hidden="true"></div>

<script>
(function () {
    if (window.__swDialogInitialized) return;
    window.__swDialogInitialized = true;

    /* ---- 1. Custom Confirmation Dialog ---- */
    const dialog = document.getElementById('swConfirmDialog');
    const titleEl = document.getElementById('swConfirmTitle');
    const msgEl = document.getElementById('swConfirmMsg');
    const okBtn = dialog?.querySelector('[data-sw-ok]');
    const cancelBtn = dialog?.querySelector('[data-sw-cancel]');
    let resolver = null;

    function finish(result) {
        if (!dialog) return;
        if (dialog.open) dialog.close();
        if (resolver) {
            const fn = resolver;
            resolver = null;
            fn(result);
        }
    }

    okBtn?.addEventListener('click', () => finish(true));
    cancelBtn?.addEventListener('click', () => finish(false));
    dialog?.addEventListener('cancel', (e) => { e.preventDefault(); finish(false); });
    dialog?.addEventListener('click', (e) => { if (e.target === dialog) finish(false); });

    window.swConfirm = function (opts) {
        const cfg = typeof opts === 'string' ? { message: opts } : (opts || {});
        if (!dialog || typeof dialog.showModal !== 'function') {
            return Promise.resolve(window.confirm(cfg.message || 'Lanjutkan tindakan ini?'));
        }
        titleEl.textContent = cfg.title || 'Konfirmasi tindakan';
        msgEl.textContent = cfg.message || 'Apakah kamu yakin ingin melanjutkan?';
        okBtn.textContent = cfg.confirmText || 'Ya, Lanjutkan';
        cancelBtn.textContent = cfg.cancelText || 'Batal';
        dialog.classList.toggle('is-danger', Boolean(cfg.danger));
        dialog.showModal();
        okBtn.focus();
        return new Promise((resolve) => { resolver = resolve; });
    };

    /* ---- 2. Global Toast Notification ---- */
    window.swToast = function (message, type) {
        const stack = document.getElementById('swToastStack');
        if (!stack || !message) return;
        const el = document.createElement('div');
        el.className = 'sw-toast' + (type ? ' is-' + type : '');
        el.innerHTML = '<span class="sw-toast-dot" aria-hidden="true"></span><span class="sw-toast-text"></span><button type="button" class="sw-toast-close" aria-label="Tutup">&times;</button>';
        el.querySelector('.sw-toast-text').textContent = message;
        const remove = () => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(6px)';
            el.style.transition = 'opacity 0.16s ease, transform 0.16s ease';
            setTimeout(() => el.remove(), 170);
        };
        el.querySelector('.sw-toast-close').addEventListener('click', remove);
        stack.appendChild(el);
        setTimeout(remove, 4200);
    };

    /* Auto-upgrade any remaining inline confirm('...') handlers on forms/buttons */
    function upgradeInlineConfirms(root) {
        (root || document).querySelectorAll('[onclick*="confirm("], [onsubmit*="confirm("]').forEach((el) => {
            const attr = el.hasAttribute('onsubmit') ? 'onsubmit' : 'onclick';
            const raw = el.getAttribute(attr) || '';
            const m = raw.match(/confirm\(\s*(['"`])([\s\S]*?)\1\s*\)/);
            if (!m) return;
            const msg = m[2].replace(/\\'/g, "'").replace(/\\"/g, '"');
            el.removeAttribute(attr);
            if (!el.dataset.confirm) el.dataset.confirm = msg;
            if (/tolak|hapus|batal|suspend/i.test(msg)) el.dataset.confirmDanger = '1';
        });
    }

    document.addEventListener('submit', function (event) {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) return;
        if (form.dataset.swConfirmed === '1') {
            delete form.dataset.swConfirmed;
            return;
        }
        const submitter = event.submitter instanceof HTMLElement ? event.submitter : null;
        const msg = submitter?.dataset.confirm || form.dataset.confirm;
        if (!msg) return;

        event.preventDefault();
        const title = submitter?.dataset.confirmTitle || form.dataset.confirmTitle || 'Konfirmasi tindakan';
        const okText = submitter?.dataset.confirmOk || form.dataset.confirmOk || 'Ya, Lanjutkan';
        const danger = (submitter?.dataset.confirmDanger || form.dataset.confirmDanger) === '1';

        window.swConfirm({ title, message: msg, confirmText: okText, danger }).then((accepted) => {
            if (!accepted) return;
            form.dataset.swConfirmed = '1';
            if (typeof form.requestSubmit === 'function') {
                form.requestSubmit(submitter || undefined);
            } else {
                form.submit();
            }
        });
    });

    /* ---- 3. Universal Custom Select (Sawangun Styled Dropdown / Mobile Sheet) ---- */
    const backdrop = document.getElementById('swSelectBackdrop');
    let activePopover = null;
    let activeWrapper = null;

    function closeActiveSelect() {
        if (activePopover) {
            activePopover.remove();
            activePopover = null;
        }
        if (activeWrapper) {
            activeWrapper.classList.remove('is-open');
            activeWrapper.querySelector('.sw-select-trigger')?.setAttribute('aria-expanded', 'false');
            activeWrapper = null;
        }
        backdrop?.classList.remove('is-open');
    }

    backdrop?.addEventListener('click', closeActiveSelect);
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && activePopover) closeActiveSelect();
    });
    window.addEventListener('resize', () => { if (activePopover) closeActiveSelect(); });

    function getSelectLabelText(select) {
        const opt = select.options[select.selectedIndex];
        return opt ? opt.textContent.trim() : '';
    }

    function getSelectTitle(select) {
        if (select.dataset.label) return select.dataset.label;
        const lbl = select.closest('label');
        if (lbl) {
            const clone = lbl.cloneNode(true);
            clone.querySelectorAll('select, .sw-select, small, .sr-only').forEach((n) => n.remove());
            const txt = clone.textContent.replace(/\*/g, '').trim();
            if (txt && txt.length < 48) return txt;
        }
        const firstOpt = select.options[0]?.textContent?.trim();
        return firstOpt && firstOpt.length < 40 ? firstOpt : 'Pilih opsi';
    }

    function enhanceSelect(select) {
        if (!(select instanceof HTMLSelectElement)) return;
        if (select.multiple || select.size > 1 || select.dataset.nativeSelect !== undefined) return;
        if (select.dataset.swSelectEnhanced === '1') return;
        select.dataset.swSelectEnhanced = '1';

        const wrapper = document.createElement('div');
        wrapper.className = 'sw-select';

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'sw-select-trigger';
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');
        trigger.disabled = select.disabled;

        const labelSpan = document.createElement('span');
        labelSpan.className = 'sw-select-label';
        const chevron = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        chevron.setAttribute('class', 'sw-select-chevron');
        chevron.setAttribute('viewBox', '0 0 24 24');
        chevron.setAttribute('fill', 'none');
        chevron.setAttribute('stroke', 'currentColor');
        chevron.setAttribute('stroke-width', '2.2');
        chevron.setAttribute('stroke-linecap', 'round');
        chevron.setAttribute('stroke-linejoin', 'round');
        chevron.innerHTML = '<polyline points="6 9 12 15 18 9"></polyline>';

        trigger.appendChild(labelSpan);
        trigger.appendChild(chevron);

        select.parentNode.insertBefore(wrapper, select);
        wrapper.appendChild(select);
        wrapper.appendChild(trigger);
        select.classList.add('sw-select-native');
        select.tabIndex = -1;

        function syncTrigger() {
            const text = getSelectLabelText(select);
            labelSpan.textContent = text || 'Pilih opsi';
            labelSpan.classList.toggle('is-placeholder', select.value === '');
            trigger.disabled = select.disabled;
        }
        syncTrigger();

        select.addEventListener('change', syncTrigger);
        select.form?.addEventListener('reset', () => setTimeout(syncTrigger, 0));

        trigger.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            if (select.disabled) return;
            if (activeWrapper === wrapper) {
                closeActiveSelect();
                return;
            }
            closeActiveSelect();

            const popover = document.createElement('div');
            popover.className = 'sw-select-popover';
            popover.setAttribute('role', 'listbox');

            const sheetHead = document.createElement('div');
            sheetHead.className = 'sw-select-sheet-head';
            sheetHead.innerHTML = '<span class="sw-select-sheet-handle"></span><div class="sw-select-sheet-bar"><p class="sw-select-sheet-title"></p><button type="button" class="sw-select-sheet-close" aria-label="Tutup">&times;</button></div>';
            sheetHead.querySelector('.sw-select-sheet-title').textContent = getSelectTitle(select);
            sheetHead.querySelector('.sw-select-sheet-close').addEventListener('click', closeActiveSelect);
            popover.appendChild(sheetHead);

            const opts = Array.from(select.options);
            let searchInput = null;
            if (opts.length >= 8) {
                const sw = document.createElement('div');
                sw.className = 'sw-select-search-wrap';
                searchInput = document.createElement('input');
                searchInput.type = 'search';
                searchInput.className = 'sw-select-search';
                searchInput.placeholder = 'Cari pilihan...';
                sw.appendChild(searchInput);
                popover.appendChild(sw);
            }

            const list = document.createElement('div');
            list.className = 'sw-select-list';
            popover.appendChild(list);

            function renderOptions(filterText) {
                list.innerHTML = '';
                const q = (filterText || '').trim().toLowerCase();
                let count = 0;
                opts.forEach((opt, idx) => {
                    const txt = opt.textContent.trim();
                    if (q && !txt.toLowerCase().includes(q)) return;
                    count++;
                    const item = document.createElement('button');
                    item.type = 'button';
                    item.className = 'sw-select-option' + (idx === select.selectedIndex ? ' is-selected' : '');
                    item.setAttribute('role', 'option');
                    item.setAttribute('aria-selected', idx === select.selectedIndex ? 'true' : 'false');
                    item.disabled = opt.disabled;
                    const span = document.createElement('span');
                    span.textContent = txt;
                    const check = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                    check.setAttribute('class', 'sw-select-check');
                    check.setAttribute('viewBox', '0 0 24 24');
                    check.setAttribute('fill', 'none');
                    check.setAttribute('stroke', 'currentColor');
                    check.setAttribute('stroke-width', '2.6');
                    check.setAttribute('stroke-linecap', 'round');
                    check.setAttribute('stroke-linejoin', 'round');
                    check.innerHTML = '<polyline points="20 6 9 17 4 12"></polyline>';
                    item.appendChild(span);
                    item.appendChild(check);
                    item.addEventListener('click', () => {
                        select.selectedIndex = idx;
                        syncTrigger();
                        select.dispatchEvent(new Event('input', { bubbles: true }));
                        select.dispatchEvent(new Event('change', { bubbles: true }));
                        closeActiveSelect();
                        trigger.focus();
                    });
                    list.appendChild(item);
                });
                if (count === 0) {
                    const empty = document.createElement('div');
                    empty.className = 'sw-select-empty';
                    empty.textContent = 'Tidak ada pilihan yang cocok.';
                    list.appendChild(empty);
                }
            }
            renderOptions('');
            searchInput?.addEventListener('input', () => renderOptions(searchInput.value));

            document.body.appendChild(popover);
            activePopover = popover;
            activeWrapper = wrapper;
            wrapper.classList.add('is-open');
            trigger.setAttribute('aria-expanded', 'true');
            backdrop?.classList.add('is-open');

            if (window.innerWidth > 640) {
                const rect = trigger.getBoundingClientRect();
                const popWidth = Math.min(Math.max(rect.width, 210), Math.min(360, window.innerWidth - 24));
                let left = rect.left;
                if (left + popWidth > window.innerWidth - 12) {
                    left = Math.max(12, window.innerWidth - popWidth - 12);
                }
                popover.style.width = popWidth + 'px';
                popover.style.left = left + 'px';
                const spaceBelow = window.innerHeight - rect.bottom - 12;
                const popHeight = Math.min(popover.offsetHeight || 280, 340);
                if (spaceBelow < popHeight && rect.top > spaceBelow) {
                    popover.style.top = Math.max(12, rect.top - popHeight - 6) + 'px';
                } else {
                    popover.style.top = (rect.bottom + 6) + 'px';
                }
            }

            const selBtn = list.querySelector('.sw-select-option.is-selected');
            if (selBtn) selBtn.scrollIntoView({ block: 'nearest' });
            if (searchInput && window.innerWidth > 640) searchInput.focus();
        });
    }

    function enhanceAllSelects(root) {
        (root || document).querySelectorAll('select').forEach(enhanceSelect);
    }

    document.addEventListener('DOMContentLoaded', () => {
        upgradeInlineConfirms(document);
        enhanceAllSelects(document);
        const obs = new MutationObserver((mutations) => {
            mutations.forEach((m) => {
                m.addedNodes.forEach((node) => {
                    if (node instanceof HTMLElement) {
                        if (node.tagName === 'SELECT') enhanceSelect(node);
                        else enhanceAllSelects(node);
                    }
                });
            });
        });
        obs.observe(document.body, { childList: true, subtree: true });
    });
})();
</script>
