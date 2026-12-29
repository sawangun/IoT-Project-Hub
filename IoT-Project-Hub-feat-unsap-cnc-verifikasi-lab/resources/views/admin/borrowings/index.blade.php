@extends('layouts.admin')
@section('title', 'Manajemen Peminjaman | Sawangun IoT Hub')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin-borrowings.css') }}?v=2">
@endpush
@section('content')
<div class="br-page">
    <div class="br-breadcrumb"><span>Admin Panel</span><b>/</b><strong>Borrowings</strong></div>
    @if(session('success'))<div class="br-alert">✓ {{ session('success') }}</div>@endif
    @if($errors->any())<div class="br-alert" role="alert">{{ $errors->first() }}</div>@endif
    <section class="br-heading">
        <div><p class="br-eyebrow">OPERASIONAL LAB / ADMIN</p><h1>Manajemen Peminjaman Hardware &amp; Smart Locker</h1><p>Pantau pengajuan peminjaman hardware, cek jadwal pengembalian, dan bantu setiap kit kembali ke tempatnya.</p></div>
        <div class="br-heading-actions"><a class="br-secondary" href="#borrowing-list">↓ Lihat daftar</a><a class="br-primary" href="{{ route('admin.borrowings.create') }}">＋ Formulir Pinjam Baru</a></div>
    </section>
    <section class="br-overview">
        <div class="br-overview-copy"><span class="br-live"><i></i> LAB OPERATIONS</span><h2>Semua kit, tetap terpantau.</h2><p>Ringkasan peminjaman untuk membantu admin memeriksa barang yang sedang digunakan, menunggu persetujuan, atau perlu ditindaklanjuti.</p><div class="br-overview-foot"><span>▦ {{ $total }} data peminjaman</span><span>◷ Diperbarui {{ now()->format('d M Y') }}</span></div><div class="br-graphic"><span class="br-ring ring-one"></span><span class="br-ring ring-two"></span><span class="br-chip">⌘</span><span class="br-dot dot-one"></span><span class="br-dot dot-two"></span></div></div>
        <div class="br-overview-status"><div class="br-status-head"><span>STATUS OPERASIONAL</span><small>DATABASE AKTIF</small></div><div class="br-status-line"><span><i class="status-dot green"></i> Sedang dipinjam</span><b>{{ $active }}</b></div><div class="br-status-line"><span><i class="status-dot amber"></i> Menunggu persetujuan</span><b>{{ $pending }}</b></div><div class="br-status-line"><span><i class="status-dot red"></i> Terlambat</span><b>{{ $overdue }}</b></div><div class="br-status-note">Data peminjaman tersinkronisasi secara real-time.</div></div>
    </section>
    <section class="br-metrics">
        <article><div><small>TOTAL PEMINJAMAN</small><span class="br-metric-icon">⇄</span></div><strong>{{ $total }}</strong><p>Seluruh data di workspace ini</p></article>
        <article><div><small>SEDANG DIPINJAM</small></div><strong>{{ $active }}</strong><p>Hardware berada di tangan peminjam</p></article>
        <article><div><small>PERLU PERSETUJUAN</small><span class="br-metric-icon amber">◷</span></div><strong>{{ $pending }}</strong><p>Periksa detail sebelum disetujui</p></article>
        <article><div><small>TERLAMBAT</small><span class="br-metric-icon rose">!</span></div><strong>{{ $overdue }}</strong><p>Perlu tindak lanjut dari admin</p></article>
    </section>
    <section class="br-workflow">
        <div class="br-workflow-title"><span class="br-small-icon">⌘</span><div><h2>Alur peminjaman hardware</h2><p>Langkah singkat dari pengajuan sampai barang kembali.</p></div><span class="br-workflow-badge">PANDUAN ADMIN</span></div>
        <div class="br-steps"><div><span>01</span><b>Periksa pengajuan</b><small>Data peminjam & kebutuhan</small></div><div><span>02</span><b>Setujui peminjaman</b><small>Pastikan stok dan loker</small></div><div><span>03</span><b>Serahkan kit</b><small>Catat lokasi pengambilan</small></div><div><span>04</span><b>Konfirmasi kembali</b><small>Cek komponen lengkap</small></div></div>
    </section>
    <section class="br-table-section" id="borrowing-list">
        <div class="br-list-head"><div><h2>Daftar peminjaman</h2><p>Kelola status dan pantau batas waktu pengembalian.</p></div><span class="br-list-count">{{ $borrowings->count() }} data ditampilkan</span></div>
        <form class="br-filters" method="GET" action="{{ route('admin.borrowings.index') }}">
            <label class="br-filter-search"><span>⌕</span><input type="search" name="q" value="{{ $q }}" placeholder="Cari nama, NIM, proyek, atau kode..."></label>
            <label><span class="sr-only">Status</span><select name="status"><option value="">Semua status</option>@foreach(['pending'=>'Menunggu persetujuan','approved'=>'Menunggu pengambilan','active'=>'Sedang dipinjam','overdue'=>'Terlambat','returned'=>'Dikembalikan','rejected'=>'Ditolak'] as $key=>$label)<option value="{{ $key }}" @selected($status===$key)>{{ $label }}</option>@endforeach</select></label>
            <button type="submit" class="br-filter-button">Terapkan filter</button>
            @if($q || $status)<a class="br-reset" href="{{ route('admin.borrowings.index') }}">Reset</a>@endif
        </form>
        <div class="br-table-wrap"><table class="br-table"><thead><tr><th>ID PEMINJAMAN</th><th>PEMINJAM</th><th>PROYEK & KOMPONEN</th><th>LOKASI LOKER</th><th>DURASI / JATUH TEMPO</th><th>STATUS</th><th>AKSI ADMIN</th></tr></thead><tbody>
        @forelse($borrowings as $row)
        <tr class="{{ $row['status']==='overdue' ? 'row-overdue' : '' }}">
            <td><strong class="br-code">{{ $row['code'] }}</strong><small>Token #{{ str_pad((string)$row['id'],4,'0',STR_PAD_LEFT) }}</small></td>
            <td><div class="br-person"><span class="br-avatar">{{ strtoupper(substr($row['name'],0,1)) }}</span><span><b>{{ $row['name'] }}</b><small>NIM {{ $row['nim'] }}</small><small>{{ $row['program'] }}</small></span></div></td>
            <td><b class="br-project-name">{{ $row['project'] }}</b><small>{{ $row['items'] }}</small></td>
            <td><span class="br-locker">{{ $row['locker'] }}</span><small>Smart Locker</small></td>
            <td><b>{{ $row['duration'] }} hari</b><small>Jatuh tempo {{ \Carbon\Carbon::parse($row['due'])->format('d M Y') }}</small></td>
            <td><span class="br-state {{ $row['status'] }}">{{ ['pending'=>'Menunggu','approved'=>'Siap diambil','active'=>'Sedang dipinjam','overdue'=>'Terlambat','returned'=>'Dikembalikan','rejected'=>'Ditolak'][$row['status']] ?? ucfirst($row['status']) }}</span>@if(in_array($row['status'], ['active','overdue']) && !empty($row['return_photo_path']))<small>Perlu verifikasi pengembalian</small>@endif</td>
            <td><div class="br-actions">
                @if($row['status'] === 'pending')
                    <form method="POST" action="{{ route('admin.approvals.borrowings.approve',$row['id']) }}">@csrf<button class="br-action-approve" type="submit">Setujui & terbitkan QR</button></form>
                    <form method="POST" action="{{ route('admin.approvals.borrowings.reject',$row['id']) }}">@csrf<button class="br-action-reject" type="submit" title="Tolak">Tolak</button></form>
                @elseif($row['status'] === 'approved')
                    <small>Menunggu pengambilan di loker</small>
                @elseif(in_array($row['status'], ['active','overdue']))
                    @if(!empty($row['return_photo_path']))
                        @php $proofUrl = \App\Support\MediaStorage::isPrivate($row['return_photo_path']) ? route('admin.borrowings.proof', $row['id']) : (\Illuminate\Support\Str::startsWith($row['return_photo_path'], ['http://', 'https://']) ? $row['return_photo_path'] : asset('storage/'.ltrim($row['return_photo_path'], '/'))); @endphp
                        <button type="button" class="br-action-approve" data-proof-url="{{ $proofUrl }}" data-proof-title="Bukti Pengembalian {{ $row['code'] }}" data-proof-time="{{ $row['return_photo_taken_at'] ? \Carbon\Carbon::parse($row['return_photo_taken_at'])->format('d M Y H:i:s') : 'Waktu tidak tersedia' }}">Lihat foto bukti</button>
                    @endif
                    @if(!empty($row['return_photo_path']))
                    <form method="POST" action="{{ route('admin.borrowings.status',$row['id']) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="returned"><select name="condition" required aria-label="Kondisi hasil pemeriksaan"><option value="">Kondisi…</option>@foreach(['baik'=>'Baik','perlu_perbaikan'=>'Perlu perbaikan','rusak'=>'Rusak'] as $value=>$label)<option value="{{ $value }}">{{ $label }}</option>@endforeach</select><button class="br-action-return" type="submit">Verifikasi & selesaikan</button></form>
                    @else
                    <small>Menunggu peminjam mengirim bukti</small>
                    @endif
                @elseif($row['status'] === 'returned' && !empty($row['return_photo_path']))
                    @php $proofUrl = \App\Support\MediaStorage::isPrivate($row['return_photo_path']) ? route('admin.borrowings.proof', $row['id']) : (\Illuminate\Support\Str::startsWith($row['return_photo_path'], ['http://', 'https://']) ? $row['return_photo_path'] : asset('storage/'.ltrim($row['return_photo_path'], '/'))); @endphp
                    <button type="button" class="br-action-approve" data-proof-url="{{ $proofUrl }}" data-proof-title="Bukti Pengembalian {{ $row['code'] }}" data-proof-time="{{ $row['return_photo_taken_at'] ? \Carbon\Carbon::parse($row['return_photo_taken_at'])->format('d M Y H:i:s') : 'Waktu tidak tersedia' }}">Lihat foto bukti</button>
                    <small>{{ $row['return_photo_taken_at'] ? \Carbon\Carbon::parse($row['return_photo_taken_at'])->format('d M Y H:i:s') : 'Waktu tidak tersedia' }}</small>
                @else
                    <span class="br-action-done">Selesai</span>
                @endif
            </div></td>
        </tr>
        @empty
        <tr><td colspan="7"><div class="br-empty"><h3>Tidak ada data yang cocok</h3><p>Coba kata kunci lain atau reset filter untuk melihat semua peminjaman.</p></div></td></tr>
        @endforelse
        </tbody></table></div>
        <div class="br-table-footer"><span>Menampilkan {{ $borrowings->count() }} dari {{ $total }} data</span><span>Tersimpan di database</span></div>
    </section>
    
</div>

<div id="brProofModal" class="br-proof-modal" hidden>
    <div class="br-proof-backdrop" data-proof-close></div>
    <div class="br-proof-dialog" role="dialog" aria-modal="true" aria-labelledby="brProofTitle">
        <div class="br-proof-head">
            <div>
                <h3 id="brProofTitle">Bukti Pengembalian</h3>
                <small id="brProofTime"></small>
            </div>
            <button type="button" class="br-proof-close" data-proof-close aria-label="Tutup">✕</button>
        </div>
        <div class="br-proof-body">
            <img id="brProofImg" alt="Foto bukti pengembalian" hidden>
            <div id="brProofError" class="br-proof-error" hidden>
                <strong>Foto bukti tidak ditemukan di server</strong>
                <p>Foto ini kemungkinan dulu disimpan di disk server, yang terhapus saat server restart atau deploy ulang.</p>
            </div>
        </div>
        <div class="br-proof-foot">
            <a id="brProofOpenTab" class="br-secondary" target="_blank" rel="noopener" href="#">Buka di tab baru</a>
            <button type="button" class="br-primary" data-proof-close>Tutup</button>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('brProofModal');
    const img = document.getElementById('brProofImg');
    const err = document.getElementById('brProofError');
    const title = document.getElementById('brProofTitle');
    const time = document.getElementById('brProofTime');
    const openTab = document.getElementById('brProofOpenTab');
    if (!modal || !img || !err) return;

    function closeModal() {
        modal.hidden = true;
        img.hidden = true;
        img.removeAttribute('src');
        err.hidden = true;
    }

    document.addEventListener('click', function (e) {
        const trigger = e.target.closest('[data-proof-url]');
        if (trigger) {
            const url = trigger.getAttribute('data-proof-url');
            title.textContent = trigger.getAttribute('data-proof-title') || 'Bukti Pengembalian';
            time.textContent = 'Diambil: ' + (trigger.getAttribute('data-proof-time') || '—');
            openTab.href = url;
            img.hidden = true;
            err.hidden = true;
            modal.hidden = false;
            img.onload = function () { img.hidden = false; err.hidden = true; };
            img.onerror = function () { img.hidden = true; err.hidden = false; };
            img.src = url;
            return;
        }
        if (e.target.closest('[data-proof-close]')) {
            closeModal();
        }
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !modal.hidden) closeModal();
    });
});
</script>
@endsection
