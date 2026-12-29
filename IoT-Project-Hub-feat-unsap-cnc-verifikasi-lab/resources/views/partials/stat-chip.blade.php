{{--
    Chip statistik berikon, dipakai di kartu proyek, kit, dan komponen.
    Param: type = save | view | buy, value = angka, id = id proyek (khusus save, agar angkanya ikut berubah otomatis).
--}}
@php
    $type = $type ?? 'view';
    $value = (int) ($value ?? 0);
    $labels = [
        'save' => ['Disimpan', 'orang menyimpan proyek ini'],
        'view' => ['Dilihat', 'kali dilihat'],
        'buy'  => ['Dibeli', 'kali dibeli'],
    ];
    $fmt = $value >= 10000 ? rtrim(rtrim(number_format($value / 1000, 1, ',', '.'), '0'), ',') . 'rb' : number_format($value, 0, ',', '.');
@endphp
<span class="hs-stat hs-stat--{{ $type }}" title="{{ number_format($value, 0, ',', '.') }} {{ $labels[$type][1] }}">
    @if($type === 'save')
        <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
    @elseif($type === 'view')
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>
    @else
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
    @endif
    <b @if($type === 'save' && !empty($id)) data-save-count="{{ $id }}" @endif>{{ $fmt }}</b>
    <span>{{ $labels[$type][0] }}</span>
</span>
