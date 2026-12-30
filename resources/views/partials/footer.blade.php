@php
    $hubHome = auth()->check() ? route('dashboard') : url('/');
    $hubLinks = [
        'Navigasi Utama' => [
            'Beranda Utama' => $hubHome,
            'Jelajahi Proyek' => route('projects.index'),
            'Kit & Komponen' => route('catalog.index'),
            'Asisten AI' => auth()->check() ? route('ai.index') : url('/#asisten-ai'),
            'Tentang Kami' => url('/tentang-kami'),
        ],
        'Layanan Peminjaman' => array_filter([
            'Peminjaman Berlangsung' => in_array(auth()->user()?->role, ['mahasiswa','dosen','admin'], true) ? route('borrow.index') : null,
            'Riwayat Peminjaman' => auth()->check() ? route('user.history') : null,
            'Masuk' => auth()->guest() ? route('login') : null,
            'Daftar Akun' => auth()->guest() ? route('register') : null,
            'Lupa Kata Sandi' => auth()->guest() ? route('password.request') : null,
            'Panduan Peminjaman' => auth()->check() ? route('guide') : url('/#cara-kerja'),
            'Cari Perangkat' => route('catalog.index'),
        ]),
        'Kategori IoT' => [
            'Semua Kategori Proyek' => route('projects.index'),
            'Sensor & Modul' => route('catalog.index', ['category' => 'Sensor & Modul']),
            'Bundle Kit Proyek' => route('catalog.index', ['type' => 'kit']),
            'Komponen Satuan' => route('catalog.index', ['type' => 'component']),
        ],
    ];
    if (auth()->guest()) {
        $hubLinks = ['Layanan Peminjaman' => $hubLinks['Layanan Peminjaman']];
    }
    $hubIcons = [
        'M22 12a10 10 0 1 1-20 0 10 10 0 0 1 20 0ZM16 8l-2.5 5.5L8 16l2.5-5.5Z',
        'M10 11a6 6 0 1 1 4 4L11 18H8v3H3v-4ZM17 7h.01',
        'M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z',
    ];
@endphp
<link rel="stylesheet" href="{{ asset('css/hub-footer.css') }}?v=2">
<footer id="hubFooter" @guest class="hf-guest" @endguest>
    <div class="hf-grid">
        <div class="hf-status"><strong>IoT Smart Locker System Online</strong><span>Gedung FTI UNSAP · Sumedang, Jawa Barat</span></div>
        <div class="hf-brand">
            <a href="{{ $hubHome }}">
                <img src="{{ asset('logo/logo-iot-hub-loker.svg') }}" alt="" width="36" height="36">
                <span>IoT Hub<small>KAMPUS UNSAP</small></span>
            </a>
            <p>Temukan proyek riset, pelajari rangkaian, dan pinjam kit IoT lewat Smart Locker di kampus UNSAP.</p>
        </div>
        @foreach($hubLinks as $group => $links)
            <details>
                <summary>
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true"><path d="{{ $hubIcons[auth()->guest() ? 1 : $loop->index] }}"/></svg>
                    {{ $group }}
                </summary>
                <nav aria-label="{{ $group }}">
                    @foreach($links as $label => $href)
                        <a href="{{ $href }}">{{ $label }}</a>
                    @endforeach
                </nav>
            </details>
        @endforeach
        <div class="hf-base">
            <span>© {{ date('Y') }} IoT Project Hub — Sawangun Digital. Dikembangkan untuk Ekosistem Riset Kampus.</span>
            <nav aria-label="Informasi layanan">
                <a href="{{ route('service.info') }}#data">Penggunaan Data</a>
                <a href="{{ route('service.info') }}#peminjaman">Ketentuan Peminjaman</a>
            </nav>
        </div>
    </div>
</footer>
<script>
(() => {
    const desktop = matchMedia('(min-width: 801px)');
    const cards = document.querySelectorAll('#hubFooter details');
    const layout = () => cards.forEach(card => {
        card.open = desktop.matches;
        card.querySelector('summary').tabIndex = desktop.matches ? -1 : 0;
    });
    cards.forEach(card => {
        card.querySelector('summary').addEventListener('click', event => {
            if (desktop.matches) event.preventDefault();
        });
        card.addEventListener('toggle', () => {
            if (!desktop.matches && card.open) cards.forEach(other => {
                if (other !== card) other.open = false;
            });
        });
    });
    desktop.addEventListener('change', layout);
    layout();
})();
</script>
