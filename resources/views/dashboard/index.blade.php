@extends('layouts.app')

@section('title', 'Beranda — IoT Project Hub')

@php
    $user = auth()->user();
    $bisaPinjam = $user->role === 'mahasiswa';
    $now = now('Asia/Jakarta');
    $sapaan = $now->hour < 11 ? 'Selamat pagi' : ($now->hour < 15 ? 'Selamat siang' : ($now->hour < 18 ? 'Selamat sore' : 'Selamat malam'));
    $firstName = \Illuminate\Support\Str::of($user->name ?? 'Pengguna')->trim()->explode(' ')->first();
    $tanggal = $now->locale('id')->translatedFormat('l, j F Y');

    $labelStatus = [
        'pending' => ['Menunggu persetujuan', 'is-wait'],
        'approved' => ['Siap diambil', 'is-ok'],
        'active' => ['Sedang dipinjam', ''],
        'overdue' => ['Terlambat', 'is-late'],
        'returned' => ['Dikembalikan', 'is-done'],
        'rejected' => ['Ditolak', 'is-late'],
        'cancelled' => ['Dibatalkan', 'is-done'],
    ];

    $img = function ($raw) {
        $raw = trim((string) $raw);
        if ($raw === '') return '';
        return preg_match('/^https?:\/\//i', $raw) ? $raw : asset(ltrim($raw, '/'));
    };
    $rupiah = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
    $maxBuys = max(1, (int) ($topItems->max('buys') ?? 1));

    $ico = [
        'chip' => '<rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/><path d="M9 1v3M15 1v3M9 20v3M15 20v3M20 9h3M20 14h3M1 9h3M1 14h3"/>',
        'box' => '<path d="M21 8 12 3 3 8v8l9 5 9-5z"/><path d="m3 8 9 5 9-5M12 13v8"/>',
        'heart' => '<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>',
        'bell' => '<path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.7 21a2 2 0 0 1-3.4 0"/>',
        'chat' => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'search' => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
        'cart' => '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>',
    ];
    $svg = fn ($k, $s = 20) => '<svg width="'.$s.'" height="'.$s.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$ico[$k].'</svg>';
@endphp

@section('content')
<div class="gh-container db">

    {{-- HERO --}}
    <section class="db-hero">
        <div>
            <span class="db-date">{!! $svg('clock', 14) !!} {{ $tanggal }}</span>
            <h1>{{ $sapaan }}, {{ $firstName }}!</h1>
            <p>
                @if($bisaPinjam && $activeBorrowingCount > 0)
                    Kamu punya {{ $activeBorrowingCount }} peminjaman yang sedang berjalan. Cek batas pengembaliannya di bawah.
                @elseif($bisaPinjam)
                    Mau mulai proyek IoT berikutnya? Pilih proyek, ajukan kitnya, lalu ambil di Smart Locker.
                @else
                    Jelajahi proyek IoT kampus, simpan yang menarik, dan beli kit atau komponennya.
                @endif
            </p>
            <div class="db-cta">
                <a href="{{ route('projects.index') }}" class="db-btn db-btn--white">{!! $svg('search', 16) !!} Cari proyek</a>
                <a href="{{ route('catalog.index') }}" class="db-btn db-btn--glass">Kit &amp; komponen</a>
            </div>
        </div>

        <div class="db-glance">
            @if($bisaPinjam)
                <div class="db-glance-item"><b>{{ $availableUnits }}</b><span>unit kit siap dipinjam</span></div>
                <div class="db-glance-item"><b>{{ $availableLockers }}</b><span>loker tersedia di Smart Locker</span></div>
            @else
                <div class="db-glance-item"><b>{{ $projectCount }}</b><span>proyek siap dijelajahi</span></div>
                <div class="db-glance-item"><b>{{ $kitCount }}</b><span>kit paket tersedia untuk dibeli</span></div>
            @endif
            @if($unreadNotifications > 0)
                <div class="db-glance-item is-warn"><b>{{ $unreadNotifications }}</b><span>notifikasi belum dibaca</span></div>
            @endif
        </div>
    </section>

    {{-- STATISTIK --}}
    <section class="db-stats" aria-label="Ringkasan">
        <a class="db-stat" href="{{ route('projects.index') }}">
            <span class="db-stat-ico blue">{!! $svg('chip', 22) !!}</span>
            <span><strong>{{ number_format($projectCount, 0, ',', '.') }}</strong><small>Proyek tersedia</small></span>
        </a>
        <a class="db-stat" href="{{ route('projects.saved') }}">
            <span class="db-stat-ico rose">{!! $svg('heart', 22) !!}</span>
            <span><strong data-saved-total>{{ number_format($savedCount, 0, ',', '.') }}</strong><small>Proyek kamu simpan</small></span>
        </a>
        @if($bisaPinjam)
            <a class="db-stat" href="{{ route('borrow.index') }}">
                <span class="db-stat-ico green">{!! $svg('box', 22) !!}</span>
                <span><strong>{{ $activeBorrowingCount }}</strong><small>Peminjaman aktif</small></span>
            </a>
        @else
            <a class="db-stat" href="{{ route('catalog.index') }}">
                <span class="db-stat-ico green">{!! $svg('box', 22) !!}</span>
                <span><strong>{{ number_format($kitCount + $componentCount, 0, ',', '.') }}</strong><small>Kit &amp; komponen</small></span>
            </a>
        @endif
        <div class="db-stat">
            <span class="db-stat-ico amber">{!! $svg('bell', 22) !!}</span>
            <span><strong>{{ $unreadNotifications }}</strong><small>Notifikasi baru</small></span>
        </div>
    </section>

    {{-- AKSI CEPAT --}}
    <section class="db-section">
        <div class="db-head"><div><h2>Mau ngapain hari ini?</h2></div></div>
        <div class="db-actions">
            <a class="db-action" href="{{ route('projects.index') }}">
                <span class="db-action-ico">{!! $svg('chip') !!}</span>
                <strong>Jelajahi proyek</strong><span>Temukan ide dan panduan rakit.</span>
            </a>
            <a class="db-action" href="{{ route('catalog.index') }}">
                <span class="db-action-ico">{!! $svg('box') !!}</span>
                <strong>Kit &amp; komponen</strong><span>Beli paket atau komponen satuan.</span>
            </a>
            <a class="db-action" href="{{ route('projects.saved') }}">
                <span class="db-action-ico">{!! $svg('heart') !!}</span>
                <strong>Proyek disimpan</strong><span>Koleksi proyek incaranmu.</span>
            </a>
            <a class="db-action" href="{{ route('ai.index') }}">
                <span class="db-action-ico">{!! $svg('chat') !!}</span>
                <strong>Asisten AI</strong><span>Tanya rekomendasi proyek &amp; kit.</span>
            </a>
            <a class="db-action" href="{{ route('user.history') }}">
                <span class="db-action-ico">{!! $svg('clock') !!}</span>
                <strong>Riwayat</strong><span>Pinjaman dan transaksi lama.</span>
            </a>
        </div>
    </section>

    {{-- PEMINJAMAN + SIMPANAN --}}
    <section class="db-section db-cols">
        <div>
            <div class="db-head">
                <div><h2>{{ $bisaPinjam ? 'Peminjaman terakhir' : 'Proyek terbaru' }}</h2></div>
                <a class="db-more" href="{{ $bisaPinjam ? route('user.history') : route('projects.index') }}">{{ $bisaPinjam ? 'Lihat riwayat' : 'Semua proyek' }} &rarr;</a>
            </div>
            <div class="db-panel">
                @if($bisaPinjam)
                    @forelse($myBorrowings as $loan)
                        @php
                            $telat = $loan->status === 'overdue'
                                || ($loan->status === 'active' && $loan->due_date && \Illuminate\Support\Carbon::parse($loan->due_date)->lt(today()));
                            [$lbl, $cls] = $telat ? ['Terlambat', 'is-late'] : ($labelStatus[$loan->status] ?? [$loan->status, '']);
                        @endphp
                        <a class="db-row" href="{{ route('borrow.index') }}">
                            <span class="db-row-ico">{!! $svg('box') !!}</span>
                            <span class="db-row-body">
                                <strong>{{ $loan->project_title ?? $loan->serial_code ?? 'Kit IoT' }}</strong>
                                <small>Batas kembali {{ $loan->due_date ? \Illuminate\Support\Carbon::parse($loan->due_date)->locale('id')->translatedFormat('j F Y') : 'belum ditentukan' }}{{ $loan->locker_code ? ' · Loker ' . $loan->locker_code : '' }}</small>
                            </span>
                            <span class="db-pill {{ $cls }}">{{ $lbl }}</span>
                        </a>
                    @empty
                        <div class="db-empty">
                            <span class="db-empty-ico">{!! $svg('box', 24) !!}</span>
                            <strong>Belum ada peminjaman</strong>
                            <p>Pilih proyek yang kamu suka, lalu ajukan peminjaman kitnya.</p>
                            <a class="db-btn" href="{{ route('projects.index') }}">Pilih proyek</a>
                        </div>
                    @endforelse
                @else
                    @forelse($publishedProjects as $project)
                        @php $thumb = $img($project->image_url ?? $project->thumbnail_url ?? ''); @endphp
                        <a class="db-row" href="{{ route('projects.show', $project->id) }}">
                            @if($thumb !== '')<img class="db-thumb" src="{{ $thumb }}" alt="" loading="lazy">@else<span class="db-thumb db-thumb--ph">{!! $svg('chip') !!}</span>@endif
                            <span class="db-row-body">
                                <strong>{{ $project->title }}</strong>
                                <small>{{ \Illuminate\Support\Str::limit($project->description ?? '', 70) }}</small>
                            </span>
                        </a>
                    @empty
                        <div class="db-empty"><strong>Belum ada proyek diterbitkan</strong><p>Coba lagi sebentar lagi.</p></div>
                    @endforelse
                @endif
            </div>
        </div>

        <div>
            <div class="db-head">
                <div><h2>Simpananmu</h2><p><span data-saved-total-text>{{ $savedCount }} proyek tersimpan</span></p></div>
                <a class="db-more" href="{{ route('projects.saved') }}">Buka &rarr;</a>
            </div>
            <div class="db-panel">
                @forelse($savedProjects as $project)
                    @php $thumb = $img($project->image_url ?? $project->thumbnail_url ?? ''); @endphp
                    <a class="db-row" href="{{ route('projects.show', $project->id) }}">
                        @if($thumb !== '')<img class="db-thumb" src="{{ $thumb }}" alt="" loading="lazy">@else<span class="db-thumb db-thumb--ph">{!! $svg('chip') !!}</span>@endif
                        <span class="db-row-body">
                            <strong>{{ $project->title }}</strong>
                            <small>Disimpan {{ \Illuminate\Support\Carbon::parse($project->saved_at)->locale('id')->diffForHumans() }}</small>
                        </span>
                    </a>
                @empty
                    <div class="db-empty">
                        <span class="db-empty-ico">{!! $svg('heart', 24) !!}</span>
                        <strong>Belum ada simpanan</strong>
                        <p>Tekan ikon hati di kartu proyek untuk menyimpannya di sini.</p>
                        <a class="db-btn" href="{{ route('projects.index') }}">Cari proyek</a>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- PROYEK TERPOPULER --}}
    @if($popularProjects->isNotEmpty())
    <section class="db-section">
        <div class="db-head">
            <div><h2>Proyek terpopuler</h2><p>Paling banyak disimpan dan dilihat mahasiswa lain.</p></div>
            <a class="db-more" href="{{ route('projects.index', ['sort' => 'saved']) }}">Lihat semua &rarr;</a>
        </div>
        <div class="db-grid">
            @foreach($popularProjects as $project)
                @php $thumb = $img($project->image_url ?? $project->thumbnail_url ?? ''); @endphp
                <a class="db-card" href="{{ route('projects.show', $project->id) }}">
                    <div class="db-card-art">
                        <span class="db-rank">{{ $loop->iteration }}</span>
                        @if($thumb !== '')<img src="{{ $thumb }}" alt="" loading="lazy" onerror="this.style.display='none'">@else{!! $svg('chip', 36) !!}@endif
                    </div>
                    <div class="db-card-body">
                        <h3>{{ $project->title }}</h3>
                        <p>{{ $project->description ?: 'Belum ada deskripsi untuk proyek ini.' }}</p>
                        <div class="db-card-foot hs-stat-row">
                            @include('partials.stat-chip', ['type' => 'save', 'value' => $project->saves_count ?? 0, 'id' => $project->id])
                            @include('partials.stat-chip', ['type' => 'view', 'value' => $project->views_count ?? 0])
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
    @endif

    {{-- KIT & KOMPONEN TERLARIS --}}
    @if($topItems->isNotEmpty())
    <section class="db-section">
        <div class="db-head">
            <div><h2>Kit &amp; komponen terlaris</h2><p>Yang paling sering dibeli.</p></div>
            <a class="db-more" href="{{ route('catalog.index') }}">Ke katalog &rarr;</a>
        </div>
        <div class="db-top">
            @foreach($topItems as $item)
                <a class="db-top-item" href="{{ route('catalog.index', ['q' => $item->name]) }}">
                    <span class="db-top-no">{{ $loop->iteration }}</span>
                    <span class="db-top-body">
                        <strong>{{ $item->name }}</strong>
                        <small>{{ $item->type }} · {{ $item->price > 0 ? $rupiah($item->price) : 'Pinjam lab' }}</small>
                        <span class="db-bar"><i style="width: {{ max(6, (int) round($item->buys / $maxBuys * 100)) }}%"></i></span>
                    </span>
                    <span class="hs-stat hs-stat--buy">{!! $svg('cart', 14) !!}<b>{{ $item->buys }}</b><span>kali dibeli</span></span>
                </a>
            @endforeach
        </div>
    </section>
    @endif
</div>
@endsection
