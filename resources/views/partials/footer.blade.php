{{-- FOOTER --}}
<style>
    /* ================= CLEAN & SIMPLE FOOTER ================= */
    .gh-footer {
        background: #FFFFFF;
        border-top: 1px solid #E2E8F0;
        padding: 48px 0 28px;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        color: #0F172A;
    }

    .gh-footer .gh-container {
        max-width: 1180px;
        margin: 0 auto;
        padding: 0 24px;
    }

    .gh-footer-grid {
        display: grid;
        grid-template-columns: 1.5fr 1fr 1.1fr 1fr;
        gap: 36px;
        padding-bottom: 36px;
    }

    /* Brand & Location */
    .gh-footer-brand .gh-brand {
        display: inline-flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 14px;
        text-decoration: none;
    }

    .gh-footer-brand .gh-brand-icon {
        width: 36px;
        height: 36px;
        border-radius: 11px;
        background: #2563EB;
        color: #FFFFFF;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .gh-footer-brand .gh-brand-text strong {
        font-size: 16.5px;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: #0F172A;
    }

    .gh-footer-brand > p {
        font-size: 13.5px;
        line-height: 1.65;
        color: #64748B;
        max-width: 330px;
        margin: 0 0 18px;
    }

    .gh-footer-loc {
        display: inline-flex;
        align-items: center;
        gap: 11px;
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        padding: 11px 16px;
    }

    .gh-loc-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #10B981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.18);
        flex-shrink: 0;
    }

    .gh-footer-loc strong {
        display: block;
        font-size: 12.5px;
        font-weight: 700;
        color: #0F172A;
        margin-bottom: 1px;
    }

    .gh-footer-loc small {
        display: block;
        font-size: 11.5px;
        color: #64748B;
    }

    /* Link Columns */
    .gh-footer-col h4 {
        font-size: 13px;
        font-weight: 700;
        color: #0F172A;
        margin: 0 0 14px;
    }

    .gh-footer-col a {
        display: block;
        font-size: 13.5px;
        font-weight: 500;
        color: #64748B;
        text-decoration: none;
        padding: 5px 0;
        transition: color 0.18s ease;
    }

    .gh-footer-col a:hover {
        color: #2563EB;
    }

    /* Bottom Bar */
    .gh-footer-bottom {
        padding-top: 22px;
        border-top: 1px solid #F1F5F9;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        font-size: 12.5px;
        color: #64748B;
    }

    .gh-footer-bottom-links {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 20px;
    }

    .gh-footer-bottom-links a {
        color: #64748B;
        font-weight: 500;
        text-decoration: none;
        transition: color 0.18s ease;
    }

    .gh-footer-bottom-links a:hover {
        color: #2563EB;
    }

    /* Responsive */
    @media (max-width: 960px) {
        .gh-footer-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 28px;
        }
    }

    @media (max-width: 560px) {
        .gh-footer-grid {
            grid-template-columns: 1fr;
        }

        .gh-footer-bottom {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<footer class="gh-footer">
    <div class="gh-container gh-footer-grid">
        <div class="gh-footer-brand">
            <a href="{{ auth()->check() && Route::has('dashboard') ? route('dashboard') : url('/') }}" class="gh-brand">
                <span class="gh-brand-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <rect x="4" y="4" width="16" height="16" rx="3"/>
                        <rect x="9" y="9" width="6" height="6" rx="1"/>
                    </svg>
                </span>
                <span class="gh-brand-text">
                    <strong>IoT Project Hub</strong>
                </span>
            </a>
            <p>Pusat kolaborasi riset, repositori open-hardware, dan peminjaman kit IoT berbasis smart locker untuk mendukung inovasi teknologi mahasiswa dan dosen kampus.</p>
            <div class="gh-footer-loc">
                <span class="gh-loc-dot" aria-hidden="true"></span>
                <div>
                    <strong>IoT Smart Locker System Online</strong>
                    <small>Gedung FTI UNSAP • Sumedang, Jawa Barat</small>
                </div>
            </div>
        </div>

        <div class="gh-footer-col">
            <h4>Navigasi Utama</h4>
            <a href="{{ auth()->check() && Route::has('dashboard') ? route('dashboard') : url('/') }}">Beranda Utama</a>
            @auth
                <a href="{{ Route::has('projects.index') ? route('projects.index') : url('/projects') }}">Jelajahi Project</a>
                <a href="{{ Route::has('catalog.index') ? route('catalog.index') : url('/kits-komponen') }}">Kit &amp; Komponen</a>
                <a href="{{ Route::has('ai.index') ? route('ai.index') : url('/asisten-ai') }}">Asisten AI</a>
            @else
                <a href="{{ url('/#asisten-ai') }}">Asisten AI</a>
            @endauth
            <a href="{{ Route::has('about') ? route('about') : url('/tentang-kami') }}">Tentang Kami</a>
        </div>

        @auth
            <div class="gh-footer-col">
                <h4>Kategori IoT</h4>
                <a href="{{ Route::has('projects.index') ? route('projects.index', ['category' => 'Smart Agriculture']) : url('/projects?category=Smart+Agriculture') }}">Smart Agriculture</a>
                <a href="{{ Route::has('projects.index') ? route('projects.index', ['category' => 'Smart Home']) : url('/projects?category=Smart+Home') }}">Otomasi Rumah &amp; Gedung</a>
                <a href="{{ Route::has('projects.index') ? route('projects.index', ['category' => 'Computer Vision']) : url('/projects?category=Computer+Vision') }}">Edge AI &amp; Computer Vision</a>
                <a href="{{ Route::has('projects.index') ? route('projects.index', ['category' => 'Biomedical']) : url('/projects?category=Biomedical') }}">Biomedical &amp; Wearable</a>
                <a href="{{ Route::has('projects.index') ? route('projects.index', ['category' => 'Telemetry']) : url('/projects?category=Telemetry') }}">LoRaWAN &amp; Telemetri</a>
            </div>
            <div class="gh-footer-col">
                <h4>Layanan Peminjaman</h4>
                <a href="{{ Route::has('borrow.index') ? route('borrow.index') : url('/peminjaman') }}">Peminjaman Berlangsung</a>
                <a href="{{ Route::has('user.history') ? route('user.history') : url('/riwayat-transaksi') }}">Riwayat Peminjaman</a>
                <a href="{{ url('/#cara-kerja') }}">Panduan Peminjaman</a>
                <a href="{{ route('borrow.index', ['tab' => 'tersedia']) }}">Cari Perangkat</a>
            </div>
        @else
            <div class="gh-footer-col">
                <h4>Akun</h4>
                <a href="{{ Route::has('login') ? route('login') : url('/login') }}">Masuk</a>
                <a href="{{ Route::has('register') ? route('register') : url('/register') }}">Daftar Akun</a>
                <a href="{{ Route::has('password.request') ? route('password.request') : url('/forgot-password') }}">Lupa Kata Sandi</a>
            </div>
            <div class="gh-footer-col">
                <h4>Informasi Layanan</h4>
                <a href="{{ url('/#cara-kerja') }}">Alur Peminjaman</a>
                <a href="{{ route('service.info') }}#peminjaman">Ketentuan Peminjaman</a>
                <a href="{{ route('service.info') }}#data">Kebijakan Privasi</a>
            </div>
        @endauth
    </div>
    <div class="gh-container gh-footer-bottom">
        <span>© {{ date('Y') }} IoT Project Hub — Sawangun Digital. Dikembangkan untuk Ekosistem Riset Kampus.</span>
        <div class="gh-footer-bottom-links">
            <a href="{{ route('service.info') }}#data">Penggunaan Data</a>
            <a href="{{ route('service.info') }}#peminjaman">Ketentuan Peminjaman</a>
            @auth
                <a href="{{ url('/up') }}">Status Aplikasi</a>
            @endauth
        </div>
    </div>
</footer>