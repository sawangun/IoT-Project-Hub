@extends('layouts.app')
@section('title', 'Proyek Disukai | IoT Project Hub')

@section('content')
<style>
    /* ================= MODERN SAVED PROJECTS STYLING ================= */
    .sp-wrapper {
        --sp-primary: #2563EB;
        --sp-primary-dark: #1D4ED8;
        --sp-rose: #E11D48;
        --sp-ink: #0F172A;
        --sp-muted: #64748B;
        --sp-border: #E2E8F0;
        --sp-surface: #FFFFFF;
        --sp-bg: #F8FAFC;
        max-width: 1180px;
        margin: 0 auto;
        padding: 28px 24px 80px;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        color: var(--sp-ink);
    }

    /* Breadcrumb */
    .sp-breadcrumb {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 600;
        color: var(--sp-muted);
        margin-bottom: 16px;
    }

    .sp-breadcrumb a {
        color: var(--sp-primary);
        text-decoration: none;
    }

    .sp-breadcrumb a:hover {
        text-decoration: underline;
    }

    /* Hero Banner */
    .sp-hero-card {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #0F172A 0%, #1E293B 55%, #1E3A8A 100%);
        border: 1px solid rgba(148, 163, 184, 0.24);
        border-radius: 26px;
        padding: 34px 36px;
        margin-bottom: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 24px;
        color: #FFFFFF;
        box-shadow: 0 22px 44px -16px rgba(15, 23, 42, 0.30);
    }

    .sp-hero-card::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(96, 165, 250, 0.18) 1.2px, transparent 1.2px);
        background-size: 18px 18px;
        pointer-events: none;
    }

    .sp-hero-card::after {
        content: "";
        position: absolute;
        width: 320px;
        height: 320px;
        right: -50px;
        top: -110px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(244, 63, 94, 0.26), transparent 68%);
        pointer-events: none;
    }

    .sp-hero-copy {
        position: relative;
        z-index: 2;
    }

    .sp-kicker {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 5px 13px;
        border-radius: 999px;
        background: rgba(244, 63, 94, 0.18);
        border: 1px solid rgba(251, 113, 133, 0.42);
        color: #FDA4AF;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        margin-bottom: 12px;
    }

    .sp-hero-copy h1 {
        font-size: clamp(1.7rem, 2.8vw, 2.3rem);
        font-weight: 800;
        line-height: 1.18;
        letter-spacing: -0.02em;
        color: #FFFFFF;
        margin: 0 0 10px;
    }

    .sp-hero-copy p {
        font-size: 0.95rem;
        line-height: 1.6;
        color: #CBD5E1;
        max-width: 580px;
        margin: 0;
    }

    .sp-hero-actions {
        position: relative;
        z-index: 2;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
    }

    /* Buttons */
    .sp-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 19px;
        border-radius: 12px;
        font-family: inherit;
        font-size: 0.88rem;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        border: 1px solid transparent;
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .sp-btn-white {
        background: #FFFFFF;
        color: var(--sp-ink);
        box-shadow: 0 10px 20px -6px rgba(0, 0, 0, 0.25);
    }

    .sp-btn-white:hover {
        background: #F1F5F9;
        transform: translateY(-2px);
    }

    .sp-btn-glass {
        background: rgba(255, 255, 255, 0.10);
        color: #FFFFFF;
        border-color: rgba(255, 255, 255, 0.22);
    }

    .sp-btn-glass:hover {
        background: rgba(255, 255, 255, 0.18);
        transform: translateY(-2px);
    }

    .sp-btn-primary {
        background: var(--sp-primary);
        color: #FFFFFF;
        box-shadow: 0 10px 20px -6px rgba(37, 99, 235, 0.42);
    }

    .sp-btn-primary:hover {
        background: var(--sp-primary-dark);
        transform: translateY(-2px);
    }

    /* Main Panel */
    .sp-panel {
        background: #FFFFFF;
        border: 1px solid var(--sp-border);
        border-radius: 24px;
        padding: 28px 30px;
        box-shadow: 0 8px 24px -12px rgba(15, 23, 42, 0.06);
    }

    .sp-panel-head {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 20px;
    }

    .sp-panel-head h2 {
        font-size: 1.32rem;
        font-weight: 800;
        color: var(--sp-ink);
        margin: 0 0 3px;
    }

    .sp-panel-head p {
        font-size: 0.88rem;
        color: var(--sp-muted);
        margin: 0;
    }

    .sp-count-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 999px;
        background: #FFF1F2;
        border: 1px solid #FECDD3;
        color: #E11D48;
        font-size: 12.5px;
        font-weight: 800;
    }

    /* Filter & Search Toolbar */
    .sp-toolbar {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        background: #F8FAFC;
        border: 1px solid var(--sp-border);
        border-radius: 16px;
        padding: 12px 16px;
        margin-bottom: 24px;
    }

    .sp-filter-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .sp-pill-btn {
        border: 1px solid var(--sp-border);
        background: #FFFFFF;
        color: #475569;
        font-family: inherit;
        font-size: 12.5px;
        font-weight: 700;
        padding: 7px 14px;
        border-radius: 999px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .sp-pill-btn:hover {
        border-color: #93C5FD;
        color: var(--sp-primary);
    }

    .sp-pill-btn.active {
        background: var(--sp-primary);
        border-color: var(--sp-primary);
        color: #FFFFFF;
        box-shadow: 0 6px 14px -4px rgba(37, 99, 235, 0.35);
    }

    .sp-search-box {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #FFFFFF;
        border: 1px solid var(--sp-border);
        border-radius: 12px;
        padding: 8px 14px;
        color: var(--sp-muted);
    }

    .sp-search-box:focus-within {
        border-color: var(--sp-primary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .sp-search-box input {
        border: none;
        background: transparent;
        outline: none;
        font-family: inherit;
        font-size: 13px;
        color: var(--sp-ink);
        width: 210px;
    }

    /* Project Grid */
    .sp-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    .sp-card {
        position: relative;
        background: #FFFFFF;
        border: 1px solid var(--sp-border);
        border-radius: 20px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: transform 0.24s ease, box-shadow 0.24s ease, border-color 0.24s ease;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
    }

    .sp-card:hover {
        transform: translateY(-5px);
        border-color: #93C5FD;
        box-shadow: 0 20px 36px -14px rgba(37, 99, 235, 0.20);
    }

    /* Like Floating Button */
    .sp-like-form {
        position: absolute;
        top: 14px;
        right: 14px;
        z-index: 4;
    }

    .sp-like-btn {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, 0.7);
        background: rgba(255, 255, 255, 0.94);
        backdrop-filter: blur(6px);
        color: #94A3B8;
        font-size: 18px;
        display: grid;
        place-items: center;
        cursor: pointer;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.16);
        transition: transform 0.2s ease, background 0.2s ease;
    }

    .sp-like-btn.is-liked {
        color: #E11D48;
        background: #FFF1F2;
        border-color: #FECDD3;
    }

    .sp-like-btn:hover {
        transform: scale(1.12);
    }

    /* Card Cover Art */
    .sp-card-art {
        position: relative;
        height: 176px;
        overflow: hidden;
        background: linear-gradient(135deg, #0F172A 0%, #1E3A8A 100%);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 15px 16px;
    }

    .sp-card-art.art-1 {
        background: linear-gradient(135deg, #0F172A 0%, #0369A1 100%);
    }

    .sp-card-art.art-2 {
        background: linear-gradient(135deg, #1E1B4B 0%, #3730A3 100%);
    }

    .sp-card-art::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(15, 23, 42, 0.35) 0%, rgba(15, 23, 42, 0.10) 45%, rgba(15, 23, 42, 0.65) 100%);
        pointer-events: none;
        z-index: 1;
    }

    .sp-card-img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.35s ease;
    }

    .sp-card:hover .sp-card-img {
        transform: scale(1.06);
    }

    .sp-art-tag {
        position: relative;
        z-index: 2;
        align-self: flex-start;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.08em;
        color: #E2E8F0;
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(6px);
        border: 1px solid rgba(255, 255, 255, 0.16);
        padding: 4px 10px;
        border-radius: 999px;
    }

    .sp-diff-pill {
        position: relative;
        z-index: 2;
        align-self: flex-start;
        font-size: 11px;
        font-weight: 800;
        padding: 4px 11px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.92);
        color: #0F172A;
    }

    .sp-diff-pill.pemula,
    .sp-diff-pill.beginner {
        background: #E0F2FE;
        color: #0369A1;
    }

    .sp-diff-pill.menengah,
    .sp-diff-pill.intermediate {
        background: #FEF3C7;
        color: #B45309;
    }

    .sp-diff-pill.mahir,
    .sp-diff-pill.advanced {
        background: #EDE9FE;
        color: #6D28D9;
    }

    /* Card Content */
    .sp-card-body {
        padding: 20px 22px 22px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .sp-status-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        align-self: flex-start;
        padding: 4px 10px;
        border-radius: 999px;
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        color: #047857;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .sp-card-body h3 {
        font-size: 1.08rem;
        font-weight: 800;
        line-height: 1.35;
        color: var(--sp-ink);
        margin: 0 0 8px;
    }

    .sp-card-body p {
        font-size: 0.86rem;
        line-height: 1.55;
        color: var(--sp-muted);
        margin: 0 0 18px;
        flex: 1;
    }

    .sp-card-footer {
        padding-top: 14px;
        border-top: 1px solid #F1F5F9;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .sp-detail-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.88rem;
        font-weight: 800;
        color: var(--sp-primary);
        text-decoration: none;
        transition: gap 0.2s ease;
    }

    .sp-detail-link:hover {
        gap: 10px;
        text-decoration: underline;
    }

    /* Empty State */
    .sp-empty {
        border: 1.5px dashed #CBD5E1;
        border-radius: 20px;
        padding: 54px 24px;
        text-align: center;
        background: linear-gradient(180deg, #F8FAFC 0%, #FFFFFF 100%);
    }

    .sp-empty-icon {
        width: 62px;
        height: 62px;
        border-radius: 18px;
        background: #FFF1F2;
        color: #E11D48;
        display: grid;
        place-items: center;
        margin: 0 auto 16px;
    }

    .sp-empty h3 {
        font-size: 1.15rem;
        font-weight: 800;
        color: var(--sp-ink);
        margin: 0 0 6px;
    }

    .sp-empty p {
        font-size: 0.9rem;
        color: var(--sp-muted);
        max-width: 420px;
        margin: 0 auto 22px;
    }

    /* Pagination */
    .sp-pagination {
        margin-top: 26px;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .sp-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .sp-hero-card {
            flex-direction: column;
            align-items: flex-start;
        }
    }

    @media (max-width: 640px) {
        .sp-grid {
            grid-template-columns: 1fr;
        }

        .sp-search-box input {
            width: 150px;
        }
    }

    /* Sawangun Responsive Polish */
    @media (max-width: 640px) {
        .sv-actions, .sv-card-actions { flex-wrap: wrap !important; gap: 8px !important; }
        .sv-card-actions > a, .sv-card-actions > button { width: 100% !important; justify-content: center !important; }
    }

</style>

<div class="sp-wrapper">
    {{-- BREADCRUMB --}}
    <div class="sp-breadcrumb">
        <a href="{{ route('dashboard') }}">Beranda</a>
        <span>/</span>
        <a href="{{ route('user.profile') }}">Profil</a>
        <span>/</span>
        <b>Proyek Disukai</b>
    </div>

    {{-- HERO BANNER --}}
    <section class="sp-hero-card">
        <div class="sp-hero-copy">
            <span class="sp-kicker">♥ REPOSITORI PROYEK FAVORIT</span>
            <h1>Proyek Disukai</h1>
            <p>Daftar modul dan prototipe IoT yang kamu simpan sebagai referensi riset, praktikum, maupun pengajuan peminjaman kit.</p>
        </div>

        <div class="sp-hero-actions">
            <a class="sp-btn sp-btn-glass" href="{{ route('dashboard') }}">
                <span>Dashboard</span>
            </a>
            <a class="sp-btn sp-btn-white" href="{{ route('projects.index') }}">
                <span>Jelajahi Katalog</span>
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </a>
        </div>
    </section>

    {{-- MAIN PANEL --}}
    <section class="sp-panel">
        <div class="sp-panel-head">
            <div>
                <h2>Proyek yang disukai</h2>
                <p>Koleksi proyek IoT pilihan yang tersimpan di akunmu.</p>
            </div>
        </div>

        @if($projects->isEmpty())
            <div class="sp-empty">
                <div class="sp-empty-icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                </div>
                <h3>Belum ada proyek yang disimpan</h3>
                <p>Jelajahi katalog proyek IoT dan tekan ikon hati pada kartu proyek untuk menyimpannya di halaman ini.</p>
                <a class="sp-btn sp-btn-primary" href="{{ route('projects.index') }}">
                    Jelajahi Proyek IoT
                </a>
            </div>
        @else
            <div class="sp-empty" id="spEmptyAfter" hidden>
                <h3>Belum ada proyek yang disimpan</h3>
                <p>Semua simpananmu sudah dihapus. Cari proyek baru dan simpan lagi kapan saja.</p>
                <a class="sp-btn sp-btn-primary" href="{{ route('projects.index') }}">Jelajahi Proyek IoT</a>
            </div>

            {{-- FILTER & PENCARIAN --}}
            <div class="sp-toolbar">
                <div class="sp-filter-pills">
                    <button type="button" class="sp-pill-btn active" data-level="all">Semua Level</button>
                    <button type="button" class="sp-pill-btn" data-level="pemula">Pemula</button>
                    <button type="button" class="sp-pill-btn" data-level="menengah">Menengah</button>
                    <button type="button" class="sp-pill-btn" data-level="mahir">Mahir</button>
                </div>

                <div class="sp-search-inline sw-pill-search" style="max-width:340px;">
                    <input type="text" id="spSearchInput" placeholder="Cari proyek simpananmu...">
                    <button type="button" class="sp-search-btn sw-pill-search-btn" aria-label="Cari" onclick="document.getElementById('spSearchInput').dispatchEvent(new Event('input'))"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg></button>
                </div>
            </div>

            {{-- GRID KARTU PROYEK --}}
            <div class="sp-grid" id="spProjectGrid">
                @foreach($projects as $project)
                    @php
                        $diffSlug = strtolower(trim($project->difficulty ?? 'pemula'));
                        $isLiked = in_array($project->id, $savedIds ?? []);
                    @endphp
                    <article class="sp-card" data-saved-card data-project-id="{{ $project->id }}"
                             data-level="{{ $diffSlug }}"
                             data-search="{{ strtolower($project->title . ' ' . ($project->description ?? '') . ' ' . $diffSlug) }}">

                        <form method="POST" action="{{ route('projects.like', $project->id) }}" class="sp-like-form" data-save-form data-project-id="{{ $project->id }}">
                            @csrf
                            <button type="submit" data-save-btn
                                    class="sp-like-btn {{ $isLiked ? 'is-liked is-saved' : '' }}"
                                    aria-label="Hapus dari simpanan" aria-pressed="true"
                                    title="Hapus dari simpanan">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                            </button>
                        </form>

                        <div class="sp-card-art art-{{ $loop->index % 3 }}">
                            @if(!empty($project->image_url))
                                <img class="sp-card-img"
                                     src="{{ \Illuminate\Support\Str::startsWith($project->image_url, ['http://', 'https://']) ? $project->image_url : asset('storage/'.ltrim($project->image_url, '/')) }}"
                                     alt="{{ $project->title }}"
                                     loading="lazy">
                            @endif
                            <span class="sp-art-tag">IoT PROJECT</span>
                            <span class="sp-diff-pill {{ $diffSlug }}">{{ ucfirst($project->difficulty) }}</span>
                        </div>

                        <div class="sp-card-body">
                            <span class="sp-status-chip">● Dipublikasikan</span>
                            <h3>{{ $project->title }}</h3>
                            <p>{{ \Illuminate\Support\Str::limit($project->description ?: 'Belum ada deskripsi untuk proyek ini.', 120) }}</p>

                            <div class="hs-stat-row" style="margin-bottom:12px">
                                @include('partials.stat-chip', ['type' => 'save', 'value' => $project->saves_count ?? 0, 'id' => $project->id])
                                @include('partials.stat-chip', ['type' => 'view', 'value' => $project->views_count ?? 0])
                            </div>

                            <div class="sp-card-footer">
                                <a class="sp-detail-link sw-ico-link" href="{{ route('projects.show', $project->id) }}">
                                    <svg class="sw-ico-inline" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                    <span>Lihat detail proyek</span>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="sp-pagination">
                {{ $projects->links() }}
            </div>
        @endif
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const levelBtns = document.querySelectorAll('.sp-pill-btn');
    const searchInput = document.getElementById('spSearchInput');
    const cards = document.querySelectorAll('#spProjectGrid .sp-card');

    if (cards.length > 0) {
        let activeLevel = 'all';

        function filterSavedProjects() {
            const keyword = searchInput ? searchInput.value.trim().toLowerCase() : '';
            cards.forEach(card => {
                const level = card.dataset.level || '';
                const text = card.dataset.search || '';
                const matchLevel = (activeLevel === 'all') || (level === activeLevel);
                const matchText = !keyword || text.includes(keyword);
                card.style.display = (matchLevel && matchText) ? 'flex' : 'none';
            });
        }

        levelBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                levelBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                activeLevel = btn.dataset.level;
                filterSavedProjects();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', filterSavedProjects);
        }
    }
});
</script>
@endsection