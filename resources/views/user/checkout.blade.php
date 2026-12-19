@extends('layouts.app')
@section('title','Checkout & Konfirmasi Pesanan | IoT Hub')
@section('content')
<div class="hub-page">
<h1>Checkout &amp; Konfirmasi Pesanan</h1>
@include('partials.hub-feedback')
<form method="post" action="{{ route('checkout.store') }}" class="hub-layout" id="order">
    @csrf
    <input type="hidden" name="checkout_key" value="{{ old('checkout_key',(string) \Illuminate\Support\Str::uuid()) }}">
    <input type="hidden" name="payment_method" value="qris">
    <div>
        <section class="hub-card">
            <h2>Alamat pengiriman</h2>
            <label for="destination">Pilih alamat tersimpan</label>
            <select id="destination" name="address_id">
                @foreach($addresses as $a)
                    <option value="{{ $a['id'] }}" @selected(old('address_id') == $a['id'])>{{ $a['label'] }} · {{ $a['recipient'] }} {{ $a['primary'] ? '(Utama)' : '' }}</option>
                @endforeach
                <option value="new" @selected(old('address_id') === 'new')>+ Tambah alamat baru</option>
            </select>
            @foreach($addresses as $a)
                <p data-address="{{ $a['id'] }}" hidden>{{ $a['recipient'] }} · {{ $a['phone'] }}<br>{{ implode(', ',array_intersect_key($a,array_flip(['street','district','city','province','postal']))) }}</p>
            @endforeach
            @if($addresses->isNotEmpty())<button id="newAddress" class="secondary" type="button">+ Tambah alamat baru</button>@endif
            <fieldset id="addressFields">
                <div class="hub-pair">
                    @foreach(['label'=>'Label alamat','recipient'=>'Nama penerima','phone'=>'No. telepon / WhatsApp','postal'=>'Kode pos','district'=>'Kecamatan','city'=>'Kota / Kabupaten','province'=>'Provinsi'] as $key=>$label)
                        <label>{{ $label }}<input required name="address[{{ $key }}]" value="{{ old('address.'.$key) }}" @if($key==='postal') inputmode="numeric" pattern="[0-9]{5}" maxlength="5" @elseif($key==='phone') type="tel" placeholder="081234567890" @endif></label>
                    @endforeach
                </div>
                <label>Alamat lengkap<textarea required minlength="8" maxlength="400" name="address[street]" placeholder="Jalan, nomor rumah, RT/RW, desa atau kelurahan">{{ old('address.street') }}</textarea></label>
            </fieldset>
            <label><input name="primary" type="checkbox" value="1" @checked(old('primary'))> Jadikan alamat utama</label>
        </section>
        <section class="hub-card">
            <h2>Data pemesan</h2>
            <label>Nama lengkap pemesan<input required maxlength="120" name="customer_name" value="{{ old('customer_name',auth()->user()->name) }}"></label>
            <label>Status pemesan<select name="customer_type">
                @foreach(['Mahasiswa','Dosen','Umum','Peneliti','Admin'] as $type)
                    <option @selected(old('customer_type',ucfirst(auth()->user()->role)) === $type)>{{ $type }}</option>
                @endforeach
            </select></label>
            <label>Catatan pengiriman (opsional)<textarea name="notes" maxlength="200">{{ old('notes') }}</textarea></label>
        </section>
    </div>
    <aside class="hub-card">
        <h2>Ringkasan pesanan</h2>
        <div id="lines"></div>
        <button type="button" class="secondary" id="addItem">+ Tambah barang</button>
        <hr>
        <div class="hub-row">Ongkos kirim <strong>Gratis</strong></div>
        <div class="hub-row">Total barang <strong id="total" aria-live="polite"></strong></div>
        <p>Bayar dengan QRIS Meldapay. Periksa nominal akhir dan biaya layanan pada invoice sebelum membayar.</p>
        <label><input type="checkbox" name="consent" required> Saya setuju data penerima dan rincian pesanan diteruskan kepada CNC untuk pengiriman langsung.</label>
        <button type="submit" style="width:100%">Lanjut ke QRIS</button>
    </aside>
</form>
<template id="lineTemplate">
    <div>
        <select required aria-label="Barang">
            <option value="">Pilih kit atau komponen</option>
            @foreach($catalog as $key=>$product)
                <option value="{{ $key }}" data-price="{{ $product->price }}" data-stock="{{ $product->stock }}">{{ $product->name }} · Rp{{ number_format($product->price,0,',','.') }}</option>
            @endforeach
        </select>
        <input type="hidden"><input type="hidden">
        <div class="hub-row"><label style="width:94px">Jumlah<input type="number" min="1" required></label><button type="button" class="secondary">Hapus</button></div>
    </div>
</template>
<script>
(() => {
    const byId = id => document.getElementById(id);
    const dest = byId('destination'), fields = byId('addressFields'), lines = byId('lines');
    function address() {
        fields.hidden = fields.disabled = dest.value !== 'new';
        document.querySelectorAll('[data-address]').forEach(p => p.hidden = p.dataset.address !== dest.value);
    }
    dest.onchange = address;
    byId('newAddress')?.addEventListener('click', () => { dest.value = 'new'; address(); fields.querySelector('input').focus(); });
    address();
    function total() {
        let amount = 0;
        Array.from(lines.children).forEach(row => {
            const option = row.querySelector('select').selectedOptions[0];
            const [type,id,qty] = row.querySelectorAll('input');
            [type.value,id.value] = option.value.split('-');
            qty.max = Math.min(9999,Number(option.dataset.stock || 9999));
            amount += Number(option.dataset.price || 0)*Number(qty.value);
            row.querySelector('button').hidden = lines.children.length === 1;
        });
        byId('total').textContent = 'Rp'+amount.toLocaleString('id-ID');
    }
    let index = 0;
    function add(item = {}) {
        const row = byId('lineTemplate').content.firstElementChild.cloneNode(true);
        row.querySelectorAll('input').forEach((input,n) => input.name = 'items['+index+']['+['type','id','qty'][n]+']');
        index++;
        const select = row.querySelector('select');
        select.value = item.type+'-'+item.id;
        if (select.selectedIndex < 0) select.selectedIndex = 0;
        row.querySelector('input[type=number]').value = item.qty || 1;
        row.querySelector('button').onclick = () => {row.remove();total();};
        lines.append(row);
        total();
    }
    const initial = {{ Illuminate\Support\Js::from($initial) }};
    Object.values(initial).forEach(add);
    if (!lines.children.length) add();
    lines.oninput = total;
    byId('addItem').onclick = () => add();
})();
</script>
@endsection
