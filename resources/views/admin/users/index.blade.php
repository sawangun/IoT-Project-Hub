@extends('layouts.admin')
@section('title','Manajemen Pengguna | Sawangun IoT Hub')
@push('styles')<link rel="stylesheet" href="{{ asset('css/admin-users.css') }}?v=3">@endpush
@section('content')
<section class="u-head"><div><p class="u-kicker">OTORISASI & KEAMANAN <b>•</b> Sistem Manajemen Terpadu</p><h1>Manajemen Pengguna & Otorisasi<br>Akses Lab</h1><p>Kelola data mahasiswa peneliti, dosen pembimbing, izin akses RFID/QR Smart Locker, dan verifikasi status bebas kompen secara terpusat.</p></div><div class="u-actions"><button class="btn ghost">⇧ Impor SIAKAD</button><button class="btn ghost">⇩ Ekspor Kredensial</button><a class="btn primary" href="{{ route('admin.users.create') }}">♙ Tambah Pengguna</a></div></section>
<section class="u-stats"><article><small>TOTAL TERDAFTAR</small><strong>{{ $totalUsers }}</strong><span>Pengguna terdaftar</span><em>Data akun tersinkron</em></article><article><small>AKTIVITAS RISET AKTIF</small><strong>{{ $researchProjects }}</strong><span>Mahasiswa Sedang Riset</span><em>Proyek pending & published</em></article><article><small>AKSES LOCKER TERVERIFIKASI</small><strong>{{ $verifiedUsers }}</strong><span>RFID & SHA-256 Valid</span><em>Akun email terverifikasi</em></article><article class="danger"><small>KENDALA / KOMPEN</small><strong>{{ $overdueBorrowings }}</strong><span>Peminjaman melewati tenggat</span><em>Tersuspend · Review Kasus</em></article></section>
<section class="policy"><div><small>Integrasi Kios Smart Locker ESP32 <b>● Online (Node #01-Aksara)</b></small><h2>Kebijakan Hak Akses & Kredensial Fisik</h2><p>Setiap kartu RFID mahasiswa disinkronkan secara enkriptif dengan token QR sekali-pakai pada Bay Solenoid Locker Sawangun.</p></div><div class="policy-cards"><span>Reguler<br><b>Maks. 2 Kit</b></span><span>Peneliti MBKM/TA<br><b>Maks. 5 Kit</b></span><span>Dosen & Asisten<br><b>Master Override</b></span></div></section>
<div class="tabs" id="userTabs">@foreach(['' => ['Semua Pengguna', $totalUsers], 'Mahasiswa' => ['Mahasiswa', $studentUsers], 'Dosen' => ['Dosen', $lecturerUsers], 'Umum' => ['Umum', $generalUsers], 'Admin' => ['Admin', $adminUsers]] as $role => [$label, $count])<button type="button" data-role="{{ $role }}" class="{{ $role === '' ? 'is-active' : '' }}" aria-pressed="{{ $role === '' ? 'true' : 'false' }}">{{ $label }} ({{ $count }})</button>@endforeach</div>
<section class="filterbar"><input type="search" id="userSearch" placeholder="⌕  Cari nama, NIM, atau email..." aria-label="Cari pengguna"><select id="userVerified" aria-label="Status verifikasi"><option value="">Semua status akun</option><option value="1">Terverifikasi</option><option value="0">Belum verifikasi</option></select><select id="userLoans" aria-label="Riwayat peminjaman"><option value="">Semua peminjaman</option><option value="1">Pernah meminjam</option><option value="0">Belum pernah meminjam</option></select><button type="button" id="userReset">☰ Reset</button></section>
<section class="user-table panel"><div class="table-wrap"><table><thead><tr><th>PENGGUNA & ROLE</th><th>PROGRAM STUDI</th><th>KREDENSIAL SMART LOCKER</th><th>PROYEK IOT TERDAFTAR</th><th>STATUS PEMINJAMAN</th><th>AKSI</th></tr></thead><tbody>@foreach($users as $u)<tr data-user data-role="{{ $u['role'] }}" data-search="{{ mb_strtolower($u['name'].' '.$u['identity'].' '.$u['email']) }}" data-verified="{{ $u['status'] === 'Terverifikasi' ? 1 : 0 }}" data-loans="{{ $u['borrowing_count'] > 0 ? 1 : 0 }}"><td><div class="person"><i>{{ $u['initial'] }}</i><div><a href="{{ route('admin.users.show',$u['id']) }}"><b>{{ $u['name'] }}</b></a><small>NIM: {{ $u['identity'] }}</small><em>{{ $u['role'] }}</em></div></div></td><td><b>{{ $u['program'] }}</b><small>{{ $u['semester'] }}</small></td><td><code>{{ $u['rfid'] }}</code><small>{{ $u['locker'] }}</small></td><td><a class="project">{{ $u['project'] }}</a><small>{{ $u['project_meta'] }}</small></td><td><span class="status {{ $u['status']==='Belum verifikasi'?'bad':'' }}">{{ $u['status'] }}</span></td><td><a href="{{ route('admin.users.show',$u['id']) }}" class="icon-link">◉</a> ⋮</td></tr>@endforeach<tr id="userEmpty" hidden><td colspan="6">Tidak ada pengguna yang cocok dengan filter.</td></tr></tbody></table></div><footer>Menampilkan <b id="userShown">{{ $users->count() }}</b> dari <b>{{ $totalUsers }}</b> pengguna terdaftar <span></span></footer></section>
<style>tr[data-user][hidden],#userEmpty[hidden]{display:none !important}.tabs button{font:inherit;border:0;background:#e9eef8;color:#334155;padding:9px 14px;border-radius:9px;cursor:pointer}.tabs button.is-active{background:#0b57d0;color:#fff;font-weight:700}</style>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const tabs = [...document.querySelectorAll('#userTabs button')];
    const rows = [...document.querySelectorAll('tr[data-user]')];
    const search = document.getElementById('userSearch');
    const verified = document.getElementById('userVerified');
    const loans = document.getElementById('userLoans');
    let role = '';
    const apply = () => {
        const keyword = search.value.trim().toLowerCase();
        let shown = 0;
        rows.forEach(row => {
            const match = (!role || row.dataset.role === role)
                && (!keyword || row.dataset.search.includes(keyword))
                && (!verified.value || row.dataset.verified === verified.value)
                && (!loans.value || row.dataset.loans === loans.value);
            row.hidden = !match;
            if (match) shown++;
        });
        document.getElementById('userShown').textContent = shown;
        document.getElementById('userEmpty').hidden = shown > 0;
    };
    const setRole = (value) => {
        role = value;
        tabs.forEach(tab => {
            tab.classList.toggle('is-active', tab.dataset.role === value);
            tab.setAttribute('aria-pressed', tab.dataset.role === value);
        });
        apply();
    };
    tabs.forEach(tab => tab.addEventListener('click', () => setRole(tab.dataset.role)));
    search.addEventListener('input', apply);
    verified.addEventListener('change', apply);
    loans.addEventListener('change', apply);
    document.getElementById('userReset').addEventListener('click', () => {
        search.value = verified.value = loans.value = '';
        setRole('');
    });
});
</script>
@endsection
