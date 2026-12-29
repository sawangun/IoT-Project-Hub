{{-- NAVBAR SERAGAM UNTUK SEMUA HALAMAN --}}
<header class="gh-navbar">
    <div class="gh-container gh-nav-inner">
        <a href="{{ auth()->check() && Route::has('dashboard') ? route('dashboard') : url('/') }}" class="gh-brand">
            <span class="gh-brand-icon">
                <img src="{{ asset('logo/logo-iot-hub-loker.svg') }}" alt="Logo IoT Hub" width="36" height="36" style="width:100%;height:100%;object-fit:contain;display:block;">
            </span>
            <span class="gh-brand-text">
                <strong>IoT Hub</strong>
                <small>KAMPUS UNSAP</small>
            </span>
        </a>

        @auth
            {{-- NAVBAR SAAT SUDAH LOGIN --}}
            <nav class="gh-nav-links" id="ghNavMenu">
                <a href="{{ Route::has('dashboard') ? route('dashboard') : url('/dashboard') }}"
                   class="{{ request()->routeIs('dashboard') || request()->is('/') ? 'active' : '' }}">
                    Beranda
                </a>

                <a href="{{ Route::has('projects.index') ? route('projects.index') : url('/projects') }}"
                   class="{{ request()->routeIs('projects.index', 'projects.show') ? 'active' : '' }}">
                    Proyek
                </a>

                <a href="{{ Route::has('catalog.index') ? route('catalog.index') : url('/kits-komponen') }}"
                   class="{{ request()->routeIs('catalog.*') ? 'active' : '' }}">
                    Kit & Komponen
                </a>



                @if(in_array(auth()->user()?->role, ['mahasiswa','dosen','admin'], true))
                <div class="gh-dropdown" id="globalPeminjamanDropdown">
                    <button type="button"
                            class="gh-dropdown-trigger {{ request()->routeIs('borrow.*', 'user.history') ? 'active' : '' }}"
                            onclick="toggleGlobalPeminjamanMenu(event)">
                        Peminjaman
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4">
                            <polyline points="6 9 12 15 18 9"/>
                        </svg>
                    </button>
                    <div class="gh-dropdown-menu">
                        <a href="{{ Route::has('borrow.index') ? route('borrow.index') : url('/peminjaman') }}" class="gh-dropdown-item">
                            <span class="gh-dd-icon">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                                </svg>
                            </span>
                            <span class="gh-dd-text">
                                <strong>Peminjaman Berlangsung</strong>
                                <small>Cek tiket QR & status kit aktif</small>
                            </span>
                        </a>

                        <a href="{{ Route::has('user.history') ? route('user.history') : url('/riwayat-transaksi') }}" class="gh-dropdown-item">
                            <span class="gh-dd-icon">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>
                                </svg>
                            </span>
                            <span class="gh-dd-text">
                                <strong>Riwayat Peminjaman</strong>
                                <small>Arsip transaksi & pengembalian</small>
                            </span>
                        </a>

                        <a href="{{ url('/#cara-kerja') }}" class="gh-dropdown-item">
                            <span class="gh-dd-icon">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/>
                                </svg>
                            </span>
                            <span class="gh-dd-text">
                                <strong>Panduan Peminjaman</strong>
                                <small>Alur scan QR & aturan loker</small>
                            </span>
                        </a>
                    </div>
                </div>
                @endif

                <a href="{{ Route::has('ai.index') ? route('ai.index') : url('/asisten-ai') }}"
                   class="{{ request()->routeIs('ai.*') ? 'active' : '' }}">
                    Asisten AI
                </a>
                <a href="{{ Route::has('about') ? route('about') : url('/tentang-kami') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">Tentang Kami</a>
                <form action="{{ request()->routeIs('catalog.*') ? route('catalog.index') : route('projects.index') }}" method="GET" class="gh-search-box gh-mobile-search" role="search">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    <input type="search" id="navSearchInputMobile" name="q" placeholder="Cari proyek, kit, atau komponen..." value="{{ request('q') }}" aria-label="Cari proyek, kit, atau komponen">
                    <button type="submit" aria-label="Cari">Cari</button>
                </form>
            </nav>

            <div class="gh-nav-actions">
                <form action="{{ request()->routeIs('catalog.*') ? route('catalog.index') : route('projects.index') }}" method="GET" class="gh-search-box">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                    </svg>
                    <input type="text" id="navSearchInput" name="q" placeholder="Cari..." value="{{ request('q') }}">
                    <kbd>Ctrl K</kbd>
                </form>

                <button type="button" class="sw-theme-toggle" data-theme-toggle aria-label="Ganti ke Mode Gelap" title="Ganti ke Mode Gelap" aria-pressed="false">
                    <svg class="sw-ico-moon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                    <svg class="sw-ico-sun" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
                </button>

                <a href="{{ route('cart.index') }}"
                   class="gh-icon-btn nav-saved-link {{ request()->routeIs('cart.*') ? 'active' : '' }}"
                   title="Keranjang" aria-label="Keranjang">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg>
                    <span class="nav-saved-badge" data-cart-count @if($navCartCount < 1) hidden @endif>{{ $navCartCount > 99 ? '99+' : $navCartCount }}</span>
                </a>

                @if(auth()->user()->role !== 'admin')
                    @php
                        $navProfile = \App\Support\Waitlist::profileId();
                        $navUnread = $navProfile ? \Illuminate\Support\Facades\DB::table('notifications')->where('user_id', $navProfile)->where('is_read', false)->count() : 0;
                    @endphp
                    <a href="{{ route('notifications.index') }}" class="gh-icon-btn nav-saved-link nav-bell-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}" title="Notifikasi" aria-label="Notifikasi, {{ $navUnread }} belum dibaca">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9M13.7 21a2 2 0 0 1-3.4 0"/></svg>
                        @if($navUnread > 0)<span class="nav-saved-badge nav-bell-badge">{{ $navUnread > 99 ? '99+' : $navUnread }}</span>@endif
                    </a>
                @endif

                {{-- DROPDOWN PROFIL PENGGUNA (DARI DATABASE USERS) --}}
                @php
                    $userName = auth()->user()->name ?? 'Pengguna';
                    $userInitial = strtoupper(substr($userName, 0, 1));
                    $navDisplayName = trim((string) preg_replace('/\s+/', ' ', $userName));
                    $navMaxChars = 16;
                    if (mb_strlen($navDisplayName) > $navMaxChars) {
                        $navWords = explode(' ', $navDisplayName);
                        $navFitted = '';
                        foreach ($navWords as $navWord) {
                            $navCandidate = $navFitted === '' ? $navWord : $navFitted . ' ' . $navWord;
                            if (mb_strlen($navCandidate) <= $navMaxChars) {
                                $navFitted = $navCandidate;
                            } else {
                                break;
                            }
                        }
                        $navDisplayName = $navFitted !== '' ? $navFitted : $navWords[0];
                    }
                @endphp
                <div class="gh-profile-wrap" id="globalUserProfileDropdown">
                    <button type="button" class="gh-profile-trigger" onclick="toggleGlobalProfileMenu(event)">
                        <span class="gh-profile-avatar">{{ $userInitial }}</span>
                        <span class="gh-profile-info">
                            <strong data-fit-name data-full-name="{{ $userName }}" title="{{ $userName }}">{{ $navDisplayName }}</strong>
                            <small>Pengguna IoT Hub</small>
                        </span>
                    </button>

                    <div class="gh-profile-menu">
                        <div class="gh-pm-header">
                            <strong>{{ $userName }}</strong>
                            <small>Pengguna IoT Hub</small>
                        </div>

                        <a href="{{ Route::has('user.profile') ? route('user.profile') : url('/profil-saya') }}" class="gh-pm-link">
                            Profil Saya
                        </a>

                        <a href="{{ route('projects.saved') }}" class="gh-pm-link">Proyek disimpan</a>

                        <div class="gh-pm-divider"></div>

                        @if(auth()->user()->role !== 'umum')
                            <a class="gh-pm-link" href="{{ route('proposals') }}">Pengajuan proyek</a>
                        @else
                            <a class="gh-pm-link" href="{{ route('user.history') }}">Riwayat transaksi</a>
                        @endif
                        <a class="gh-pm-link" href="{{ route('guide') }}">Panduan pengguna</a>
                        <form action="{{ Route::has('logout') ? route('logout') : url('/logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="gh-pm-logout">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <path d="M9 14 4 9l5-5"/><path d="M4 9h10.5a5.5 5.5 0 0 1 5.5 5.5v0a5.5 5.5 0 0 1-5.5 5.5H11"/>
                                </svg>
                                Keluar / Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @else
            {{-- NAVBAR SAAT GUEST --}}
            <nav class="gh-nav-links" id="ghNavMenu">
                <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Beranda</a>
                <a href="{{ Route::has('about') ? route('about') : url('/tentang-kami') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">Tentang Kami</a>
            </nav>

            <div class="gh-nav-actions">
                <button type="button" class="sw-theme-toggle" data-theme-toggle aria-label="Ganti ke Mode Gelap" title="Ganti ke Mode Gelap" aria-pressed="false">
                    <svg class="sw-ico-moon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                    <svg class="sw-ico-sun" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
                </button>
                <a href="{{ Route::has('login') ? route('login') : url('/login') }}" class="gh-btn-ghost">Masuk</a>
                <a href="{{ Route::has('register') ? route('register') : url('/register') }}" class="gh-btn-primary">Daftar Akun</a>
            </div>
        @endauth

        <button type="button" class="gh-nav-toggle" id="ghNavToggle" aria-label="Buka menu" aria-expanded="false" aria-controls="ghNavMenu">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
    </div>
</header>

<script>
    function toggleGlobalPeminjamanMenu(event) {
        event.stopPropagation();
        const dropdown = document.getElementById('globalPeminjamanDropdown');
        const profileMenu = document.getElementById('globalUserProfileDropdown');
        if (profileMenu) profileMenu.classList.remove('open');
        if (dropdown) dropdown.classList.toggle('open');
    }

    function toggleGlobalProfileMenu(event) {
        event.stopPropagation();
        const profileMenu = document.getElementById('globalUserProfileDropdown');
        const dropdown = document.getElementById('globalPeminjamanDropdown');
        if (dropdown) dropdown.classList.remove('open');
        if (profileMenu) profileMenu.classList.toggle('open');
    }

    document.addEventListener('click', function (e) {
        const dropdown = document.getElementById('globalPeminjamanDropdown');
        const profileMenu = document.getElementById('globalUserProfileDropdown');
        if (dropdown && !dropdown.contains(e.target)) {
            dropdown.classList.remove('open');
        }
        if (profileMenu && !profileMenu.contains(e.target)) {
            profileMenu.classList.remove('open');
        }
    });

    (function () {
        const toggle = document.getElementById('ghNavToggle');
        const header = document.querySelector('.gh-navbar');
        if (!toggle || !header) return;
        toggle.addEventListener('click', function (e) {
            e.stopPropagation();
            const open = header.classList.toggle('gh-nav-open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        document.addEventListener('click', function (e) {
            if (!header.contains(e.target)) {
                header.classList.remove('gh-nav-open');
                toggle.setAttribute('aria-expanded', 'false');
            }
        });
    })();

    document.addEventListener('keydown', function (e) {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
            const desktopSearch = document.getElementById('navSearchInput');
            const mobileSearch = document.getElementById('navSearchInputMobile');
            const isVisible = (el) => el && el.getClientRects().length > 0;
            const searchInput = isVisible(desktopSearch) ? desktopSearch : mobileSearch;
            if (searchInput) {
                e.preventDefault();
                const header = document.querySelector('.gh-navbar');
                if (header && window.matchMedia('(max-width: 1024px)').matches) {
                    header.classList.add('gh-nav-open');
                    const toggle = document.getElementById('ghNavToggle');
                    if (toggle) toggle.setAttribute('aria-expanded', 'true');
                }
                searchInput.focus();
            }
        }
    });

    (function () {
        const el = document.querySelector('[data-fit-name]');
        if (!el) return;
        const fullName = (el.dataset.fullName || el.textContent || '').trim().replace(/\s+/g, ' ');
        if (!fullName) return;
        const words = fullName.split(' ');
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');
        function fit() {
            const style = window.getComputedStyle(el);
            const maxWidth = parseFloat(style.maxWidth);
            if (!maxWidth || !isFinite(maxWidth) || !ctx) {
                el.textContent = fullName;
                return;
            }
            ctx.font = style.fontWeight + ' ' + style.fontSize + ' ' + style.fontFamily;
            let fitted = '';
            for (const word of words) {
                const candidate = fitted ? fitted + ' ' + word : word;
                if (ctx.measureText(candidate).width <= maxWidth) {
                    fitted = candidate;
                } else {
                    break;
                }
            }
            el.textContent = fitted || words[0];
        }
        fit();
        window.addEventListener('resize', fit);
        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(fit);
        }
    })();
</script>