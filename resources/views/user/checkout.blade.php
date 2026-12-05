@extends('layouts.app')

@section('title', 'Checkout & Konfirmasi Pengambilan - IoT Project Hub')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/guest.css') }}">
    <link rel="stylesheet" href="{{ asset('css/checkout.css') }}">
@endpush

@section('content')
@php
    use Illuminate\Support\Facades\Route;
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Schema;

    $user = auth()->user();
    $userName = old('customer_name', $user->name ?? '');
    $userIdentity = old('identity_number', $user->nim ?? $user->student_id ?? '');
    $userAffiliation = old('affiliation', $user->department ?? $user->prodi ?? 'Mahasiswa / Umum');
    $userPhone = old('whatsapp', $user->phone ?? $user->whatsapp ?? '');

    // 1. AMBIL KATALOG KIT & KOMPONEN DARI DATABASE (READ-ONLY)
    $allKitsDb = collect();
    $allComponentsDb = collect();

    try {
        if (Schema::hasTable('kits')) {
            $allKitsDb = DB::table('kits')->whereIn('project_id', DB::table('projects')->where('status', 'published')->select('id'))->where('stock', '>', 0)->get()->map(function ($k) {
                $rawImg = trim((string) ($k->thumbnail_url ?? $k->image_url ?? ''));
                $img = ($rawImg !== '' && !preg_match('/^https?:\/\//i', $rawImg)) ? asset(ltrim($rawImg, '/')) : $rawImg;

                return [
                    'uid' => 'kit-' . $k->id,
                    'id' => $k->id,
                    'type' => 'kit',
                    'name' => (string) ($k->name ?? $k->title ?? 'Bundle Kit IoT'),
                    'sku' => (string) ($k->code ?? $k->sku ?? ('KIT-' . str_pad($k->id, 3, '0', STR_PAD_LEFT))),
                    'spec' => \Illuminate\Support\Str::limit((string) ($k->description ?? $k->summary ?? 'Paket kit IoT lengkap teruji laboratorium.'), 85),
                    'price' => (float) ($k->price ?? 0),
                    'stock' => max(1, (int) ($k->stock ?? 10)),
                    'locker_name' => (string) ($k->locker_name ?? 'Smart Locker Lab IoT Terpadu'),
                    'image_url' => $img,
                ];
            });
        }

        if (Schema::hasTable('components')) {
            $allComponentsDb = DB::table('components')->where('stock', '>', 0)->get()->map(function ($c) {
                $rawImg = trim((string) ($c->thumbnail_url ?? $c->image_url ?? ''));
                $img = ($rawImg !== '' && !preg_match('/^https?:\/\//i', $rawImg)) ? asset(ltrim($rawImg, '/')) : $rawImg;

                return [
                    'uid' => 'component-' . $c->id,
                    'id' => $c->id,
                    'type' => 'component',
                    'name' => (string) ($c->name ?? $c->title ?? 'Komponen IoT'),
                    'sku' => (string) ($c->sku ?? $c->code ?? ('CMP-' . str_pad($c->id, 3, '0', STR_PAD_LEFT))),
                    'spec' => \Illuminate\Support\Str::limit((string) ($c->description ?? $c->spec ?? 'Modul komponen elektronik teruji lab.'), 85),
                    'price' => (float) ($c->price ?? 0),
                    'stock' => max(1, (int) ($c->stock ?? 10)),
                    'locker_name' => (string) ($c->locker_name ?? 'Smart Locker Lab IoT Terpadu'),
                    'image_url' => $img,
                ];
            });
        }
    } catch (\Throwable $e) {}

    $catalogPool = $allKitsDb->concat($allComponentsDb)->values();
    $catalogMap = $catalogPool->keyBy('uid')->all();

    // 2. DETEKSI ITEM AWAL YANG DIBELI
    $checkoutItems = collect();
    $reqQty = max(1, (int) request('qty', 1));

    if (isset($items) && count($items) > 0) {
        $checkoutItems = collect($items)->map(fn($i) => (array) $i);
    } elseif (isset($cartItems) && count($cartItems) > 0) {
        $checkoutItems = collect($cartItems)->map(fn($i) => (array) $i);
    } elseif (isset($kit) && $kit && isset($catalogMap['kit-' . $kit->id])) {
        $found = $catalogMap['kit-' . $kit->id];
        $found['qty'] = $reqQty;
        $checkoutItems->push($found);
    } elseif (isset($component) && $component && isset($catalogMap['component-' . $component->id])) {
        $found = $catalogMap['component-' . $component->id];
        $found['qty'] = $reqQty;
        $checkoutItems->push($found);
    }

    if ($checkoutItems->isEmpty()) {
        $qKitId = request('kit_id');
        $qCompId = request('component_id');
        $qGenericId = request('id');
        $qType = strtolower((string) request('type', ''));

        if ($qKitId && isset($catalogMap['kit-' . $qKitId])) {
            $m = $catalogMap['kit-' . $qKitId];
            $m['qty'] = $reqQty;
            $checkoutItems->push($m);
        } elseif ($qCompId && isset($catalogMap['component-' . $qCompId])) {
            $m = $catalogMap['component-' . $qCompId];
            $m['qty'] = $reqQty;
            $checkoutItems->push($m);
        } elseif ($qGenericId) {
            $key = ($qType === 'kit') ? ('kit-' . $qGenericId) : ('component-' . $qGenericId);
            $m = $catalogMap[$key] ?? null;
            if ($m) {
                $m['qty'] = $reqQty;
                $checkoutItems->push($m);
            }
        }
    }

    $subtotal = $checkoutItems->sum(function ($item) {
        return ((float) ($item['price'] ?? 0)) * max(1, (int) ($item['qty'] ?? $item['quantity'] ?? 1));
    });

    $studentDiscount = (float) ($discount ?? 0);
    $grandTotal = max(0, $subtotal - $studentDiscount);

    // 3. DATA SLOT KOMPARTEMEN SMART LOCKER
    $rawLockersDb = collect();
    try {
        if (Schema::hasTable('lockers')) {
            $rawLockersDb = DB::table('lockers')->get();
        }
    } catch (\Throwable $e) {}

    $compartmentsList = $rawLockersDb->map(function ($row, $idx) {
        $code = $row->code ?? $row->locker_code ?? $row->slot_code ?? $row->number ?? ('A-' . str_pad($idx + 1, 2, '0', STR_PAD_LEFT));
        $statusRaw = strtolower((string) ($row->status ?? 'available'));
        $isAvailable = in_array($statusRaw, ['available', 'empty', 'ready', 'kosong', 'tersedia', '1', 'true', ''], true);

        return (object)[
            'id' => $row->id ?? ($idx + 1),
            'code' => $code,
            'available' => $isAvailable,
        ];
    })->values();

    $availableSlotsCount = $compartmentsList->where('available', true)->count();
    $firstAvailableLocker = $compartmentsList->firstWhere('available', true);
    $firstLockerId = $firstAvailableLocker->id ?? null;

    $catalogUrl = Route::has('catalog.index') ? route('catalog.index') : url('/kits-komponen');
    $processCheckoutUrl = Route::has('user.checkout.process')
        ? route('user.checkout.process')
        : (Route::has('checkout.store') ? route('checkout.store') : url('/checkout/process'));
    $aiHelpUrl = Route::has('ai.index')
        ? route('ai.index', ['prompt' => 'Bantu cek kompatibilitas komponen yang akan saya checkout'])
        : url('/asisten-ai');
@endphp

<div class="checkout-page-wrapper" style="position: relative; z-index: 5; pointer-events: auto;">
    <div class="container">
        <nav class="checkout-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ url('/') }}">Beranda</a>
            <span>/</span>
            <a href="{{ $catalogUrl }}">Kit & Komponen</a>
            <span>/</span>
            <span class="current">Checkout & Konfirmasi Pengambilan</span>
        </nav>

        @if($errors->any())<div class="checkout-alert-error" role="alert">{{ $errors->first() }}</div>@endif
        @if(session('error'))
            <div class="checkout-alert-error">{{ session('error') }}</div>
        @endif

        <div class="checkout-hero-row">
            <div class="checkout-hero-left">
                <div class="checkout-eyebrow-pills">
                    <span class="pill-tag-blue">● TRANSAKSI MANDIRI LAB TERPADU</span>
                    <span class="pill-tag-slate">ID Sesi: #CHK-{{ date('Ymd') }}-{{ $user->id ?? 'GUEST' }}</span>
                </div>
                <h1>Checkout & Konfirmasi Pengambilan Komponen</h1>
                <p>
                    Sistem otomatisasi penyiapan unit komponen IoT laboratorium untuk mahasiswa maupun pengguna umum dengan verifikasi Smart Locker.
                </p>
            </div>

        </div>

        <script>
            window.recalcNow = function() {
                let sub = 0, units = 0;
                const rows = document.querySelectorAll('#checkoutItemsContainer .checkout-item-row');
                rows.forEach(function(r, idx) {
                    const idInput = r.querySelector('.item-id-hidden');
                    const typeInput = r.querySelector('.item-type-hidden');
                    const qtyInput = r.querySelector('.item-qty-hidden');
                    if (idInput) idInput.name = 'items[' + idx + '][id]';
                    if (typeInput) typeInput.name = 'items[' + idx + '][type]';
                    if (qtyInput) qtyInput.name = 'items[' + idx + '][qty]';

                    const p = parseFloat(r.dataset.price || '0');
                    const q = parseInt((qtyInput ? qtyInput.value : '1') || '1', 10);
                    sub += p * q;
                    units += q;
                });

                const disc = parseFloat(document.getElementById('inputDiscountAmount').value || '0');
                const tot = Math.max(0, sub - disc);

                const badge = document.getElementById('badgeSelectedItemsCount');
                const lbl = document.getElementById('summaryItemCountLabel');
                const subTxt = document.getElementById('summarySubtotalText');
                const grandTxt = document.getElementById('grandTotalText');
                const procTxt = document.getElementById('procedureAmountText');

                document.getElementById('btnSubmitCheckout').disabled = rows.length === 0;
                if (badge) badge.textContent = rows.length + ' Jenis Item';
                if (lbl) lbl.textContent = 'Subtotal Produk (' + units + ' Unit)';
                if (subTxt) subTxt.textContent = 'Rp ' + sub.toLocaleString('id-ID');
                if (grandTxt) grandTxt.textContent = 'Rp ' + tot.toLocaleString('id-ID');
                if (procTxt) procTxt.textContent = 'Rp ' + tot.toLocaleString('id-ID');

                document.getElementById('inputMainQty').value = units;
                document.getElementById('inputTotalAmount').value = tot;
            };
        </script>

        <form action="{{ $processCheckoutUrl }}" method="POST" id="checkoutMainForm">
            @csrf
            <input type="hidden" name="checkout_key" value="{{ old('checkout_key', (string) \Illuminate\Support\Str::uuid()) }}">
            <input type="hidden" name="pickup_method" id="selectedPickupMethod" value="{{ $firstLockerId ? 'smart_locker' : 'lab_desk' }}">
            <input type="hidden" name="locker_id" id="selectedLockerId" value="{{ $firstLockerId }}">
            <input type="hidden" name="payment_method" id="selectedPaymentMethod" value="qris">
            <input type="hidden" name="qty" id="inputMainQty" value="{{ $checkoutItems->sum(fn($i) => max(1, (int)($i['qty'] ?? 1))) }}">
            <input type="hidden" name="voucher_code" id="appliedVoucher" value="">
            <input type="hidden" name="discount_amount" id="inputDiscountAmount" value="{{ $studentDiscount }}">
            <input type="hidden" name="total_amount" id="inputTotalAmount" value="{{ $grandTotal }}">

            <div class="checkout-two-col-grid">
                {{-- KOLOM KIRI --}}
                <div class="checkout-left-steps">

                    {{-- STEP 1: METODE PENGAMBILAN --}}
                    <section class="checkout-step-card">
                        <div class="step-card-header">
                            <div class="step-title-group">
                                <span class="step-circle-num">1</span>
                                <div>
                                    <h2>Pilih Metode Pengambilan Hardware</h2>
                                    <p>Tentukan jalur serah terima komponen mikrokontroler dan sensor</p>
                                </div>
                            </div>
                            <span class="badge-live-sync">● Realtime IoT Sync</span>
                        </div>

                        <div class="pickup-methods-grid" id="pickupMethodsContainer">
                            <div role="button" tabindex="0" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();this.click();}" class="method-option-card {{ $firstLockerId ? 'active' : '' }}" data-value="smart_locker"
                                 onclick="document.querySelectorAll('#pickupMethodsContainer .method-option-card').forEach(c=>c.classList.remove('active')); this.classList.add('active'); document.getElementById('selectedPickupMethod').value='smart_locker';">
                                <div class="method-card-top">
                                    <div class="method-icon-box blue">🗄️</div>
                                    <div class="method-title-col">
                                        <div class="method-name-row">
                                            <strong>Ambil Cepat Smart Locker</strong>
                                            <span class="tag-gratis">GRATIS</span>
                                        </div>
                                        <span class="method-sub-blue">Siap 5 Menit di Lab IoT</span>
                                    </div>
                                </div>
                                <p class="method-desc">
                                    Ambil komponen langsung di kabinet Smart Locker IoT Project Hub menggunakan kode transaksi & scan QR statis petugas lab.
                                </p>
                                <div class="method-foot-meta">
                                    <span>📍 Smart Locker Lab IoT Terpadu • FTI UNSAP</span>
                                </div>
                            </div>

                            <div role="button" tabindex="0" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();this.click();}" class="method-option-card {{ $firstLockerId ? '' : 'active' }}" data-value="lab_desk"
                                 onclick="document.querySelectorAll('#pickupMethodsContainer .method-option-card').forEach(c=>c.classList.remove('active')); this.classList.add('active'); document.getElementById('selectedPickupMethod').value='lab_desk';">
                                <div class="method-card-top">
                                    <div class="method-icon-box blue">🧑‍🔬</div>
                                    <div class="method-title-col">
                                        <div class="method-name-row">
                                            <strong>Ambil Meja Pelayanan Lab</strong>
                                            <span class="tag-gratis">GRATIS</span>
                                        </div>
                                        <span class="method-sub-blue">Bantuan Cek Pinout Langsung</span>
                                    </div>
                                </div>
                                <p class="method-desc">
                                    Pengambilan langsung di meja asisten laboratorium sekaligus pengecekan fisik sensor sebelum dibawa pulang.
                                </p>
                                <div class="method-foot-meta">
                                    <span>🕒 Pukul 08.00 – 16.30 WIB</span>
                                </div>
                            </div>
                        </div>

                        <div class="locker-cabinet-selector" id="lockerLocationBlock" @if(!$firstLockerId) style="display:none" @endif>
                            <div class="locker-single-summary">
                                <div class="locker-info-left">
                                    <div class="locker-pin-badge">🗄️</div>
                                    <div>
                                        <strong>Smart Locker Lab IoT Terpadu (Akrilik & Kayu)</strong>
                                        <span>Gedung Fakultas Teknologi Informasi (FTI) • Kampus UNSAP Sumedang</span>
                                    </div>
                                </div>
                                <span class="slot-status-pill">● {{ $availableSlotsCount }} Slot Tersedia</span>
                            </div>

                            <div class="slot-pills-wrapper">
                                <span class="slot-pills-lbl">PREFERENSI LOKER PENGAMBILAN:</span>
                                <div class="slot-pills-row" id="cabinetsContainer">
                                    @forelse($compartmentsList as $slot)
                                        <button type="button"
                                                class="slot-chip-btn {{ (string)$slot->id === (string)$firstLockerId ? 'selected' : '' }}"
                                                data-locker-id="{{ $slot->id }}"
                                                {{ !$slot->available ? 'disabled' : '' }}
                                                onclick="document.querySelectorAll('#cabinetsContainer .slot-chip-btn').forEach(b=>b.classList.remove('selected')); this.classList.add('selected'); document.getElementById('selectedLockerId').value=this.dataset.lockerId;">
                                            {{ $slot->code }}
                                        </button>
                                    @empty<p>Belum ada loker. Pilih pengambilan di meja lab.</p>@endforelse
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- STEP 2: DATA PEMESAN --}}
                    <section class="checkout-step-card">
                        <div class="step-card-header">
                            <div class="step-title-group">
                                <span class="step-circle-num">2</span>
                                <div>
                                    <h2>Data Pemesan & Identitas Pengambil</h2>
                                    <p>Dapat diisi oleh mahasiswa maupun masyarakat/peneliti umum</p>
                                </div>
                            </div>
                            <span class="badge-verified-blue">✓ Mahasiswa & Umum</span>
                        </div>

                        <div class="identity-form-grid">
                            <div class="form-field-box">
                                <label for="customerName">NAMA LENGKAP PEMESAN *</label>
                                <input type="text" id="customerName" name="customer_name" value="{{ $userName }}" placeholder="Masukkan nama lengkap..." required>
                            </div>

                            <div class="form-field-box">
                                <label for="customerType">STATUS PEMESAN *</label>
                                <select id="customerType" name="customer_type"
                                        onchange="const lbl=document.getElementById('identityLabel'), inp=document.getElementById('identityNumber'), aff=document.getElementById('affiliationInput'); if(this.value==='mahasiswa'){lbl.textContent='NIM MAHASISWA *';inp.placeholder='Contoh: A2.230001';aff.placeholder='Contoh: Informatika - FTI UNSAP';}else{lbl.textContent='NO. IDENTITAS (NIK KTP / SIM / PASPOR) *';inp.placeholder='Masukkan nomor identitas aktif...';aff.placeholder='Contoh: Umum / Peneliti / Komunitas IoT';}">
                                    <option value="mahasiswa" {{ $userIdentity !== '' ? 'selected' : '' }}>Mahasiswa Kampus</option>
                                    <option value="umum" {{ $userIdentity === '' ? 'selected' : '' }}>Pengguna Umum / Peneliti / Tamu</option>
                                </select>
                            </div>

                            <div class="form-field-box">
                                <label for="identityNumber" id="identityLabel">NIM / NO. IDENTITAS (KTP/SIM) *</label>
                                <input type="text" id="identityNumber" name="identity_number" value="{{ $userIdentity }}" placeholder="Contoh: A2.230001 atau NIK" required>
                            </div>

                            <div class="form-field-box">
                                <label for="whatsappNumber">NO. WHATSAPP AKTIF *</label>
                                <input type="text" id="whatsappNumber" name="whatsapp" value="{{ $userPhone }}" placeholder="Contoh: 081234567890" required>
                            </div>

                            <div class="form-field-box full-span">
                                <label for="affiliationInput">PROGRAM STUDI / INSTANSI / KOMUNITAS</label>
                                <input type="text" id="affiliationInput" name="affiliation" value="{{ $userAffiliation }}" placeholder="Contoh: Teknik Informatika UNSAP / Umum / Maker Sumedang">
                            </div>
                        </div>
                    </section>

                    {{-- STEP 3: ALOKASI KOMPARTEMEN & KOMPONEN --}}
                    <section class="checkout-step-card">
                        <div class="step-card-header">
                            <div class="step-title-group">
                                <span class="step-circle-num">3</span>
                                <div>
                                    <h2>Alokasi Kompartemen & Komponen</h2>
                                    <p>Harga otomatis terhitung & kamu bisa tambah kit/komponen lain langsung di bawah</p>
                                </div>
                            </div>
                            <span class="badge-count-slate" id="badgeSelectedItemsCount">{{ $checkoutItems->count() }} Jenis Item</span>
                        </div>

                        <div class="checkout-items-list" id="checkoutItemsContainer">
                            @foreach($checkoutItems as $idx => $item)
                                @php
                                    $itemQty = max(1, (int) ($item['qty'] ?? $item['quantity'] ?? 1));
                                    $itemPrice = (float) ($item['price'] ?? 0);
                                    $itemStock = max(1, (int) ($item['stock'] ?? 20));
                                    $itemLineTotal = $itemPrice * $itemQty;
                                    $itemUid = $item['uid'] ?? (($item['type'] ?? 'component') . '-' . ($item['id'] ?? ($idx + 1)));
                                    $itemImg = $item['image_url'] ?? '';
                                @endphp
                                <div class="checkout-item-row" data-uid="{{ $itemUid }}" data-price="{{ $itemPrice }}" data-stock="{{ $itemStock }}">
                                    <input type="hidden" name="items[{{ $idx }}][id]" class="item-id-hidden" value="{{ $item['id'] }}">
                                    <input type="hidden" name="items[{{ $idx }}][type]" class="item-type-hidden" value="{{ $item['type'] ?? 'component' }}">
                                    <input type="hidden" name="items[{{ $idx }}][qty]" class="item-qty-hidden" value="{{ $itemQty }}">

                                    <div class="item-thumb-box">
                                        @if($itemImg !== '')
                                            <img src="{{ $itemImg }}" alt="{{ $item['name'] }}" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        @endif
                                        <div class="thumb-chip-fallback" style="{{ $itemImg !== '' ? 'display:none;' : 'display:flex;' }}">
                                            {{ $item['sku'] ?? 'IOT' }}
                                        </div>
                                    </div>

                                    <div class="item-details-col">
                                        <div class="item-title-line">
                                            <strong>{{ $item['name'] }}</strong>
                                            <span class="sku-tag">{{ $item['sku'] ?? 'KIT-IOT' }}</span>
                                        </div>
                                        <p class="item-spec-line">{{ $item['spec'] ?? 'Modul IoT teruji lab' }}</p>
                                        <div class="item-locker-badge">
                                            <span>🗄️ {{ $item['locker_name'] ?? 'Smart Locker Lab IoT' }}</span>
                                            <span>•</span>
                                            <span class="text-blue">Harga Satuan: Rp {{ number_format($itemPrice, 0, ',', '.') }}</span>
                                        </div>
                                    </div>

                                    <div class="item-price-col">
                                        <div class="item-actions-top">
                                            <div class="qty-stepper-control">
                                                <button type="button" class="btn-qty-step" aria-label="Kurangi"
                                                        onclick="const r=this.closest('.checkout-item-row'),h=r.querySelector('.item-qty-hidden'),v=Math.max(1,parseInt(h.value||'1',10)-1);h.value=v;r.querySelector('.qty-val-display').textContent=v;r.querySelector('.line-total-price').textContent='Rp '+(parseFloat(r.dataset.price||'0')*v).toLocaleString('id-ID');window.recalcNow();">−</button>
                                                <span class="qty-val-display">{{ $itemQty }}</span>
                                                <button type="button" class="btn-qty-step" aria-label="Tambah"
                                                        onclick="const r=this.closest('.checkout-item-row'),h=r.querySelector('.item-qty-hidden'),v=Math.min(parseInt(r.dataset.stock||'99',10),parseInt(h.value||'1',10)+1);h.value=v;r.querySelector('.qty-val-display').textContent=v;r.querySelector('.line-total-price').textContent='Rp '+(parseFloat(r.dataset.price||'0')*v).toLocaleString('id-ID');window.recalcNow();">+</button>
                                            </div>
                                            <button type="button" class="btn-remove-item" title="Hapus item"
                                                    onclick="if(document.querySelectorAll('#checkoutItemsContainer .checkout-item-row').length<=1){alert('Minimal harus ada 1 item di dalam checkout.');return;}this.closest('.checkout-item-row').remove();window.recalcNow();">✕</button>
                                        </div>
                                        <strong class="line-total-price">Rp {{ number_format($itemLineTotal, 0, ',', '.') }}</strong>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- TAMBAH KIT / KOMPONEN LAIN --}}
                        <div class="add-more-catalog-box">
                            <div class="add-more-head">
                                <strong>+ Tambah Kit atau Komponen Lainnya</strong>
                                <span>Pilih dari katalog database untuk digabung dalam 1 kali pengambilan loker</span>
                            </div>

                            <div class="add-more-controls-row">
                                <select id="catalogAddSelect" class="catalog-add-select">
                                    <option value="">-- Pilih Kit atau Komponen dari Katalog --</option>
                                    @if($allKitsDb->count() > 0)
                                        <optgroup label="📦 PAKET BUNDLE KIT IOT">
                                            @foreach($allKitsDb as $kOpt)
                                                <option value="{{ $kOpt['uid'] }}"
                                                        data-id="{{ $kOpt['id'] }}"
                                                        data-type="kit"
                                                        data-name="{{ e($kOpt['name']) }}"
                                                        data-sku="{{ e($kOpt['sku']) }}"
                                                        data-spec="{{ e($kOpt['spec']) }}"
                                                        data-price="{{ $kOpt['price'] }}"
                                                        data-stock="{{ $kOpt['stock'] }}"
                                                        data-locker="{{ e($kOpt['locker_name']) }}">
                                                    [KIT] {{ $kOpt['name'] }} — Rp {{ number_format($kOpt['price'], 0, ',', '.') }} (Stok: {{ $kOpt['stock'] }})
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endif

                                    @if($allComponentsDb->count() > 0)
                                        <optgroup label="🔌 KOMPONEN & SENSOR SATUAN">
                                            @foreach($allComponentsDb as $cOpt)
                                                <option value="{{ $cOpt['uid'] }}"
                                                        data-id="{{ $cOpt['id'] }}"
                                                        data-type="component"
                                                        data-name="{{ e($cOpt['name']) }}"
                                                        data-sku="{{ e($cOpt['sku']) }}"
                                                        data-spec="{{ e($cOpt['spec']) }}"
                                                        data-price="{{ $cOpt['price'] }}"
                                                        data-stock="{{ $cOpt['stock'] }}"
                                                        data-locker="{{ e($cOpt['locker_name']) }}">
                                                    {{ $cOpt['name'] }} ({{ $cOpt['sku'] }}) — Rp {{ number_format($cOpt['price'], 0, ',', '.') }} (Stok: {{ $cOpt['stock'] }})
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endif
                                </select>

                                <input type="number" id="catalogAddQty" value="1" min="1" max="50" class="catalog-add-qty" title="Jumlah unit">

                                <button type="button" class="btn-add-catalog-item" onclick="(function(){
                                    const sel = document.getElementById('catalogAddSelect');
                                    const opt = sel.options[sel.selectedIndex];
                                    if(!opt || !opt.value){ alert('Pilih kit atau komponen terlebih dahulu!'); return; }
                                    const qty = Math.max(1, parseInt(document.getElementById('catalogAddQty').value||'1',10));
                                    const price = parseFloat(opt.dataset.price||'0');
                                    const stock = parseInt(opt.dataset.stock||'10',10);
                                    const cont = document.getElementById('checkoutItemsContainer');
                                    let row = cont.querySelector('[data-uid=\''+opt.value+'\']');
                                    if(row){
                                        const h = row.querySelector('.item-qty-hidden');
                                        const nq = Math.min(stock, parseInt(h.value||'1',10) + qty);
                                        h.value = nq;
                                        row.querySelector('.qty-val-display').textContent = nq;
                                        row.querySelector('.line-total-price').textContent = 'Rp ' + (price*nq).toLocaleString('id-ID');
                                    } else {
                                        const idx = cont.querySelectorAll('.checkout-item-row').length;
                                        const fq = Math.min(stock, qty);
                                        const div = document.createElement('div');
                                        div.className = 'checkout-item-row';
                                        div.dataset.uid = opt.value;
                                        div.dataset.price = price;
                                        div.dataset.stock = stock;
                                        div.innerHTML = '<input type=\'hidden\' name=\'items['+idx+'][id]\' class=\'item-id-hidden\' value=\''+opt.dataset.id+'\'>'
                                            + '<input type=\'hidden\' name=\'items['+idx+'][type]\' class=\'item-type-hidden\' value=\''+opt.dataset.type+'\'>'
                                            + '<input type=\'hidden\' name=\'items['+idx+'][qty]\' class=\'item-qty-hidden\' value=\''+fq+'\'>'
                                            + '<div class=\'item-thumb-box\'><div class=\'thumb-chip-fallback\' style=\'display:flex;\'>'+opt.dataset.sku+'</div></div>'
                                            + '<div class=\'item-details-col\'><div class=\'item-title-line\'><strong>'+opt.dataset.name+'</strong><span class=\'sku-tag\'>'+opt.dataset.sku+'</span></div>'
                                            + '<p class=\'item-spec-line\'>'+(opt.dataset.spec||'Modul IoT teruji lab')+'</p>'
                                            + '<div class=\'item-locker-badge\'><span>🗄️ '+opt.dataset.locker+'</span><span>•</span><span class=\'text-blue\'>Harga Satuan: Rp '+price.toLocaleString('id-ID')+'</span></div></div>'
                                            + '<div class=\'item-price-col\'><div class=\'item-actions-top\'><div class=\'qty-stepper-control\'>'
                                            + '<button type=\'button\' class=\'btn-qty-step\' onclick=\'const r=this.closest(\x22.checkout-item-row\x22),h=r.querySelector(\x22.item-qty-hidden\x22),v=Math.max(1,parseInt(h.value)-1);h.value=v;r.querySelector(\x22.qty-val-display\x22).textContent=v;r.querySelector(\x22.line-total-price\x22).textContent=\x22Rp \x22+(parseFloat(r.dataset.price)*v).toLocaleString(\x22id-ID\x22);window.recalcNow();\'>−</button>'
                                            + '<span class=\'qty-val-display\'>'+fq+'</span>'
                                            + '<button type=\'button\' class=\'btn-qty-step\' onclick=\'const r=this.closest(\x22.checkout-item-row\x22),h=r.querySelector(\x22.item-qty-hidden\x22),v=Math.min(parseInt(r.dataset.stock),parseInt(h.value)+1);h.value=v;r.querySelector(\x22.qty-val-display\x22).textContent=v;r.querySelector(\x22.line-total-price\x22).textContent=\x22Rp \x22+(parseFloat(r.dataset.price)*v).toLocaleString(\x22id-ID\x22);window.recalcNow();\'>+</button>'
                                            + '</div><button type=\'button\' class=\'btn-remove-item\' onclick=\'if(document.querySelectorAll(\x22.checkout-item-row\x22).length>1){this.closest(\x22.checkout-item-row\x22).remove();window.recalcNow();}\'>✕</button></div>'
                                            + '<strong class=\'line-total-price\'>Rp '+(price*fq).toLocaleString('id-ID')+'</strong></div>';
                                        cont.appendChild(div);
                                    }
                                    sel.selectedIndex = 0;
                                    document.getElementById('catalogAddQty').value = 1;
                                    window.recalcNow();
                                })()">
                                    + Tambah
                                </button>
                            </div>
                        </div>
                    </section>

                    {{-- STEP 4: PILIHAN KANAL PEMBAYARAN DIGITAL --}}
                    <section class="checkout-step-card">
                        <div class="step-card-header">
                            <div class="step-title-group">
                                <span class="step-circle-num">4</span>
                                <div>
                                    <h2>Pilihan Kanal Pembayaran Digital</h2>
                                    <p>Klik salah satu metode pembayaran yang tersedia untuk transaksi</p>
                                </div>
                            </div>
                            <span class="badge-secure-icon">QRIS Meldapay</span>
                        </div>

                        <div class="payment-channels-list" id="paymentChannelsContainer">
                            <div role="button" tabindex="0" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();this.click();}" class="payment-channel-card active" data-value="qris"
                                 onclick="document.querySelectorAll('#paymentChannelsContainer .payment-channel-card').forEach(c=>c.classList.remove('active')); this.classList.add('active'); document.getElementById('selectedPaymentMethod').value='qris';">
                                <div class="pay-radio-circle"></div>
                                <div class="pay-channel-info">
                                    <div class="pay-name-line">
                                        <strong>QRIS & Dompet Digital Nasional (Umum & Mahasiswa)</strong>
                                        <span class="badge-instant-green">✓ Verifikasi Otomatis</span>
                                    </div>
                                    <span>GoPay, ShopeePay, Dana, OVO, BCA Mobile, Mandiri Livin', BRI, BNI</span>
                                    <small class="pay-meta-blue">Biaya dan total akhir ditampilkan pada invoice Meldapay.</small>
                                </div>
                                <div class="pay-brand-icon">📱</div>
                            </div>

                            <div role="button" tabindex="0" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();this.click();}" class="payment-channel-card" data-value="cod"
                                 onclick="document.querySelectorAll('#paymentChannelsContainer .payment-channel-card').forEach(c=>c.classList.remove('active')); this.classList.add('active'); document.getElementById('selectedPaymentMethod').value='cod';">
                                <div class="pay-radio-circle"></div>
                                <div class="pay-channel-info">
                                    <div class="pay-name-line">
                                        <strong>Simulasi bayar di meja petugas</strong>
                                        <span class="badge-tag-slate">On-Site Lab</span>
                                    </div>
                                    <span>Metode demo untuk menguji alur pengambilan.</span>
                                    <small class="pay-meta-slate">Jam Operasional 08.00 – 16.30 WIB</small>
                                </div>
                                <div class="pay-brand-icon">🧾</div>
                            </div>
                        </div>
                    </section>

                    {{-- CATATAN PENGAMBILAN & PERSETUJUAN --}}
                    <section class="checkout-step-card">
                        <div class="notes-header-row">
                            <label for="pickupNotes">Catatan Pengambilan / Instruksi Khusus (Opsional)</label>
                            <span>Maks. 200 karakter</span>
                        </div>
                        <textarea name="notes" id="pickupNotes" rows="2" maxlength="200" class="checkout-notes-textarea" placeholder="Contoh: Mohon siapkan header pin terpisah, pengambilan jam 14.00 WIB...">{{ old('notes') }}</textarea>

                        <label class="agreement-box-blue">
                            <input type="checkbox" name="agree_terms" required checked>
                            <span>
                                Saya memahami bahwa pengambilan komponen di <strong>Smart Locker Lab</strong> diverifikasi menggunakan <strong>QR Statis petugas lab</strong> dan bukti transaksi aktif selama <strong>24 jam</strong> setelah konfirmasi.
                            </span>
                        </label>
                    </section>
                </div>

                {{-- KOLOM KANAN: RINGKASAN BIAYA --}}
                <aside class="checkout-right-sidebar">
                    <div class="summary-sticky-card">
                        <div class="summary-card-head">
                            <h3>🧾 Ringkasan Biaya</h3>
                            <span class="badge-ppn">PPN 0% (Lab)</span>
                        </div>

                        <div class="summary-rows-list">
                            <div class="sum-row">
                                <span id="summaryItemCountLabel">Subtotal Produk ({{ $checkoutItems->sum(fn($i) => max(1, (int)($i['qty'] ?? 1))) }} Unit)</span>
                                <strong id="summarySubtotalText">Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
                            </div>
                            <div class="sum-row">
                                <span>Biaya Layanan Smart Locker</span>
                                <strong class="text-emerald">GRATIS</strong>
                            </div>
                            <div class="sum-row" id="discountRow" style="{{ $studentDiscount > 0 ? '' : 'display:none;' }}">
                                <span>Potongan Voucher</span>
                                <strong class="text-emerald" id="summaryDiscountText">-Rp {{ number_format($studentDiscount, 0, ',', '.') }}</strong>
                            </div>
                        </div>

                        <div class="voucher-box-section">
                            <div class="voucher-input-row">
                                <input type="text" id="voucherCodeInput" placeholder="Kode promo (coba: IOTLAB10)...">
                                <button type="button" class="btn-apply-voucher"
                                        onclick="const code=document.getElementById('voucherCodeInput').value.trim().toUpperCase(), fb=document.getElementById('voucherFeedback'), dRow=document.getElementById('discountRow'), dTxt=document.getElementById('summaryDiscountText'), dInp=document.getElementById('inputDiscountAmount'); document.getElementById('appliedVoucher').value = ''; if(!code){dInp.value=0;dRow.style.display='none';window.recalcNow();fb.textContent='Masukkan kode voucher terlebih dahulu.';fb.style.color='#dc2626';return;} if(code==='IOTLAB10'||code==='MAHASISWA'){document.getElementById('appliedVoucher').value=code;dInp.value=10000;dRow.style.display='flex';dTxt.textContent='-Rp 10.000';fb.textContent='✓ Kode '+code+' diterapkan (-Rp 10.000).';fb.style.color='#059669';}else{dInp.value=0;dRow.style.display='none';fb.textContent='Kode voucher tidak dikenal.';fb.style.color='#1d4ed8';} window.recalcNow();">
                                    Terapkan
                                </button>
                            </div>
                            <small id="voucherFeedback" class="voucher-feedback-msg"></small>
                        </div>

                        <div class="grand-total-display">
                            <span class="total-lbl">TOTAL PEMBAYARAN</span>
                            <div class="total-amount-text" id="grandTotalText">
                                Rp {{ number_format($grandTotal, 0, ',', '.') }}
                            </div>
                        </div>

                        <button type="submit" class="btn-pay-checkout" id="btnSubmitCheckout" @disabled($checkoutItems->isEmpty())>
                            🔒 Bayar & Konfirmasi Pengambilan
                        </button>

                        <div class="procedure-info-box">
                            <strong>📋 Prosedur Pengambilan Mandiri:</strong>
                            <ol>
                                <li>Periksa subtotal pesanan <strong id="procedureAmountText">Rp {{ number_format($grandTotal, 0, ',', '.') }}</strong>.</li>
                                <li>Untuk QRIS, bayar sesuai total akhir pada invoice Meldapay.</li>
                                <li>Pantau status pesanan di riwayat transaksi sebelum mengambil komponen.</li>
                            </ol>
                        </div>

                        <ul class="security-footnotes">
                            <li>🛡️ Enkripsi Transaksi Terverifikasi</li>
                            <li>✅ Garansi Komponen 100% Teruji Lab</li>
                            <li>💬 Terbuka untuk Mahasiswa & Umum</li>
                        </ul>
                    </div>

                    <div class="help-assistant-card">
                        <div>
                            <strong>Butuh bantuan loker?</strong>
                            <span>Tanya stok atau wiring via Asisten AI</span>
                        </div>
                        <a href="{{ $aiHelpUrl }}" class="btn-chat-lab">Tanya AI</a>
                    </div>
                </aside>
            </div>
        </form>
    </div>
</div>
@endsection