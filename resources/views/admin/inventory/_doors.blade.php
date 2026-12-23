@php $loan = $loans->get($d->id); $on = config('locker.admin_free_control') || in_array($loan?->status, ['active', 'overdue'], true); @endphp
<div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;padding:10px 0;border-top:1px solid #e2e8f0">
    @php $online = $hasHeartbeat ? \App\Support\LockerAccess::isOnline($d) : null; @endphp
    <strong style="flex:1 0 100%">Pintu {{ $d->door_status === 'open' ? 'terbuka' : 'tertutup' }}
        @if($online !== null)<small style="font-weight:600;color:{{ $online ? '#047857' : '#B91C1C' }}">· perangkat {{ $online ? 'online' : 'offline' }}</small>@endif
    </strong>
    @if($loan?->status === 'approved')
        <form method="POST" action="{{ route('admin.lockers.remote', $loan->id) }}" onsubmit="return confirm('Buka loker via remote untuk peminjaman #{{ $loan->id }}? Tiket QR dianggap sudah dipakai dan tidak bisa dibatalkan.')">@csrf<button class="inv-btn">Buka via remote (#{{ $loan->id }})</button></form>
    @endif
    @foreach(['open' => 'Buka', 'closed' => 'Tutup'] as $value => $label)
        <form method="POST" action="{{ route('admin.lockers.door', $d->id) }}">@csrf<input type="hidden" name="door" value="{{ $value }}"><button class="inv-btn secondary" @disabled(! $on) style="{{ $on ? '' : 'opacity:.4;cursor:not-allowed' }}">{{ $label }}</button></form>
    @endforeach
</div>
