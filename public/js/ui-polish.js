/* Sawangun IoT Hub — Lightweight UX Micro-Interactions (Backend-Safe)
 * 1. Sticky navbar glassmorphism state (.is-scrolled)
 * 2. Anti double-submit loading spinner on standard POST forms
 * 3. Floating Scroll-to-Top button on long pages
 * 4. Smart +62 Phone Input Normalizer ([data-phone-62])
 * 5. Erafone-Style Collapsible Filter Sidebar ([data-ef-layout])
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

            window.setTimeout(function () {
                if (e.defaultPrevented) return;
                submitter.classList.add('sw-btn-loading');
                submitter.setAttribute('aria-busy', 'true');
                submitter.disabled = true;
            }, 0);
        });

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

    /* 5. Smart +62 Phone Input Normalizer */
    function stripIdPhonePrefix(raw) {
        var digits = String(raw || '').replace(/[^\d]/g, '');
        if (digits.indexOf('62') === 0) {
            digits = digits.slice(2);
        }
        while (digits.indexOf('0') === 0) {
            digits = digits.slice(1);
        }
        return digits;
    }

    function initPhone62Inputs() {
        var inputs = document.querySelectorAll('input[data-phone-62]');
        if (!inputs.length) return;

        inputs.forEach(function (input) {
            if (input.value) {
                input.value = stripIdPhonePrefix(input.value);
            }

            input.addEventListener('input', function () {
                var cleaned = stripIdPhonePrefix(input.value);
                if (input.value !== cleaned) {
                    input.value = cleaned;
                }
            });

            input.addEventListener('paste', function () {
                window.setTimeout(function () {
                    input.value = stripIdPhonePrefix(input.value);
                }, 0);
            });

            var form = input.closest('form');
            if (form && !form.dataset.phone62Bound) {
                form.dataset.phone62Bound = '1';
                form.addEventListener('submit', function () {
                    form.querySelectorAll('input[data-phone-62]').forEach(function (el) {
                        var digits = stripIdPhonePrefix(el.value);
                        if (digits) {
                            el.value = '+62' + digits;
                        }
                    });
                });
            }
        });
    }

    /* 6. Erafone-Style Collapsible Filter Sidebar */
    function initErafoneFilterSidebars() {
        document.querySelectorAll('[data-ef-layout]').forEach(function (layout) {
            var sidebar = layout.querySelector('.ef-sidebar');
            var backdrop = layout.querySelector('.ef-backdrop');
            var toggles = document.querySelectorAll('[data-ef-toggle="' + layout.id + '"]');
            var closes = layout.querySelectorAll('[data-ef-close]');
            var mobileQuery = window.matchMedia('(max-width: 992px)');

            if (!sidebar) return;

            // Accordion group toggles
            sidebar.querySelectorAll('.ef-group-trigger').forEach(function (trigger) {
                trigger.addEventListener('click', function () {
                    var group = trigger.closest('.ef-group');
                    if (!group) return;
                    var isOpen = group.classList.toggle('is-open');
                    trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                });
            });

            function setMobileDrawer(open) {
                sidebar.classList.toggle('is-drawer-open', open);
                if (backdrop) backdrop.classList.toggle('is-open', open);
                document.body.classList.toggle('ef-drawer-active', open);
                document.body.style.overflow = open ? 'hidden' : '';
            }

            function syncToggleLabels() {
                var collapsed = layout.classList.contains('is-collapsed');
                toggles.forEach(function (btn) {
                    var lbl = btn.querySelector('[data-ef-toggle-label]');
                    if (lbl) {
                        lbl.textContent = 'Filter';
                    }
                    btn.classList.toggle('is-active', mobileQuery.matches ? sidebar.classList.contains('is-drawer-open') : !collapsed);
                    btn.setAttribute('aria-expanded', mobileQuery.matches ? String(sidebar.classList.contains('is-drawer-open')) : String(!collapsed));
                });
            }

            toggles.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    if (mobileQuery.matches) {
                        setMobileDrawer(!sidebar.classList.contains('is-drawer-open'));
                    } else {
                        layout.classList.toggle('is-collapsed');
                    }
                    syncToggleLabels();
                });
            });

            closes.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    if (mobileQuery.matches) {
                        setMobileDrawer(false);
                    } else {
                        layout.classList.add('is-collapsed');
                    }
                    syncToggleLabels();
                });
            });

            if (backdrop) {
                backdrop.addEventListener('click', function () {
                    setMobileDrawer(false);
                    syncToggleLabels();
                });
            }

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && sidebar.classList.contains('is-drawer-open')) {
                    setMobileDrawer(false);
                    syncToggleLabels();
                }
            });

            mobileQuery.addEventListener('change', function () {
                setMobileDrawer(false);
                syncToggleLabels();
            });

            syncToggleLabels();
        });
    }

    /* 7. Olshop-Style Sticky Filter Sub-Navbar (Hide on Scroll Down, Show on Scroll Up) */
    function initOlshopFilterSubnav() {
        var subnavs = document.querySelectorAll('[data-sw-filter-subnav]');
        var navbar = document.querySelector('.gh-navbar');

        function syncNavHeight() {
            var h = navbar ? Math.round(navbar.getBoundingClientRect().height) : 64;
            if (h > 0) {
                document.documentElement.style.setProperty('--gh-nav-height', h + 'px');
            }
        }
        syncNavHeight();
        window.addEventListener('resize', syncNavHeight, { passive: true });

        if (!subnavs.length) return;

        var lastY = window.scrollY || window.pageYOffset || 0;
        var ticking = false;
        var threshold = 6;

        function onScroll() {
            var y = window.scrollY || window.pageYOffset || 0;
            var drawerOpen = !!document.querySelector('.ef-sidebar.is-drawer-open');

            if (drawerOpen || y <= 72) {
                subnavs.forEach(function (el) { el.classList.remove('is-hidden'); });
                lastY = y;
                ticking = false;
                return;
            }

            var diff = y - lastY;
            if (Math.abs(diff) >= threshold) {
                if (diff > 0) {
                    subnavs.forEach(function (el) { el.classList.add('is-hidden'); });
                } else {
                    subnavs.forEach(function (el) { el.classList.remove('is-hidden'); });
                }
                lastY = y;
            }
            ticking = false;
        }

        window.addEventListener('scroll', function () {
            if (!ticking) {
                window.requestAnimationFrame(onScroll);
                ticking = true;
            }
        }, { passive: true });
    }

    function init() {
        initStickyHeader();
        initFormLoading();
        initScrollTop();
        initPhone62Inputs();
        initErafoneFilterSidebars();
        initOlshopFilterSubnav();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
