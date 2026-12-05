{{-- FOOTER --}}
<footer class="gh-footer">
    <div class="gh-container gh-footer-grid">
        <div class="gh-footer-brand">
            <div class="gh-brand">
                <span class="gh-brand-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <rect x="4" y="4" width="16" height="16" rx="3"/>
                        <rect x="9" y="9" width="6" height="6" rx="1"/>
                    </svg>
                </span>
                <span class="gh-brand-text">
                    <strong>IoT Project Hub</strong>
                </span>
            </div>
            <p>Pusat kolaborasi riset, repositori open-hardware, dan peminjaman kit IoT mandiri berbasis smart locker untuk mendukung inovasi teknologi mahasiswa kampus.</p>
            <div class="gh-footer-loc">
                <strong>IoT Smart Locker System Online</strong>
                <small>Gedung FTI UNSAP • Sumedang, Jawa Barat</small>
            </div>
        </div>

        <div class="gh-footer-col">
            <h4>Navigasi Utama</h4>
            <a href="{{ auth()->check() && Route::has('dashboard') ? route('dashboard') : url('/') }}">Beranda Utama</a>
            <a href="{{ Route::has('projects.index') ? route('projects.index') : url('/projects') }}">Jelajahi Project</a>
            <a href="{{ Route::has('catalog.index') ? route('catalog.index') : url('/kits-komponen') }}">Kit & Komponen</a>
            @auth
                <a href="{{ Route::has('ai.index') ? route('ai.index') : url('/asisten-ai') }}">Asisten AI</a>
            @endauth
            <a href="{{ Route::has('about') ? route('about') : url('/tentang-kami') }}">Tentang Sawangun Lab</a>
        </div>

        <div class="gh-footer-col">
            <h4>Kategori IoT</h4>
            <a href="{{ Route::has('projects.index') ? route('projects.index', ['category' => 'Smart Agriculture']) : url('/projects?category=Smart+Agriculture') }}">Smart Agriculture</a>
            <a href="{{ Route::has('projects.index') ? route('projects.index', ['category' => 'Smart Home']) : url('/projects?category=Smart+Home') }}">Otomasi Rumah & Gedung</a>
            <a href="{{ Route::has('projects.index') ? route('projects.index', ['category' => 'Computer Vision']) : url('/projects?category=Computer+Vision') }}">Edge AI & Computer Vision</a>
            <a href="{{ Route::has('projects.index') ? route('projects.index', ['category' => 'Biomedical']) : url('/projects?category=Biomedical') }}">Biomedical & Wearable</a>
            <a href="{{ Route::has('projects.index') ? route('projects.index', ['category' => 'Telemetry']) : url('/projects?category=Telemetry') }}">LoRaWAN & Telemetri</a>
        </div>

        <div class="gh-footer-col">
            <h4>Layanan Peminjaman</h4>
            <a href="{{ Route::has('borrow.index') ? route('borrow.index') : url('/peminjaman') }}">Peminjaman Berlangsung</a>
            <a href="{{ Route::has('user.history') ? route('user.history') : url('/riwayat-transaksi') }}">Riwayat Peminjaman</a>
            <a href="{{ url('/#cara-kerja') }}">Panduan Peminjaman</a>
            <a href="{{ route('borrow.index', ['tab' => 'tersedia']) }}">Cari Perangkat</a>
        </div>
    </div>

    <div class="gh-container gh-footer-bottom">
        <span>© {{ date('Y') }} IoT Project Hub — Sawangun Digital. Dikembangkan untuk Ekosistem Riset Kampus.</span>
        <div>
            <a href="{{ route('service.info') }}#data">Penggunaan Data</a>
            <a href="{{ route('service.info') }}#peminjaman">Ketentuan Peminjaman</a>
            <a href="{{ url('/up') }}">Status Aplikasi</a>
        </div>
    </div>
</footer>
