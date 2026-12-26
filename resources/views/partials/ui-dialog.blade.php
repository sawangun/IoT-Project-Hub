{{-- Sawangun Unified UI Dialogs, Cute Animated Notification Popups, Toast Stack, Password/Details Fixes & Single Universal Custom Select --}}
<style id="sw-unified-ui-dialog-css">
/* ==========================================================================
   0. Global Browser Quirk Fixes (Double Eye Icon, Double Details Arrow, Upload Isolation)
   ========================================================================== */
input[type="password"]::-ms-reveal,
input[type="password"]::-ms-clear {
    display: none !important;
    width: 0 !important;
    height: 0 !important;
    pointer-events: none !important;
}
input[type="password"]::-webkit-credentials-auto-fill-button {
    visibility: hidden;
    pointer-events: none;
    position: absolute;
    right: 0;
}

/* Single clean arrow on .sw-details-card (no native triangle + custom SVG double arrow) */
details.sw-details-card {
    border: 1px solid #e2e8f0 !important;
    border-radius: 14px !important;
    background: #f8fafc !important;
    padding: 14px 16px !important;
    transition: border-color 0.22s ease, background 0.22s ease, box-shadow 0.22s ease !important;
}
details.sw-details-card[open] {
    background: #ffffff !important;
    border-color: #93c5fd !important;
    box-shadow: 0 10px 26px -16px rgba(37, 99, 235, 0.24) !important;
}
details.sw-details-card > summary {
    list-style: none !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 10px !important;
    cursor: pointer !important;
    font-weight: 700 !important;
    font-size: 14px !important;
    color: #1d4ed8 !important;
    margin: 0 !important;
    padding: 0 !important;
    user-select: none;
    transition: color 0.18s ease;
}
details.sw-details-card > summary::-webkit-details-marker,
details.sw-details-card > summary::marker {
    display: none !important;
    content: "" !important;
    font-size: 0 !important;
}
details.sw-details-card > summary svg {
    flex-shrink: 0;
    transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1) !important;
}
details.sw-details-card[open] > summary svg {
    transform: rotate(180deg) !important;
}
details.sw-details-card[open] > .sw-details-form {
    animation: swDetailsReveal 0.26s cubic-bezier(0.22, 1, 0.36, 1);
}
@keyframes swDetailsReveal {
    from { opacity: 0; transform: translateY(-6px); }
    to   { opacity: 1; transform: translateY(0); }
}
.sw-details-form {
    margin-top: 14px !important;
    padding-top: 14px !important;
    border-top: 1px solid #e2e8f0 !important;
    display: grid !important;
    gap: 12px !important;
}
.sw-details-form label {
    display: grid !important;
    gap: 6px !important;
    margin: 0 !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    color: #0f172a !important;
}
.sw-details-form input:not([type="hidden"]):not([type="checkbox"]):not([type="radio"]):not([type="file"]),
.sw-details-form textarea {
    display: block !important;
    width: 100% !important;
    box-sizing: border-box !important;
    padding: 10px 13px !important;
    margin: 0 !important;
    border: 1.5px solid #cbd5e1 !important;
    border-radius: 11px !important;
    background: #ffffff !important;
    color: #0f172a !important;
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif !important;
    font-size: 13.5px !important;
    font-weight: 500 !important;
    line-height: 1.5 !important;
    transition: border-color 0.18s ease, box-shadow 0.18s ease !important;
}
.sw-details-form textarea {
    min-height: 88px !important;
    resize: vertical !important;
}
.sw-details-form input:focus,
.sw-details-form textarea:focus {
    outline: none !important;
    border-color: #2563eb !important;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14) !important;
}

/* Guarantee upload dropzone & clear button never break under .hub-page rules */
.sw-upload-zone {
    position: relative !important;
    display: block !important;
    width: 100% !important;
    padding: 18px 16px !important;
    border: 1.5px dashed #93c5fd !important;
    border-radius: 14px !important;
    background: #f8fafc !important;
    cursor: pointer !important;
    overflow: hidden !important;
    transition: border-color 0.2s ease, background 0.2s ease, box-shadow 0.2s ease !important;
}
.sw-upload-zone.has-file {
    border-style: solid !important;
    border-color: #34d399 !important;
    background: #f0fdf4 !important;
    padding: 12px !important;
}
.sw-upload-zone .sw-upload-meta {
    display: none !important;
}
.sw-upload-zone.has-file .sw-upload-meta {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    width: 100% !important;
    padding: 8px 10px !important;
    border-radius: 10px !important;
    background: #ffffff !important;
    border: 1px solid #a7f3d0 !important;
    position: relative !important;
    z-index: 3 !important;
}
.sw-upload-zone.has-file .sw-upload-empty {
    display: none !important;
}
.sw-upload-zone button.sw-upload-clear,
.hub-page button.sw-upload-clear {
    position: relative !important;
    z-index: 4 !important;
    border: 1px solid #fecaca !important;
    background: #fef2f2 !important;
    color: #b91c1c !important;
    border-radius: 8px !important;
    padding: 6px 12px !important;
    font-size: 12px !important;
    font-weight: 700 !important;
    line-height: 1.2 !important;
    min-height: 30px !important;
    cursor: pointer !important;
    flex-shrink: 0 !important;
    width: auto !important;
    transition: background 0.16s ease, transform 0.14s ease !important;
}
.sw-upload-zone button.sw-upload-clear:hover,
.hub-page button.sw-upload-clear:hover {
    background: #fee2e2 !important;
    transform: translateY(-1px);
}

/* ==========================================================================
   1. Custom Modal Dialogs (Confirm, Alert, Prompt) — Smooth Spring Animations
   ========================================================================== */
.sw-confirm-dialog {
    padding: 0;
    border: 1px solid rgba(226, 232, 240, 0.9);
    border-radius: 22px;
    max-width: 430px;
    width: calc(100% - 32px);
    background: #ffffff;
    color: #0f172a;
    box-shadow: 0 28px 64px -14px rgba(15, 23, 42, 0.28), 0 6px 20px rgba(15, 23, 42, 0.08);
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
    overflow: hidden;
    margin: auto;
}
.sw-confirm-dialog::backdrop {
    background: rgba(15, 23, 42, 0.48);
    backdrop-filter: blur(5px);
    -webkit-backdrop-filter: blur(5px);
    animation: swBackdropIn 0.22s ease;
}
.sw-confirm-dialog[open] {
    animation: swDialogSpringIn 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
}
.sw-confirm-dialog.is-closing {
    animation: swDialogOut 0.18s cubic-bezier(0.4, 0, 1, 1) forwards;
}
.sw-confirm-dialog.is-closing::backdrop {
    animation: swBackdropOut 0.18s ease forwards;
}
@keyframes swBackdropIn {
    from { opacity: 0; }
    to   { opacity: 1; }
}
@keyframes swBackdropOut {
    from { opacity: 1; }
    to   { opacity: 0; }
}
@keyframes swDialogSpringIn {
    0%   { opacity: 0; transform: translateY(16px) scale(0.92); }
    100% { opacity: 1; transform: translateY(0) scale(1); }
}
@keyframes swDialogOut {
    0%   { opacity: 1; transform: translateY(0) scale(1); }
    100% { opacity: 0; transform: translateY(10px) scale(0.95); }
}
.sw-cd-body {
    padding: 26px 24px 20px;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 12px;
}
.sw-cd-icon {
    width: 48px;
    height: 48px;
    border-radius: 15px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
    color: #2563eb;
    flex-shrink: 0;
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.8);
    animation: swIconPop 0.38s cubic-bezier(0.34, 1.56, 0.64, 1) 0.06s both;
}
@keyframes swIconPop {
    0%   { opacity: 0; transform: scale(0.6) rotate(-8deg); }
    100% { opacity: 1; transform: scale(1) rotate(0deg); }
}
.sw-confirm-dialog.is-danger .sw-cd-icon {
    background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
    color: #dc2626;
}
.sw-confirm-dialog.is-warning .sw-cd-icon {
    background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
    color: #d97706;
}
.sw-cd-title {
    margin: 0;
    font-size: 17.5px;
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
.sw-cd-input-wrap {
    width: 100%;
    margin-top: 2px;
}
.sw-cd-input {
    width: 100%;
    box-sizing: border-box;
    padding: 11px 14px;
    border: 1.5px solid #cbd5e1;
    border-radius: 12px;
    background: #f8fafc;
    color: #0f172a;
    font-family: inherit;
    font-size: 14px;
    font-weight: 500;
    outline: none;
    transition: border-color 0.18s ease, background 0.18s ease, box-shadow 0.18s ease;
}
.sw-cd-input:focus {
    border-color: #2563eb;
    background: #ffffff;
    box-shadow: 0 0 0 3.5px rgba(37, 99, 235, 0.15);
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
    transition: background 0.16s ease, border-color 0.16s ease, transform 0.14s ease, box-shadow 0.16s ease;
}
.sw-cd-btn:active { transform: scale(0.96); }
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
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    color: #ffffff;
    box-shadow: 0 8px 18px -6px rgba(37, 99, 235, 0.52);
}
.sw-cd-ok:hover {
    background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
    transform: translateY(-1px);
}
.sw-confirm-dialog.is-danger .sw-cd-ok {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    box-shadow: 0 8px 18px -6px rgba(220, 38, 38, 0.5);
}
.sw-confirm-dialog.is-danger .sw-cd-ok:hover {
    background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
}
.sw-confirm-dialog.is-warning .sw-cd-ok {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    box-shadow: 0 8px 18px -6px rgba(217, 119, 6, 0.45);
}

@media (max-width: 480px) {
    .sw-cd-actions {
        flex-direction: column-reverse;
    }
    .sw-cd-btn {
        width: 100%;
    }
}

/* ==========================================================================
   2. Cute Animated Notification Popup Modal (Locker Open/Close, Success, Error)
   ========================================================================== */
.sw-cute-popup {
    padding: 0;
    border: 1px solid rgba(226, 232, 240, 0.85);
    border-radius: 26px;
    max-width: 390px;
    width: calc(100% - 32px);
    background: #ffffff;
    color: #0f172a;
    box-shadow: 0 32px 72px -16px rgba(15, 23, 42, 0.28), 0 8px 24px rgba(37, 99, 235, 0.1);
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
    overflow: hidden;
    margin: auto;
    text-align: center;
}
.sw-cute-popup::backdrop {
    background: rgba(15, 23, 42, 0.44);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    animation: swBackdropIn 0.24s ease;
}
.sw-cute-popup[open] {
    animation: swCutePopIn 0.42s cubic-bezier(0.34, 1.56, 0.64, 1);
}
.sw-cute-popup.is-closing {
    animation: swDialogOut 0.2s cubic-bezier(0.4, 0, 1, 1) forwards;
}
.sw-cute-popup.is-closing::backdrop {
    animation: swBackdropOut 0.2s ease forwards;
}
@keyframes swCutePopIn {
    0%   { opacity: 0; transform: translateY(24px) scale(0.84); }
    65%  { opacity: 1; transform: translateY(-4px) scale(1.02); }
    100% { opacity: 1; transform: translateY(0) scale(1); }
}
.sw-cp-inner {
    position: relative;
    padding: 30px 26px 24px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
    background: radial-gradient(circle at 50% 0%, rgba(239, 246, 255, 0.9), transparent 65%);
}
.sw-cute-popup.is-success .sw-cp-inner,
.sw-cute-popup.is-door-open .sw-cp-inner {
    background: radial-gradient(circle at 50% 0%, rgba(236, 253, 245, 0.95), transparent 65%);
}
.sw-cute-popup.is-door-closed .sw-cp-inner {
    background: radial-gradient(circle at 50% 0%, rgba(239, 246, 255, 0.95), transparent 65%);
}
.sw-cute-popup.is-error .sw-cp-inner {
    background: radial-gradient(circle at 50% 0%, rgba(254, 242, 242, 0.95), transparent 65%);
}
.sw-cp-stage {
    position: relative;
    width: 88px;
    height: 88px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 4px;
}
.sw-cp-halo {
    position: absolute;
    inset: 0;
    border-radius: 50%;
    background: #eff6ff;
    animation: swHaloPulse 2.2s ease-in-out infinite;
}
.sw-cute-popup.is-success .sw-cp-halo,
.sw-cute-popup.is-door-open .sw-cp-halo {
    background: #d1fae5;
}
.sw-cute-popup.is-door-closed .sw-cp-halo {
    background: #dbeafe;
}
.sw-cute-popup.is-error .sw-cp-halo {
    background: #fee2e2;
}
@keyframes swHaloPulse {
    0%, 100% { transform: scale(0.95); opacity: 0.7; }
    50%      { transform: scale(1.08); opacity: 1; }
}
.sw-cp-badge {
    position: relative;
    z-index: 2;
    width: 70px;
    height: 70px;
    border-radius: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(145deg, #3b82f6 0%, #2563eb 100%);
    color: #ffffff;
    box-shadow: 0 14px 28px -8px rgba(37, 99, 235, 0.45);
    animation: swCuteBounce 0.55s cubic-bezier(0.34, 1.56, 0.64, 1) 0.08s both;
}
.sw-cute-popup.is-success .sw-cp-badge,
.sw-cute-popup.is-door-open .sw-cp-badge {
    background: linear-gradient(145deg, #34d399 0%, #059669 100%);
    box-shadow: 0 14px 28px -8px rgba(5, 150, 105, 0.42);
}
.sw-cute-popup.is-door-closed .sw-cp-badge {
    background: linear-gradient(145deg, #38bdf8 0%, #2563eb 100%);
    box-shadow: 0 14px 28px -8px rgba(37, 99, 235, 0.42);
}
.sw-cute-popup.is-error .sw-cp-badge {
    background: linear-gradient(145deg, #fb7185 0%, #e11d48 100%);
    box-shadow: 0 14px 28px -8px rgba(225, 29, 72, 0.42);
    animation: swCuteWobble 0.5s ease 0.1s both;
}
@keyframes swCuteBounce {
    0%   { opacity: 0; transform: scale(0.5) translateY(10px) rotate(-8deg); }
    65%  { opacity: 1; transform: scale(1.08) translateY(-3px) rotate(3deg); }
    100% { opacity: 1; transform: scale(1) translateY(0) rotate(0deg); }
}
@keyframes swCuteWobble {
    0%   { transform: scale(0.8); }
    25%  { transform: scale(1.05) rotate(-7deg); }
    50%  { transform: scale(1.02) rotate(6deg); }
    75%  { transform: scale(1) rotate(-3deg); }
    100% { transform: scale(1) rotate(0deg); }
}

/* Cute SVG micro-animations */
.sw-svg-door-leaf {
    transform-origin: 6px 12px;
    animation: swDoorSwingOpen 0.72s cubic-bezier(0.34, 1.56, 0.64, 1) 0.18s both;
}
@keyframes swDoorSwingOpen {
    0%   { transform: scaleX(1); }
    100% { transform: scaleX(0.45) skewY(-8deg); }
}
.sw-svg-door-shut {
    transform-origin: 6px 12px;
    animation: swDoorSnapShut 0.65s cubic-bezier(0.34, 1.56, 0.64, 1) 0.18s both;
}
@keyframes swDoorSnapShut {
    0%   { transform: scaleX(0.48) skewY(-8deg); }
    100% { transform: scaleX(1) skewY(0deg); }
}
.sw-svg-check {
    stroke-dasharray: 42;
    stroke-dashoffset: 42;
    animation: swCheckDraw 0.48s cubic-bezier(0.22, 1, 0.36, 1) 0.22s forwards;
}
@keyframes swCheckDraw {
    to { stroke-dashoffset: 0; }
}

/* Floating cute sparkles around the badge */
.sw-cp-sparkle {
    position: absolute;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    z-index: 3;
    pointer-events: none;
    animation: swSparkleFloat 0.7s cubic-bezier(0.22, 1, 0.36, 1) both;
}
.sw-cp-sparkle.s1 { top: 4px; right: 6px; background: #fbbf24; animation-delay: 0.18s; }
.sw-cp-sparkle.s2 { bottom: 8px; left: 4px; width: 6px; height: 6px; background: #38bdf8; animation-delay: 0.26s; }
.sw-cp-sparkle.s3 { top: 14px; left: 2px; width: 7px; height: 7px; background: #34d399; animation-delay: 0.22s; }
.sw-cp-sparkle.s4 { bottom: 6px; right: 10px; width: 5px; height: 5px; background: #f472b6; animation-delay: 0.3s; }
@keyframes swSparkleFloat {
    0%   { opacity: 0; transform: scale(0) translate(0, 8px); }
    65%  { opacity: 1; transform: scale(1.25) translate(0, -3px); }
    100% { opacity: 0.9; transform: scale(1) translate(0, 0); }
}

.sw-cp-title {
    margin: 0;
    font-size: 19px;
    font-weight: 800;
    letter-spacing: -0.025em;
    color: #0f172a;
    line-height: 1.25;
}
.sw-cp-msg {
    margin: 0;
    font-size: 13.8px;
    line-height: 1.6;
    color: #475569;
    max-width: 32ch;
}
.sw-cp-btn {
    margin-top: 8px;
    min-width: 148px;
    min-height: 42px;
    padding: 10px 24px;
    border: 0;
    border-radius: 999px;
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    color: #ffffff;
    font-family: inherit;
    font-size: 13.5px;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 10px 22px -8px rgba(37, 99, 235, 0.5);
    transition: transform 0.16s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.16s ease, filter 0.16s ease;
}
.sw-cute-popup.is-success .sw-cp-btn,
.sw-cute-popup.is-door-open .sw-cp-btn {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    box-shadow: 0 10px 22px -8px rgba(5, 150, 105, 0.45);
}
.sw-cute-popup.is-error .sw-cp-btn {
    background: linear-gradient(135deg, #f43f5e 0%, #e11d48 100%);
    box-shadow: 0 10px 22px -8px rgba(225, 29, 72, 0.45);
}
.sw-cp-btn:hover {
    transform: translateY(-2px) scale(1.02);
    filter: brightness(1.04);
}
.sw-cp-btn:active {
    transform: scale(0.96);
}
.sw-cp-progress {
    height: 4px;
    width: 100%;
    background: #f1f5f9;
    overflow: hidden;
}
.sw-cp-progress-bar {
    height: 100%;
    width: 100%;
    transform-origin: left center;
    background: linear-gradient(90deg, #38bdf8, #2563eb);
}
.sw-cute-popup.is-success .sw-cp-progress-bar,
.sw-cute-popup.is-door-open .sw-cp-progress-bar {
    background: linear-gradient(90deg, #34d399, #059669);
}
.sw-cute-popup.is-error .sw-cp-progress-bar {
    background: linear-gradient(90deg, #fb7185, #e11d48);
}

/* ==========================================================================
   3. Global Production-Ready SaaS Toast Stack (Top-Right Desktop / Top Mobile)
   ========================================================================== */
.sw-toast-stack {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 100000;
    display: flex;
    flex-direction: column;
    gap: 10px;
    max-width: 400px;
    width: calc(100% - 32px);
    pointer-events: none;
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
}
.sw-toast {
    pointer-events: auto;
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 14px 15px 16px;
    border-radius: 15px;
    background: rgba(255, 255, 255, 0.97);
    color: #0f172a;
    border: 1px solid #e2e8f0;
    border-left: 4px solid #2563eb;
    box-shadow: 0 20px 44px -14px rgba(15, 23, 42, 0.22), 0 4px 14px -4px rgba(15, 23, 42, 0.08);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    animation: swToastSlideIn 0.34s cubic-bezier(0.22, 1, 0.36, 1) both;
}
.sw-toast.is-success,
.sw-toast.is-door-open {
    border-left-color: #10b981;
}
.sw-toast.is-door-closed {
    border-left-color: #2563eb;
}
.sw-toast.is-warning {
    border-left-color: #f59e0b;
}
.sw-toast.is-error {
    border-left-color: #ef4444;
}
.sw-toast-ico {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    color: #2563eb;
}
.sw-toast.is-success .sw-toast-ico,
.sw-toast.is-door-open .sw-toast-ico {
    background: #ecfdf5;
    border-color: #a7f3d0;
    color: #059669;
}
.sw-toast.is-door-closed .sw-toast-ico {
    background: #eff6ff;
    border-color: #bfdbfe;
    color: #2563eb;
}
.sw-toast.is-warning .sw-toast-ico {
    background: #fffbeb;
    border-color: #fde68a;
    color: #d97706;
}
.sw-toast.is-error .sw-toast-ico {
    background: #fef2f2;
    border-color: #fecaca;
    color: #dc2626;
}
.sw-toast-body {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.sw-toast-title {
    font-size: 13.5px;
    font-weight: 800;
    letter-spacing: -0.01em;
    color: #0f172a;
    line-height: 1.3;
}
.sw-toast-text {
    font-size: 13px;
    font-weight: 500;
    color: #475569;
    line-height: 1.48;
    word-break: break-word;
}
.sw-toast-close {
    background: transparent;
    border: 0;
    color: #94a3b8;
    cursor: pointer;
    font-size: 18px;
    line-height: 1;
    width: 28px;
    height: 28px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    margin: -2px -4px 0 0;
    transition: background 0.15s ease, color 0.15s ease;
}
.sw-toast-close:hover {
    color: #334155;
    background: #f1f5f9;
}
.sw-toast-bar {
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    height: 3px;
    background: #f1f5f9;
}
.sw-toast-bar-fill {
    height: 100%;
    width: 100%;
    transform-origin: left center;
    background: linear-gradient(90deg, #38bdf8, #2563eb);
}
.sw-toast.is-success .sw-toast-bar-fill,
.sw-toast.is-door-open .sw-toast-bar-fill {
    background: linear-gradient(90deg, #34d399, #059669);
}
.sw-toast.is-warning .sw-toast-bar-fill {
    background: linear-gradient(90deg, #fbbf24, #d97706);
}
.sw-toast.is-error .sw-toast-bar-fill {
    background: linear-gradient(90deg, #fb7185, #dc2626);
}
@keyframes swToastSlideIn {
    0%   { opacity: 0; transform: translateX(24px) scale(0.97); }
    100% { opacity: 1; transform: translateX(0) scale(1); }
}
@media (max-width: 640px) {
    .sw-toast-stack {
        top: 12px;
        right: 12px;
        left: 12px;
        width: auto;
        max-width: none;
    }
    @keyframes swToastSlideIn {
        0%   { opacity: 0; transform: translateY(-16px) scale(0.97); }
        100% { opacity: 1; transform: translateY(0) scale(1); }
    }
}

/* ==========================================================================
   4. Single Universal Sawangun Custom Select (replaces ALL native dropdowns)
   ========================================================================== */
.sw-select {
    position: relative;
    display: inline-flex;
    align-items: center;
    width: 100%;
    min-width: 0;
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
}
.sw-select.is-inline {
    width: auto !important;
    min-width: 195px;
}
.sw-select.is-compact {
    min-width: 132px;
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
.sw-select button.sw-select-trigger,
.hub-page .sw-select button.sw-select-trigger {
    width: 100% !important;
    min-height: 42px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 10px !important;
    padding: 9px 13px !important;
    border: 1px solid #cbd5e1 !important;
    border-radius: 12px !important;
    background: #ffffff !important;
    color: #0f172a !important;
    font-family: inherit !important;
    font-size: 13.5px !important;
    font-weight: 600 !important;
    line-height: 1.35 !important;
    text-align: left !important;
    cursor: pointer !important;
    box-sizing: border-box !important;
    margin: 0 !important;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04) !important;
    transition: border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease, transform 0.14s ease !important;
}
.sw-select.is-inline button.sw-select-trigger {
    border-radius: 999px !important;
    padding: 8px 16px !important;
    min-height: 38px !important;
    font-size: 13px !important;
}
.sw-select.is-compact button.sw-select-trigger {
    min-height: 34px !important;
    padding: 6px 10px !important;
    font-size: 12.5px !important;
    border-radius: 9px !important;
}
.sw-select button.sw-select-trigger:hover:not(:disabled) {
    border-color: #94a3b8 !important;
    background: #f8fafc !important;
}
.sw-select button.sw-select-trigger:focus-visible,
.sw-select.is-open button.sw-select-trigger {
    border-color: #2563eb !important;
    box-shadow: 0 0 0 3.5px rgba(37, 99, 235, 0.14) !important;
    outline: none !important;
    background: #ffffff !important;
}
.sw-select button.sw-select-trigger:disabled {
    opacity: 0.55 !important;
    cursor: not-allowed !important;
    background: #f1f5f9 !important;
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
    transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1), color 0.16s ease;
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
    backdrop-filter: blur(3px);
    -webkit-backdrop-filter: blur(3px);
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.2s ease;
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
    border-radius: 15px;
    box-shadow: 0 22px 48px -12px rgba(15, 23, 42, 0.22), 0 4px 16px rgba(15, 23, 42, 0.06);
    font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    box-sizing: border-box;
    transform-origin: top center;
    animation: swPopIn 0.2s cubic-bezier(0.22, 1, 0.36, 1);
}
.sw-select-popover.is-closing {
    animation: swPopOut 0.14s ease forwards;
}
@keyframes swPopIn {
    from { opacity: 0; transform: translateY(-6px) scale(0.97); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
}
@keyframes swPopOut {
    from { opacity: 1; transform: translateY(0) scale(1); }
    to   { opacity: 0; transform: translateY(-4px) scale(0.97); }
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
    border-radius: 10px;
    background: #f8fafc;
    color: #0f172a;
    font-family: inherit;
    font-size: 13px;
    outline: none;
    transition: border-color 0.16s ease, box-shadow 0.16s ease, background 0.16s ease;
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
    border-radius: 10px;
    background: transparent;
    color: #1e293b;
    font-family: inherit;
    font-size: 13.5px;
    font-weight: 500;
    line-height: 1.35;
    text-align: left;
    cursor: pointer;
    transition: background 0.14s ease, color 0.14s ease, transform 0.12s ease;
}
.sw-select-option:hover:not(:disabled),
.sw-select-option.is-focused:not(:disabled) {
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
    transform: scale(0.7);
    transition: opacity 0.16s ease, transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
}
.sw-select-option.is-selected .sw-select-check {
    opacity: 1;
    transform: scale(1);
}
.sw-select-empty {
    padding: 16px 12px;
    text-align: center;
    font-size: 13px;
    color: #64748b;
}

/* Mobile Bottom Sheet mode for Select Popover */
@media (max-width: 640px) {
    .sw-select.is-inline {
        width: 100% !important;
        min-width: 0;
    }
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
        animation: swSheetUp 0.24s cubic-bezier(0.22, 1, 0.36, 1);
    }
    @keyframes swSheetUp {
        from { opacity: 0; transform: translateY(32px); }
        to   { opacity: 1; transform: translateY(0); }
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

/* Reduced motion support */
@media (prefers-reduced-motion: reduce) {
    .sw-confirm-dialog[open],
    .sw-cute-popup[open],
    .sw-select-popover,
    .sw-toast,
    .sw-cp-halo,
    .sw-cp-badge,
    .sw-cp-sparkle,
    .sw-svg-door-leaf,
    .sw-svg-door-shut,
    .sw-svg-check {
        animation: none !important;
        transition: none !important;
    }
}
</style>

{{-- Modal 1: Confirm / Alert / Prompt Dialog --}}
<dialog id="swConfirmDialog" class="sw-confirm-dialog" aria-labelledby="swConfirmTitle" aria-describedby="swConfirmMsg">
    <div class="sw-cd-body">
        <div class="sw-cd-icon" id="swConfirmIcon" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <path d="M12 8v4"/>
                <path d="M12 16h.01"/>
            </svg>
        </div>
        <h3 id="swConfirmTitle" class="sw-cd-title">Konfirmasi tindakan</h3>
        <p id="swConfirmMsg" class="sw-cd-msg"></p>
        <div id="swPromptWrap" class="sw-cd-input-wrap" hidden>
            <input id="swPromptInput" type="text" class="sw-cd-input" autocomplete="off">
        </div>
    </div>
    <div class="sw-cd-actions">
        <button type="button" class="sw-cd-btn sw-cd-cancel" data-sw-cancel>Batal</button>
        <button type="button" class="sw-cd-btn sw-cd-ok" data-sw-ok>Ya, Lanjutkan</button>
    </div>
</dialog>

{{-- Modal 2: Cute Animated Notification Popup --}}
<dialog id="swCutePopup" class="sw-cute-popup" aria-labelledby="swCuteTitle" aria-describedby="swCuteMsg">
    <div class="sw-cp-inner">
        <div class="sw-cp-stage" aria-hidden="true">
            <div class="sw-cp-halo"></div>
            <span class="sw-cp-sparkle s1"></span>
            <span class="sw-cp-sparkle s2"></span>
            <span class="sw-cp-sparkle s3"></span>
            <span class="sw-cp-sparkle s4"></span>
            <div class="sw-cp-badge" id="swCuteBadge"></div>
        </div>
        <h3 id="swCuteTitle" class="sw-cp-title">Berhasil!</h3>
        <p id="swCuteMsg" class="sw-cp-msg"></p>
        <button type="button" class="sw-cp-btn" id="swCuteBtn">Oke, Siap!</button>
    </div>
    <div class="sw-cp-progress" id="swCuteProgressWrap" hidden>
        <div class="sw-cp-progress-bar" id="swCuteProgressBar"></div>
    </div>
</dialog>

<div id="swToastStack" class="sw-toast-stack" aria-live="polite" aria-atomic="true"></div>
<div id="swSelectBackdrop" class="sw-select-backdrop" aria-hidden="true"></div>

@php
    $swFlashPayload = null;
    if (session('success')) {
        $swFlashPayload = ['message' => (string) session('success'), 'type' => 'success'];
    } elseif (session('error')) {
        $swFlashPayload = ['message' => (string) session('error'), 'type' => 'error'];
    } elseif (session('status')) {
        $swFlashPayload = ['message' => (string) session('status'), 'type' => 'success'];
    } elseif (session('waitlist_message')) {
        $swFlashPayload = ['message' => (string) session('waitlist_message'), 'type' => 'success'];
    } elseif (session('extension_message')) {
        $swFlashPayload = ['message' => (string) session('extension_message'), 'type' => 'success'];
    }
@endphp

<script>
(function () {
    if (window.__swDialogInitialized) return;
    window.__swDialogInitialized = true;

    /* ======================================================================
       1. Custom Modal Dialogs: swConfirm, swAlert, swPrompt
       ====================================================================== */
    const dialog = document.getElementById('swConfirmDialog');
    const titleEl = document.getElementById('swConfirmTitle');
    const msgEl = document.getElementById('swConfirmMsg');
    const iconEl = document.getElementById('swConfirmIcon');
    const promptWrap = document.getElementById('swPromptWrap');
    const promptInput = document.getElementById('swPromptInput');
    const okBtn = dialog?.querySelector('[data-sw-ok]');
    const cancelBtn = dialog?.querySelector('[data-sw-cancel]');
    let activeMode = 'confirm';
    let resolver = null;

    const DIALOG_ICONS = {
        info: '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg>',
        danger: '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
        warning: '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>',
        prompt: '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>'
    };

    function finishDialog(accepted) {
        if (!dialog) return;
        const result = activeMode === 'prompt'
            ? (accepted ? promptInput.value : null)
            : Boolean(accepted);

        const done = () => {
            dialog.classList.remove('is-closing');
            if (dialog.open) dialog.close();
            if (resolver) {
                const fn = resolver;
                resolver = null;
                fn(result);
            }
        };

        if (dialog.open) {
            dialog.classList.add('is-closing');
            setTimeout(done, 175);
        } else {
            done();
        }
    }

    okBtn?.addEventListener('click', () => finishDialog(true));
    cancelBtn?.addEventListener('click', () => finishDialog(false));
    dialog?.addEventListener('cancel', (e) => { e.preventDefault(); finishDialog(false); });
    dialog?.addEventListener('click', (e) => { if (e.target === dialog) finishDialog(false); });
    promptInput?.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            finishDialog(true);
        }
    });

    function openDialog(mode, cfg) {
        activeMode = mode;
        dialog.classList.remove('is-danger', 'is-warning', 'is-closing');
        if (cfg.danger) dialog.classList.add('is-danger');
        else if (cfg.warning) dialog.classList.add('is-warning');

        iconEl.innerHTML = cfg.danger
            ? DIALOG_ICONS.danger
            : (cfg.warning ? DIALOG_ICONS.warning : (mode === 'prompt' ? DIALOG_ICONS.prompt : DIALOG_ICONS.info));

        titleEl.textContent = cfg.title || (mode === 'alert' ? 'Perhatian' : (mode === 'prompt' ? 'Masukkan informasi' : 'Konfirmasi tindakan'));
        msgEl.textContent = cfg.message || '';
        msgEl.hidden = !cfg.message;

        okBtn.textContent = cfg.confirmText || (mode === 'alert' ? 'Mengerti' : (mode === 'prompt' ? 'Simpan' : 'Ya, Lanjutkan'));
        cancelBtn.textContent = cfg.cancelText || 'Batal';
        cancelBtn.hidden = mode === 'alert';

        if (mode === 'prompt') {
            promptWrap.hidden = false;
            promptInput.value = cfg.defaultValue ?? '';
            promptInput.placeholder = cfg.placeholder || '';
            if (cfg.maxLength) promptInput.maxLength = cfg.maxLength;
            else promptInput.removeAttribute('maxlength');
        } else {
            promptWrap.hidden = true;
        }

        if (dialog.open) dialog.close();
        dialog.showModal();
        if (mode === 'prompt') {
            setTimeout(() => { promptInput.focus(); promptInput.select(); }, 30);
        } else {
            okBtn.focus();
        }
        return new Promise((resolve) => { resolver = resolve; });
    }

    window.swConfirm = function (opts) {
        const cfg = typeof opts === 'string' ? { message: opts } : (opts || {});
        if (!dialog || typeof dialog.showModal !== 'function') {
            return Promise.resolve(window.confirm(cfg.message || 'Lanjutkan tindakan ini?'));
        }
        return openDialog('confirm', cfg);
    };

    window.swAlert = function (opts) {
        const cfg = typeof opts === 'string' ? { message: opts } : (opts || {});
        if (!dialog || typeof dialog.showModal !== 'function') {
            window.alert(cfg.message || 'Perhatian');
            return Promise.resolve(true);
        }
        return openDialog('alert', Object.assign({ warning: true }, cfg));
    };

    window.swPrompt = function (opts) {
        const cfg = typeof opts === 'string' ? { message: opts } : (opts || {});
        if (!dialog || typeof dialog.showModal !== 'function') {
            return Promise.resolve(window.prompt(cfg.message || '', cfg.defaultValue || ''));
        }
        return openDialog('prompt', cfg);
    };

    /* ======================================================================
       2 & 3. Executive Production-Ready SaaS Notifications (Toast + Inline Banners)
       ====================================================================== */
    const NOTIF_ICONS = {
        'door-open':
            '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">' +
            '<rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V7a5 5 0 0 1 9.9-1"/></svg>',
        'door-closed':
            '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">' +
            '<rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>',
        'success':
            '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">' +
            '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>',
        'warning':
            '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">' +
            '<path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>',
        'error':
            '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">' +
            '<circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>',
        'info':
            '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">' +
            '<circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>'
    };

    function detectNotifContext(message, type) {
        const msg = String(message || '').replace(/^[\s✓✔•]+/, '').trim();
        if (type === 'error') {
            return { variant: 'error', title: 'Gagal Memproses', cleanMessage: msg, duration: 6000 };
        }
        if (type === 'warning') {
            return { variant: 'warning', title: 'Perhatian', cleanMessage: msg, duration: 5200 };
        }
        if (/pintu.*dibuka|loker.*dibuka|buka\s+loker|pintu\s+terbuka/i.test(msg)) {
            return { variant: 'door-open', title: 'Status Loker Diperbarui', cleanMessage: msg, duration: 4800 };
        }
        if (/pintu.*ditutup|loker.*ditutup|tutup\s+loker|pintu\s+tertutup|dikunci/i.test(msg)) {
            return { variant: 'door-closed', title: 'Status Loker Diperbarui', cleanMessage: msg, duration: 4800 };
        }
        if (type === 'info') {
            return { variant: 'info', title: 'Informasi', cleanMessage: msg, duration: 4600 };
        }
        return { variant: 'success', title: 'Berhasil', cleanMessage: msg, duration: 4600 };
    }

    window.swToast = function (message, type, extraOpts) {
        const stack = document.getElementById('swToastStack');
        if (!stack || !message) return;

        const opts = Object.assign({}, extraOpts || {});
        const ctx = detectNotifContext(message, type || 'info');
        const variant = opts.variant || ctx.variant;
        const title = opts.title || ctx.title;
        const duration = opts.duration !== undefined ? opts.duration : ctx.duration;

        const el = document.createElement('div');
        el.className = 'sw-toast is-' + variant;
        el.setAttribute('role', variant === 'error' ? 'alert' : 'status');
        el.innerHTML =
            '<span class="sw-toast-ico" aria-hidden="true">' + (NOTIF_ICONS[variant] || NOTIF_ICONS.info) + '</span>' +
            '<div class="sw-toast-body">' +
                '<div class="sw-toast-title"></div>' +
                '<div class="sw-toast-text"></div>' +
            '</div>' +
            '<button type="button" class="sw-toast-close" aria-label="Tutup notifikasi">&times;</button>' +
            (duration > 0 ? '<div class="sw-toast-bar"><div class="sw-toast-bar-fill"></div></div>' : '');

        el.querySelector('.sw-toast-title').textContent = title;
        el.querySelector('.sw-toast-text').textContent = ctx.cleanMessage;

        let timer = null;
        let remaining = duration;
        let startedAt = Date.now();
        const barFill = el.querySelector('.sw-toast-bar-fill');

        const remove = () => {
            if (el.dataset.removing === '1') return;
            el.dataset.removing = '1';
            clearTimeout(timer);
            el.style.opacity = '0';
            el.style.transform = 'translateX(18px) scale(0.97)';
            el.style.transition = 'opacity 0.2s ease, transform 0.2s ease';
            setTimeout(() => el.remove(), 210);
        };

        el.querySelector('.sw-toast-close').addEventListener('click', remove);
        stack.appendChild(el);

        if (duration > 0) {
            const startCountdown = (ms) => {
                startedAt = Date.now();
                if (barFill) {
                    barFill.style.transition = 'none';
                    const ratio = Math.max(0, Math.min(1, ms / duration));
                    barFill.style.transform = 'scaleX(' + ratio + ')';
                    requestAnimationFrame(() => {
                        requestAnimationFrame(() => {
                            barFill.style.transition = 'transform ' + ms + 'ms linear';
                            barFill.style.transform = 'scaleX(0)';
                        });
                    });
                }
                timer = setTimeout(remove, ms);
            };
            startCountdown(remaining);

            el.addEventListener('mouseenter', () => {
                clearTimeout(timer);
                remaining = Math.max(400, remaining - (Date.now() - startedAt));
                if (barFill) {
                    const ratio = Math.max(0, Math.min(1, remaining / duration));
                    barFill.style.transition = 'none';
                    barFill.style.transform = 'scaleX(' + ratio + ')';
                }
            });
            el.addEventListener('mouseleave', () => {
                if (el.dataset.removing !== '1') startCountdown(remaining);
            });
        }
    };

    window.swPopup = function (opts) {
        const cfg = typeof opts === 'string' ? { message: opts } : (opts || {});
        if (!cfg.message) return;
        window.swToast(cfg.message, cfg.type || 'success', {
            title: cfg.title,
            variant: cfg.variant,
            duration: cfg.autoClose !== undefined ? cfg.autoClose : undefined
        });
    };

    /* Auto-upgrade legacy inline flash alerts (e.g. "✓ Pintu ditutup.") into executive banners */
    function upgradeInlineAlerts(root) {
        const selector = [
            '.inv-alert',
            '.br-alert',
            '.pm-alert',
            '.workflow-alert',
            '.scan-msg',
            '.alert.alert-success',
            '.alert.alert-danger',
            '.bp-alert',
            '.la-alert',
            '.ret-alert',
            '.chk-alert-error',
            '.auth-alert-success',
            '.auth-alert-error',
            '.fp-alert-error'
        ].join(', ');

        (root || document).querySelectorAll(selector).forEach((el) => {
            if (el.dataset.swBannerUpgraded === '1') return;
            if (el.hidden || el.style.display === 'none') return;
            el.dataset.swBannerUpgraded = '1';

            const isError =
                el.classList.contains('error') ||
                el.classList.contains('br-error') ||
                el.classList.contains('err') ||
                el.classList.contains('alert-danger') ||
                el.classList.contains('ret-alert') ||
                el.classList.contains('chk-alert-error') ||
                el.classList.contains('auth-alert-error') ||
                el.classList.contains('fp-alert-error') ||
                el.getAttribute('role') === 'alert';

            if (isError && el.classList.contains('inv-alert')) {
                el.classList.add('is-error');
            }

            const rawText = (el.textContent || '').trim();
            if (!rawText) return;

            const hasList = !!el.querySelector('ul, ol');
            const ctx = detectNotifContext(rawText, isError ? 'error' : 'success');
            const variant = isError ? 'error' : ctx.variant;

            // Preserve original list/rich content if present, otherwise use clean text
            const existingChildren = hasList ? Array.from(el.childNodes) : null;
            el.innerHTML = '';

            const ico = document.createElement('span');
            ico.className = 'sw-banner-ico is-' + variant;
            ico.setAttribute('aria-hidden', 'true');
            ico.innerHTML = NOTIF_ICONS[variant] || NOTIF_ICONS.success;

            const body = document.createElement('div');
            body.className = 'sw-banner-body';

            const title = document.createElement('div');
            title.className = 'sw-banner-title';
            title.textContent = ctx.title;

            const msg = document.createElement('div');
            msg.className = 'sw-banner-msg';
            if (existingChildren) {
                existingChildren.forEach((node) => {
                    if (node.nodeType === Node.TEXT_NODE) {
                        node.textContent = node.textContent.replace(/^[\s✓✔•]+/, '');
                    }
                    msg.appendChild(node);
                });
            } else {
                msg.textContent = ctx.cleanMessage;
            }

            body.appendChild(title);
            body.appendChild(msg);

            const closeBtn = document.createElement('button');
            closeBtn.type = 'button';
            closeBtn.className = 'sw-banner-close';
            closeBtn.setAttribute('aria-label', 'Tutup pemberitahuan');
            closeBtn.innerHTML = '&times;';
            closeBtn.addEventListener('click', () => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(-4px)';
                el.style.transition = 'opacity 0.18s ease, transform 0.18s ease';
                setTimeout(() => el.remove(), 190);
            });

            el.appendChild(ico);
            el.appendChild(body);
            el.appendChild(closeBtn);
        });
    }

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

    /* ======================================================================
       4. Single Universal Custom Select (Zero Duplicates, Smooth Portal)
       ====================================================================== */
    const backdrop = document.getElementById('swSelectBackdrop');
    let activePopover = null;
    let activeWrapper = null;

    function closeActiveSelect(immediate) {
        const pop = activePopover;
        const wrap = activeWrapper;
        activePopover = null;
        activeWrapper = null;

        if (wrap) {
            wrap.classList.remove('is-open');
            wrap.querySelector('.sw-select-trigger')?.setAttribute('aria-expanded', 'false');
        }
        backdrop?.classList.remove('is-open');

        if (pop) {
            if (immediate || window.innerWidth <= 640) {
                pop.remove();
            } else {
                pop.classList.add('is-closing');
                setTimeout(() => pop.remove(), 145);
            }
        }
    }

    backdrop?.addEventListener('click', () => closeActiveSelect(false));
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && activePopover) closeActiveSelect(false);
    });
    window.addEventListener('resize', () => { if (activePopover) closeActiveSelect(true); });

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
        if (select.dataset.swSelectEnhanced === '1' || select.dataset.swSelectInit === '1') return;
        if (select.closest('.sw-select') || select.closest('.iot-select-wrapper')) return;

        select.dataset.swSelectEnhanced = '1';
        select.dataset.swSelectInit = '1';

        const isInline = select.dataset.inlineSelect === 'true' || !!select.closest('.sort-control-inline');
        const isCompact = !!select.closest('td, .br-actions');

        const wrapper = document.createElement('div');
        wrapper.className = 'sw-select' + (isInline ? ' is-inline' : '') + (isCompact ? ' is-compact' : '');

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

        // Sync programmatic select.value / select.selectedIndex changes
        const valDesc = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'value');
        if (valDesc && valDesc.set) {
            try {
                Object.defineProperty(select, 'value', {
                    configurable: true,
                    get: function () { return valDesc.get.call(this); },
                    set: function (v) { valDesc.set.call(this, v); syncTrigger(); }
                });
            } catch (e) {}
        }
        const idxDesc = Object.getOwnPropertyDescriptor(HTMLSelectElement.prototype, 'selectedIndex');
        if (idxDesc && idxDesc.set) {
            try {
                Object.defineProperty(select, 'selectedIndex', {
                    configurable: true,
                    get: function () { return idxDesc.get.call(this); },
                    set: function (v) { idxDesc.set.call(this, v); syncTrigger(); }
                });
            } catch (e) {}
        }

        new MutationObserver(syncTrigger).observe(select, {
            childList: true,
            subtree: true,
            attributes: true,
            attributeFilter: ['disabled']
        });

        trigger.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            if (select.disabled) return;
            if (activeWrapper === wrapper) {
                closeActiveSelect(false);
                return;
            }
            closeActiveSelect(true);

            const popover = document.createElement('div');
            popover.className = 'sw-select-popover';
            popover.setAttribute('role', 'listbox');

            const sheetHead = document.createElement('div');
            sheetHead.className = 'sw-select-sheet-head';
            sheetHead.innerHTML = '<span class="sw-select-sheet-handle"></span><div class="sw-select-sheet-bar"><p class="sw-select-sheet-title"></p><button type="button" class="sw-select-sheet-close" aria-label="Tutup">&times;</button></div>';
            sheetHead.querySelector('.sw-select-sheet-title').textContent = getSelectTitle(select);
            sheetHead.querySelector('.sw-select-sheet-close').addEventListener('click', () => closeActiveSelect(false));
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
                        const changed = select.selectedIndex !== idx;
                        select.selectedIndex = idx;
                        syncTrigger();
                        if (changed) {
                            select.dispatchEvent(new Event('input', { bubbles: true }));
                            select.dispatchEvent(new Event('change', { bubbles: true }));
                        }
                        closeActiveSelect(false);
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
                    popover.style.transformOrigin = 'bottom center';
                } else {
                    popover.style.top = (rect.bottom + 6) + 'px';
                    popover.style.transformOrigin = 'top center';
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

    const flashPayload = @json($swFlashPayload);

    function bootstrap() {
        upgradeInlineAlerts(document);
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

        if (flashPayload && flashPayload.message) {
            setTimeout(() => {
                window.swPopup({
                    message: flashPayload.message,
                    type: flashPayload.type || 'success'
                });
            }, 140);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bootstrap);
    } else {
        bootstrap();
    }
})();
</script>
