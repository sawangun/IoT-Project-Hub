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

    // Start entrances after the loader so they are visible on slower connections.
    function afterLayout(callback) {
        if (document.documentElement.classList.contains('hub-ready')) callback();
        else document.addEventListener('hub:ready', callback, {once:true});
    }
    const enter = (node, delay) => {
        play(node, [{opacity:.38,translate:'0 15px'}, {opacity:1,translate:'0 0'}], 430, delay);
        const icon = node.querySelector('.gh-feat-icon,.stat-icon,.bp-stat-icon,.pdt-avatar,.chk-step-num,.landing-steps svg');
        if (icon) play(icon, [{rotate:'-16deg',scale:'.6'},{rotate:'6deg',scale:'1.11',offset:.62},{rotate:'0deg',scale:'1'}],540,delay+110);
        if (node.matches('.gh-ai-example')) {
            node.querySelectorAll('.gh-ai-msg').forEach((bubble,i) => {
                const x = bubble.classList.contains('user') ? '16px' : '-16px';
                play(bubble, [{opacity:0,translate:x+' 8px',scale:'.95'}, {opacity:1,translate:'0 0',scale:'1'}],410,delay+165+i*235);
            });
        }
    };
    if ('IntersectionObserver' in window) {
        const targets = [
            '.gh-hero-left','.gh-hero-right','.gh-feature-card','.gh-ai-example','.gh-project-card',
            '.landing-steps li','.story-grid article','.gh-cta-banner','.hub-product','.project-item-card',
            '.auth-card','.reg-card','#recovery section','.dbm-card','.dbm-glance-card','.bp-unit-card',
            '.bp-stat-card','.bp-loan-card','.pdt-card','.chk-card','.stat-card','.admin-content .panel',
            '.step-guide-card','.pdt-member-card','.ab-dev-card','.ab-lab-card','.ab-location-card','.ab-hero','.dbm-hero-wrap',
            '.bp-hero-card','.chk-hero','.hp-hero-card','.hp-card','.hub-intro','.cart-row','.gh-ai-list li',
            '.gh-section-head','.hub-band header','.pdt-hero-card','.sp-card','.hub-card','.ab-feature-card','#hubFooter details'
        ];
        const observer = new IntersectionObserver(entries => {
            let order = 0;
            for (const entry of entries) {
                if (!entry.isIntersecting) continue;
                const node = entry.target;
                observer.unobserve(node);
                if (node.contains(document.activeElement)) continue;
                enter(node, Math.min(order++, 6) * 55);
            }
        }, {threshold:0});
        afterLayout(() => document.querySelectorAll(targets.join(',')).forEach(node => observer.observe(node)));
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

    // Continue the loader's circuit motif in the page header.
    afterLayout(() => {
        const host = document.querySelector('.gh-hero,.dbm-hero-wrap,.pdt-hero-card,.chk-hero,.bp-hero-card,.hp-hero-card,.ab-hero');
        if (!host || reduce.matches) return;
        const svg = document.createElementNS('http://www.w3.org/2000/svg','svg');
        svg.setAttribute('class','hub-traces');
        svg.setAttribute('viewBox','0 0 400 160');
        svg.setAttribute('aria-hidden','true');
        svg.setAttribute('focusable','false');
        const tracks = [
            'M410 18H246L202 62H78L46 94H4',
            'M410 48H249L210 87H129L91 125H34',
            'M410 80H292L248 124H182L154 152H112'
        ];
        for (const d of tracks) {
            const path = document.createElementNS(svg.namespaceURI,'path');
            path.setAttribute('d',d);
            svg.append(path,path.cloneNode());
        }
        if (getComputedStyle(host).position === 'static') host.classList.add('hub-trace-host');
        host.append(svg);
    });

    // Keep decorative effects out of the layout and remove them even on cancellation.
    function spark(x,y,dx,dy,color) {
        const dot = document.createElement('i');
        dot.className = 'hub-spark';
        dot.setAttribute('aria-hidden','true');
        dot.style.cssText = 'left:'+x+'px;top:'+y+'px;background:'+color;
        document.body.appendChild(dot);
        const flight = dot.animate([
            {transform:'translate(-50%,-50%) scale(.35)',opacity:0},
            {opacity:1,offset:.22},
            {transform:'translate('+dx+'px,'+dy+'px) scale(.2)',opacity:0}
        ],{duration:510,easing:'cubic-bezier(.18,.7,.33,1)'});
        flight.onfinish = flight.oncancel = () => dot.remove();
    }
    function celebrate(node) {
        if (reduce.matches || document.hidden) return;
        const rect = node.getBoundingClientRect();
        if (!rect.width || rect.bottom < 0 || rect.top > innerHeight) return;
        for (let i=0; i<9; i++) {
            const angle = i*2*Math.PI/9;
            const distance = 25 + 13*(i%2);
            spark(rect.left+rect.width/2,rect.top+rect.height/2,
                Math.cos(angle)*distance, Math.sin(angle)*distance,
                ['#2563eb','#0dc7a6','#ffb33d'][i%3]);
        }
    }
    document.addEventListener('click', event => {
        if (reduce.matches) return;
        const trigger = event.target.closest?.('.open-product');
        if (!trigger) return;
        const dialog = document.getElementById(trigger.getAttribute('aria-controls'));
        if (!dialog?.open) return;
        dialog.querySelectorAll('.info-scroll img,.info-copy h2,.info-copy dl,.info-end a').forEach((part,i) => {
            play(part,[{opacity:.25,translate:'0 12px'},{opacity:1,translate:'0 0'}],335,80+60*i);
        });
    });

    // Animate only confirmed cart and saved-project updates.
    if ('MutationObserver' in window) {
        const feedback = new MutationObserver(entries => {
            const changed = new Set(entries.map(entry => entry.target));
            for (const node of changed) {
                if (node.hidden || node.getAttribute('aria-pressed') === 'false') continue;
                celebrate(node);
                play(node, [{scale:'1'},{scale:'1.22',offset:.35},{scale:'.95',offset:.7},{scale:'1'}],390);
            }
        });
        document.querySelectorAll('[data-cart-count]').forEach(node => feedback.observe(node,{childList:true}));
        document.querySelectorAll('[data-save-btn]').forEach(node => feedback.observe(node,{
            attributes:true, attributeFilter:['aria-pressed']
        }));
    }
})();
