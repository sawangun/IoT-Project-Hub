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
    <style>
        .chk-addr-item{position:relative;display:block;min-width:0}
        .chk-addr-item .chk-addr-card{width:100%;padding-right:92px}
        .chk-addr-tools{position:absolute;top:12px;right:12px;z-index:2;display:inline-flex;align-items:center;gap:6px}
        .chk-addr-tools button{display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;padding:0;border:1px solid #e2e8f0;border-radius:9px;background:rgba(255,255,255,.92);color:#475569;cursor:pointer;transition:background .16s ease,border-color .16s ease,color .16s ease,box-shadow .16s ease}
        .chk-addr-tools button:hover{background:#eff6ff;border-color:#bfdbfe;color:#1d4ed8;box-shadow:0 2px 6px rgba(37,99,235,.1)}
        .chk-addr-tools button.danger:hover{background:#fef2f2;border-color:#fecaca;color:#dc2626;box-shadow:0 2px 6px rgba(220,38,38,.1)}
        .chk-addr-tools button:focus-visible{outline:2px solid #2563eb;outline-offset:2px}
        .chk-addr-tools button.danger:focus-visible{outline-color:#dc2626}
        .chk-addr-tools svg{width:15px;height:15px;display:block;pointer-events:none}
        .chk-remove-btn{width:30px;height:30px;border-radius:8px;transition:background .16s ease,border-color .16s ease,color .16s ease}
        .chk-remove-btn:hover{background:#fee2e2;border-color:#fca5a5;color:#b91c1c}
        .chk-remove-btn:focus-visible{outline:2px solid #dc2626;outline-offset:2px}
        .chk-remove-btn svg{width:15px;height:15px;display:block;pointer-events:none}
        @media(max-width:480px){
            .chk-addr-item .chk-addr-card{padding-right:84px}
            .chk-addr-tools{top:10px;right:10px;gap:4px}
            .chk-addr-tools button{width:30px;height:30px}
        }
        .chk-field select:disabled{opacity:.55;cursor:not-allowed}
        .chk-field .sw-select-trigger:disabled{opacity:.55;cursor:not-allowed}
    </style>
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
            @if($fromCart)<input type="hidden" name="from_cart" value="1">@endif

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

                        <div class="chk-addr-list" id="addressListContainer"></div>

                        <button type="button" class="chk-addr-add" id="btnShowAddressForm">
                            <span aria-hidden="true">+</span> Tambah Alamat Baru
                        </button>

                        <div class="chk-addr-form" id="addressFormBox" @if(!$showAddressForm) hidden @endif>
                            <h3 id="addrFormTitle">Tambah Alamat Baru</h3>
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
                                    <div class="sw-phone-group">
                                        <span class="sw-phone-prefix">+62</span>
                                        <input type="tel" id="addrPhone" value="{{ old('address.phone') }}"
                                               maxlength="15" inputmode="numeric" pattern="[0-9]{8,15}"
                                               placeholder="81234567890" data-address-field data-phone-62 required>
                                    </div>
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
                                    <label for="addrProvince">Provinsi <b>*</b></label>
                                    <select id="addrProvince" data-address-field required disabled></select>
                                </div>
                                <div class="chk-field">
                                    <label for="addrCity">Kota / Kabupaten <b>*</b></label>
                                    <select id="addrCity" data-address-field required disabled></select>
                                </div>
                                <div class="chk-field">
                                    <label for="addrDistrict">Kecamatan <b>*</b></label>
                                    <select id="addrDistrict" data-address-field required disabled></select>
                                </div>
                                <div class="chk-field">
                                    <label for="addrVillage">Desa / Kelurahan <b>*</b></label>
                                    <select id="addrVillage" data-address-field required disabled></select>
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
                                            <button type="button" class="chk-remove-btn" data-remove-item title="Hapus item" aria-label="Hapus item"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg></button>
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
                <button type="button" class="chk-remove-btn" data-remove-item title="Hapus item" aria-label="Hapus item"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg></button>
            </div>
            <strong class="chk-line-total">Rp 0</strong>
        </div>
    </div>
</template>

<script src="{{ asset('js/wilayah-select.js') }}?v=1"></script>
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

    let addresses = @json($addresses->values());
    let editingId = null;
    const addressBase = checkoutForm.dataset.addressSaveUrl;
    const region = createWilayahSelect({
        baseUrl: @json(url('/wilayah')),
        selects: ['addrProvince', 'addrCity', 'addrDistrict', 'addrVillage'].map(byId),
        onError: (message, retry) => {
            addressError.textContent = message + ' ';
            const again = document.createElement('button');
            again.type = 'button';
            again.textContent = 'Coba lagi';
            again.addEventListener('click', () => { addressError.hidden = true; retry(); });
            addressError.append(again);
            addressError.hidden = false;
        },
    });
    const textFields = { label: 'addrLabel', recipient: 'addrRecipient', phone: 'addrPhone', postal: 'addrPostal', street: 'addrFull' };

    function setAddressFormVisible(visible) {
        addressFormBox.hidden = !visible;
        addressFormBox.querySelectorAll('input[data-address-field], textarea[data-address-field]').forEach(field => {
            field.disabled = !visible;
        });
        region.setEnabled(visible);
        byId('btnShowAddressForm').hidden = visible;
        addressError.hidden = true;
        if (!visible) editingId = null;
    }

    function openAddressForm(address) {
        editingId = address ? address.id : null;
        byId('addrFormTitle').textContent = address ? 'Ubah Alamat' : 'Tambah Alamat Baru';
        Object.entries(textFields).forEach(([key, id]) => {
            byId(id).value = address ? (address[key] || '') : (key === 'recipient' ? @json(auth()->user()->name ?? '') : '');
        });
        byId('addrPrimary').checked = address ? !!address.primary : addresses.length === 0;
        setAddressFormVisible(true);
        editingId = address ? address.id : null;
        region.set(address ? [address.province, address.city, address.district, address.village] : []);
        addressFormBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        byId('addrLabel').focus({ preventScroll: true });
    }

    function selectAddress(id) {
        addressId.value = id ? String(id) : '';
        lastSelectedAddressId = addressId.value;
        addressList.querySelectorAll('[data-address-id]').forEach(card => {
            const selected = card.dataset.addressId === addressId.value;
            card.classList.toggle('active', selected);
            card.setAttribute('aria-pressed', selected ? 'true' : 'false');
        });
    }

    const el = (tag, className, text) => {
        const node = document.createElement(tag);
        if (className) node.className = className;
        if (text !== undefined) node.textContent = text;
        return node;
    };

    function renderAddresses() {
        addressList.replaceChildren(...addresses.map(address => {
            const item = el('div', 'chk-addr-item');
            const card = el('button', 'chk-addr-card');
            card.type = 'button';
            card.dataset.addressId = String(address.id);

            const dot = el('span', 'chk-radio-dot');
            dot.setAttribute('aria-hidden', 'true');
            const info = el('span', 'chk-addr-info');
            const title = el('span', 'chk-addr-name');
            title.append(el('strong', '', address.label || 'Alamat'));
            if (address.primary) title.append(el('span', 'chk-tag-green', 'Utama'));
            info.append(title,
                el('strong', 'chk-addr-recipient', address.recipient || ''),
                el('span', '', address.phone || ''),
                el('small', '', [address.street, address.village, address.district, address.city, address.province, address.postal].filter(Boolean).join(', ')));
            card.append(dot, info);

            const makeIcon = paths => {
                const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                svg.setAttribute('viewBox', '0 0 24 24');
                svg.setAttribute('fill', 'none');
                svg.setAttribute('stroke', 'currentColor');
                svg.setAttribute('stroke-width', '2');
                svg.setAttribute('stroke-linecap', 'round');
                svg.setAttribute('stroke-linejoin', 'round');
                svg.setAttribute('aria-hidden', 'true');
                paths.forEach(d => {
                    const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
                    path.setAttribute('d', d);
                    svg.append(path);
                });
                return svg;
            };

            const actions = el('div', 'chk-addr-tools');
            const edit = el('button', '');
            edit.type = 'button';
            edit.dataset.editAddress = address.id;
            edit.title = 'Ubah alamat';
            edit.setAttribute('aria-label', 'Ubah alamat');
            edit.append(makeIcon(['M17 3a2.83 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z', 'm15 5 4 4']));

            const remove = el('button', 'danger');
            remove.type = 'button';
            remove.dataset.deleteAddress = address.id;
            remove.title = 'Hapus alamat';
            remove.setAttribute('aria-label', 'Hapus alamat');
            remove.append(makeIcon(['M3 6h18', 'M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2', 'M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6', 'M10 11v6', 'M14 11v6']));

            actions.append(edit, remove);
            item.append(card, actions);
            return item;
        }));
        byId('addrEmptyText').hidden = addresses.length > 0;
        selectAddress(addressId.value);
    }

    async function addressRequest(method, url, body) {
        const response = await fetch(url, {
            method,
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            body: body ? JSON.stringify(body) : undefined
        });
        const result = await response.json().catch(() => ({}));
        if (!response.ok) {
            const messages = result.errors ? Object.values(result.errors).flat() : [];
            throw new Error(messages[0] || result.message || 'Permintaan gagal. Coba lagi.');
        }
        return result;
    }

    byId('btnShowAddressForm').addEventListener('click', () => openAddressForm(null));

    addressList.addEventListener('click', async event => {
        const edit = event.target.closest('[data-edit-address]');
        if (edit) return openAddressForm(addresses.find(a => String(a.id) === edit.dataset.editAddress));

        const remove = event.target.closest('[data-delete-address]');
        if (remove) {
            const message = 'Alamat ini akan dihapus dari akunmu.';
            const sure = window.swConfirm
                ? await window.swConfirm({ title: 'Hapus alamat?', message, confirmText: 'Hapus', danger: true })
                : confirm(message);
            if (!sure) return;
            const id = remove.dataset.deleteAddress;
            try {
                const result = await addressRequest('DELETE', addressBase + '/' + id);
                addresses = addresses.filter(a => String(a.id) !== id);
                if (result.primary_id) addresses.forEach(a => { a.primary = String(a.id) === String(result.primary_id); });
                if (String(editingId) === id) setAddressFormVisible(false);
                if (addressId.value === id) {
                    const next = addresses.find(a => a.primary) || addresses[0];
                    addressId.value = next ? String(next.id) : '';
                    lastSelectedAddressId = addressId.value;
                }
                renderAddresses();
            } catch (error) {
                window.swAlert ? window.swAlert({ title: 'Gagal menghapus', message: error.message }) : alert(error.message);
            }
            return;
        }

        const card = event.target.closest('[data-address-id]');
        if (!card) return;
        selectAddress(card.dataset.addressId);
        setAddressFormVisible(false);
    });

    byId('btnCancelAddress').addEventListener('click', () => {
        selectAddress(lastSelectedAddressId);
        setAddressFormVisible(false);
    });

    byId('btnSaveAddress').addEventListener('click', async () => {
        const invalid = Array.from(addressFormBox.querySelectorAll('[data-address-field]'))
            .find(field => field.disabled || !field.checkValidity());
        if (invalid) {
            if (invalid.tagName === 'SELECT') {
                addressError.textContent = 'Lengkapi provinsi sampai desa / kelurahan.';
                addressError.hidden = false;
            } else {
                invalid.reportValidity();
                invalid.focus();
            }
            return;
        }

        const value = id => byId(id).value.trim();
        const payload = {
            label: value('addrLabel'),
            recipient: value('addrRecipient'),
            phone: (function(v){ v = String(v || '').replace(/[^\d]/g, '').replace(/^62/, '').replace(/^0+/, ''); return v ? '+62' + v : ''; })(value('addrPhone')),
            postal: value('addrPostal'),
            street: value('addrFull'),
            province: value('addrProvince'),
            city: value('addrCity'),
            district: value('addrDistrict'),
            village: value('addrVillage'),
            primary: byId('addrPrimary').checked ? 1 : 0
        };

        const button = byId('btnSaveAddress');
        const originalText = button.textContent;
        button.disabled = true;
        button.textContent = 'Menyimpan...';
        addressError.hidden = true;

        try {
            const id = editingId;
            const saved = (await addressRequest(id ? 'PUT' : 'POST', id ? addressBase + '/' + id : addressBase, payload)).address;
            if (saved.primary) addresses.forEach(a => { a.primary = false; });
            const index = addresses.findIndex(a => String(a.id) === String(saved.id));
            if (index >= 0) addresses[index] = saved;
            else addresses.unshift(saved);
            addressId.value = String(saved.id);
            lastSelectedAddressId = addressId.value;
            setAddressFormVisible(false);
            renderAddresses();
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
    renderAddresses();
    if (addressFormBox.hidden) setAddressFormVisible(false);
    else openAddressForm(null);
})();
</script>
@endsection
