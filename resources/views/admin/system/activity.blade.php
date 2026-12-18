@extends('layouts.admin')
@section('title','Log Aktivitas & Audit Trail | Sawangun IoT Hub')
@push('styles')<link rel="stylesheet" href="{{ asset('css/admin-system.css') }}?v=1"><link rel="stylesheet" href="{{ asset('css/admin-workflow.css') }}?v=1">@endpush
@section('content')
<div class="activity-log-page">
<div class="sys-kicker">SISTEM & AUDIT <span>Supabase Database</span></div>
<section class="sys-title"><div><small>AUDIT TRAIL</small><h1>Log Aktivitas & Audit Trail</h1><p>Aktivitas yang tercatat pada tabel activity_logs di Supabase.</p></div></section>
<section class="metric-grid"><article><small>TOTAL LOG</small><h2>{{ number_format($total) }}</h2><b>Catatan database</b></article><article><small>DITAMPILKAN</small><h2>{{ $logs->count() }}</h2><b>100 log terbaru maksimal</b></article>
<article><small>PENGGUNA</small><h2>{{ $logs->pluck('user_id')->filter()->unique()->count() }}</h2><b>Di daftar ini</b></article>
<article><small>LOKER</small><h2>{{ $logs->pluck('locker_code')->filter()->unique()->count() }}</h2><b>Di daftar ini</b></article></section>
<div class="sw-audit">
    <section class="panel">
        <h2>Aktivitas terbaru</h2>
        @forelse($logs as $log)
            <article class="sw-event">
                <time>{{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y H:i:s') }}</time>
                <h3>{{ $log->action }}</h3>
                <p>{{ $log->user_name ?? 'Sistem' }} · Loker {{ $log->locker_code ?? '—' }}</p>
            </article>
        @empty
            <p>Belum ada aktivitas yang tercatat.</p>
        @endforelse
    </section>
    <aside class="sw-note">
        <h2>Aktivitas per loker</h2>
        <p>Berdasarkan catatan yang ditampilkan.</p>
        @forelse($logs->whereNotNull('locker_code')->countBy('locker_code')->sortDesc()->take(8) as $code => $count)
            <div class="sw-line"><span>{{ $code }}</span><b>{{ $count }}</b></div>
        @empty
            <p>Belum ada aktivitas loker.</p>
        @endforelse
    </aside>
</div>
</div>
@endsection
