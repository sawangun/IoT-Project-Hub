@extends('layouts.app')
@section('title','Profil Saya | IoT Hub')
@section('content')
<div class="hub-page">
    <h1>Profil Saya</h1>
    @include('partials.hub-feedback')
    <div class="hub-layout">
        <form class="hub-card" method="post" action="{{ route('user.profile.update') }}">
            @csrf @method('PUT')
            <h2>{{ $user->name }}</h2>
            <p>{{ $user->email }} · {{ ucfirst($user->role) }} · {{ $user->is_verified ? 'Terverifikasi' : 'Belum terverifikasi' }}</p>
            <label>Nama lengkap<input name="name" maxlength="255" required value="{{ old('name',$user->name) }}"></label>
            @if($user->role === 'mahasiswa')
                <label>NIM<input name="nim" required maxlength="50" value="{{ old('nim',$user->nim) }}"></label>
            @endif
            <label>No. WhatsApp<input name="phone" required type="tel" maxlength="30" value="{{ old('phone',$user->phone) }}"></label>
            <button>Simpan perubahan</button>
        </form>
        <aside class="hub-card">
            <h2>Aktivitas saya</h2>
            <p><a href="{{ route('user.history') }}">Riwayat transaksi</a></p>
            @if($user->role !== 'umum')
                <p><a href="{{ route('borrow.index') }}">Peminjaman ({{ $borrowingCount }})</a></p>
                <p><a href="{{ route('proposals') }}">Pengajuan proyek ({{ $projectCount }})</a></p>
            @endif
            <p><a href="{{ route('projects.saved') }}">Proyek tersimpan ({{ $savedCount }})</a></p>
            @foreach($savedProjects as $project)
                <p><a href="{{ route('projects.show',$project->id) }}">{{ $project->title }}</a></p>
            @endforeach
        </aside>
    </div>
</div>
@endsection
