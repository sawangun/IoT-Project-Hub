@extends('layouts.admin')
@section('title', 'Persetujuan Peminjaman | IoT Project Hub')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin-workflow.css') }}?v=2">
@endpush
@section('content')
<div class="approval-borrowings-page">
    <div class="workflow-breadcrumb"><span>Admin Panel</span><b>/</b><strong>Persetujuan Peminjaman</strong></div>
    <section class="workflow-heading">
        <div>
            <span class="workflow-eyebrow">MANAJEMEN &amp; VERIFIKASI</span>
            <h1>Persetujuan Peminjaman Hardware &amp; Otorisasi Smart Locker</h1>
            <p>Periksa dokumen identitas dan permohonan pengguna, lalu setujui untuk menerbitkan tiket QR atau tolak permohonan.</p>
        </div>
        <a class="workflow-button approve-button" href="{{ route('admin.qr.show') }}">Scan QR pengambilan</a>
    </section>

    @if(session('success'))
        <div class="workflow-alert success">✓ {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="workflow-alert error">{{ session('error') }}</div>
    @endif

    <section class="workflow-stats" aria-label="Ringkasan persetujuan">
        <article><small>TOTAL PENGAJUAN</small><strong>{{ $requests->count() }}</strong><p>Dalam daftar ini</p></article>
        <article class="pending-stat"><span class="workflow-stat-icon">◷</span><small>MENUNGGU PERSETUJUAN</small><strong>{{ $requests->where('status', 'pending')->count() }}</strong><p>Permohonan perlu diperiksa</p></article>
        <article class="approved-stat"><span class="workflow-stat-icon">✓</span><small>DISETUJUI</small><strong>{{ $requests->whereIn('status', ['approved', 'active', 'returned'])->count() }}</strong><p>Tiket QR diterbitkan / selesai</p></article>
        <article class="rejected-stat"><span class="workflow-stat-icon">×</span><small>DITOLAK</small><strong>{{ $requests->where('status', 'rejected')->count() }}</strong><p>Permohonan tidak disetujui</p></article>
    </section>

    <section class="sw-band">
        <h2>Pengambilan hardware di Smart Locker</h2>
        <ol><li>Periksa identitas, dokumen, unit, dan jadwal.</li><li>Setujui pengajuan yang memenuhi syarat.</li><li>Pindai tiket saat menyerahkan perangkat.</li></ol>
    </section>
    <section class="workflow-table-card">
        <div class="workflow-card-heading">
            <div><h2>Daftar Pengajuan Peminjaman</h2><p>Periksa identitas peminjam, proyek, dan tanggal pengembalian sebelum mengambil tindakan.</p></div>
            <span class="workflow-count">{{ $requests->count() }} pengajuan</span>
        </div>
        @if($requests->isEmpty())
            <div class="workflow-empty"><span>▤</span><h3>Belum ada pengajuan</h3><p>Pengajuan peminjaman baru akan muncul di bagian ini.</p></div>
        @else
            <div class="workflow-table-wrap">
                <table class="workflow-table">
                    <thead><tr><th>ID / TANGGAL</th><th>PEMINJAM</th><th>PROYEK &amp; UNIT</th><th>BATAS KEMBALI</th><th>STATUS</th><th>TINDAKAN</th></tr></thead>
                    <tbody>
                    @foreach($requests as $request)
                        <tr>
                            <td><strong class="workflow-request-id">#BRW-{{ str_pad($request->id, 6, '0', STR_PAD_LEFT) }}</strong><small>{{ \Illuminate\Support\Carbon::parse($request->created_at)->format('d M Y, H:i') }}</small></td>
                            <td><strong>{{ $request->borrower_name }}</strong><small>{{ $request->nim }} · {{ $request->email }}</small><small>Alasan: {{ $request->purpose ?? '-' }}</small></td>
                            <td><strong>{{ $request->project_title }}</strong><small>{{ $request->serial_code ?: 'Unit belum ditentukan' }}</small></td>
                            <td>{{ \Illuminate\Support\Carbon::parse($request->due_date)->format('d M Y') }}</td>
                            <td><span class="workflow-status {{ strtolower($request->status) }}">{{ ucfirst($request->status) }}</span></td>
                            <td class="workflow-actions">
                                @if($request->status === 'pending')
                                    @if(!empty($request->submitted))
                                        <a href="{{ route('admin.document', [$request->id, 'identity_file']) }}" target="_blank" rel="noopener">Periksa identitas</a>
                                        @if(!empty($request->has_letter))
                                            <a href="{{ route('admin.document', [$request->id, 'letter']) }}" target="_blank" rel="noopener">Surat izin</a>
                                        @endif
                                        <form method="POST" action="{{ route('admin.approvals.borrowings.approve', $request->id) }}" data-confirm="Setujui pengajuan ini dan terbitkan tiket QR? Dokumen identitas akan dihapus otomatis setelah disetujui." data-confirm-title="Setujui Peminjaman" data-confirm-ok="Setujui &amp; Terbitkan QR">@csrf<button class="workflow-button approve-button" type="submit">✓ Setujui &amp; Terbitkan QR</button></form>
                                    @else
                                        <span class="workflow-muted" style="display:inline-block;margin:3px 6px 3px 0">Menunggu dokumen</span>
                                    @endif
                                    <form method="POST" action="{{ route('admin.approvals.borrowings.reject', $request->id) }}" data-confirm="Tolak pengajuan peminjaman ini?" data-confirm-title="Tolak Pengajuan" data-confirm-ok="Ya, Tolak" data-confirm-danger="1">@csrf<button class="workflow-button reject-button" type="submit">Tolak</button></form>
                                @elseif(in_array($request->status, ['approved', 'active', 'returned'], true))
                                    <span class="workflow-issued">✓ QR diterbitkan</span>
                                @else
                                    <span class="workflow-muted">Tidak ada tindakan</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>
@endsection
