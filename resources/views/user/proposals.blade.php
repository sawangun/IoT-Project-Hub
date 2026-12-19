@extends('layouts.app')
@section('title','Pengajuan Proyek | IoT Hub')
@section('content')
<div class="hub-page">
    <h1>Pengajuan proyek</h1>
    @include('partials.hub-feedback')
    <div class="hub-layout">
        <form class="hub-card" action="{{ route('proposals.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <h2>Ajukan proyek untuk ditinjau</h2>
            <label>Judul<input name="title" maxlength="120" value="{{ old('title') }}" required></label>
            <label>Kategori<input name="category" maxlength="60" value="{{ old('category') }}" required></label>
            <label>Tingkat kesulitan<select name="difficulty">@foreach(['pemula','menengah','mahir'] as $level)<option value="{{ $level }}" @selected(old('difficulty')===$level)>{{ ucfirst($level) }}</option>@endforeach</select></label>
            <label>Deskripsi<textarea name="description" maxlength="700" required rows="5">{{ old('description') }}</textarea></label>
            <label>Perangkat yang digunakan<input name="hardware" maxlength="240" value="{{ old('hardware') }}"></label>
            <label>Repositori HTTPS<input type="url" name="repo_url" value="{{ old('repo_url') }}"></label>
            <label>Foto proyek untuk publikasi (JPG/PNG, maks. 2 MB)<input type="file" name="image" accept="image/jpeg,image/png"></label>
            <button>Kirim pengajuan</button>
        </form>
        <div>
            <section class="hub-card">
                <h2>Proyek saya</h2>
                @forelse($mine as $project)
                    <p><strong>{{ $project->title }}</strong><br>{{ ['pending'=>'Menunggu keputusan admin','published'=>'Terbit','rejected'=>'Ditolak'][$project->status] ?? $project->status }}</p>
                @empty <p>Belum ada pengajuan.</p> @endforelse
            </section>
            @if(auth()->user()->role === 'dosen')
                <section class="hub-card">
                    <h2>Verifikasi dosen</h2>
                    @forelse($pending as $p)
                        <details><summary>{{ $p->title }}</summary>
                            <p>{{ $p->maker_name }} · {{ $p->category }}</p><p>{{ $p->description }}</p><p>{{ $p->hardware }}</p>
                            @if($p->repo_url && str_starts_with($p->repo_url,'https://'))<a href="{{ $p->repo_url }}" target="_blank" rel="noopener noreferrer">Buka repositori</a>@endif
                            @if(auth()->user()->is_verified)
                                <form action="{{ route('proposals.verify',$p->id) }}" method="post">@csrf<button>Verifikasi untuk admin</button></form>
                            @else <p>Akun dosen harus terverifikasi.</p> @endif
                        </details>
                    @empty <p>Tidak ada pengajuan untuk diperiksa.</p> @endforelse
                </section>
            @endif
        </div>
    </div>
</div>
@endsection
