@php
$doors = \Illuminate\Support\Facades\DB::table('lockers')->orderBy('code')->get();
$hasHeartbeat = \App\Support\LockerAccess::hasHeartbeat();
$loans = \Illuminate\Support\Facades\DB::table('borrowings')->whereIn('status', ['approved', 'active', 'overdue'])->whereNotNull('locker_id')->get()->keyBy('locker_id');
@endphp
<section class="inv-panel"><div class="inv-panel-head"><div><h2>Kontrol pintu</h2><p>Tombol buka/tutup aktif setelah QR di-scan atau loker dibuka via remote. Pintu yang dibiarkan terbuka dikunci otomatis oleh server.</p></div></div>
@if($errors->any())<div class="inv-alert">{{ $errors->first() }}</div>@endif
@foreach($doors as $d)
@php $loan = $loans->get($d->id); $on = in_array($loan?->status, ['active', 'overdue'], true); @endphp
<div class="inv-door-row">
    @php $online = $hasHeartbeat ? \App\Support\LockerAccess::isOnline($d) : null; @endphp
    <div class="inv-door-meta">
        <strong>{{ $d->code }} · pintu {{ $d->door_status === 'open' ? 'terbuka' : 'tertutup' }}</strong>
        @if($online !== null)<small class="inv-door-state {{ $online ? 'is-online' : 'is-offline' }}">Perangkat {{ $online ? 'online' : 'offline' }}</small>@endif
    </div>
    <div class="inv-door-actions">
        @if($loan?->status === 'approved')
            <form method="POST" action="{{ route('admin.lockers.remote', $loan->id) }}" data-confirm="Buka loker via remote untuk peminjaman #{{ $loan->id }}? Tiket QR dianggap sudah dipakai dan tidak bisa dibatalkan." data-confirm-title="Buka Loker via Remote" data-confirm-ok="Buka Loker">@csrf<button class="inv-btn" type="submit">Buka via remote (#{{ $loan->id }})</button></form>
        @endif
        @foreach(['open' => 'Buka', 'closed' => 'Tutup'] as $value => $label)
            <form method="POST" action="{{ route('admin.lockers.door', $d->id) }}">@csrf<input type="hidden" name="door" value="{{ $value }}"><button class="inv-btn secondary" type="submit" @disabled(! $on)>{{ $label }}</button></form>
        @endforeach
    </div>
</div>
@endforeach
</section>
