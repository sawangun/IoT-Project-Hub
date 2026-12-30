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
    loader.hidden = false;
    let panelTimer, fallback;
    function finish() {
        clearTimeout(panelTimer);
        clearTimeout(fallback);
        loader.classList.remove('is-pending', 'show-board');
    }
    function start() {
        finish();
        loader.classList.add('is-pending');
        panelTimer = setTimeout(() => loader.classList.add('show-board'), 260);
        fallback = setTimeout(finish, 4500);
    }
    loader.addEventListener('hub:start', start);
    loader.addEventListener('hub:finish', finish);
    document.addEventListener('DOMContentLoaded', finish, {once:true});
    window.addEventListener('pageshow', finish);
    window.addEventListener('pagehide', finish);
    window.addEventListener('pointerdown', finish, {passive:true});
    window.addEventListener('keydown', finish);
    start();
})();
</script>
