@extends('layouts.app')
@section('title','Form Pengajuan Peminjaman | IoT Project Hub')
@section('content')
<div class="portal-page loan-application">
 <div class="portal-container">
  <nav class="detail-breadcrumb" aria-label="Lokasi halaman"><a href="{{ route('dashboard') }}">Beranda</a><span>/</span><a href="{{ route('borrow.index') }}">Peminjaman</a><span>/</span><span>Form pengajuan</span></nav>
  <header class="loan-intro">
   <a class="loan-project" href="{{ route('projects.show', $projectData->id) }}">{{ $projectData->title }}</a>
   <h1>Pengajuan Peminjaman Prototipe Hardware &amp; Modul IoT</h1>
   <p>Lengkapi tujuan riset dan jadwal pengembalian. Setelah admin menyetujui pengajuan, tiket QR tersedia di halaman peminjaman.</p>
  </header>
  <nav class="loan-steps" aria-label="Bagian formulir">
   @foreach(['perangkat' => 'Detail perangkat', 'tujuan' => 'Tujuan riset', 'jadwal' => 'Jadwal', 'konfirmasi' => 'Konfirmasi'] as $target => $label)
    <a href="#{{ $target }}"><span>0{{ $loop->iteration }}</span>{{ $label }}</a>
   @endforeach
  </nav>
  @if($errors->any())<div class="portal-alert" style="margin-bottom:18px">Periksa kembali data yang kamu masukkan: {{ $errors->first() }}</div>@endif
  @if(session('success'))<div class="portal-alert success" style="margin-bottom:18px">✓ {{ session('success') }}</div>@endif
  <form method="POST" action="{{ route('borrow.submit',$projectData->id) }}" class="borrow-application-grid">@csrf
   <div style="display:grid;gap:18px">
    <section id="perangkat" class="detail-aside-card loan-card"><span class="portal-kicker">01 · DETAIL PROYEK & PERANGKAT</span><h2 style="margin:8px 0 18px">{{ $projectData->title }}</h2><p style="color:#64748b">{{ $projectData->description }}</p><label style="display:block;font-weight:700;margin:18px 0 8px">Pilih unit hardware</label>
    @forelse($units as $unit)<label style="display:flex;gap:12px;align-items:center;padding:14px;border:1px solid #dce4f5;border-radius:12px;margin:8px 0"><input type="radio" name="unit_id" value="{{ $unit->id }}" required {{ old('unit_id', request()->integer('unit'))==$unit->id?'checked':'' }}><span><b>{{ $unit->serial_code }}</b><small style="display:block;color:#64748b">Kondisi {{ ucfirst(str_replace('_',' ',$unit->condition)) }} · Tersedia</small></span></label>@empty<div class="portal-empty"><h3>Belum ada unit tersedia</h3><p>Tombol pengajuan belum bisa digunakan karena proyek ini belum memiliki unit hardware dengan status <b>available</b>. Admin perlu menambahkan unit hardware untuk proyek ini dan memastikan statusnya tersedia.</p></div>@endforelse
    </section>
    <section id="tujuan" class="detail-aside-card loan-card"><span class="portal-kicker">02 · TUJUAN & RENCANA RISET</span><h2 style="margin:8px 0 18px">Keperluan Peminjaman</h2><label for="activity-type" style="display:block;font-weight:700;margin-bottom:8px">Kategori kegiatan</label><select id="activity-type" name="activity_type" required style="width:100%;padding:13px;border:1px solid #dce4f5;border-radius:10px;margin-bottom:18px"><option value="">Pilih kategori</option><option value="tugas_akhir" @selected(old('activity_type')==='tugas_akhir')>Tugas Akhir / Skripsi</option><option value="praktikum" @selected(old('activity_type')==='praktikum')>Praktikum Mandiri</option><option value="riset" @selected(old('activity_type')==='riset')>Riset / PKM / Lomba</option><option value="eksplorasi" @selected(old('activity_type')==='eksplorasi')>Eksplorasi Pribadi</option></select><label for="purpose" style="display:block;font-weight:700;margin-bottom:8px">Deskripsi singkat tujuan peminjaman</label><textarea id="purpose" name="purpose" rows="5" required minlength="10" maxlength="1000" placeholder="Jelaskan rencana penggunaan perangkat..." style="width:100%;padding:13px;border:1px solid #dce4f5;border-radius:10px">{{ old('purpose') }}</textarea></section>
    <section id="jadwal" class="detail-aside-card loan-card"><span class="portal-kicker">03 · JADWAL PEMINJAMAN</span><h2 style="margin:8px 0 18px">Tanggal Pengembalian</h2><input aria-label="Tanggal pengembalian" type="date" name="due_date" min="{{ now()->addDay()->toDateString() }}" max="{{ now()->addDays(30)->toDateString() }}" value="{{ old('due_date',now()->addDays(max(1, min(30, request()->integer('duration', 7))))->toDateString()) }}" required style="width:100%;padding:13px;border:1px solid #dce4f5;border-radius:10px"><small style="display:block;color:#64748b;margin-top:8px">Maksimal durasi pengajuan 30 hari. Jadwal final mengikuti persetujuan admin.</small></section>
   </div>
   <aside id="konfirmasi" style="display:grid;gap:18px;align-content:start"><section class="detail-aside-card" style="padding:24px;background:white;border-radius:18px"><span class="portal-kicker">IDENTITAS PEMINJAM</span><h3 style="margin:8px 0 16px">{{ $profile->name ?? auth()->user()->name }}</h3><p style="color:#64748b;margin:6px 0">NIM: {{ $profile->nim ?? 'Belum diisi' }}</p><p style="color:#64748b;margin:6px 0">Email: {{ $profile->email ?? auth()->user()->email }}</p><p style="color:#64748b;margin:6px 0">Telepon: {{ $profile->phone ?? 'Belum diisi' }}</p><a href="{{ route('user.profile') }}" class="portal-text-link">Perbarui profil</a></section>
   <section style="padding:22px;background:#eef6ff;border-radius:16px"><b>Alur setelah pengajuan</b><ol style="padding-left:20px;color:#53647f;line-height:1.8"><li>Pengajuan masuk ke antrian admin.</li><li>Admin memeriksa dan menyetujui/menolak.</li><li>Jika disetujui, tiket QR aktif akan muncul di halaman peminjaman.</li></ol></section>
   <label style="display:flex;gap:10px;align-items:flex-start;padding:16px;background:white;border:1px solid #dce4f5;border-radius:12px"><input type="checkbox" name="agree" value="1" @checked(old('agree')) required style="margin-top:4px"><span style="font-size:13px;color:#53647f">Saya menyetujui ketentuan peminjaman dan bersedia menjaga serta mengembalikan perangkat tepat waktu.</span></label>
   @if($units->isNotEmpty())<button type="submit" class="portal-btn" style="width:100%;justify-content:center">Kirim Pengajuan Peminjaman</button>@else<button type="button" class="portal-btn" style="width:100%;justify-content:center;opacity:.55;cursor:not-allowed" disabled>Unit belum tersedia</button>@endif<a class="portal-text-link" href="{{ route('projects.show',$projectData->id) }}">Kembali ke detail proyek</a></aside>
  </form>
 </div>
</div>
@endsection
