(() => {
    'use strict';
    const loader = document.getElementById('hubTransit');
    if (!loader) return;
    const start = () => loader.dispatchEvent(new Event('hub:start'));
    const finish = () => loader.dispatchEvent(new Event('hub:finish'));

    // Wait until all handlers have had the opportunity to cancel native navigation.
    function nativeRequest(event, url, target) {
        if (target && target.toLowerCase() !== '_self') return;
        let next;
        try { next = new URL(url, location.href); } catch { return; }
        if (next.origin !== location.origin || !/^https?:$/.test(next.protocol)) return;
        if (event.type === 'click' && next.pathname === location.pathname && next.search === location.search) return;
        queueMicrotask(() => { if (!event.defaultPrevented) start(); });
    }
    window.addEventListener('click', event => {
        if (event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        const link = event.target.closest?.('a[href]');
        if (!link || link.matches('[download],[data-no-loading],[aria-disabled="true"]')) return;
        nativeRequest(event, link.href, link.target);
    });
    window.addEventListener('submit', event => {
        const form = event.target;
        if (event.defaultPrevented || form.method === 'dialog' ||
            form.matches('[data-save-form],[data-cart-add],#reset-form,[data-no-loading]:not(#browseForm)')) return;
        const source = event.submitter;
        nativeRequest(event, source?.getAttribute('formaction') || form.action,
            source?.getAttribute('formtarget') || form.target);
    });
    window.addEventListener('popstate', finish);

    const reduce = matchMedia('(prefers-reduced-motion: reduce)');
    const limited = navigator.connection?.saveData;
    if (limited || !Element.prototype.animate) return;
    const active = new Set();
    function play(node, frames, duration, delay = 0) {
        if (reduce.matches || document.hidden) return;
        const motion = node.animate(frames, {
            duration, delay, easing:'cubic-bezier(.2,.8,.28,1)', fill:'backwards'
        });
        active.add(motion);
        motion.onfinish = motion.oncancel = () => active.delete(motion);
    }
    reduce.addEventListener('change', () => {
        if (reduce.matches) active.forEach(animation => animation.cancel());
    });

    // Never hide content while waiting for the observer.
    if ('IntersectionObserver' in window) {
        const targets = [
            '.gh-hero-left','.gh-hero-right','.gh-feature-card','.gh-ai-example','.gh-project-card',
            '.landing-steps li','.story-grid article','.gh-cta-banner','.hub-product','.project-item-card',
            '.auth-card','.reg-card','#recovery section','.dbm-card','.dbm-glance-card','.bp-unit-card',
            '.bp-stat-card','.bp-loan-card','.pdt-card','.chk-card','.stat-card','.admin-content .panel',
            '.step-guide-card','.sp-card','.hub-card','.ab-feature-card','#hubFooter details'
        ];
        const observer = new IntersectionObserver(entries => {
            let order = 0;
            for (const entry of entries) {
                if (!entry.isIntersecting) continue;
                const node = entry.target;
                observer.unobserve(node);
                if (node.contains(document.activeElement)) continue;
                play(node, [{opacity:.55,translate:'0 12px'}, {opacity:1,translate:'0 0'}],
                    360, Math.min(order++, 5) * 42);
            }
        }, {threshold:0});
        document.querySelectorAll(targets.join(',')).forEach(node => observer.observe(node));
    }

    document.addEventListener('pointerdown', event => {
        if (reduce.matches || event.button !== 0 || !event.isPrimary) return;
        const control = event.target.closest?.('button:not(:disabled),a[href],summary');
        if (!control || control.matches('[aria-disabled="true"],.project-card-media,.gh-proj-thumb')) return;
        play(control, [{scale:'1'}, {scale:'.955',offset:.35}, {scale:'1'}], 210);
    }, {passive:true});

    const locker = document.querySelector('#landing .gh-hero-card');
    if (locker) {
        let frame = 0;
        const shine = event => {
            if (reduce.matches || frame) return;
            frame = requestAnimationFrame(() => {
                frame = 0;
                const bounds = locker.getBoundingClientRect();
                locker.style.setProperty('--light-x', (event.clientX - bounds.left) + 'px');
                locker.style.setProperty('--light-y', (event.clientY - bounds.top) + 'px');
            });
        };
        locker.addEventListener('pointermove', shine, {passive:true});
        locker.addEventListener('pointerdown', shine, {passive:true});
    }

    // Animate only confirmed cart and saved-project updates.
    if ('MutationObserver' in window) {
        const feedback = new MutationObserver(entries => {
            const changed = new Set(entries.map(entry => entry.target));
            for (const node of changed) {
                if (node.hidden || node.getAttribute('aria-pressed') === 'false') continue;
                play(node, [{scale:'1'},{scale:'1.22',offset:.35},{scale:'.95',offset:.7},{scale:'1'}],390);
            }
        });
        document.querySelectorAll('[data-cart-count]').forEach(node => feedback.observe(node,{childList:true}));
        document.querySelectorAll('[data-save-btn]').forEach(node => feedback.observe(node,{
            attributes:true, attributeFilter:['aria-pressed']
        }));
    }
})();
