@extends('layouts.app')

@section('title', 'Keranjang — IoT Hub')

@push('styles')
<style>
    .cart-wrap{max-width:1040px;margin:0 auto;padding:28px 18px 72px;display:grid;grid-template-columns:minmax(0,1fr) 300px;gap:22px;align-items:start}
    .cart-head{grid-column:1/-1}.cart-head h1{margin:0 0 4px;font-size:1.6rem}.cart-head p{margin:0;color:#64748b}
    .cart-list{display:grid;gap:12px}
    .cart-row{display:grid;grid-template-columns:auto 72px minmax(0,1fr) auto;gap:14px;align-items:center;background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:14px}
    .cart-row.is-off{opacity:.65}
    .cart-row input[type=checkbox]{width:18px;height:18px}
    .cart-thumb{width:72px;height:72px;border-radius:10px;background:#eff6ff;object-fit:cover;display:grid;place-items:center;font-weight:700;color:#1d4ed8;font-size:12px}
    .cart-info strong{display:block;overflow-wrap:anywhere}.cart-info span{color:#64748b;font-size:13px}
    .cart-actions{display:flex;gap:8px;align-items:center}
    .cart-qty{display:flex;align-items:center;border:1px solid #cbd5e1;border-radius:10px;overflow:hidden}
    .cart-qty button{width:34px;height:36px;border:0;background:#f8fafc;cursor:pointer;font-size:17px}
    .cart-qty button:disabled{opacity:.35;cursor:default}.cart-qty b{min-width:34px;text-align:center}
    .cart-del{display:inline-flex;align-items:center;justify-content:center;width:36px;height:36px;padding:0;border:1px solid #e2e8f0;border-radius:10px;background:#fff;color:#64748b;cursor:pointer;transition:background .16s ease,border-color .16s ease,color .16s ease}
    .cart-del:hover{background:#fef2f2;border-color:#fecaca;color:#dc2626}
    .cart-del:focus-visible{outline:2px solid #dc2626;outline-offset:2px}
    .cart-del svg{width:17px;height:17px;display:block;pointer-events:none}
    .cart-sum{background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:18px;position:sticky;top:90px}
    .cart-sum div{display:flex;justify-content:space-between;margin-bottom:12px}.cart-sum div strong{font-size:1.2rem}
    .cart-go{display:block;width:100%;padding:13px;border:0;border-radius:11px;background:#1d4ed8;color:#fff;font-weight:700;cursor:pointer;text-align:center}
    .cart-go:disabled{background:#cbd5e1;cursor:not-allowed}
    .cart-empty{grid-column:1/-1;background:#fff;border:1px dashed #cbd5e1;border-radius:14px;padding:48px 20px;text-align:center}
    .cart-empty a{display:inline-block;width:auto;margin-top:14px;padding:12px 22px}
    @media(max-width:760px){.cart-wrap{grid-template-columns:minmax(0,1fr)}.cart-row{grid-template-columns:auto 56px minmax(0,1fr)}.cart-thumb{width:56px;height:56px}.cart-actions{grid-column:1/-1;justify-content:flex-end}.cart-sum{position:static}}
</style>
@endpush

@section('content')
<div class="cart-wrap">
    <header class="cart-head">
        <h1>Keranjang</h1>
        <p>Centang barang yang mau dibayar, lalu lanjut ke checkout.</p>
        @include('partials.hub-feedback')
        @if($errors->any())<p role="alert" style="color:#b91c1c">{{ $errors->first() }}</p>@endif
    </header>

    @if($items->isEmpty())
        <div class="cart-empty">
            <p>Keranjangmu masih kosong.</p>
            <a class="cart-go" href="{{ route('catalog.index') }}">Lihat kit &amp; komponen</a>
        </div>
    @else
        <div class="cart-list">
            @foreach($items as $item)
                <article class="cart-row {{ $item->available ? '' : 'is-off' }}">
                    <input type="checkbox" form="cartCheckout" name="pilih[]" value="{{ $item->key }}"
                           data-total="{{ $item->price * $item->qty }}" aria-label="Pilih {{ $item->name }}"
                           @checked($item->available) @disabled(! $item->available)>
                    @if($item->image !== '')
                        <img class="cart-thumb" alt="" src="{{ \Illuminate\Support\Str::startsWith($item->image, ['http://', 'https://']) ? $item->image : asset(ltrim($item->image, '/')) }}">
                    @else
                        <span class="cart-thumb">{{ $item->type === 'kit' ? 'KIT' : 'IOT' }}</span>
                    @endif
                    <div class="cart-info">
                        <strong>{{ $item->name }}</strong>
                        <span>Rp {{ number_format($item->price, 0, ',', '.') }} ·
                            {{ $item->available ? 'Stok ' . $item->stock : 'Tidak tersedia saat ini' }}</span>
                    </div>
                    <div class="cart-actions">
                        @if($item->available)
                            <form class="cart-qty" method="POST" action="{{ route('cart.update', [$item->type, $item->id]) }}">
                                @csrf @method('PATCH')
                                <button name="qty" value="{{ $item->qty - 1 }}" @disabled($item->qty <= 1) aria-label="Kurangi">−</button>
                                <b>{{ $item->qty }}</b>
                                <button name="qty" value="{{ $item->qty + 1 }}" @disabled($item->qty >= $item->stock) aria-label="Tambah">+</button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('cart.destroy', [$item->type, $item->id]) }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="cart-del" title="Hapus" aria-label="Hapus {{ $item->name }}"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg></button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>

        <aside class="cart-sum">
            <div><span>Total dipilih</span><strong id="cartTotal">Rp 0</strong></div>
            <form id="cartCheckout" method="GET" action="{{ route('checkout.index') }}">
                <input type="hidden" name="cart" value="1">
                <button class="cart-go" id="cartGo">Checkout</button>
            </form>
        </aside>
    @endif
</div>
<script>
(() => {
    const boxes = [...document.querySelectorAll('input[name="pilih[]"]')];
    if (!boxes.length) return;
    const update = () => {
        const chosen = boxes.filter(b => b.checked && !b.disabled);
        document.getElementById('cartTotal').textContent = 'Rp ' + chosen.reduce((t, b) => t + Number(b.dataset.total), 0).toLocaleString('id-ID');
        document.getElementById('cartGo').disabled = chosen.length === 0;
    };
    boxes.forEach(b => b.addEventListener('change', update));
    update();
})();
</script>
@endsection
