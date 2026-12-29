@extends('layouts.admin')
@section('title','Tambah Pengguna Baru | Sawangun IoT Hub')
@push('styles')<link rel="stylesheet" href="{{ asset('css/admin-users.css') }}?v=2">@endpush
@section('content')
<div class="create-title"><div><small>Pengguna › <b>Registrasi Pengguna Baru</b></small><h1>Registrasi Pengguna &amp; Kredensial Akses Lab</h1><p>Buat akun baru dan atur hak akses pengguna untuk ekosistem lab IoT.</p></div><div><a class="btn ghost" href="{{ route('admin.users.index') }}">Kembali</a></div></div>
@if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<div class="sw-split"><form method="POST" action="{{ route('admin.users.store') }}" class="panel" style="padding:24px;max-width:760px">@csrf
<h2>Identitas dan akses pengguna</h2><div class="fields">
<label>Nama lengkap *<input name="name" value="{{ old('name') }}" required maxlength="120"></label>
<label>NPM / NIM / NIP<input id="adminUserIdentity" name="identity" value="{{ old('identity') }}" maxlength="50" placeholder="Otomatis dari email @student.unsap.ac.id"></label>
<label>Email *<input id="adminUserEmail" type="email" name="email" value="{{ old('email') }}" required maxlength="160" placeholder="240160121063@student.unsap.ac.id"></label>
<label>Nomor HP<div class="sw-phone-group" style="margin-top:6px"><span class="sw-phone-prefix">+62</span><input type="tel" inputmode="numeric" name="phone" value="{{ old('phone') }}" maxlength="20" placeholder="81234567890" data-phone-62></div></label>
<label>Role *<select name="role" required><option value="mahasiswa" @selected(old('role','mahasiswa')==='mahasiswa')>Mahasiswa</option><option value="dosen" @selected(old('role')==='dosen')>Dosen</option><option value="umum" @selected(old('role')==='umum')>Umum</option></select></label>
<label>Password awal *<input type="password" name="password" minlength="8" required autocomplete="new-password"></label>
</div>
<button class="btn primary" type="submit">Buat Akun Pengguna</button>
</form>
<aside class="sw-note">
    <h2>Hak akses pengguna</h2>
    <p>Pilih peran yang sesuai dengan identitas pemilik akun.</p>
    <h3>Mahasiswa</h3><p>Gunakan NIM untuk mencocokkan identitas peminjam di laboratorium.</p>
    <h3>Dosen</h3><p>Periksa nama, NIP dan alamat email kampus sebelum membuat akun.</p>
    <h3>Umum</h3><p>Pengunjung dapat menjelajahi proyek dan membeli komponen.</p>
</aside></div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const emailEl = document.getElementById('adminUserEmail');
    const idEl = document.getElementById('adminUserIdentity');
    if (!emailEl || !idEl) return;
    emailEl.addEventListener('input', function () {
        const m = String(emailEl.value || '').trim().match(/^(\d+)@student\.unsap\.ac\.id$/i);
        if (m) {
            idEl.value = m[1];
        }
    });
});
</script>
@endsection
