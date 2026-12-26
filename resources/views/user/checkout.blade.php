@extends('layouts.app')

@section('title', 'Checkout & Pengiriman — IoT Hub')

@php
    $roleToCustomerType = [
        'mahasiswa' => 'Mahasiswa',
        'dosen' => 'Dosen',
        'umum' => 'Umum',
        'peneliti' => 'Peneliti',
        'admin' => 'Admin',
    ];
    $customerType = old('customer_type', $roleToCustomerType[auth()->user()->role ?? ''] ?? 'Umum');
    $defaultAddress = $addresses->firstWhere('primary', true) ?? $addresses->first();
    $oldAddressId = (string) old('address_id', data_get($defaultAddress, 'id', ''));
    $selectedAddressId = $oldAddressId === 'new' ? '' : $oldAddressId;
    $showAddressForm = $oldAddressId === 'new';
    $validInitial = collect($initial)->filter(function ($line) use ($catalog) {
        $key = ($line['type'] ?? 'component') . '-' . ($line['id'] ?? '');
        return $catalog->has($key);
    })->values();
@endphp

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/checkout-sawangun.css') }}?v=1">
@endpush

@section('content')
<div class="chk-shell">
    <div class="chk-wrap">
        <nav class="chk-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ url('/') }}">Beranda</a>
            <span>/</span>
            <a href="{{ route('catalog.index') }}">Kit &amp; Komponen</a>
            <span>/</span>
            <span class="current">Checkout &amp; Pengiriman</span>
        </nav>

        @include('partials.hub-feedback')
        @if($errors->any())
            <div class="chk-alert-error" role="alert">{{ $errors->first() }}</div>
        @endif

        <header class="chk-hero">
            <div class="chk-hero-inner">
                <div class="chk-pills">
                    <span class="chk-pill-blue">TRANSAKSI IOT HUB</span>
                    <span class="chk-pill-slate">Pembayaran aman melalui QRIS</span>
                </div>
                <h1>Checkout &amp; Pengiriman Komponen</h1>
                <p>Periksa alamat tujuan, detail pesanan, dan jumlah barang sebelum melanjutkan pembayaran.</p>
            </div>
            <div class="chk-hero-visual" aria-hidden="true">
                <span class="chk-hero-orbit chk-hero-orbit-one"></span>
                <span class="chk-hero-orbit chk-hero-orbit-two"></span>
                <span class="chk-hero-chip">IoT</span>
            </div>
        </header>

        <form action="{{ route('checkout.store') }}" method="POST" id="checkoutMainForm"
              data-address-save-url="{{ route('checkout.address.store') }}">
            @csrf
            <input type="hidden" name="checkout_key" value="{{ old('checkout_key', (string) \Illuminate\Support\Str::uuid()) }}">
            <input type="hidden" name="address_id" id="selectedAddressId" value="{{ $selectedAddressId }}">
            <input type="hidden" name="payment_method" value="qris">

            <div class="chk-grid">
                <div class="chk-left-stack">
                    {{-- STEP 1: ALAMAT PENGIRIMAN --}}
                    <section class="chk-card">
                        <div class="chk-card-head">
                            <div class="chk-step-title">
                                <span class="chk-step-num">1</span>
                                <div>
                                    <h2>Alamat Pengiriman</h2>
                                    <p>Pilih alamat tersimpan atau tambahkan alamat baru</p>
                                </div>
                            </div>
                            <span class="chk-badge-blue">Pengiriman gratis</span>
                        </div>

                        @if($addresses->isEmpty())
                            <p class="chk-addr-empty" id="addrEmptyText">
                                Belum ada alamat tersimpan. Tambahkan alamat pengiriman Anda terlebih dahulu.
                            </p>
                        @else
                            <p class="chk-addr-empty" id="addrEmptyText" hidden>
                                Belum ada alamat tersimpan. Tambahkan alamat pengiriman Anda terlebih dahulu.
                            </p>
                        @endif

                        <div class="chk-addr-list" id="addressListContainer">
                            @foreach($addresses as $addr)
                                @php
                                    $addressText = implode(', ', array_filter([
                                        $addr['street'] ?? '',
                                        $addr['district'] ?? '',
                                        $addr['city'] ?? '',
                                        $addr['province'] ?? '',
                                        $addr['postal'] ?? '',
                                    ]));
                                    $isSelected = (string) $addr['id'] === (string) $selectedAddressId;
                                @endphp
                                <button type="button"
                                        class="chk-addr-card {{ $isSelected ? 'active' : '' }}"
                                        data-address-id="{{ $addr['id'] }}"
                                        aria-pressed="{{ $isSelected ? 'true' : 'false' }}">
                                    <span class="chk-radio-dot" aria-hidden="true"></span>
                                    <span class="chk-addr-info">
                                        <span class="chk-addr-name">
                                            <strong>{{ $addr['label'] ?? 'Alamat' }}</strong>
                                            @if($addr['primary'])
                                                <span class="chk-tag-green">Utama</span>
                                            @endif
                                        </span>
                                        <strong class="chk-addr-recipient">{{ $addr['recipient'] ?? '' }}</strong>
                                        <span>{{ $addr['phone'] ?? '' }}</span>
                                        <small>{{ $addressText }}</small>
                                    </span>
                                </button>
                            @endforeach
                        </div>

                        <button type="button" class="chk-addr-add" id="btnShowAddressForm">
                            <span aria-hidden="true">+</span> Tambah Alamat Baru
                        </button>

                        <div class="chk-addr-form" id="addressFormBox" @if(!$showAddressForm) hidden @endif>
                            <h3>Tambah Alamat Baru</h3>
                            <div class="chk-form-grid" id="addressFields">
                                <div class="chk-field">
                                    <label for="addrLabel">Label Alamat</label>
                                    <input type="text" id="addrLabel" value="{{ old('address.label') }}"
                                           maxlength="50" placeholder="Contoh: Rumah / Kos / Kantor"
                                           data-address-field required>
                                </div>
                                <div class="chk-field">
                                    <label for="addrRecipient">Nama Penerima <b>*</b></label>
                                    <input type="text" id="addrRecipient"
                                           value="{{ old('address.recipient', auth()->user()->name ?? '') }}"
                                           maxlength="120" placeholder="Nama lengkap penerima"
                                           data-address-field required>
                                </div>
                                <div class="chk-field">
                                    <label for="addrPhone">No. Telepon / WhatsApp Penerima <b>*</b></label>
                                    <input type="tel" id="addrPhone" value="{{ old('address.phone') }}"
                                           maxlength="16" inputmode="tel" pattern="\+?[0-9]{8,15}"
                                           placeholder="Contoh: 081234567890" data-address-field required>
                                </div>
                                <div class="chk-field">
                                    <label for="addrPostal">Kode Pos <b>*</b></label>
                                    <input type="text" id="addrPostal" value="{{ old('address.postal') }}"
                                           maxlength="5" inputmode="numeric" pattern="[0-9]{5}"
                                           placeholder="Contoh: 45311" data-address-field required>
                                </div>
                                <div class="chk-field full">
                                    <label for="addrFull">Alamat Lengkap <b>*</b></label>
                                    <textarea id="addrFull" rows="3" minlength="8" maxlength="400"
                                              class="chk-textarea" placeholder="Nama jalan, nomor rumah, RT/RW, patokan..."
                                              data-address-field required>{{ old('address.street') }}</textarea>
                                </div>
                                <div class="chk-field">
                                    <label for="addrDistrict">Kecamatan <b>*</b></label>
                                    <input type="text" id="addrDistrict" value="{{ old('address.district') }}"
                                           maxlength="100" placeholder="Contoh: Sumedang Utara"
                                           data-address-field required>
                                </div>
                                <div class="chk-field">
                                    <label for="addrCity">Kota / Kabupaten <b>*</b></label>
                                    <input type="text" id="addrCity" value="{{ old('address.city') }}"
                                           maxlength="100" placeholder="Contoh: Kabupaten Sumedang"
                                           data-address-field required>
                                </div>
                                <div class="chk-field full">
                                    <label for="addrProvince">Provinsi <b>*</b></label>
                                    <input type="text" id="addrProvince" value="{{ old('address.province') }}"
                                           maxlength="100" placeholder="Contoh: Jawa Barat"
                                           data-address-field required>
                                </div>
                            </div>

                            <label class="chk-addr-primary">
                                <input type="checkbox" id="addrPrimary" @checked(old('primary', $addresses->isEmpty()))>
                                <span>Jadikan alamat utama</span>
                            </label>
                            <div class="chk-addr-error" id="addrFormError" role="alert" hidden></div>
                            <div class="chk-addr-actions">
                                <button type="button" class="chk-addr-cancel" id="btnCancelAddress">Batal</button>
                                <button type="button" class="chk-addr-save" id="btnSaveAddress">Simpan Alamat</button>
                            </div>
                        </div>
                    </section>

                    {{-- STEP 2: DATA PEMESAN --}}
                    <section class="chk-card">
                        <div class="chk-card-head">
                            <div class="chk-step-title">
                                <span class="chk-step-num">2</span>
                                <div>
                                    <h2>Data Pemesan</h2>
                                    <p>Pastikan nama dan status pemesan sudah sesuai</p>
                                </div>
                            </div>
                            <span class="chk-badge-blue">Akun terverifikasi</span>
                        </div>

                        <div class="chk-form-grid">
                            <div class="chk-field">
                                <label for="customerName">Nama Lengkap Pemesan <b>*</b></label>
                                <input type="text" id="customerName" name="customer_name"
                                       value="{{ old('customer_name', auth()->user()->name ?? '') }}"
                                       maxlength="120" placeholder="Masukkan nama lengkap" required>
                            </div>
                            <div class="chk-field">
                                <label for="customerType">Status Pemesan <b>*</b></label>
                                <select id="customerType" name="customer_type" required>
                                    @foreach(['Mahasiswa','Dosen','Umum','Peneliti','Admin'] as $type)
                                        <option value="{{ $type }}" @selected($customerType === $type)>{{ $type }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <p class="chk-field-hint">Nomor WhatsApp penerima dan rincian alamat diambil dari alamat pengiriman yang dipilih.</p>
                    </section>

                    {{-- STEP 3: ITEM PESANAN --}}
                    <section class="chk-card">
                        <div class="chk-card-head">
                            <div class="chk-step-title">
                                <span class="chk-step-num">3</span>
                                <div>
                                    <h2>Komponen yang Dipesan</h2>
                                    <p>Atur jumlah atau tambahkan kit dan komponen lain dalam satu pesanan</p>
                                </div>
                            </div>
                            <span class="chk-badge-slate" id="badgeSelectedItemsCount">{{ $validInitial->count() }} Jenis Item</span>
                        </div>

                        <div class="chk-items-list" id="checkoutItemsContainer">
                            @foreach($validInitial as $idx => $item)
                                @php
                                    $itemKey = ($item['type'] ?? 'component') . '-' . ($item['id'] ?? '');
                                    $product = $catalog->get($itemKey);
                                    $itemQty = min((int) $product->stock, max(1, (int) ($item['qty'] ?? 1)));
                                    $itemTypeLabel = $product->type === 'kit' ? 'KIT' : 'KOMPONEN';
                                    $itemSku = ($product->type === 'kit' ? 'KIT-' : 'CMP-') . str_pad((string) $product->id, 3, '0', STR_PAD_LEFT);
                                    $itemSpec = $product->spec ?? $product->description ?? $product->project_title ?? 'Produk IoT Hub yang tersedia di katalog.';
                                    $itemImage = trim((string) ($product->image_url ?? ''));
                                    if ($itemImage !== '' && !preg_match('/^https?:\/\//i', $itemImage)) {
                                        $itemImage = asset(ltrim($itemImage, '/'));
                                    }
                                @endphp
                                <div class="chk-item-row" data-uid="{{ $itemKey }}"
                                     data-price="{{ $product->price }}" data-stock="{{ $product->stock }}">
                                    <input type="hidden" class="item-id-hidden" data-field="id" name="items[{{ $idx }}][id]" value="{{ $product->id }}">
                                    <input type="hidden" class="item-type-hidden" data-field="type" name="items[{{ $idx }}][type]" value="{{ $product->type }}">
                                    <input type="hidden" class="item-qty-hidden" data-field="qty" name="items[{{ $idx }}][qty]" value="{{ $itemQty }}">

                                    <div class="chk-item-thumb">
                                        @if($itemImage !== '')
                                            <img class="chk-item-image" src="{{ $itemImage }}" alt="{{ $product->name }}" onerror="this.hidden=true;this.nextElementSibling.hidden=false;">
                                            <span class="chk-item-kind" hidden>{{ $itemTypeLabel }}</span>
                                        @else
                                            <span class="chk-item-kind">{{ $itemTypeLabel }}</span>
                                        @endif
                                    </div>
                                    <div class="chk-item-copy">
                                        <div class="chk-item-title">
                                            <strong class="chk-item-name">{{ $product->name }}</strong>
                                            <span class="chk-sku-tag">{{ $itemSku }}</span>
                                        </div>
                                        <p class="chk-item-spec">{{ \Illuminate\Support\Str::limit((string) $itemSpec, 85) }}</p>
                                        <span class="chk-item-price-unit">Harga satuan: Rp {{ number_format((float) $product->price, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="chk-item-right">
                                        <div class="chk-item-controls">
                                            <div class="chk-stepper">
                                                <button type="button" class="chk-step-btn" data-qty-step="-1" aria-label="Kurangi jumlah">−</button>
                                                <span class="chk-qty-val">{{ $itemQty }}</span>
                                                <button type="button" class="chk-step-btn" data-qty-step="1" aria-label="Tambah jumlah">+</button>
                                            </div>
                                            <button type="button" class="chk-remove-btn" data-remove-item aria-label="Hapus item">×</button>
                                        </div>
                                        <strong class="chk-line-total">Rp {{ number_format((float) $product->price * $itemQty, 0, ',', '.') }}</strong>
                                    </div>
                                </div>
                            @endforeach
                            <p class="chk-items-empty" id="checkoutItemsEmpty" @if($validInitial->isNotEmpty()) hidden @endif>
                                Belum ada barang. Pilih kit atau komponen dari katalog di bawah.
                            </p>
                        </div>

                        <div class="chk-add-box">
                            <div class="chk-add-head">
                                <strong>Tambah Kit atau Komponen Lainnya</strong>
                                <span>Pilih barang dari katalog untuk digabung dalam satu pengiriman.</span>
                            </div>
                            <div class="chk-add-row">
                                <select id="catalogAddSelect" class="chk-add-select">
                                    <option value="">Pilih kit atau komponen dari katalog</option>
                                    @foreach($catalog as $key => $product)
                                        @php
                                            $optionImage = trim((string) ($product->image_url ?? ''));
                                            if ($optionImage !== '' && !preg_match('/^https?:\/\//i', $optionImage)) {
                                                $optionImage = asset(ltrim($optionImage, '/'));
                                            }
                                            $optionSpec = $product->spec ?? $product->description ?? $product->project_title ?? '';
                                            $optionSku = ($product->type === 'kit' ? 'KIT-' : 'CMP-') . str_pad((string) $product->id, 3, '0', STR_PAD_LEFT);
                                        @endphp
                                        <option value="{{ $key }}"
                                                data-id="{{ $product->id }}"
                                                data-type="{{ $product->type }}"
                                                data-name="{{ $product->name }}"
                                                data-price="{{ $product->price }}"
                                                data-stock="{{ $product->stock }}"
                                                data-image="{{ $optionImage }}"
                                                data-spec="{{ $optionSpec }}"
                                                data-sku="{{ $optionSku }}">
                                            {{ $product->type === 'kit' ? '[KIT]' : '[KOMPONEN]' }}
                                            {{ $product->name }} — Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                                            (Stok: {{ $product->stock }})
                                        </option>
                                    @endforeach
                                </select>
                                <input type="number" id="catalogAddQty" value="1" min="1" max="9999" class="chk-add-qty" aria-label="Jumlah barang">
                                <button type="button" class="chk-add-btn" id="btnAddCatalogItem">+ Tambah</button>
                            </div>
                        </div>
                    </section>

                    {{-- STEP 4: CATATAN & PERSETUJUAN --}}
                    <section class="chk-card chk-notes-card">
                        <div class="chk-card-head">
                            <div class="chk-step-title">
                                <span class="chk-step-num">4</span>
                                <div>
                                    <h2>Catatan Pengiriman</h2>
                                    <p>Instruksi khusus untuk proses pengiriman (opsional)</p>
                                </div>
                            </div>
                            <span class="chk-badge-slate">Maks. 200 karakter</span>
                        </div>
                        <textarea name="notes" id="pickupNotes" rows="3" maxlength="200" class="chk-textarea"
                                  placeholder="Contoh: Mohon siapkan header pin terpisah, titip ke satpam jika tidak ada di rumah...">{{ old('notes') }}</textarea>

                        <label class="chk-agree-box">
                            <input type="checkbox" name="consent" value="1" required @checked(old('consent'))>
                            <span>Saya memastikan <strong>alamat pengiriman</strong> serta <strong>nama dan nomor penerima</strong> yang saya pilih sudah benar. Data pesanan akan diteruskan kepada mitra pengiriman untuk diproses.</span>
                        </label>
                    </section>
                </div>

                {{-- SIDEBAR RINGKASAN --}}
                <aside class="chk-sidebar">
                    <div class="chk-summary-card">
                        <div class="chk-sum-head">
                            <h3>Ringkasan Biaya</h3>
                            <span class="chk-ppn-badge">Pengiriman Gratis</span>
                        </div>
                        <div class="chk-sum-body">
                            <div class="chk-sum-rows">
                                <div class="chk-sum-row">
                                    <span id="summaryItemCountLabel">Subtotal Produk</span>
                                    <strong id="summarySubtotalText">Rp 0</strong>
                                </div>
                                <div class="chk-sum-row">
                                    <span>Ongkos Kirim</span>
                                    <strong class="chk-free-shipping">Gratis</strong>
                                </div>
                            </div>
                            <div class="chk-total-box">
                                <span class="chk-total-lbl">TOTAL PEMBAYARAN</span>
                                <div class="chk-total-amount" id="grandTotalText">Rp 0</div>
                            </div>

                            <div class="chk-payment-method">
                                <span class="chk-qris-mark">QR</span>
                                <span><strong>QRIS Meldapay</strong><small>Pembayaran diverifikasi melalui invoice</small></span>
                                <b>Dipilih</b>
                            </div>

                            <button type="submit" class="chk-pay-submit" id="btnSubmitCheckout" @disabled($validInitial->isEmpty())>
                                <span>Bayar &amp; Konfirmasi Pesanan</span>
                                <span aria-hidden="true"><svg class="sw-ico-inline" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg></span>
                            </button>

                            <div class="chk-proc-box">
                                <strong>Prosedur Pesanan</strong>
                                <ol>
                                    <li>Periksa kembali barang dan alamat pengiriman.</li>
                                    <li>Lanjutkan pembayaran sesuai invoice QRIS Meldapay.</li>
                                    <li>Pantau perkembangan pesanan melalui riwayat transaksi.</li>
                                </ol>
                            </div>
                            <ul class="chk-sec-notes">
                                <li>Data alamat disimpan secara terenkripsi.</li>
                                <li>Status pembayaran diverifikasi melalui invoice.</li>
                                <li>Pengiriman barang tanpa ongkos kirim.</li>
                            </ul>
                        </div>
                    </div>

                    <div class="chk-help-card">
                        <div>
                            <strong>Butuh bantuan pesanan?</strong>
                            <span>Tanya tentang stok atau kompatibilitas komponen.</span>
                        </div>
                        <a href="{{ route('ai.index', ['prompt' => 'Bantu cek kompatibilitas komponen yang akan saya checkout']) }}" class="chk-help-btn">Tanya AI</a>
                    </div>
                </aside>
            </div>
        </form>
    </div>
</div>

<template id="checkoutItemTemplate">
    <div class="chk-item-row">
        <input type="hidden" class="item-id-hidden" data-field="id">
        <input type="hidden" class="item-type-hidden" data-field="type">
        <input type="hidden" class="item-qty-hidden" data-field="qty">
        <div class="chk-item-thumb">
            <img class="chk-item-image" alt="" hidden>
            <span class="chk-item-kind"></span>
        </div>
        <div class="chk-item-copy">
            <div class="chk-item-title">
                <strong class="chk-item-name"></strong>
                <span class="chk-sku-tag chk-item-type-label"></span>
            </div>
            <p class="chk-item-spec"></p>
            <span class="chk-item-price-unit"></span>
        </div>
        <div class="chk-item-right">
            <div class="chk-item-controls">
                <div class="chk-stepper">
                    <button type="button" class="chk-step-btn" data-qty-step="-1" aria-label="Kurangi jumlah">−</button>
                    <span class="chk-qty-val">1</span>
                    <button type="button" class="chk-step-btn" data-qty-step="1" aria-label="Tambah jumlah">+</button>
                </div>
                <button type="button" class="chk-remove-btn" data-remove-item aria-label="Hapus item">×</button>
            </div>
            <strong class="chk-line-total">Rp 0</strong>
        </div>
    </div>
</template>

<script>
(() => {
    const byId = id => document.getElementById(id);
    const checkoutForm = byId('checkoutMainForm');
    const addressList = byId('addressListContainer');
    const addressId = byId('selectedAddressId');
    const addressFormBox = byId('addressFormBox');
    const addressError = byId('addrFormError');
    const itemContainer = byId('checkoutItemsContainer');
    const itemTemplate = byId('checkoutItemTemplate');
    let lastSelectedAddressId = addressId.value || '';

    const money = value => 'Rp ' + Number(value || 0).toLocaleString('id-ID');

    function setAddressFormVisible(visible) {
        addressFormBox.hidden = !visible;
        addressFormBox.querySelectorAll('[data-address-field]').forEach(field => {
            field.disabled = !visible;
        });
        byId('btnShowAddressForm').hidden = visible;
        addressError.hidden = true;
        if (visible) byId('addrLabel').focus();
    }

    function updateAddressSelection(selectedId) {
        addressList.querySelectorAll('[data-address-id]').forEach(card => {
            const selected = String(card.dataset.addressId) === String(selectedId);
            card.classList.toggle('active', selected);
            card.setAttribute('aria-pressed', selected ? 'true' : 'false');
        });
    }

    function appendAddressCard(address) {
        const card = document.createElement('button');
        card.type = 'button';
        card.className = 'chk-addr-card';
        card.dataset.addressId = String(address.id);
        card.setAttribute('aria-pressed', 'false');

        const dot = document.createElement('span');
        dot.className = 'chk-radio-dot';
        dot.setAttribute('aria-hidden', 'true');

        const info = document.createElement('span');
        info.className = 'chk-addr-info';

        const title = document.createElement('span');
        title.className = 'chk-addr-name';
        const label = document.createElement('strong');
        label.textContent = address.label || 'Alamat';
        title.append(label);

        if (address.primary) {
            addressList.querySelectorAll('.chk-tag-green').forEach(tag => tag.remove());
            const badge = document.createElement('span');
            badge.className = 'chk-tag-green';
            badge.textContent = 'Utama';
            title.append(badge);
        }

        const recipient = document.createElement('strong');
        recipient.className = 'chk-addr-recipient';
        recipient.textContent = address.recipient || '';
        const phone = document.createElement('span');
        phone.textContent = address.phone || '';
        const details = document.createElement('small');
        details.textContent = [
            address.street, address.district, address.city, address.province, address.postal
        ].filter(Boolean).join(', ');

        info.append(title, recipient, phone, details);
        card.append(dot, info);
        addressList.prepend(card);
        byId('addrEmptyText').hidden = true;
    }

    byId('btnShowAddressForm').addEventListener('click', () => setAddressFormVisible(true));

    addressList.addEventListener('click', event => {
        const card = event.target.closest('[data-address-id]');
        if (!card) return;
        addressId.value = card.dataset.addressId;
        lastSelectedAddressId = addressId.value;
        updateAddressSelection(addressId.value);
        setAddressFormVisible(false);
    });

    byId('btnCancelAddress').addEventListener('click', () => {
        addressId.value = lastSelectedAddressId;
        updateAddressSelection(lastSelectedAddressId);
        setAddressFormVisible(false);
    });

    byId('btnSaveAddress').addEventListener('click', async () => {
        const fields = Array.from(addressFormBox.querySelectorAll('[data-address-field]'));
        const invalid = fields.find(field => !field.checkValidity());
        if (invalid) {
            invalid.reportValidity();
            invalid.focus();
            return;
        }

        const value = id => byId(id).value.trim();
        const payload = {
            label: value('addrLabel'),
            recipient: value('addrRecipient'),
            phone: value('addrPhone'),
            postal: value('addrPostal'),
            street: value('addrFull'),
            district: value('addrDistrict'),
            city: value('addrCity'),
            province: value('addrProvince'),
            primary: byId('addrPrimary').checked ? 1 : 0
        };

        const button = byId('btnSaveAddress');
        const originalText = button.textContent;
        button.disabled = true;
        button.textContent = 'Menyimpan...';
        addressError.hidden = true;

        try {
            const response = await fetch(checkoutForm.dataset.addressSaveUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                },
                body: JSON.stringify(payload)
            });
            const result = await response.json().catch(() => ({}));

            if (!response.ok) {
                const messages = result.errors ? Object.values(result.errors).flat() : [];
                throw new Error(messages[0] || result.message || 'Alamat gagal disimpan.');
            }

            const saved = result.address;
            appendAddressCard(saved);
            addressId.value = String(saved.id);
            lastSelectedAddressId = addressId.value;
            updateAddressSelection(addressId.value);
            setAddressFormVisible(false);

            ['addrLabel','addrPostal','addrFull','addrDistrict','addrCity','addrProvince'].forEach(id => {
                byId(id).value = '';
            });
            byId('addrPrimary').checked = false;
        } catch (error) {
            addressError.textContent = error.message || 'Koneksi bermasalah. Coba lagi.';
            addressError.hidden = false;
        } finally {
            button.disabled = false;
            button.textContent = originalText;
        }
    });

    checkoutForm.addEventListener('submit', event => {
        if (!addressId.value) {
            event.preventDefault();
            setAddressFormVisible(true);
            addressError.textContent = 'Pilih atau simpan alamat pengiriman terlebih dahulu.';
            addressError.hidden = false;
            addressFormBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }
        if (!addressFormBox.hidden) {
            event.preventDefault();
            addressError.textContent = 'Simpan atau batalkan form alamat sebelum melanjutkan.';
            addressError.hidden = false;
            addressFormBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }
        if (!itemContainer.querySelector('.chk-item-row')) {
            event.preventDefault();
            byId('catalogAddSelect').focus();
            (window.swAlert ? window.swAlert({ title: 'Pesanan masih kosong', message: 'Tambahkan minimal satu barang ke pesanan.', confirmText: 'Mengerti' }) : alert('Tambahkan minimal satu barang ke pesanan.'));
        }
    });

    function renumberItemInputs() {
        itemContainer.querySelectorAll('.chk-item-row').forEach((row, index) => {
            row.querySelector('[data-field="id"]').name = 'items[' + index + '][id]';
            row.querySelector('[data-field="type"]').name = 'items[' + index + '][type]';
            row.querySelector('[data-field="qty"]').name = 'items[' + index + '][qty]';
        });
    }

    function recalcItems() {
        const rows = Array.from(itemContainer.querySelectorAll('.chk-item-row'));
        let subtotal = 0;
        let units = 0;

        rows.forEach(row => {
            const qtyInput = row.querySelector('[data-field="qty"]');
            const qty = Math.max(1, Number(qtyInput.value || 1));
            const price = Number(row.dataset.price || 0);
            qtyInput.value = qty;
            subtotal += price * qty;
            units += qty;
            row.querySelector('.chk-qty-val').textContent = qty;
            row.querySelector('.chk-line-total').textContent = money(price * qty);
            const typeInput = row.querySelector('[data-field="type"]');
            row.querySelector('.chk-item-kind').textContent = typeInput.value === 'kit' ? 'KIT' : 'IOT';
        });

        renumberItemInputs();
        byId('badgeSelectedItemsCount').textContent = rows.length + ' Jenis Item';
        byId('summaryItemCountLabel').textContent = 'Subtotal Produk (' + units + ' Unit)';
        byId('summarySubtotalText').textContent = money(subtotal);
        byId('grandTotalText').textContent = money(subtotal);
        byId('btnSubmitCheckout').disabled = rows.length === 0;
        byId('checkoutItemsEmpty').hidden = rows.length !== 0;
    }

    function createItemRow(item) {
        const row = itemTemplate.content.firstElementChild.cloneNode(true);
        row.dataset.uid = item.uid;
        row.dataset.price = String(item.price);
        row.dataset.stock = String(item.stock);

        row.querySelector('[data-field="id"]').value = item.id;
        row.querySelector('[data-field="type"]').value = item.type;
        row.querySelector('[data-field="qty"]').value = item.qty;

        const image = row.querySelector('.chk-item-image');
        const fallback = row.querySelector('.chk-item-kind');
        if (item.image) {
            image.src = item.image;
            image.alt = item.name;
            image.hidden = false;
            fallback.hidden = true;
        } else {
            fallback.textContent = item.type === 'kit' ? 'KIT' : 'KOMPONEN';
            fallback.hidden = false;
        }
        row.querySelector('.chk-item-name').textContent = item.name;
        row.querySelector('.chk-item-type-label').textContent = item.sku || (item.type === 'kit' ? 'KIT' : 'KOMPONEN');
        row.querySelector('.chk-item-spec').textContent = item.spec || 'Produk IoT Hub yang tersedia di katalog.';
        row.querySelector('.chk-item-price-unit').textContent = 'Harga satuan: ' + money(item.price);
        row.querySelector('.chk-qty-val').textContent = item.qty;
        row.querySelector('.chk-line-total').textContent = money(item.price * item.qty);
        return row;
    }

    itemContainer.addEventListener('click', event => {
        const row = event.target.closest('.chk-item-row');
        if (!row) return;

        const stepButton = event.target.closest('[data-qty-step]');
        if (stepButton) {
            const quantity = row.querySelector('[data-field="qty"]');
            const stock = Number(row.dataset.stock || 1);
            const current = Number(quantity.value || 1);
            const next = Math.max(1, Math.min(stock, current + Number(stepButton.dataset.qtyStep)));
            quantity.value = next;
            recalcItems();
            return;
        }

        if (event.target.closest('[data-remove-item]')) {
            if (itemContainer.querySelectorAll('.chk-item-row').length <= 1) {
                (window.swAlert ? window.swAlert({ title: 'Tidak bisa dihapus', message: 'Minimal harus ada satu barang di dalam pesanan.', confirmText: 'Mengerti' }) : alert('Minimal harus ada satu barang di dalam pesanan.'));
                return;
            }
            row.remove();
            recalcItems();
        }
    });

    byId('btnAddCatalogItem').addEventListener('click', () => {
        const select = byId('catalogAddSelect');
        const option = select.selectedOptions[0];
        if (!option || !option.value) {
            select.focus();
            return;
        }

        const stock = Number(option.dataset.stock || 1);
        const requested = Math.max(1, Math.min(stock, Number(byId('catalogAddQty').value || 1)));
        const existing = Array.from(itemContainer.querySelectorAll('.chk-item-row'))
            .find(row => row.dataset.uid === option.value);

        if (existing) {
            const quantity = existing.querySelector('[data-field="qty"]');
            quantity.value = Math.min(stock, Number(quantity.value || 1) + requested);
        } else {
            const type = option.dataset.type;
            itemContainer.append(createItemRow({
                uid: option.value,
                id: option.dataset.id,
                type,
                name: option.dataset.name,
                sku: option.dataset.sku || '',
                spec: option.dataset.spec || '',
                image: option.dataset.image || '',
                price: Number(option.dataset.price || 0),
                stock,
                qty: requested
            }));
        }

        byId('catalogAddQty').value = '1';
        select.selectedIndex = 0;
        recalcItems();
    });

    recalcItems();
    updateAddressSelection(addressId.value);
    setAddressFormVisible(!addressFormBox.hidden);
})();
</script>
@endsection
