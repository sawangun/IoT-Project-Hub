@extends('layouts.admin')
@section('title', 'Antrean & Perpanjangan | IoT Project Hub')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin-workflow.css') }}?v=1">
@endpush
@section('content')
<div class="approval-borrowings-page">
    <div class="workflow-breadcrumb"><span>Admin Panel</span><b>/</b><strong>Antrean &amp; Perpanjangan</strong></div>
    <section class="workflow-heading">
        <div>
            <h1>Antrean &amp; Perpanjangan</h1>
            <p>Antrean diurutkan menurut waktu daftar. Peminjam berikutnya dipilih oleh admin.</p>
        </div>
    </section>

    @if(session('success'))<div class="workflow-alert success">✓ {{ session('success') }}</div>@endif

    @forelse($queue as $projectId => $rows)
        @php $free = (int) ($available[$projectId] ?? 0); @endphp
        <section class="workflow-table-card">
            <div class="workflow-card-heading">
                <div><h2>{{ $rows->first()->title }}</h2><p>{{ $free ? "$free unit tersedia" : 'Semua unit masih dipakai' }}</p></div>
                <span class="workflow-count">{{ $rows->count() }} antre</span>
            </div>
            <div class="workflow-table-wrap">
                <table class="workflow-table">
                    <thead><tr><th>No</th><th>Nama</th><th>Daftar</th><th>Keperluan</th><th>Lama</th><th>Aksi</th></tr></thead>
                    <tbody>
                    @foreach($rows as $row)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $row->name }}</strong><small>{{ $row->nim }}</small></td>
                            <td>{{ \Illuminate\Support\Carbon::parse($row->created_at)->format('d M Y, H:i') }}</td>
                            <td><strong>{{ ucwords(str_replace('_', ' ', $row->activity_type)) }}</strong><small>{{ $row->purpose }}</small></td>
                            <td>{{ $row->duration_days }} hari</td>
                            <td class="workflow-actions">
                                <form method="POST" action="{{ route('admin.waitlist.select', $row->id) }}">@csrf
                                    <button class="workflow-button approve-button" type="submit" @disabled(! $free) data-confirm="Pilih peminjam ini? Peminjaman akan langsung disetujui." data-confirm-title="Pilih Peminjam" data-confirm-ok="Ya, Pilih">Pilih</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @empty
        <section class="workflow-table-card"><div class="workflow-empty"><h3>Antrean kosong</h3><p>Pengguna bisa antre saat semua unit proyek sedang dipinjam.</p></div></section>
    @endforelse

    <section class="workflow-table-card">
        <div class="workflow-card-heading">
            <div><h2>Permintaan perpanjangan</h2></div>
            <span class="workflow-count">{{ $extensions->count() }} menunggu</span>
        </div>
        @if($extensions->isEmpty())
            <div class="workflow-empty"><h3>Tidak ada permintaan</h3></div>
        @else
            <div class="workflow-table-wrap">
                <table class="workflow-table">
                    <thead><tr><th>Peminjam</th><th>Proyek &amp; unit</th><th>Tenggat</th><th>Alasan</th><th>Aksi</th></tr></thead>
                    <tbody>
                    @foreach($extensions as $ext)
                        @php $waiting = isset($queue[$ext->project_id]) ? $queue[$ext->project_id]->count() : 0; @endphp
                        <tr>
                            <td><strong>{{ $ext->name }}</strong><small>{{ $ext->nim }}</small></td>
                            <td><strong>{{ $ext->title }}</strong><small>{{ $ext->serial_code }}</small>@if($waiting)<small><b>{{ $waiting }} orang sedang antre</b></small>@endif</td>
                            <td>{{ \Illuminate\Support\Carbon::parse($ext->old_due_date)->format('d M') }} menjadi {{ \Illuminate\Support\Carbon::parse($ext->new_due_date)->format('d M Y') }}</td>
                            <td>{{ $ext->reason }}</td>
                            <td class="workflow-actions">
                                <form method="POST" action="{{ route('admin.waitlist.extensions.approve', $ext->id) }}">@csrf<button class="workflow-button approve-button" type="submit">Setujui</button></form>
                                <form method="POST" action="{{ route('admin.waitlist.extensions.reject', $ext->id) }}">@csrf<button class="workflow-button reject-button" type="submit">Tolak</button></form>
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
