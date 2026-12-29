@extends('layouts.app')
@section('title','Pengajuan Proyek | IoT Hub')
@section('content')
<div class="hub-page">
    <section class="hub-hero">
        <div>
            <span class="hub-hero-eyebrow">PUBLIKASI PROYEK KAMPUS</span>
            <h1>Pengajuan Proyek IoT</h1>
            <p>Bagikan karya IoT, dokumentasi perangkat, dan repositori kode agar dapat ditinjau dosen serta admin untuk diterbitkan di katalog.</p>
        </div>
    </section>

    @include('partials.hub-feedback')

    <div class="hub-layout">
        <form class="hub-card" action="{{ route('proposals.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <h2>Ajukan proyek untuk ditinjau</h2>

            <label class="hub-field">
                <span>Judul proyek</span>
                <input name="title" maxlength="120" value="{{ old('title') }}" placeholder="Contoh: Smart Greenhouse Monitoring berbasis ESP32" required>
            </label>

            <div class="hub-field-row">
                <label class="hub-field">
                    <span>Kategori</span>
                    <input name="category" maxlength="60" value="{{ old('category') }}" placeholder="Mis. Smart Agriculture" required>
                </label>

                <label class="hub-field">
                    <span>Tingkat kesulitan</span>
                    <select name="difficulty">
                        @foreach(['pemula','menengah','mahir'] as $level)
                            <option value="{{ $level }}" @selected(old('difficulty')===$level)>{{ ucfirst($level) }}</option>
                        @endforeach
                    </select>
                </label>
            </div>

            <label class="hub-field">
                <span>Deskripsi</span>
                <textarea name="description" maxlength="700" required rows="5" placeholder="Jelaskan cara kerja proyek, masalah yang diselesaikan, dan fitur utamanya...">{{ old('description') }}</textarea>
            </label>

            <label class="hub-field">
                <span>Perangkat yang digunakan</span>
                <input name="hardware" maxlength="240" value="{{ old('hardware') }}" placeholder="Contoh: ESP32, DHT22, Sensor Kelembapan Tanah, Relay">
            </label>

            <label class="hub-field">
                <span>Repositori HTTPS</span>
                <input type="url" name="repo_url" value="{{ old('repo_url') }}" placeholder="https://github.com/username/nama-repositori">
            </label>

            <div class="sw-upload-field">
                <div class="sw-upload-label">
                    <span>Foto proyek untuk publikasi</span>
                    <span class="sw-upload-badge is-optional">JPG/PNG · Maks. 2 MB</span>
                </div>
                <div class="sw-upload-zone" data-sw-upload>
                    <input class="sw-upload-native" type="file" name="image" accept="image/jpeg,image/png">
                    <div class="sw-upload-empty">
                        <span class="sw-upload-icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="18" height="18" rx="3"/>
                                <circle cx="8.5" cy="8.5" r="1.5"/>
                                <polyline points="21 15 16 10 5 21"/>
                            </svg>
                        </span>
                        <div class="sw-upload-copy">
                            <span class="sw-upload-title"><strong>Pilih foto proyek</strong> atau seret gambar ke sini</span>
                            <span class="sw-upload-hint">Gunakan foto tajam dengan rasio lanskap agar tampilan kartu katalog terlihat rapi.</span>
                        </div>
                    </div>
                    <div class="sw-upload-meta">
                        <img class="sw-upload-thumb" data-sw-thumb alt="Pratinjau foto proyek">
                        <span class="sw-upload-fileicon" data-sw-fileicon aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                        </span>
                        <div class="sw-upload-fileinfo">
                            <span class="sw-upload-filename" data-sw-filename></span>
                            <span class="sw-upload-filesize" data-sw-filesize></span>
                        </div>
                        <button type="button" class="sw-upload-clear" data-sw-clear>Hapus</button>
                    </div>
                </div>
            </div>

            <button type="submit" class="hub-btn-primary">Kirim pengajuan</button>
        </form>

        <div class="hub-stack">
            <section class="hub-card">
                <h2>Proyek saya</h2>
                @forelse($mine as $project)
                    @php
                        $statusMap = [
                            'pending' => ['Menunggu keputusan admin', 'is-pending'],
                            'published' => ['Terbit', 'is-published'],
                            'rejected' => ['Ditolak', 'is-rejected'],
                        ];
                        [$statusText, $statusClass] = $statusMap[$project->status] ?? [$project->status, 'is-pending'];
                    @endphp
                    <div class="hub-proposal-item">
                        <strong>{{ $project->title }}</strong>
                        <span class="hub-status-pill {{ $statusClass }}">{{ $statusText }}</span>
                    </div>
                @empty
                    <p>Belum ada pengajuan.</p>
                @endforelse
            </section>

            @if(auth()->user()->role === 'dosen')
                <section class="hub-card">
                    <h2>Verifikasi dosen</h2>
                    @forelse($pending as $p)
                        <details class="sw-details-card">
                            <summary><span>{{ $p->title }}</span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg></summary>
                            <div class="sw-details-form">
                                <p><strong>{{ $p->maker_name }}</strong> · {{ $p->category }}</p>
                                <p>{{ $p->description }}</p>
                                @if($p->hardware)<p><strong>Perangkat:</strong> {{ $p->hardware }}</p>@endif
                                @if($p->repo_url && str_starts_with($p->repo_url,'https://'))
                                    <a class="sw-ico-link" href="{{ $p->repo_url }}" target="_blank" rel="noopener noreferrer"><svg class="sw-ico-inline" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg><span>Buka repositori</span></a>
                                @endif
                                @if(auth()->user()->is_verified)
                                    <form action="{{ route('proposals.verify',$p->id) }}" method="post">
                                        @csrf
                                        <button type="submit" class="hub-btn-primary">Verifikasi untuk admin</button>
                                    </form>
                                @else
                                    <p>Akun dosen harus terverifikasi.</p>
                                @endif
                            </div>
                        </details>
                    @empty
                        <p>Tidak ada pengajuan untuk diperiksa.</p>
                    @endforelse
                </section>
            @endif
        </div>
    </div>
</div>
@endsection
