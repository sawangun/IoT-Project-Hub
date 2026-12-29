@php
    $doorItem = $d ?? null;
    $doorLoans = $loans ?? collect();
    $doorLoan = $doorItem ? $doorLoans->get($doorItem->id) : null;
    $doorActive = in_array($doorLoan?->status, ['active', 'overdue'], true);
    $doorOnline = ($doorItem && !empty($hasHeartbeat)) ? \App\Support\LockerAccess::isOnline($doorItem) : null;
@endphp
@if($doorItem)
<div class="locker-door-box">
    <div class="locker-door-meta">
        <span class="locker-door-state">Pintu: <strong>{{ $doorItem->door_status === 'open' ? 'Terbuka' : 'Tertutup' }}</strong></span>
        @if($doorOnline !== null)
            <span class="locker-door-net {{ $doorOnline ? 'is-online' : 'is-offline' }}">● {{ $doorOnline ? 'Online' : 'Offline' }}</span>
        @endif
    </div>
    <div class="locker-door-actions">
        @if($doorLoan?->status === 'approved')
            <form method="POST" action="{{ route('admin.lockers.remote', $doorLoan->id) }}" data-confirm="Buka loker via remote untuk peminjaman #{{ $doorLoan->id }}? Tiket QR dianggap sudah dipakai dan tidak bisa dibatalkan." data-confirm-title="Buka Loker via Remote" data-confirm-ok="Buka Loker">
                @csrf
                <button class="inv-btn" type="submit">Buka via remote (#{{ $doorLoan->id }})</button>
            </form>
        @endif
        @foreach(['open' => 'Buka', 'closed' => 'Tutup'] as $value => $label)
            <form method="POST" action="{{ route('admin.lockers.door', $doorItem->id) }}">
                @csrf
                <input type="hidden" name="door" value="{{ $value }}">
                <button class="inv-btn secondary" type="submit" @disabled(! $doorActive && ! config('locker.admin_free_control'))>{{ $label }}</button>
            </form>
        @endforeach
    </div>
</div>
@endif
