@extends('layouts.app')
@section('title','Checkout & Konfirmasi Pesanan | IoT Hub')

@php
    $defaultAddress = $addresses->firstWhere('primary', true) ?? $addresses->first();
    $selectedAddressId = old('address_id', data_get($defaultAddress, 'id', ''));
    $showNewAddressForm = (string) $selectedAddressId === 'new';
    $roleToCustomerType = [
        'mahasiswa' => 'Mahasiswa',
        'dosen' => 'Dosen',
        'umum' => 'Umum',
        'peneliti' => 'Peneliti',
        'admin' => 'Admin',
    ];
    $customerType = old('customer_type', $roleToCustomerType[auth()->user()->role ?? ''] ?? 'Umum');
@endphp

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/hub-forms.css') }}?v=1">
    <link rel="stylesheet" href="{{ asset('css/checkout-address.css') }}?v=1">
@endpush

@section('content')
<div class="hub-page checkout-ref-page">
    <h1>Checkout &amp; Konfirmasi Pesanan</h1>
    @include('partials.hub-feedback')

    <form method="post" action="{{ route('checkout.store') }}" class="hub-layout checkout-flow-layout" id="order">
        @csrf
        <input type="hidden" name="checkout_key" value="{{ old('checkout_key',(string) \Illuminate\Support\Str::uuid()) }}">
        <input type="hidden" name="payment_method" value="qris">
        <input type="hidden" name="customer_name" value="{{ old('customer_name', auth()->user()->name ?? '') }}">
        <input type="hidden" name="customer_type" value="{{ $customerType }}">
        <input type="hidden" name="address_id" id="addressId" value="{{ $selectedAddressId }}">

        <section class="hub-card checkout-address-card" aria-labelledby="shippingHeading">
            <div class="checkout-step-heading">
                <span class="checkout-step-number">1</span>
                <div>
                    <h2 id="shippingHeading">Alamat Pengiriman</h2>
                    <p>Pilih alamat tersimpan atau tambahkan alamat baru</p>
                </div>
            </div>

            @if($addresses->isEmpty())
                <p class="checkout-address-empty">Belum ada alamat tersimpan. Tambahkan alamat pengiriman Anda terlebih dahulu.</p>
            @else
                <div class="checkout-saved-addresses" aria-label="Daftar alamat tersimpan">
                    @foreach($addresses as $a)
                        @php
                            $addressText = implode(', ', array_filter([
                                $a['street'] ?? '',
                                $a['district'] ?? '',
                                $a['city'] ?? '',
                                $a['province'] ?? '',
                                $a['postal'] ?? '',
                            ]));
                            $isSelectedAddress = (string) $selectedAddressId === (string) $a['id'];
                        @endphp
                        <button
                            type="button"
                            class="checkout-saved-address {{ $isSelectedAddress ? 'is-selected' : '' }}"
                            data-address-select="{{ $a['id'] }}"
                            aria-pressed="{{ $isSelectedAddress ? 'true' : 'false' }}">
                            <span class="checkout-address-radio" aria-hidden="true"></span>
                            <span class="checkout-saved-address-copy">
                                <span class="checkout-saved-address-title">
                                    <strong>{{ $a['label'] ?? 'Alamat' }}</strong>
                                    @if($a['primary'])
                                        <span class="checkout-primary-badge">Alamat utama</span>
                                    @endif
                                </span>
                                <strong>{{ $a['recipient'] ?? '' }}</strong>
                                <span>{{ $a['phone'] ?? '' }}</span>
                                <small>{{ $addressText }}</small>
                            </span>
                        </button>
                    @endforeach
                </div>
            @endif

            <button type="button" class="checkout-add-address-button" id="newAddress">
                <span aria-hidden="true">+</span>
                Tambah Alamat Baru
            </button>

            <div class="checkout-new-address-panel" id="addressFormPanel" {{ $showNewAddressForm ? '' : 'hidden' }}>
                <h3>Tambah Alamat Baru</h3>
                <fieldset id="addressFields">
                    <div class="checkout-address-grid">
                        <label class="checkout-field">
                            <span>Label Alamat</span>
                            <input
                                type="text"
                                name="address[label]"
                                value="{{ old('address.label') }}"
                                placeholder="Contoh: Rumah / Kos / Kantor"
                                maxlength="50"
                                data-address-required
                                {{ $showNewAddressForm ? 'required' : '' }}>
                        </label>

                        <label class="checkout-field">
                            <span>Nama Penerima <b>*</b></span>
                            <input
                                type="text"
                                name="address[recipient]"
                                value="{{ old('address.recipient', auth()->user()->name ?? '') }}"
                                placeholder="Nama lengkap penerima"
                                maxlength="120"
                                data-address-required
                                {{ $showNewAddressForm ? 'required' : '' }}>
                        </label>

                        <label class="checkout-field">
                            <span>No. Telepon / WhatsApp Penerima <b>*</b></span>
                            <input
                                type="tel"
                                name="address[phone]"
                                value="{{ old('address.phone') }}"
                                placeholder="Contoh: 081234567890"
                                inputmode="tel"
                                maxlength="16"
                                pattern="\+?[0-9]{8,15}"
                                data-address-required
                                {{ $showNewAddressForm ? 'required' : '' }}>
                        </label>

                        <label class="checkout-field">
                            <span>Kode Pos <b>*</b></span>
                            <input
                                type="text"
                                name="address[postal]"
                                value="{{ old('address.postal') }}"
                                placeholder="Contoh: 45311"
                                inputmode="numeric"
                                pattern="[0-9]{5}"
                                maxlength="5"
                                data-address-required
                                {{ $showNewAddressForm ? 'required' : '' }}>
                        </label>

                        <label class="checkout-field checkout-field-full">
                            <span>Alamat Lengkap <b>*</b></span>
                            <textarea
                                name="address[street]"
                                minlength="8"
                                maxlength="400"
                                placeholder="Nama jalan, nomor rumah, RT/RW, patokan..."
                                data-address-required
                                {{ $showNewAddressForm ? 'required' : '' }}>{{ old('address.street') }}</textarea>
                        </label>

                        <label class="checkout-field">
                            <span>Kecamatan <b>*</b></span>
                            <input
                                type="text"
                                name="address[district]"
                                value="{{ old('address.district') }}"
                                placeholder="Contoh: Sumedang Utara"
                                maxlength="100"
                                data-address-required
                                {{ $showNewAddressForm ? 'required' : '' }}>
                        </label>

                        <label class="checkout-field">
                            <span>Kota / Kabupaten <b>*</b></span>
                            <input
                                type="text"
                                name="address[city]"
                                value="{{ old('address.city') }}"
                                placeholder="Contoh: Kabupaten Sumedang"
                                maxlength="100"
                                data-address-required
                                {{ $showNewAddressForm ? 'required' : '' }}>
                        </label>

                        <label class="checkout-field checkout-field-full">
                            <span>Provinsi <b>*</b></span>
                            <input
                                type="text"
                                name="address[province]"
                                value="{{ old('address.province') }}"
                                placeholder="Contoh: Jawa Barat"
                                maxlength="100"
                                data-address-required
                                {{ $showNewAddressForm ? 'required' : '' }}>
                        </label>
                    </div>

                    <label class="checkout-primary-option">
                        <input type="checkbox" name="primary" value="1" @checked(old('primary', $addresses->isEmpty()))>
                        <span>Jadikan alamat utama</span>
                    </label>
                </fieldset>

                <div class="checkout-address-form-actions">
                    <button type="button" class="checkout-cancel-address" id="cancelAddress">Batal</button>
                    <button type="button" class="checkout-save-address" id="saveAddress">Simpan Alamat</button>
                </div>
            </div>

            <div class="checkout-new-address-preview" id="newAddressPreview" hidden>
                <div>
                    <strong id="newAddressPreviewTitle">Alamat baru</strong>
                    <p id="newAddressPreviewText"></p>
                </div>
                <button type="button" id="editAddress">Edit Alamat</button>
            </div>
        </section>

        <section class="hub-card checkout-notes-card" aria-labelledby="shippingNotesHeading">
            <label class="checkout-notes-label" for="shippingNotes">
                <span id="shippingNotesHeading">Catatan Pengiriman / Instruksi Khusus (Opsional)</span>
                <small>Maks. 200 karakter</small>
            </label>
            <textarea
                id="shippingNotes"
                name="notes"
                maxlength="200"
                placeholder="Contoh: Mohon siapkan header pin terpisah, titip ke satpam jika tidak ada di rumah...">{{ old('notes') }}</textarea>
            <div class="checkout-consent-row">
                <input type="checkbox" name="consent" id="shippingConsent" value="1" required @checked(old('consent'))>
                <label for="shippingConsent">
                    Saya memastikan <strong>alamat pengiriman</strong> serta <strong>nama dan nomor penerima</strong> yang saya pilih sudah benar. Data pesanan akan diteruskan kepada mitra CNC untuk proses pengiriman.
                </label>
            </div>
        </section>

        <aside class="hub-card checkout-summary-card">
            <div class="checkout-summary-heading">
                <h2>Ringkasan Pesanan</h2>
                <span>Pengiriman gratis</span>
            </div>
            <div id="lines" class="checkout-order-lines"></div>
            <button type="button" class="secondary checkout-add-item" id="addItem">+ Tambah Barang</button>
            <div class="checkout-summary-total">
                <span>Ongkos kirim</span>
                <strong>Gratis</strong>
            </div>
            <div class="checkout-summary-total checkout-grand-total">
                <span>Total barang</span>
                <strong id="total" aria-live="polite"></strong>
            </div>
            <p class="checkout-payment-note">Bayar dengan QRIS Meldapay. Periksa nominal akhir dan biaya layanan pada invoice sebelum membayar.</p>
            <button type="submit" class="checkout-submit-button">Lanjut ke QRIS</button>
        </aside>
    </form>
</div>

<template id="lineTemplate">
    <div class="checkout-order-line">
        <select required aria-label="Barang">
            <option value="">Pilih kit atau komponen</option>
            @foreach($catalog as $key=>$product)
                <option value="{{ $key }}" data-price="{{ $product->price }}" data-stock="{{ $product->stock }}">{{ $product->name }} · Rp{{ number_format($product->price,0,',','.') }}</option>
            @endforeach
        </select>
        <input type="hidden"><input type="hidden">
        <div class="checkout-order-line-actions">
            <label>Jumlah<input type="number" min="1" required></label>
            <button type="button" class="secondary">Hapus</button>
        </div>
    </div>
</template>

<script>
(() => {
    const byId = id => document.getElementById(id);
    const orderForm = byId('order');
    const addressId = byId('addressId');
    const addressPanel = byId('addressFormPanel');
    const addressFields = byId('addressFields');
    const newAddressPreview = byId('newAddressPreview');
    const savedAddressButtons = Array.from(document.querySelectorAll('[data-address-select]'));
    const initialAddressId = {{ Illuminate\Support\Js::from((string) $selectedAddressId) }};
    const lines = byId('lines');

    function setAddressRequirements(enabled) {
        addressFields.querySelectorAll('[data-address-required]').forEach(field => {
            field.required = enabled;
        });
        const primaryToggle = addressFields.querySelector('[name="primary"]');
        if (primaryToggle) primaryToggle.disabled = !enabled;
    }

    function updateSavedAddressSelection(selectedId) {
        savedAddressButtons.forEach(button => {
            const selected = String(button.dataset.addressSelect) === String(selectedId);
            button.classList.toggle('is-selected', selected);
            button.setAttribute('aria-pressed', selected ? 'true' : 'false');
        });
    }

    function openAddressForm() {
        addressId.value = 'new';
        updateSavedAddressSelection('');
        addressPanel.hidden = false;
        newAddressPreview.hidden = true;
        setAddressRequirements(true);
        const firstField = addressFields.querySelector('input');
        if (firstField) firstField.focus();
    }

    function closeAddressForm() {
        addressPanel.hidden = true;
        setAddressRequirements(false);
    }

    byId('newAddress').addEventListener('click', openAddressForm);

    savedAddressButtons.forEach(button => {
        button.addEventListener('click', () => {
            addressId.value = button.dataset.addressSelect;
            updateSavedAddressSelection(addressId.value);
            closeAddressForm();
            newAddressPreview.hidden = true;
        });
    });

    byId('cancelAddress').addEventListener('click', () => {
        const savedDefault = savedAddressButtons.some(button => String(button.dataset.addressSelect) === String(initialAddressId))
            ? initialAddressId
            : (savedAddressButtons[0]?.dataset.addressSelect || '');
        addressId.value = savedDefault;
        updateSavedAddressSelection(savedDefault);
        closeAddressForm();
        newAddressPreview.hidden = true;
    });

    byId('saveAddress').addEventListener('click', () => {
        const requiredFields = Array.from(addressFields.querySelectorAll('[data-address-required]'));
        const invalidField = requiredFields.find(field => !field.checkValidity());
        if (invalidField) {
            invalidField.reportValidity();
            invalidField.focus();
            return;
        }

        const value = name => addressFields.querySelector('[name="address[' + name + ']"]').value.trim();
        const label = value('label') || 'Alamat baru';
        const addressText = [
            value('street'),
            value('district'),
            value('city'),
            value('province'),
            value('postal')
        ].filter(Boolean).join(', ');

        byId('newAddressPreviewTitle').textContent = label + ' · ' + value('recipient');
        byId('newAddressPreviewText').textContent = value('phone') + ' · ' + addressText;
        addressId.value = 'new';
        closeAddressForm();
        newAddressPreview.hidden = false;
    });

    byId('editAddress').addEventListener('click', () => {
        addressPanel.hidden = false;
        setAddressRequirements(true);
        const firstField = addressFields.querySelector('input');
        if (firstField) firstField.focus();
    });

    orderForm.addEventListener('submit', event => {
        if (!addressId.value) {
            event.preventDefault();
            openAddressForm();
            return;
        }
        if (addressId.value === 'new' && addressPanel.hidden && newAddressPreview.hidden) {
            event.preventDefault();
            openAddressForm();
        }
    });

    setAddressRequirements(!addressPanel.hidden);
    updateSavedAddressSelection(addressId.value === 'new' ? '' : addressId.value);

    function total() {
        let amount = 0;
        Array.from(lines.children).forEach(row => {
            const option = row.querySelector('select').selectedOptions[0];
            const [type, id, qty] = row.querySelectorAll('input');
            [type.value, id.value] = (option?.value || '').split('-');
            qty.max = Math.min(9999, Number(option?.dataset.stock || 9999));
            amount += Number(option?.dataset.price || 0) * Number(qty.value || 1);
            row.querySelector('button').hidden = lines.children.length === 1;
        });
        byId('total').textContent = 'Rp' + amount.toLocaleString('id-ID');
    }

    let index = 0;
    function add(item = {}) {
        const row = byId('lineTemplate').content.firstElementChild.cloneNode(true);
        row.querySelectorAll('input').forEach((input, number) => {
            input.name = 'items[' + index + '][' + ['type', 'id', 'qty'][number] + ']';
        });
        index++;
        const select = row.querySelector('select');
        select.value = item.type + '-' + item.id;
        if (select.selectedIndex < 0) select.selectedIndex = 0;
        row.querySelector('input[type=number]').value = item.qty || 1;
        row.querySelector('button').onclick = () => {
            row.remove();
            total();
        };
        lines.append(row);
        total();
    }

    const initial = {{ Illuminate\Support\Js::from($initial) }};
    Object.values(initial).forEach(add);
    if (!lines.children.length) add();
    lines.addEventListener('input', total);
    lines.addEventListener('change', total);
    byId('addItem').addEventListener('click', () => add());
})();
</script>
@endsection
