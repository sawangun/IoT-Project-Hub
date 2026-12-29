<aside class="admin-sidebar" id="adminSidebar">
    <button class="sidebar-close" type="button" aria-label="Tutup menu">&times;</button>
    <a href="{{ route('admin.dashboard') }}" class="admin-brand">
        <span class="brand-symbol"><img src="{{ asset('logo/logo-iot-hub-loker.svg') }}" alt="Logo IoT Hub" width="38" height="38" style="width:100%;height:100%;object-fit:contain;display:block;"></span>
        <span><strong>Sawangun Digital</strong><small>IoT PROJECT HUB</small></span>
    </a>

    <div class="admin-label">ADMIN PANEL</div>
    <div class="sidebar-caption">UTAMA</div>
    <nav class="admin-nav" aria-label="Navigasi admin">
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><span><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z"/></svg></span>Dashboard</a>
        <a href="{{ route('admin.projects.index') }}" class="{{ request()->routeIs('admin.projects.*') ? 'active' : '' }}"><span><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg></span>Proyek</a>
        <a href="{{ route('admin.borrowings.index') }}" class="{{ request()->routeIs('admin.borrowings.*') ? 'active' : '' }}"><span><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 8h14l-4-4M20 16H6l4 4"/></svg></span>Peminjaman</a>
        <a href="{{ route('admin.inventory.hardware-units') }}" class="{{ request()->routeIs('admin.inventory.hardware-units*') ? 'active' : '' }}"><span><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 7h10v10H7zM10 3v4M14 3v4M10 17v4M14 17v4M3 10h4M3 14h4M17 10h4M17 14h4"/></svg></span>Unit perangkat</a>
        <a href="{{ route('admin.inventory.lockers') }}" class="{{ request()->routeIs('admin.inventory.lockers') ? 'active' : '' }}"><span><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 11h12v10H6zM8 11V8a4 4 0 018 0v3"/></svg></span>Smart Locker</a>
        <a href="{{ route('admin.inventory.kits') }}" class="{{ request()->routeIs('admin.inventory.kits', 'admin.inventory.kit-*', 'admin.inventory.component-*') ? 'active' : '' }}"><span><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l8 4.5v9L12 21l-8-4.5v-9zM4 7.5l8 4.5 8-4.5M12 12v9"/></svg></span>Kit &amp; Komponen</a>
        <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><span><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 11a4 4 0 100-8 4 4 0 000 8zM2 21a7 7 0 0114 0M16 4a4 4 0 010 7M18 15a7 7 0 014 6"/></svg></span>Pengguna</a>
    </nav>

    <nav class="admin-nav" aria-label="Transaksi">
        <a href="{{ route('admin.purchase-orders.index') }}" class="{{ request()->routeIs('admin.purchase-orders.*') ? 'active' : '' }}"><span><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 8h14l-1 13H6zM9 8a3 3 0 016 0"/></svg></span>Pesanan pembelian</a>
    </nav>
    <div class="sidebar-caption">OPERASIONAL</div>
    <nav class="admin-nav">
        <a href="{{ route('admin.approvals.projects') }}" class="{{ request()->routeIs('admin.approvals.projects') ? 'active' : '' }}"><span><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21a9 9 0 100-18 9 9 0 000 18zM8 12l3 3 5-6"/></svg></span>Verifikasi proyek</a>
        <a href="{{ route('admin.approvals.borrowings') }}" class="{{ request()->routeIs('admin.approvals.borrowings') ? 'active' : '' }}"><span><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 4h6v4H9zM9 6H5v15h14V6h-4M8 14l3 3 5-5"/></svg></span>Persetujuan peminjaman</a>
        <a href="{{ route('admin.waitlist.index') }}" class="{{ request()->routeIs('admin.waitlist.*') ? 'active' : '' }}"><span><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 6h12M8 12h12M8 18h12M4 6h.01M4 12h.01M4 18h.01"/></svg></span>Antrean &amp; Perpanjangan</a>
        <a href="{{ route('admin.qr.show') }}" class="{{ request()->routeIs('admin.qr.*') ? 'active' : '' }}"><span><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 9V4h5M15 4h5v5M20 15v5h-5M9 20H4v-5M8 12h8"/></svg></span>Scan QR Peminjaman</a>
        <a href="{{ route('admin.reports') }}" class="{{ request()->routeIs('admin.reports') ? 'active' : '' }}"><span><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 20V10M12 20V4M19 20v-7"/></svg></span>Laporan</a>
        <a href="{{ route('admin.activity') }}" class="{{ request()->routeIs('admin.activity') ? 'active' : '' }}"><span><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 12h4l3-8 4 16 3-8h4"/></svg></span>Log aktivitas</a>
    </nav>

    <div class="sidebar-bottom">
        <a href="{{ route('admin.settings') }}" class="{{ request()->routeIs('admin.settings') ? 'active' : '' }}"><span><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h10M18 7h2M4 17h2M10 17h10M16 5v4M8 15v4"/></svg></span>Pengaturan</a>
        <a href="{{ route('admin.help') }}" class="{{ request()->routeIs('admin.help') ? 'active' : '' }}"><span><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 9a3 3 0 116 0c0 2-3 2-3 5M12 18h.01"/></svg></span>Pusat Bantuan</a>
        <a href="{{ route('admin.profile') }}" class="{{ request()->routeIs('admin.profile') ? 'active' : '' }}"><span><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 12a4 4 0 100-8 4 4 0 000 8zM4 21a8 8 0 0116 0"/></svg></span>Profil Admin</a>
    </div>
</aside>
