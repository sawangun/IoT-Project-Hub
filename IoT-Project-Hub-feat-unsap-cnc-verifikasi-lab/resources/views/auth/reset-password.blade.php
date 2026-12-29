@extends('layouts.app')

@section('title', 'Buat Kata Sandi Baru — IoT Project Hub')

@section('content')
<style>
    /* ================= MODERN & UNIFIED RESET PASSWORD PAGE ================= */
    .rst-shell {
        --rs-primary: #2563EB;
        --rs-primary-dark: #1D4ED8;
        --rs-accent: #0EA5E9;
        --rs-ink: #0F172A;
        --rs-muted: #64748B;
        --rs-border: #E2E8F0;
        --rs-bg: #F8FAFC;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        min-height: calc(100vh - 72px);
        background:
            radial-gradient(circle at 15% 18%, rgba(37, 99, 235, 0.11), transparent 42%),
            radial-gradient(circle at 85% 82%, rgba(14, 165, 233, 0.10), transparent 44%),
            var(--rs-bg);
        padding: 32px 24px 52px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        color: var(--rs-ink);
    }

    .rst-wrapper {
        max-width: 520px;
        width: 100%;
        margin: 0 auto;
    }

    /* Top Bar */
    .rst-topbar {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
    }

    .rst-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 15px;
        border-radius: 12px;
        background: #FFFFFF;
        border: 1px solid var(--rs-border);
        color: var(--rs-ink);
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
        transition: all 0.2s ease;
    }

    .rst-back-btn:hover {
        border-color: #93C5FD;
        color: var(--rs-primary);
        background: #EFF6FF;
        transform: translateX(-2px);
    }

    .rst-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 14px;
        border-radius: 999px;
        background: #FFFFFF;
        border: 1px solid #DBEAFE;
        color: var(--rs-primary);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.05em;
    }

    .rst-pill-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #10B981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.22);
    }

    /* Main Card */
    .rst-card {
        background: #FFFFFF;
        border: 1px solid var(--rs-border);
        border-radius: 28px;
        padding: 38px 36px;
        box-shadow: 0 24px 60px -18px rgba(15, 23, 42, 0.12);
    }

    .rst-icon-badge {
        width: 52px;
        height: 52px;
        border-radius: 16px;
        background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%);
        border: 1px solid #BFDBFE;
        color: var(--rs-primary);
        display: grid;
        place-items: center;
        margin-bottom: 18px;
    }

    .rst-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.07em;
        color: var(--rs-primary);
        margin-bottom: 6px;
    }

    .rst-eyebrow i {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--rs-primary);
    }

    .rst-card h1 {
        font-size: 1.65rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--rs-ink);
        margin: 0 0 8px;
    }

    .rst-subtitle {
        font-size: 13.8px;
        line-height: 1.65;
        color: var(--rs-muted);
        margin: 0 0 22px;
    }

    /* Alerts */
    .rst-alert-error {
        padding: 13px 16px;
        border-radius: 14px;
        background: #FEF2F2;
        border: 1px solid #FECACA;
        color: #991B1B;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.55;
        margin-bottom: 18px;
    }

    .rst-alert-success {
        padding: 13px 16px;
        border-radius: 14px;
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        color: #065F46;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.55;
        margin-bottom: 18px;
    }

    .rst-alert-error[hidden],
    .rst-alert-success[hidden],
    .rst-form[hidden] {
        display: none !important;
    }

    /* Form Fields */
    .rst-field {
        margin-bottom: 16px;
    }

    .rst-field label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: var(--rs-ink);
        margin-bottom: 7px;
    }

    .rst-field label span {
        color: #EF4444;
    }

    .rst-input-group {
        position: relative;
        display: flex;
        align-items: center;
    }

    .rst-input-ico {
        position: absolute;
        left: 14px;
        color: #94A3B8;
        display: grid;
        place-items: center;
        pointer-events: none;
        transition: color 0.2s ease;
    }

    .rst-input-group input {
        width: 100%;
        height: 48px;
        padding: 0 44px 0 42px;
        border-radius: 14px;
        border: 1.5px solid #CBD5E1;
        background: #F8FAFC;
        font-family: inherit;
        font-size: 14px;
        font-weight: 500;
        color: var(--rs-ink);
        outline: none;
        transition: all 0.2s ease;
    }

    .rst-input-group input:focus {
        background: #FFFFFF;
        border-color: var(--rs-primary);
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
    }

    .rst-input-group:focus-within .rst-input-ico {
        color: var(--rs-primary);
    }

    .rst-eye-btn {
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

    .rst-eye-btn:hover {
        background: #EFF6FF;
        color: var(--rs-primary);
    }

    .rst-hint {
        font-size: 12px;
        color: var(--rs-muted);
        margin: 6px 0 0;
    }

    .rst-hint.field-error {
        color: #DC2626;
        font-weight: 600;
    }

    .rst-hint.field-valid {
        color: #059669;
        font-weight: 600;
    }

    .rst-submit-btn {
        width: 100%;
        height: 48px;
        margin-top: 6px;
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

    .rst-submit-btn:hover:not(:disabled) {
        background: linear-gradient(135deg, #1D4ED8 0%, #0EA5E9 100%);
        transform: translateY(-2px);
        box-shadow: 0 16px 30px -6px rgba(37, 99, 235, 0.55);
    }

    .rst-submit-btn:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }

    .rst-footer-actions {
        margin-top: 22px;
        padding-top: 18px;
        border-top: 1px solid #F1F5F9;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        font-size: 13px;
    }

    .rst-footer-actions a {
        color: var(--rs-primary);
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .rst-footer-actions a:hover {
        text-decoration: underline;
    }

    .rst-bottom-copy {
        text-align: center;
        font-size: 12px;
        color: #94A3B8;
        margin: 20px 0 0;
    }

    @media (max-width: 520px) {
        .rst-shell {
            padding: 20px 16px 36px;
        }

        .rst-card {
            padding: 28px 20px;
            border-radius: 22px;
        }
    }
</style>

<section class="rst-shell">
    <div class="rst-wrapper">
        {{-- TOP BAR --}}
        <div class="rst-topbar">
            <a class="rst-back-btn" href="{{ route('login') }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                <span>Kembali ke Login</span>
            </a>

            <span class="rst-pill">
                <span class="rst-pill-dot"></span>
                <span>PEMULIHAN AKUN · IoT PROJECT HUB</span>
            </span>
        </div>

        {{-- MAIN CARD --}}
        <section class="rst-card">
            <div class="rst-icon-badge" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                    <path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"/>
                </svg>
            </div>

            <span class="rst-eyebrow"><i></i> KATA SANDI BARU</span>
            <h1>Perbarui kata sandi</h1>
            <p class="rst-subtitle">Tautan pemulihan hanya dapat digunakan dengan token valid dari email dan kedaluwarsa dalam {{ config('services.supabase.recovery_link_minutes', 60) }} menit. Jika sudah kedaluwarsa, silakan minta tautan baru.</p>

            <div id="reset-message" class="rst-alert-error" role="alert" hidden></div>
            <div id="reset-success" class="rst-alert-success" role="status" hidden></div>

            <form id="reset-form" class="rst-form" hidden>
                <div class="rst-field">
                    <label for="password">Kata sandi baru <span>*</span></label>
                    <div class="rst-input-group">
                        <span class="rst-input-ico" aria-hidden="true">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </span>
                        <input id="password" type="password" autocomplete="new-password" minlength="8" placeholder="Minimal 8 karakter" required>
                        <button class="rst-eye-btn login-show-password" type="button" data-target="password" aria-label="Tampilkan kata sandi">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <p id="new-password-hint" class="rst-hint" aria-live="polite">Gunakan minimal 8 karakter.</p>
                </div>

                <div class="rst-field">
                    <label for="password-confirmation">Konfirmasi kata sandi <span>*</span></label>
                    <div class="rst-input-group">
                        <span class="rst-input-ico" aria-hidden="true">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                        </span>
                        <input id="password-confirmation" type="password" autocomplete="new-password" minlength="8" placeholder="Ulangi kata sandi baru" required>
                        <button class="rst-eye-btn login-show-password" type="button" data-target="password-confirmation" aria-label="Tampilkan konfirmasi kata sandi">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <p id="confirmation-hint" class="rst-hint" aria-live="polite">Masukkan ulang kata sandi yang sama.</p>
                </div>

                <button id="reset-submit" class="rst-submit-btn" type="submit">
                    <span>Simpan Kata Sandi Baru</span>
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </button>
            </form>

            <div class="rst-footer-actions">
                <a id="reset-login-link" href="{{ route('login') }}">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                    <span>Kembali ke halaman login</span>
                </a>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" style="color:#64748B; font-weight:600;">Minta tautan baru</a>
                @endif
            </div>
        </section>

        <p class="rst-bottom-copy">© {{ date('Y') }} IoT Project Hub — Sawangun Digital · Platform Kolaborasi Riset Kampus</p>
    </div>
</section>

<script>
(() => {
    const supabaseUrl = @json(rtrim((string) config('services.supabase.url'), '/'));
    const supabaseKey = @json((string) config('services.supabase.key'));
    const message = document.getElementById('reset-message');
    const success = document.getElementById('reset-success');
    const form = document.getElementById('reset-form');
    const submit = document.getElementById('reset-submit');
    const passwordInput = document.getElementById('password');
    const confirmationInput = document.getElementById('password-confirmation');
    const passwordHint = document.getElementById('new-password-hint');
    const confirmationHint = document.getElementById('confirmation-hint');
    let accessToken = null;

    function validatePasswords() {
        const password = passwordInput.value;
        const confirmation = confirmationInput.value;
        const longEnough = password.length >= 8;
        passwordInput.setCustomValidity(password && !longEnough ? 'Kata sandi minimal 8 karakter.' : '');
        passwordHint.textContent = password && !longEnough
            ? 'Kata sandi masih kurang dari 8 karakter.'
            : (longEnough ? '✓ Panjang kata sandi sudah cukup.' : 'Gunakan minimal 8 karakter.');
        passwordHint.classList.toggle('field-error', Boolean(password && !longEnough));
        passwordHint.classList.toggle('field-valid', Boolean(longEnough));
        const matches = confirmation.length > 0 && password === confirmation;
        confirmationInput.setCustomValidity(confirmation && !matches ? 'Konfirmasi kata sandi tidak cocok.' : '');
        confirmationHint.textContent = !confirmation
            ? 'Masukkan ulang kata sandi yang sama.'
            : (matches ? '✓ Kata sandi cocok.' : 'Kata sandi belum cocok.');
        confirmationHint.classList.toggle('field-error', Boolean(confirmation && !matches));
        confirmationHint.classList.toggle('field-valid', Boolean(matches));
    }
    passwordInput.addEventListener('input', validatePasswords);
    confirmationInput.addEventListener('input', validatePasswords);

    function showError(text) {
        message.textContent = text;
        message.hidden = false;
        success.hidden = true;
    }

    function showSuccess(text) {
        success.textContent = text;
        success.hidden = false;
        message.hidden = true;
    }

    const fragment = new URLSearchParams(window.location.hash.slice(1));
    const query = new URLSearchParams(window.location.search);
    const urlError = fragment.get('error_description') || query.get('error_description');
    accessToken = fragment.get('access_token');

    if (urlError) {
        showError('Tautan pemulihan tidak valid atau sudah kedaluwarsa. Silakan minta tautan baru.');
    } else if (!accessToken || fragment.get('type') !== 'recovery') {
        showError('Token pemulihan tidak ditemukan. Buka tautan terbaru yang dikirim ke email Anda atau minta tautan baru.');
    } else if (!supabaseUrl || !supabaseKey) {
        showError('Layanan pemulihan belum dikonfigurasi. Silakan hubungi administrator.');
    } else {
        history.replaceState(null, document.title, window.location.pathname);
        form.hidden = false;
    }

    document.querySelectorAll('.login-show-password').forEach(button => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.target);
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            button.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            button.innerHTML = isHidden
                ? '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>'
                : '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
        });
    });

    form.addEventListener('submit', async event => {
        event.preventDefault();
        const password = passwordInput.value;
        const confirmation = confirmationInput.value;
        validatePasswords();

        if (password.length < 8) {
            showError('Kata sandi harus terdiri dari minimal 8 karakter.');
            return;
        }
        if (password !== confirmation) {
            showError('Konfirmasi kata sandi tidak cocok.');
            return;
        }

        submit.disabled = true;
        submit.textContent = 'Menyimpan...';
        try {
            const response = await fetch(supabaseUrl + '/auth/v1/user', {
                method: 'PUT',
                headers: {
                    'apikey': supabaseKey,
                    'Authorization': 'Bearer ' + accessToken,
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ password })
            });

            if (!response.ok) {
                showError('Kata sandi tidak dapat diperbarui. Tautan mungkin sudah kedaluwarsa. Silakan minta tautan baru.');
                return;
            }

            accessToken = null;
            form.reset();
            form.hidden = true;
            showSuccess('Kata sandi berhasil diperbarui. Silakan masuk menggunakan kata sandi baru.');
        } catch (_) {
            showError('Layanan pemulihan tidak dapat dihubungi. Periksa koneksi internet lalu coba lagi.');
        } finally {
            submit.disabled = false;
            submit.innerHTML = '<span>Simpan Kata Sandi Baru</span><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><path d="M5 12h14M12 5l7 7-7 7"/></svg>';
        }
    });
})();
</script>
@endsection