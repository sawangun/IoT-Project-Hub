{{-- Shown only while a real document request is pending. --}}
<div id="hubTransit" aria-hidden="true" hidden>
    <div class="transit-line"></div>
    <div class="transit-panel">
        <div class="transit-board">
            <svg viewBox="0 0 320 140" fill="none" aria-hidden="true">
                <defs>
                    <g id="hubWires" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 70H119"/>
                        <path d="M31 39H73L92 58H122"/>
                        <path d="M58 14H88L123 49H133"/>
                        <path d="M26 98H68L84 82H122"/>
                        <path d="M64 124H89L124 89H132"/>
                    </g>
                    <g id="hubNodes">
                        <circle cx="12" cy="70" r="3"/><circle cx="31" cy="39" r="3"/>
                        <circle cx="58" cy="14" r="3"/><circle cx="26" cy="98" r="3"/><circle cx="64" cy="124" r="3"/>
                    </g>
                </defs>
                <g stroke="#bfd7ff" stroke-width="1.6">
                    <use href="#hubWires"/><use href="#hubWires" transform="translate(320 0) scale(-1 1)"/>
                </g>
                <g class="transit-signals" stroke-width="2.6">
                    <use href="#hubWires" stroke="#2563eb"/>
                    <use href="#hubWires" stroke="#00a49c" transform="translate(320 0) scale(-1 1)"/>
                </g>
                <use href="#hubNodes" fill="#5689ef"/>
                <use href="#hubNodes" fill="#14b8a6" transform="translate(320 0) scale(-1 1)"/>
                <circle cx="160" cy="70" r="43" stroke="#8ab6ff" stroke-width="1.5"/>
                <circle class="transit-orbit" cx="160" cy="70" r="43" stroke="#2563eb" stroke-width="3" stroke-linecap="round" stroke-dasharray="42 93"/>
            </svg>
            <img src="{{ asset('logo/logo-iot-hub-loker.svg') }}" width="58" height="58" alt="">
        </div>
        <strong>IoT Hub</strong>
        <span>Memuat halaman<span class="transit-dots">...</span></span>
    </div>
</div>
<script>
(() => {
    const loader = document.getElementById('hubTransit');
    const root = document.documentElement;
    let panelTimer, fallback, frame, changes, revision = 0;
    function finish() {
        ++revision;
        clearTimeout(panelTimer);
        clearTimeout(fallback);
        cancelAnimationFrame(frame);
        changes?.disconnect();
        loader.classList.remove('is-pending', 'show-board', 'initial-board');
        if (!root.classList.contains('hub-ready')) {
            root.classList.add('hub-ready');
            document.dispatchEvent(new Event('hub:ready'));
        }
    }

    // Wait for the first viewport, not images in closed dialogs or below the fold.
    async function settle(ticket) {
        if (ticket !== revision) return;
        const visible = Array.from(document.images).filter(image => {
            const rect = image.getBoundingClientRect();
            return rect.width && rect.height && rect.bottom > 0 && rect.top < innerHeight;
        });
        const images = visible.map(image => {
            if (image.loading === 'lazy') image.loading = 'eager';
            return image.decode?.();
        });
        await Promise.allSettled([document.fonts?.ready, ...images]);
        if (ticket !== revision) return;

        let lastChange = performance.now(), lastBox = '', samples = 0;
        if (window.PerformanceObserver?.supportedEntryTypes?.includes('layout-shift')) {
            changes = new PerformanceObserver(() => { lastChange = performance.now(); });
            changes.observe({type:'layout-shift'});
        }
        const main = document.querySelector('main') || document.body;
        function sample(now) {
            if (ticket !== revision) return;
            const box = main.getBoundingClientRect();
            const size = [box.top, box.width, box.height, root.scrollHeight].join('/');
            if (size !== lastBox || document.fonts?.status === 'loading') {
                lastBox = size;
                lastChange = now;
                samples = 0;
            }
            if (++samples >= 3 && now - lastChange >= 160) finish();
            else frame = requestAnimationFrame(sample);
        }
        frame = requestAnimationFrame(sample);
    }

    loader.hidden = false;
    loader.classList.add('is-pending', 'show-board', 'initial-board');
    const initial = revision;
    window.addEventListener('load', () => settle(initial).catch(() => {
        if (initial === revision) finish();
    }), {once:true});
    // A stalled external asset must not permanently block the interface.
    fallback = setTimeout(finish, 12000);
    loader.addEventListener('hub:start', () => {
        finish();
        loader.classList.add('is-pending');
        panelTimer = setTimeout(() => loader.classList.add('show-board'), 260);
        fallback = setTimeout(finish, 12000);
    });
    loader.addEventListener('hub:finish', finish);
    window.addEventListener('pageshow', event => { if (event.persisted) finish(); });
    window.addEventListener('pagehide', finish);
    window.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !loader.classList.contains('initial-board')) finish();
    });
})();
</script>
