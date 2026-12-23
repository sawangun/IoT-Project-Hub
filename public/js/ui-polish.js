/* Sawangun IoT Hub — Lightweight UX Micro-Interactions (Backend-Safe)
 * 1. Sticky navbar glassmorphism state (.is-scrolled)
 * 2. Anti double-submit loading spinner on standard POST forms
 * 3. Smooth floating Scroll-to-Top button on long pages
 */
(function () {
    'use strict';

    /* 1. Sticky Navbar Scroll State */
    function initStickyHeader() {
        var navbar = document.querySelector('.gh-navbar');
        var adminBar = document.querySelector('.admin-topbar-unified');
        var ticking = false;

        function update() {
            var y = window.scrollY || window.pageYOffset || 0;
            if (navbar) navbar.classList.toggle('is-scrolled', y > 12);
            if (adminBar) adminBar.classList.toggle('is-scrolled', y > 12);
            ticking = false;
        }

        window.addEventListener('scroll', function () {
            if (!ticking) {
                window.requestAnimationFrame(update);
                ticking = true;
            }
        }, { passive: true });
        update();
    }

    /* 2. Anti Double-Submit Loading State */
    function resetSubmitButtons() {
        document.querySelectorAll('.sw-btn-loading').forEach(function (btn) {
            btn.classList.remove('sw-btn-loading');
            btn.disabled = false;
            btn.removeAttribute('aria-busy');
        });
    }

    function initFormLoading() {
        document.addEventListener('submit', function (e) {
            var form = e.target;
            if (!form || form.tagName !== 'FORM') return;

            var method = (form.getAttribute('method') || 'get').toLowerCase();
            if (method === 'get') return;
            if (form.hasAttribute('data-save-form') || form.hasAttribute('data-no-loading')) return;
            if (e.defaultPrevented) return;
            if (typeof form.checkValidity === 'function' && !form.checkValidity()) return;

            var submitter = e.submitter || form.querySelector('button[type="submit"]:not([disabled]), input[type="submit"]:not([disabled])');
            if (!submitter || submitter.tagName === 'INPUT') return;

            // Tunda satu tick agar browser tetap mengirim nilai name/value dari tombol submit yang diklik
            window.setTimeout(function () {
                if (e.defaultPrevented) return;
                submitter.classList.add('sw-btn-loading');
                submitter.setAttribute('aria-busy', 'true');
                submitter.disabled = true;
            }, 0);
        });

        // Reset tombol saat user kembali memakai tombol Back browser (bfcache)
        window.addEventListener('pageshow', function (ev) {
            if (ev.persisted) resetSubmitButtons();
        });
    }

    /* 3. Floating Smooth Scroll-to-Top Button */
    function initScrollTop() {
        if (document.querySelector('.sw-scroll-top')) return;
        var docHeight = Math.max(document.body.scrollHeight, document.documentElement.scrollHeight);
        if (docHeight < window.innerHeight * 1.55) return;

        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'sw-scroll-top';
        btn.setAttribute('aria-label', 'Kembali ke atas');
        btn.setAttribute('title', 'Kembali ke atas');
        btn.innerHTML =
            '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' +
            '<path d="M18 15l-6-6-6 6"/></svg>';

        btn.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        document.body.appendChild(btn);

        var ticking = false;
        function sync() {
            var y = window.scrollY || window.pageYOffset || 0;
            btn.classList.toggle('is-visible', y > 420);
            ticking = false;
        }
        window.addEventListener('scroll', function () {
            if (!ticking) {
                window.requestAnimationFrame(sync);
                ticking = true;
            }
        }, { passive: true });
        sync();
    }

    function init() {
        initStickyHeader();
        initFormLoading();
        initScrollTop();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
