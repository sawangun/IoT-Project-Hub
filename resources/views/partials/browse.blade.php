@php
    $chips = $shop ? 'type' : 'category';
    $title = $shop ? 'Katalog Kit & Komponen IoT' : 'Jelajahi Proyek IoT Kampus';
    $placeholder = $shop ? 'Cari komponen, SKU, atau modul…' : 'Cari proyek, board, atau kategori…';
@endphp
<aside id="browseSide" aria-label="Filter">
    <form method="get" action="{{ url()->current() }}" id="browseForm" data-no-loading>
        <div class="filter-top">
            <strong id="browseTitle">Filter &amp; urutkan</strong>
            <a href="{{ url()->current() }}">Reset</a>
            <button type="button" data-close aria-label="Tutup filter">×</button>
        </div>
        <div class="filter-fields">
            @foreach($filters as $field => [$label, $selected, $options])
                @continue($field === 'sort')
                <fieldset>
                    <legend>{{ $label }}</legend>
                    @if(count($options) > 6 || in_array($field, ['mcu','protocol','locker','difficulty']))
                        <select name="{{ $field }}" aria-label="{{ $label }}" data-native-select>
                            @foreach($options as $value => $option)
                                <option value="{{ $value }}" @selected((string)$value === $selected)>{{ $option }}</option>
                            @endforeach
                        </select>
                    @else
                        @foreach($options as $value => $option)
                            <label><input type="radio" name="{{ $field }}" value="{{ $value }}" @checked((string)$value === $selected)> {{ $option }}</label>
                        @endforeach
                    @endif
                </fieldset>
            @endforeach
            @if($shop)
                <fieldset>
                    <legend>Harga (Rp)</legend>
                    @php
                        $ceiling = max(1000, (int) ceil($allItems->max('price') ?? 0), $maxPrice ?? 0, $minPrice ?? 0);
                    @endphp
                    <input type="range" id="priceLimit" min="0" max="{{ $ceiling }}" value="{{ $maxPrice ?? $ceiling }}" aria-label="Geser batas harga maksimum">
                    <div class="hub-range">
                        <input type="number" inputmode="numeric" min="0" name="min_price" value="{{ $minPrice }}" placeholder="Min" aria-label="Harga minimum">
                        <input type="number" inputmode="numeric" min="0" name="max_price" value="{{ $maxPrice }}" placeholder="Maks" aria-label="Harga maksimum">
                    </div>
                </fieldset>
            @endif
            <fieldset class="filter-order">
                <legend>Urutkan berdasarkan</legend>
                @foreach($filters['sort'][2] as $value => $label)
                    <label><input type="radio" name="sort" value="{{ $value }}" @checked($activeSort === $value)> {{ $label }}</label>
                @endforeach
            </fieldset>
        </div>
        <div class="filter-end"><button type="submit">Terapkan filter</button></div>
    </form>
</aside>
<div class="hub-intro">
    <small><a href="{{ url('/') }}">Beranda</a> &nbsp; / &nbsp; {{ $shop ? 'Kit & Komponen' : 'Proyek' }}</small>
    <div class="hub-heading">
        <h1>{{ $title }}</h1>
        @if($shop)
            <span>Pengiriman CNC</span><span>Gratis ongkir</span>
        @endif
    </div>
    <div class="hub-tools">
        <div class="hub-query">
            <input type="search" name="q" form="browseForm" value="{{ $searchQuery }}" placeholder="{{ $placeholder }}" aria-label="{{ $placeholder }}">
            <button type="submit" form="browseForm" aria-label="Cari"><svg viewBox="0 0 24 24" width="18" height="18" stroke="currentColor" stroke-width="2" fill="none"><circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/></svg></button>
        </div>
        <button type="button" data-filter-open aria-haspopup="dialog">
            <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M2 6h20M5 12h14M9 18h6"/></svg>
            Filter ({{ $countActive }})
        </button>
        <select id="quickSort" aria-label="Urutkan" data-native-select>
            @foreach($filters['sort'][2] as $value => $label)
                <option value="{{ $value }}" @selected($activeSort === $value)>↕ {{ $label }}</option>
            @endforeach
        </select>
    </div>
    <nav class="hub-chips" aria-label="Filter cepat">
        @foreach($filters[$chips][2] as $value => $label)
            <a href="{{ request()->fullUrlWithQuery([$chips => $value, 'page' => 1]) }}" @if((string)$value === $filters[$chips][1]) aria-current="true" @endif>{{ $label }}</a>
        @endforeach
    </nav>
</div>
<dialog id="browseSheet" aria-labelledby="browseTitle"></dialog>
<button type="button" id="filterFloat" hidden aria-label="Buka filter" aria-haspopup="dialog">
    <svg width="23" height="23" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M2 6h20M5 12h14M9 18h6"/></svg>
</button>
<script src="{{ asset('js/hub-browse.js') }}?v=1" defer></script>
