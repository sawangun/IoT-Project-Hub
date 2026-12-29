<header class="admin-topbar admin-topbar-unified">
    <button class="menu-toggle" type="button" aria-controls="adminSidebar" aria-expanded="false" aria-label="Buka atau tutup menu">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>
    <div class="mobile-brand">
        <strong>Sawangun Admin</strong>
    </div>

    @if(request()->routeIs('admin.dashboard'))
        <div class="sw-greeting">
            <h1>Selamat {{ now()->hour < 11 ? 'pagi' : (now()->hour < 15 ? 'siang' : (now()->hour < 18 ? 'sore' : 'malam')) }}, {{ $adminName ?? auth()->user()->name }} 👋</h1>
            <p>Pantau dan kelola aktivitas IoT Project Hub.</p>
            <small>{{ now()->translatedFormat('l, d F Y') }}</small>
        </div>
    @endif
    <form class="topbar-search admin-global-search" role="search" method="GET" action="{{ route('admin.borrowings.index') }}">
        <svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M11 18a7 7 0 100-14 7 7 0 000 14zM20 20l-4-4"/></svg>
        <input type="search" name="q" aria-label="Cari peminjaman berdasarkan proyek, peminjam, atau kode" placeholder="Cari proyek, peminjam, atau kode pinjaman" autocomplete="off">
        <kbd>Ctrl K</kbd>
    </form>

    <div class="admin-header-actions">
        <button type="button" class="sw-theme-toggle" data-theme-toggle aria-label="Ganti ke Mode Gelap" title="Ganti ke Mode Gelap" aria-pressed="false">
                    <svg class="sw-ico-moon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                    <svg class="sw-ico-sun" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
                </button>
        <a class="admin-notification" href="{{ route('admin.approvals.borrowings') }}" aria-label="Buka antrean persetujuan peminjaman">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"/></svg>
        </a>

        <div class="admin-profile-menu" data-admin-profile-menu>
            <button class="admin-profile-trigger" type="button" aria-haspopup="true" aria-expanded="false">
                <span class="user-avatar admin-avatar">AD</span>
                <span class="user-meta admin-profile-copy"><strong>{{ auth()->user()->name ?? 'Admin' }}</strong><small>Administrator</small></span>
                <span class="admin-profile-chevron"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg></span>
            </button>
            <div class="admin-profile-dropdown" role="menu">
                <div class="admin-profile-dropdown-head">
                    <span class="user-avatar admin-avatar small">AD</span>
                    <span><strong>{{ auth()->user()->name ?? 'Admin' }}</strong><small>Administrator</small></span>
                </div>
                <a href="{{ route('admin.profile') }}" role="menuitem"><span>♙</span><div><strong>Detail Profil</strong><small>Lihat profil dan hak akses admin</small></div></a>
                <a href="{{ route('admin.settings') }}" role="menuitem"><span>⚙</span><div><strong>Pengaturan</strong><small>Konfigurasi sistem IoT Hub</small></div></a>
                <a href="{{ route('admin.help') }}" role="menuitem"><span>?</span><div><strong>Pusat Bantuan</strong><small>Dokumentasi dan bantuan teknis</small></div></a>
                <form method="POST" action="{{ route('logout') }}" style="margin:0">@csrf<button type="submit" role="menuitem" style="width:100%;border:0;background:transparent;text-align:left;cursor:pointer;padding:12px 16px">↪ &nbsp; <strong>Keluar</strong></button></form>
            </div>
        </div>
    </div>
</header>
