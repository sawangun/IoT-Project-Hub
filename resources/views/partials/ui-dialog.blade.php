{{-- Sawangun Custom Confirm Dialog & Toast Notification --}}
<style>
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

/* Global Toast Stack */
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

<script>
(function () {
    if (window.__swDialogInitialized) return;
    window.__swDialogInitialized = true;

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
    dialog?.addEventListener('cancel', (e) => {
        e.preventDefault();
        finish(false);
    });
    dialog?.addEventListener('click', (e) => {
        if (e.target === dialog) finish(false);
    });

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
        return new Promise((resolve) => {
            resolver = resolve;
        });
    };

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
})();
</script>
