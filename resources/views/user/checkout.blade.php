@extends('layouts.app')

@section('title', 'Checkout & Konfirmasi Pengambilan — IoT Project Hub')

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
            $allKitsDb = DB::table('kits')
                ->whereIn('project_id', DB::table('projects')->where('status', 'published')->select('id'))
                ->where('stock', '>', 0)
                ->get()
                ->map(function ($k) {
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

<style>
    /* ================= MODERN & UNIFIED CHECKOUT PAGE ================= */
    .chk-shell {
        --ck-primary: #2563EB;
        --ck-primary-dark: #1D4ED8;
        --ck-accent: #0EA5E9;
        --ck-ink: #0F172A;
        --ck-muted: #64748B;
        --ck-border: #E2E8F0;
        --ck-bg: #F8FAFC;
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        background:
            radial-gradient(circle at 12% 8%, rgba(37, 99, 235, 0.08), transparent 38%),
            radial-gradient(circle at 88% 85%, rgba(14, 165, 233, 0.08), transparent 42%),
            var(--ck-bg);
        padding: 28px 0 68px;
        min-height: calc(100vh - 72px);
        color: var(--ck-ink);
        position: relative;
        z-index: 5;
        pointer-events: auto;
    }

    .chk-wrap {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 24px;
    }

    /* Breadcrumb */
    .chk-breadcrumb {
        display: inline-flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--ck-muted);
        margin-bottom: 18px;
    }

    .chk-breadcrumb a {
        color: var(--ck-muted);
        text-decoration: none;
        transition: color 0.18s ease;
    }

    .chk-breadcrumb a:hover {
        color: var(--ck-primary);
    }

    .chk-breadcrumb .current {
        color: var(--ck-primary);
        font-weight: 700;
    }

    /* Alert */
    .chk-alert-error {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 14px 18px;
        border-radius: 15px;
        margin-bottom: 20px;
        background: #FEF2F2;
        border: 1px solid #FECACA;
        color: #991B1B;
        font-size: 13.5px;
        font-weight: 600;
    }

    /* Hero Banner */
    .chk-hero {
        position: relative;
        overflow: hidden;
        background: linear-gradient(145deg, #091126 0%, #132554 58%, #1E3A8A 100%);
        border-radius: 28px;
        padding: 34px 38px;
        color: #FFFFFF;
        margin-bottom: 26px;
        box-shadow: 0 22px 52px -18px rgba(15, 23, 42, 0.26);
    }

    .chk-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(147, 197, 253, 0.16) 1.2px, transparent 1.2px);
        background-size: 22px 22px;
        pointer-events: none;
    }

    .chk-hero::after {
        content: "";
        position: absolute;
        width: 320px;
        height: 320px;
        right: -70px;
        bottom: -90px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(14, 165, 233, 0.28), transparent 70%);
        pointer-events: none;
    }

    .chk-hero-inner {
        position: relative;
        z-index: 2;
    }

    .chk-pills {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
    }

    .chk-pill-blue {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 5px 13px;
        border-radius: 999px;
        background: rgba(56, 189, 248, 0.16);
        border: 1px solid rgba(56, 189, 248, 0.35);
        color: #7DD3FC;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.05em;
    }

    .chk-pill-slate {
        display: inline-flex;
        align-items: center;
        padding: 5px 12px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.15);
        color: #CBD5E1;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 11px;
        font-weight: 700;
    }

    .chk-hero h1 {
        font-size: clamp(1.65rem, 2.9vw, 2.25rem);
        font-weight: 800;
        letter-spacing: -0.025em;
        line-height: 1.18;
        margin: 0 0 8px;
        color: #FFFFFF;
    }

    .chk-hero p {
        font-size: 14px;
        line-height: 1.65;
        color: #CBD5E1;
        max-width: 720px;
        margin: 0;
    }

    /* 2-Column Layout */
    .chk-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.55fr) 390px;
        gap: 26px;
        align-items: start;
    }

    .chk-left-stack {
        display: grid;
        gap: 22px;
        min-width: 0;
    }

    /* Step Card */
    .chk-card {
        background: #FFFFFF;
        border: 1px solid var(--ck-border);
        border-radius: 26px;
        padding: 28px 30px;
        box-shadow: 0 12px 32px -16px rgba(15, 23, 42, 0.07);
    }

    .chk-card-head {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 22px;
    }

    .chk-step-title {
        display: flex;
        align-items: flex-start;
        gap: 14px;
    }

    .chk-step-num {
        width: 36px;
        height: 36px;
        border-radius: 12px;
        background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
        color: #FFFFFF;
        font-size: 14px;
        font-weight: 800;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        box-shadow: 0 6px 14px -4px rgba(37, 99, 235, 0.45);
    }

    .chk-step-title h2 {
        font-size: 1.18rem;
        font-weight: 800;
        color: var(--ck-ink);
        margin: 0 0 3px;
    }

    .chk-step-title p {
        font-size: 13px;
        color: var(--ck-muted);
        margin: 0;
    }

    .chk-badge-sync {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 11px;
        border-radius: 999px;
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        color: #059669;
        font-size: 11px;
        font-weight: 800;
    }

    .chk-badge-blue {
        padding: 5px 11px;
        border-radius: 999px;
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        color: var(--ck-primary);
        font-size: 11px;
        font-weight: 800;
    }

    .chk-badge-slate {
        padding: 5px 12px;
        border-radius: 999px;
        background: #F1F5F9;
        border: 1px solid #E2E8F0;
        color: #334155;
        font-size: 11.5px;
        font-weight: 800;
    }

    /* Step 1: Pickup Methods */
    .chk-methods-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .chk-method-card {
        border: 1.5px solid var(--ck-border);
        border-radius: 18px;
        padding: 18px;
        background: #F8FAFC;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        flex-direction: column;
    }

    .chk-method-card:hover {
        border-color: #93C5FD;
        background: #F4F8FF;
    }

    .chk-method-card.active {
        border-color: var(--ck-primary);
        background: #EFF6FF;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    .chk-method-top {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 10px;
    }

    .chk-method-ico {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: #FFFFFF;
        border: 1px solid #DBEAFE;
        color: var(--ck-primary);
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .chk-method-name {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 7px;
        margin-bottom: 2px;
    }

    .chk-method-name strong {
        font-size: 14px;
        font-weight: 800;
        color: var(--ck-ink);
    }

    .chk-tag-free {
        padding: 2px 8px;
        border-radius: 6px;
        background: #DCFCE7;
        color: #15803D;
        font-size: 10px;
        font-weight: 800;
    }

    .chk-method-sub {
        font-size: 12px;
        font-weight: 700;
        color: var(--ck-primary);
    }

    .chk-method-desc {
        font-size: 12.5px;
        line-height: 1.55;
        color: #475569;
        margin: 0 0 12px;
        flex: 1;
    }

    .chk-method-foot {
        padding-top: 10px;
        border-top: 1px solid rgba(203, 213, 225, 0.6);
        font-size: 11.5px;
        font-weight: 700;
        color: var(--ck-muted);
    }

    /* Locker Slot Selector */
    .chk-locker-box {
        margin-top: 18px;
        padding: 18px 20px;
        border-radius: 18px;
        background: #F8FAFC;
        border: 1px solid #DBEAFE;
    }

    .chk-locker-head {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding-bottom: 14px;
        border-bottom: 1px solid #E2E8F0;
        margin-bottom: 14px;
    }

    .chk-locker-info {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .chk-locker-badge {
        width: 38px;
        height: 38px;
        border-radius: 11px;
        background: #EFF6FF;
        color: var(--ck-primary);
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .chk-locker-info strong {
        display: block;
        font-size: 13.5px;
        font-weight: 800;
        color: var(--ck-ink);
    }

    .chk-locker-info span {
        font-size: 12px;
        color: var(--ck-muted);
    }

    .chk-slot-pill-status {
        padding: 5px 11px;
        border-radius: 999px;
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        color: #059669;
        font-size: 11.5px;
        font-weight: 800;
    }

    .chk-slots-lbl {
        display: block;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.06em;
        color: var(--ck-muted);
        margin-bottom: 9px;
    }

    .chk-slots-row {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .chk-slot-btn {
        height: 36px;
        padding: 0 14px;
        border-radius: 10px;
        border: 1.5px solid #CBD5E1;
        background: #FFFFFF;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 12.5px;
        font-weight: 800;
        color: var(--ck-ink);
        cursor: pointer;
        transition: all 0.18s ease;
    }

    .chk-slot-btn:hover:not(:disabled) {
        border-color: var(--ck-primary);
        color: var(--ck-primary);
        background: #EFF6FF;
    }

    .chk-slot-btn.selected {
        background: var(--ck-primary);
        border-color: var(--ck-primary);
        color: #FFFFFF;
        box-shadow: 0 6px 14px -4px rgba(37, 99, 235, 0.45);
    }

    .chk-slot-btn:disabled {
        background: #F1F5F9;
        border-color: #E2E8F0;
        color: #94A3B8;
        cursor: not-allowed;
        text-decoration: line-through;
    }

    /* Step 2: Identity Form */
    .chk-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }

    .chk-field.full {
        grid-column: 1 / -1;
    }

    .chk-field label {
        display: block;
        font-size: 11.5px;
        font-weight: 800;
        letter-spacing: 0.04em;
        color: #334155;
        margin-bottom: 7px;
    }

    .chk-field input,
    .chk-field select {
        width: 100%;
        height: 46px;
        padding: 0 14px;
        border-radius: 13px;
        border: 1.5px solid #CBD5E1;
        background: #F8FAFC;
        font-family: inherit;
        font-size: 13.8px;
        font-weight: 500;
        color: var(--ck-ink);
        outline: none;
        transition: all 0.2s ease;
    }

    .chk-field input:focus,
    .chk-field select:focus {
        background: #FFFFFF;
        border-color: var(--ck-primary);
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
    }

    /* Step 3: Items List */
    .chk-items-list {
        display: grid;
        gap: 13px;
    }

    .chk-item-row {
        display: grid;
        grid-template-columns: 64px minmax(0, 1fr) auto;
        gap: 15px;
        align-items: center;
        padding: 15px 16px;
        border-radius: 18px;
        background: #F8FAFC;
        border: 1px solid var(--ck-border);
    }

    .chk-item-thumb {
        width: 64px;
        height: 64px;
        border-radius: 14px;
        overflow: hidden;
        background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%);
        border: 1px solid #BFDBFE;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .chk-item-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .chk-thumb-fallback {
        width: 100%;
        height: 100%;
        align-items: center;
        justify-content: center;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 11px;
        font-weight: 800;
        color: var(--ck-primary);
        text-align: center;
        padding: 4px;
    }

    .chk-item-title {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        margin-bottom: 4px;
    }

    .chk-item-title strong {
        font-size: 14.5px;
        font-weight: 800;
        color: var(--ck-ink);
    }

    .chk-sku-tag {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 10.5px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 6px;
        background: #E2E8F0;
        color: #334155;
    }

    .chk-item-spec {
        font-size: 12.5px;
        color: var(--ck-muted);
        margin: 0 0 6px;
    }

    .chk-item-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 7px;
        font-size: 11.8px;
        font-weight: 600;
        color: #475569;
    }

    .chk-item-meta .text-blue {
        color: var(--ck-primary);
        font-weight: 700;
    }

    .chk-item-right {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 10px;
    }

    .chk-item-controls {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .chk-stepper {
        display: inline-flex;
        align-items: center;
        background: #FFFFFF;
        border: 1px solid #CBD5E1;
        border-radius: 10px;
        overflow: hidden;
    }

    .chk-step-btn {
        width: 30px;
        height: 30px;
        border: none;
        background: transparent;
        font-size: 15px;
        font-weight: 800;
        color: var(--ck-ink);
        cursor: pointer;
    }

    .chk-step-btn:hover {
        background: #EFF6FF;
        color: var(--ck-primary);
    }

    .chk-qty-val {
        min-width: 28px;
        text-align: center;
        font-size: 13px;
        font-weight: 800;
    }

    .chk-remove-btn {
        width: 30px;
        height: 30px;
        border-radius: 9px;
        border: 1px solid #FECACA;
        background: #FEF2F2;
        color: #DC2626;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
    }

    .chk-remove-btn:hover {
        background: #FEE2E2;
    }

    .chk-line-total {
        font-size: 14.5px;
        font-weight: 800;
        color: var(--ck-ink);
    }

    /* Add More Catalog Box */
    .chk-add-box {
        margin-top: 18px;
        padding: 18px;
        border-radius: 18px;
        background: #F1F6FF;
        border: 1.5px dashed #93C5FD;
    }

    .chk-add-head {
        margin-bottom: 12px;
    }

    .chk-add-head strong {
        display: block;
        font-size: 13.5px;
        font-weight: 800;
        color: var(--ck-primary);
    }

    .chk-add-head span {
        font-size: 12px;
        color: #475569;
    }

    .chk-add-row {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 78px auto;
        gap: 10px;
    }

    .chk-add-select,
    .chk-add-qty {
        height: 43px;
        border-radius: 12px;
        border: 1.5px solid #BFDBFE;
        background: #FFFFFF;
        padding: 0 12px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        color: var(--ck-ink);
        outline: none;
    }

    .chk-add-btn {
        height: 43px;
        padding: 0 18px;
        border: none;
        border-radius: 12px;
        background: var(--ck-primary);
        color: #FFFFFF;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
        transition: background 0.18s ease;
    }

    .chk-add-btn:hover {
        background: var(--ck-primary-dark);
    }

    /* Step 4: Payment Channels */
    .chk-pay-list {
        display: grid;
        gap: 12px;
    }

    .chk-pay-card {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 16px 18px;
        border-radius: 18px;
        border: 1.5px solid var(--ck-border);
        background: #F8FAFC;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .chk-pay-card:hover {
        border-color: #93C5FD;
    }

    .chk-pay-card.active {
        border-color: var(--ck-primary);
        background: #EFF6FF;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    .chk-radio-dot {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        border: 2px solid #94A3B8;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .chk-pay-card.active .chk-radio-dot {
        border-color: var(--ck-primary);
    }

    .chk-pay-card.active .chk-radio-dot::after {
        content: "";
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: var(--ck-primary);
    }

    .chk-pay-info {
        flex: 1;
        min-width: 0;
    }

    .chk-pay-name {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        margin-bottom: 3px;
    }

    .chk-pay-name strong {
        font-size: 14px;
        font-weight: 800;
        color: var(--ck-ink);
    }

    .chk-tag-green {
        padding: 2px 8px;
        border-radius: 6px;
        background: #DCFCE7;
        color: #15803D;
        font-size: 10.5px;
        font-weight: 800;
    }

    .chk-tag-slate {
        padding: 2px 8px;
        border-radius: 6px;
        background: #E2E8F0;
        color: #334155;
        font-size: 10.5px;
        font-weight: 800;
    }

    .chk-pay-info > span {
        display: block;
        font-size: 12.5px;
        color: #475569;
    }

    .chk-pay-info small {
        display: block;
        font-size: 11.5px;
        font-weight: 700;
        color: var(--ck-primary);
        margin-top: 3px;
    }

    .chk-pay-ico {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        color: var(--ck-primary);
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    /* Notes & Agreement */
    .chk-notes-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13px;
        font-weight: 800;
        color: var(--ck-ink);
        margin-bottom: 8px;
    }

    .chk-notes-head span {
        font-size: 11.5px;
        font-weight: 600;
        color: var(--ck-muted);
    }

    .chk-textarea {
        width: 100%;
        border-radius: 14px;
        border: 1.5px solid #CBD5E1;
        background: #F8FAFC;
        padding: 12px 14px;
        font-family: inherit;
        font-size: 13.5px;
        color: var(--ck-ink);
        outline: none;
        resize: vertical;
        margin-bottom: 16px;
    }

    .chk-textarea:focus {
        background: #FFFFFF;
        border-color: var(--ck-primary);
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
    }

    .chk-agree-box {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 14px 16px;
        border-radius: 14px;
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        font-size: 12.8px;
        line-height: 1.55;
        color: #1E3A8A;
        cursor: pointer;
    }

    .chk-agree-box input {
        width: 16px;
        height: 16px;
        accent-color: var(--ck-primary);
        margin-top: 2px;
        flex-shrink: 0;
    }

    /* RIGHT SIDEBAR SUMMARY */
    .chk-sidebar {
        position: sticky;
        top: 84px;
        display: grid;
        gap: 16px;
    }

    .chk-summary-card {
        background: #FFFFFF;
        border: 1px solid var(--ck-border);
        border-radius: 26px;
        overflow: hidden;
        box-shadow: 0 22px 50px -18px rgba(15, 23, 42, 0.14);
    }

    .chk-sum-head {
        background: linear-gradient(145deg, #091126 0%, #132554 60%, #1E3A8A 100%);
        padding: 22px 24px;
        color: #FFFFFF;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .chk-sum-head h3 {
        font-size: 1.1rem;
        font-weight: 800;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .chk-ppn-badge {
        padding: 4px 10px;
        border-radius: 999px;
        background: rgba(56, 189, 248, 0.18);
        border: 1px solid rgba(56, 189, 248, 0.35);
        color: #7DD3FC;
        font-size: 11px;
        font-weight: 800;
    }

    .chk-sum-body {
        padding: 22px 24px 24px;
    }

    .chk-sum-rows {
        display: grid;
        gap: 11px;
        padding-bottom: 16px;
        border-bottom: 1px solid #F1F5F9;
        margin-bottom: 16px;
    }

    .chk-sum-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13.5px;
        color: #475569;
    }

    .chk-sum-row strong {
        font-weight: 800;
        color: var(--ck-ink);
    }

    .chk-sum-row .text-emerald {
        color: #059669;
    }

    /* Voucher */
    .chk-voucher-wrap {
        margin-bottom: 18px;
    }

    .chk-voucher-row {
        display: flex;
        gap: 8px;
    }

    .chk-voucher-row input {
        flex: 1;
        height: 41px;
        border-radius: 11px;
        border: 1.5px solid #CBD5E1;
        background: #F8FAFC;
        padding: 0 12px;
        font-family: inherit;
        font-size: 12.8px;
        font-weight: 600;
        outline: none;
    }

    .chk-voucher-row input:focus {
        border-color: var(--ck-primary);
        background: #FFFFFF;
    }

    .chk-voucher-btn {
        height: 41px;
        padding: 0 15px;
        border-radius: 11px;
        border: 1px solid #BFDBFE;
        background: #EFF6FF;
        color: var(--ck-primary);
        font-family: inherit;
        font-size: 12.5px;
        font-weight: 800;
        cursor: pointer;
    }

    .chk-voucher-btn:hover {
        background: #DBEAFE;
    }

    .chk-voucher-msg {
        display: block;
        font-size: 11.8px;
        font-weight: 700;
        margin-top: 6px;
    }

    /* Grand Total */
    .chk-total-box {
        padding: 16px 18px;
        border-radius: 16px;
        background: #F8FAFC;
        border: 1px solid var(--ck-border);
        margin-bottom: 18px;
    }

    .chk-total-lbl {
        display: block;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.06em;
        color: var(--ck-muted);
        margin-bottom: 4px;
    }

    .chk-total-amount {
        font-size: 1.75rem;
        font-weight: 800;
        letter-spacing: -0.025em;
        color: var(--ck-primary);
    }

    .chk-pay-submit {
        width: 100%;
        height: 49px;
        border: none;
        border-radius: 14px;
        background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
        color: #FFFFFF;
        font-family: inherit;
        font-size: 14.5px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        box-shadow: 0 14px 28px -8px rgba(37, 99, 235, 0.5);
        transition: all 0.22s ease;
    }

    .chk-pay-submit:hover:not(:disabled) {
        background: linear-gradient(135deg, #1D4ED8 0%, #0EA5E9 100%);
        transform: translateY(-2px);
    }

    .chk-pay-submit:disabled {
        opacity: 0.45;
        cursor: not-allowed;
        box-shadow: none;
    }

    .chk-proc-box {
        margin-top: 18px;
        padding: 14px 16px;
        border-radius: 14px;
        background: #F8FAFC;
        border: 1px solid var(--ck-border);
        font-size: 12px;
        color: #475569;
    }

    .chk-proc-box strong {
        display: block;
        color: var(--ck-ink);
        margin-bottom: 6px;
    }

    .chk-proc-box ol {
        margin: 0;
        padding-left: 16px;
        line-height: 1.6;
    }

    .chk-sec-notes {
        list-style: none;
        padding: 14px 0 0;
        margin: 14px 0 0;
        border-top: 1px solid #F1F5F9;
        display: grid;
        gap: 7px;
        font-size: 12px;
        font-weight: 600;
        color: var(--ck-muted);
    }

    .chk-sec-notes li {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Assistant Card */
    .chk-help-card {
        background: #FFFFFF;
        border: 1px solid var(--ck-border);
        border-radius: 20px;
        padding: 18px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        box-shadow: 0 10px 24px -14px rgba(15, 23, 42, 0.08);
    }

    .chk-help-card strong {
        display: block;
        font-size: 13.5px;
        font-weight: 800;
        color: var(--ck-ink);
    }

    .chk-help-card span {
        font-size: 12px;
        color: var(--ck-muted);
    }

    .chk-help-btn {
        padding: 9px 15px;
        border-radius: 11px;
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        color: var(--ck-primary);
        font-size: 12.5px;
        font-weight: 800;
        text-decoration: none;
        white-space: nowrap;
        transition: all 0.18s ease;
    }

    .chk-help-btn:hover {
        background: var(--ck-primary);
        color: #FFFFFF;
    }

    /* Responsive */
    @media (max-width: 980px) {
        .chk-grid {
            grid-template-columns: 1fr;
        }

        .chk-sidebar {
            position: static;
        }
    }

    @media (max-width: 640px) {
        .chk-hero {
            padding: 26px 22px;
            border-radius: 22px;
        }

        .chk-card {
            padding: 22px 18px;
            border-radius: 22px;
        }

        .chk-methods-grid,
        .chk-form-grid {
            grid-template-columns: 1fr;
        }

        .chk-item-row {
            grid-template-columns: 54px minmax(0, 1fr);
        }

        .chk-item-right {
            grid-column: 1 / -1;
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
            padding-top: 10px;
            border-top: 1px solid #E2E8F0;
        }

        .chk-add-row {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="chk-shell">
    <div class="chk-wrap">
        {{-- BREADCRUMB --}}
        <nav class="chk-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ url('/') }}">Beranda</a>
            <span>/</span>
            <a href="{{ $catalogUrl }}">Kit &amp; Komponen</a>
            <span>/</span>
            <span class="current">Checkout &amp; Konfirmasi Pengambilan</span>
        </nav>

        @if($errors->any())
            <div class="chk-alert-error" role="alert">{{ $errors->first() }}</div>
        @endif
        @if(session('error'))
            <div class="chk-alert-error" role="alert">{{ session('error') }}</div>
        @endif

        {{-- HERO HEADER --}}
        <header class="chk-hero">
            <div class="chk-hero-inner">
                <div class="chk-pills">
                    <span class="chk-pill-blue">● TRANSAKSI MANDIRI LAB TERPADU</span>
                    <span class="chk-pill-slate">ID Sesi: #CHK-{{ date('Ymd') }}-{{ $user->id ?? 'GUEST' }}</span>
                </div>
                <h1>Checkout &amp; Konfirmasi Pengambilan Komponen</h1>
                <p>Sistem otomatisasi penyiapan unit komponen IoT laboratorium untuk mahasiswa maupun pengguna umum dengan verifikasi Smart Locker.</p>
            </div>
        </header>

        <script>
            window.recalcNow = function() {
                let sub = 0, units = 0;
                const rows = document.querySelectorAll('#checkoutItemsContainer .chk-item-row');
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

            <div class="chk-grid">
                {{-- KOLOM KIRI --}}
                <div class="chk-left-stack">

                    {{-- STEP 1: METODE PENGAMBILAN --}}
                    <section class="chk-card">
                        <div class="chk-card-head">
                            <div class="chk-step-title">
                                <span class="chk-step-num">1</span>
                                <div>
                                    <h2>Pilih Metode Pengambilan Hardware</h2>
                                    <p>Tentukan jalur serah terima komponen mikrokontroler dan sensor</p>
                                </div>
                            </div>
                            <span class="chk-badge-sync">● Realtime IoT Sync</span>
                        </div>

                        <div class="chk-methods-grid" id="pickupMethodsContainer">
                            <div role="button" tabindex="0" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();this.click();}"
                                 class="chk-method-card {{ $firstLockerId ? 'active' : '' }}" data-value="smart_locker"
                                 onclick="document.querySelectorAll('#pickupMethodsContainer .chk-method-card').forEach(c=>c.classList.remove('active')); this.classList.add('active'); document.getElementById('selectedPickupMethod').value='smart_locker';">
                                <div class="chk-method-top">
                                    <div class="chk-method-ico" aria-hidden="true">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><rect x="3" y="3" width="18" height="18" rx="3"/><line x1="12" y1="3" x2="12" y2="21"/><line x1="3" y1="12" x2="21" y2="12"/></svg>
                                    </div>
                                    <div>
                                        <div class="chk-method-name">
                                            <strong>Ambil Cepat Smart Locker</strong>
                                            <span class="chk-tag-free">GRATIS</span>
                                        </div>
                                        <span class="chk-method-sub">Siap 5 Menit di Lab IoT</span>
                                    </div>
                                </div>
                                <p class="chk-method-desc">
                                    Ambil komponen langsung di kabinet Smart Locker IoT Project Hub menggunakan kode transaksi &amp; scan QR petugas lab.
                                </p>
                                <div class="chk-method-foot">Smart Locker Lab IoT Terpadu · FTI UNSAP</div>
                            </div>

                            <div role="button" tabindex="0" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();this.click();}"
                                 class="chk-method-card {{ $firstLockerId ? '' : 'active' }}" data-value="lab_desk"
                                 onclick="document.querySelectorAll('#pickupMethodsContainer .chk-method-card').forEach(c=>c.classList.remove('active')); this.classList.add('active'); document.getElementById('selectedPickupMethod').value='lab_desk';">
                                <div class="chk-method-top">
                                    <div class="chk-method-ico" aria-hidden="true">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                    </div>
                                    <div>
                                        <div class="chk-method-name">
                                            <strong>Ambil Meja Pelayanan Lab</strong>
                                            <span class="chk-tag-free">GRATIS</span>
                                        </div>
                                        <span class="chk-method-sub">Bantuan Cek Pinout Langsung</span>
                                    </div>
                                </div>
                                <p class="chk-method-desc">
                                    Pengambilan langsung di meja asisten laboratorium sekaligus pengecekan fisik sensor sebelum dibawa pulang.
                                </p>
                                <div class="chk-method-foot">Pukul 08.00 – 16.30 WIB</div>
                            </div>
                        </div>

                        <div class="chk-locker-box" id="lockerLocationBlock" @if(!$firstLockerId) style="display:none" @endif>
                            <div class="chk-locker-head">
                                <div class="chk-locker-info">
                                    <div class="chk-locker-badge" aria-hidden="true">
                                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                    </div>
                                    <div>
                                        <strong>Smart Locker Lab IoT Terpadu (Akrilik &amp; Kayu)</strong>
                                        <span>Gedung Fakultas Teknologi Informasi (FTI) · Kampus UNSAP Sumedang</span>
                                    </div>
                                </div>
                                <span class="chk-slot-pill-status">● {{ $availableSlotsCount }} Slot Tersedia</span>
                            </div>

                            <div>
                                <span class="chk-slots-lbl">PREFERENSI LOKER PENGAMBILAN:</span>
                                <div class="chk-slots-row" id="cabinetsContainer">
                                    @forelse($compartmentsList as $slot)
                                        <button type="button"
                                                class="chk-slot-btn {{ (string)$slot->id === (string)$firstLockerId ? 'selected' : '' }}"
                                                data-locker-id="{{ $slot->id }}"
                                                {{ !$slot->available ? 'disabled' : '' }}
                                                onclick="document.querySelectorAll('#cabinetsContainer .chk-slot-btn').forEach(b=>b.classList.remove('selected')); this.classList.add('selected'); document.getElementById('selectedLockerId').value=this.dataset.lockerId;">
                                            {{ $slot->code }}
                                        </button>
                                    @empty
                                        <p style="font-size:12.5px; color:#64748B; margin:0;">Belum ada loker tersedia. Pilih pengambilan di meja lab.</p>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- STEP 2: DATA PEMESAN --}}
                    <section class="chk-card">
                        <div class="chk-card-head">
                            <div class="chk-step-title">
                                <span class="chk-step-num">2</span>
                                <div>
                                    <h2>Data Pemesan &amp; Identitas Pengambil</h2>
                                    <p>Dapat diisi oleh mahasiswa maupun masyarakat/peneliti umum</p>
                                </div>
                            </div>
                            <span class="chk-badge-blue">✓ Mahasiswa &amp; Umum</span>
                        </div>

                        <div class="chk-form-grid">
                            <div class="chk-field">
                                <label for="customerName">NAMA LENGKAP PEMESAN *</label>
                                <input type="text" id="customerName" name="customer_name" value="{{ $userName }}" placeholder="Masukkan nama lengkap..." required>
                            </div>

                            <div class="chk-field">
                                <label for="customerType">STATUS PEMESAN *</label>
                                <select id="customerType" name="customer_type"
                                        onchange="const lbl=document.getElementById('identityLabel'), inp=document.getElementById('identityNumber'), aff=document.getElementById('affiliationInput'); if(this.value==='mahasiswa'){lbl.textContent='NIM MAHASISWA *';inp.placeholder='Contoh: A2.230001';aff.placeholder='Contoh: Informatika - FTI UNSAP';}else{lbl.textContent='NO. IDENTITAS (NIK KTP / SIM / PASPOR) *';inp.placeholder='Masukkan nomor identitas aktif...';aff.placeholder='Contoh: Umum / Peneliti / Komunitas IoT';}">
                                    <option value="mahasiswa" {{ $userIdentity !== '' ? 'selected' : '' }}>Mahasiswa Kampus</option>
                                    <option value="umum" {{ $userIdentity === '' ? 'selected' : '' }}>Pengguna Umum / Peneliti / Tamu</option>
                                </select>
                            </div>

                            <div class="chk-field">
                                <label for="identityNumber" id="identityLabel">NIM / NO. IDENTITAS (KTP/SIM) *</label>
                                <input type="text" id="identityNumber" name="identity_number" value="{{ $userIdentity }}" placeholder="Contoh: A2.230001 atau NIK" required>
                            </div>

                            <div class="chk-field">
                                <label for="whatsappNumber">NO. WHATSAPP AKTIF *</label>
                                <input type="text" id="whatsappNumber" name="whatsapp" value="{{ $userPhone }}" placeholder="Contoh: 081234567890" required>
                            </div>

                            <div class="chk-field full">
                                <label for="affiliationInput">PROGRAM STUDI / INSTANSI / KOMUNITAS</label>
                                <input type="text" id="affiliationInput" name="affiliation" value="{{ $userAffiliation }}" placeholder="Contoh: Teknik Informatika UNSAP / Umum / Maker Sumedang">
                            </div>
                        </div>
                    </section>

                    {{-- STEP 3: ALOKASI KOMPARTEMEN & KOMPONEN --}}
                    <section class="chk-card">
                        <div class="chk-card-head">
                            <div class="chk-step-title">
                                <span class="chk-step-num">3</span>
                                <div>
                                    <h2>Alokasi Kompartemen &amp; Komponen</h2>
                                    <p>Harga otomatis terhitung &amp; kamu bisa tambah kit/komponen lain langsung di bawah</p>
                                </div>
                            </div>
                            <span class="chk-badge-slate" id="badgeSelectedItemsCount">{{ $checkoutItems->count() }} Jenis Item</span>
                        </div>

                        <div class="chk-items-list" id="checkoutItemsContainer">
                            @foreach($checkoutItems as $idx => $item)
                                @php
                                    $itemQty = max(1, (int) ($item['qty'] ?? $item['quantity'] ?? 1));
                                    $itemPrice = (float) ($item['price'] ?? 0);
                                    $itemStock = max(1, (int) ($item['stock'] ?? 20));
                                    $itemLineTotal = $itemPrice * $itemQty;
                                    $itemUid = $item['uid'] ?? (($item['type'] ?? 'component') . '-' . ($item['id'] ?? ($idx + 1)));
                                    $itemImg = $item['image_url'] ?? '';
                                @endphp
                                <div class="chk-item-row" data-uid="{{ $itemUid }}" data-price="{{ $itemPrice }}" data-stock="{{ $itemStock }}">
                                    <input type="hidden" name="items[{{ $idx }}][id]" class="item-id-hidden" value="{{ $item['id'] }}">
                                    <input type="hidden" name="items[{{ $idx }}][type]" class="item-type-hidden" value="{{ $item['type'] ?? 'component' }}">
                                    <input type="hidden" name="items[{{ $idx }}][qty]" class="item-qty-hidden" value="{{ $itemQty }}">

                                    <div class="chk-item-thumb">
                                        @if($itemImg !== '')
                                            <img src="{{ $itemImg }}" alt="{{ $item['name'] }}" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        @endif
                                        <div class="chk-thumb-fallback" style="{{ $itemImg !== '' ? 'display:none;' : 'display:flex;' }}">
                                            {{ $item['sku'] ?? 'IOT' }}
                                        </div>
                                    </div>

                                    <div>
                                        <div class="chk-item-title">
                                            <strong>{{ $item['name'] }}</strong>
                                            <span class="chk-sku-tag">{{ $item['sku'] ?? 'KIT-IOT' }}</span>
                                        </div>
                                        <p class="chk-item-spec">{{ $item['spec'] ?? 'Modul IoT teruji lab' }}</p>
                                        <div class="chk-item-meta">
                                            <span>{{ $item['locker_name'] ?? 'Smart Locker Lab IoT' }}</span>
                                            <span>•</span>
                                            <span class="text-blue">Harga Satuan: Rp {{ number_format($itemPrice, 0, ',', '.') }}</span>
                                        </div>
                                    </div>

                                    <div class="chk-item-right">
                                        <div class="chk-item-controls">
                                            <div class="chk-stepper">
                                                <button type="button" class="chk-step-btn" aria-label="Kurangi"
                                                        onclick="const r=this.closest('.chk-item-row'),h=r.querySelector('.item-qty-hidden'),v=Math.max(1,parseInt(h.value||'1',10)-1);h.value=v;r.querySelector('.chk-qty-val').textContent=v;r.querySelector('.chk-line-total').textContent='Rp '+(parseFloat(r.dataset.price||'0')*v).toLocaleString('id-ID');window.recalcNow();">−</button>
                                                <span class="chk-qty-val">{{ $itemQty }}</span>
                                                <button type="button" class="chk-step-btn" aria-label="Tambah"
                                                        onclick="const r=this.closest('.chk-item-row'),h=r.querySelector('.item-qty-hidden'),v=Math.min(parseInt(r.dataset.stock||'99',10),parseInt(h.value||'1',10)+1);h.value=v;r.querySelector('.chk-qty-val').textContent=v;r.querySelector('.chk-line-total').textContent='Rp '+(parseFloat(r.dataset.price||'0')*v).toLocaleString('id-ID');window.recalcNow();">+</button>
                                            </div>
                                            <button type="button" class="chk-remove-btn" title="Hapus item"
                                                    onclick="if(document.querySelectorAll('#checkoutItemsContainer .chk-item-row').length<=1){window.swToast('Minimal harus ada 1 item di dalam checkout.', 'warning');return;}this.closest('.chk-item-row').remove();window.recalcNow();">✕</button>
                                        </div>
                                        <strong class="chk-line-total">Rp {{ number_format($itemLineTotal, 0, ',', '.') }}</strong>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- TAMBAH KIT / KOMPONEN LAIN --}}
                        <div class="chk-add-box">
                            <div class="chk-add-head">
                                <strong>+ Tambah Kit atau Komponen Lainnya</strong>
                                <span>Pilih dari katalog database untuk digabung dalam 1 kali pengambilan loker</span>
                            </div>

                            <div class="chk-add-row">
                                <select id="catalogAddSelect" class="chk-add-select">
                                    <option value="">-- Pilih Kit atau Komponen dari Katalog --</option>
                                    @if($allKitsDb->count() > 0)
                                        <optgroup label="PAKET BUNDLE KIT IOT">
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
                                        <optgroup label="KOMPONEN &amp; SENSOR SATUAN">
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

                                <input type="number" id="catalogAddQty" value="1" min="1" max="50" class="chk-add-qty" title="Jumlah unit">

                                <button type="button" class="chk-add-btn" onclick="(function(){
                                    const sel = document.getElementById('catalogAddSelect');
                                    const opt = sel.options[sel.selectedIndex];
                                    if(!opt || !opt.value){ window.swToast('Pilih kit atau komponen terlebih dahulu!', 'warning'); return; }
                                    const qty = Math.max(1, parseInt(document.getElementById('catalogAddQty').value||'1',10));
                                    const price = parseFloat(opt.dataset.price||'0');
                                    const stock = parseInt(opt.dataset.stock||'10',10);
                                    const cont = document.getElementById('checkoutItemsContainer');
                                    let row = cont.querySelector('[data-uid=\''+opt.value+'\']');
                                    if(row){
                                        const h = row.querySelector('.item-qty-hidden');
                                        const nq = Math.min(stock, parseInt(h.value||'1',10) + qty);
                                        h.value = nq;
                                        row.querySelector('.chk-qty-val').textContent = nq;
                                        row.querySelector('.chk-line-total').textContent = 'Rp ' + (price*nq).toLocaleString('id-ID');
                                    } else {
                                        const idx = cont.querySelectorAll('.chk-item-row').length;
                                        const fq = Math.min(stock, qty);
                                        const div = document.createElement('div');
                                        div.className = 'chk-item-row';
                                        div.dataset.uid = opt.value;
                                        div.dataset.price = price;
                                        div.dataset.stock = stock;
                                        div.innerHTML = '<input type=\'hidden\' name=\'items['+idx+'][id]\' class=\'item-id-hidden\' value=\''+opt.dataset.id+'\'>'
                                            + '<input type=\'hidden\' name=\'items['+idx+'][type]\' class=\'item-type-hidden\' value=\''+opt.dataset.type+'\'>'
                                            + '<input type=\'hidden\' name=\'items['+idx+'][qty]\' class=\'item-qty-hidden\' value=\''+fq+'\'>'
                                            + '<div class=\'chk-item-thumb\'><div class=\'chk-thumb-fallback\' style=\'display:flex;\'>'+opt.dataset.sku+'</div></div>'
                                            + '<div><div class=\'chk-item-title\'><strong>'+opt.dataset.name+'</strong><span class=\'chk-sku-tag\'>'+opt.dataset.sku+'</span></div>'
                                            + '<p class=\'chk-item-spec\'>'+(opt.dataset.spec||'Modul IoT teruji lab')+'</p>'
                                            + '<div class=\'chk-item-meta\'><span>'+opt.dataset.locker+'</span><span>•</span><span class=\'text-blue\'>Harga Satuan: Rp '+price.toLocaleString('id-ID')+'</span></div></div>'
                                            + '<div class=\'chk-item-right\'><div class=\'chk-item-controls\'><div class=\'chk-stepper\'>'
                                            + '<button type=\'button\' class=\'chk-step-btn\' onclick=\'const r=this.closest(\x22.chk-item-row\x22),h=r.querySelector(\x22.item-qty-hidden\x22),v=Math.max(1,parseInt(h.value)-1);h.value=v;r.querySelector(\x22.chk-qty-val\x22).textContent=v;r.querySelector(\x22.chk-line-total\x22).textContent=\x22Rp \x22+(parseFloat(r.dataset.price)*v).toLocaleString(\x22id-ID\x22);window.recalcNow();\'>−</button>'
                                            + '<span class=\'chk-qty-val\'>'+fq+'</span>'
                                            + '<button type=\'button\' class=\'chk-step-btn\' onclick=\'const r=this.closest(\x22.chk-item-row\x22),h=r.querySelector(\x22.item-qty-hidden\x22),v=Math.min(parseInt(r.dataset.stock),parseInt(h.value)+1);h.value=v;r.querySelector(\x22.chk-qty-val\x22).textContent=v;r.querySelector(\x22.chk-line-total\x22).textContent=\x22Rp \x22+(parseFloat(r.dataset.price)*v).toLocaleString(\x22id-ID\x22);window.recalcNow();\'>+</button>'
                                            + '</div><button type=\'button\' class=\'chk-remove-btn\' onclick=\'if(document.querySelectorAll(\x22.chk-item-row\x22).length>1){this.closest(\x22.chk-item-row\x22).remove();window.recalcNow();}\'>✕</button></div>'
                                            + '<strong class=\'chk-line-total\'>Rp '+(price*fq).toLocaleString('id-ID')+'</strong></div>';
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
                    <section class="chk-card">
                        <div class="chk-card-head">
                            <div class="chk-step-title">
                                <span class="chk-step-num">4</span>
                                <div>
                                    <h2>Pilihan Kanal Pembayaran Digital</h2>
                                    <p>Klik salah satu metode pembayaran yang tersedia untuk transaksi</p>
                                </div>
                            </div>
                            <span class="chk-badge-blue">QRIS Meldapay</span>
                        </div>

                        <div class="chk-pay-list" id="paymentChannelsContainer">
                            <div role="button" tabindex="0" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();this.click();}"
                                 class="chk-pay-card active" data-value="qris"
                                 onclick="document.querySelectorAll('#paymentChannelsContainer .chk-pay-card').forEach(c=>c.classList.remove('active')); this.classList.add('active'); document.getElementById('selectedPaymentMethod').value='qris';">
                                <div class="chk-radio-dot"></div>
                                <div class="chk-pay-info">
                                    <div class="chk-pay-name">
                                        <strong>QRIS &amp; Dompet Digital Nasional (Umum &amp; Mahasiswa)</strong>
                                        <span class="chk-tag-green">✓ Verifikasi Otomatis</span>
                                    </div>
                                    <span>GoPay, ShopeePay, Dana, OVO, BCA Mobile, Mandiri Livin', BRI, BNI</span>
                                    <small>Biaya dan total akhir ditampilkan pada invoice Meldapay.</small>
                                </div>
                                <div class="chk-pay-ico" aria-hidden="true">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><path d="M14 14h3v3h-3zM18 18h3v3h-3z"/></svg>
                                </div>
                            </div>

                            <div role="button" tabindex="0" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();this.click();}"
                                 class="chk-pay-card" data-value="cod"
                                 onclick="document.querySelectorAll('#paymentChannelsContainer .chk-pay-card').forEach(c=>c.classList.remove('active')); this.classList.add('active'); document.getElementById('selectedPaymentMethod').value='cod';">
                                <div class="chk-radio-dot"></div>
                                <div class="chk-pay-info">
                                    <div class="chk-pay-name">
                                        <strong>Simulasi bayar di meja petugas</strong>
                                        <span class="chk-tag-slate">On-Site Lab</span>
                                    </div>
                                    <span>Metode demo untuk menguji alur pengambilan.</span>
                                    <small style="color:#64748B;">Jam Operasional 08.00 – 16.30 WIB</small>
                                </div>
                                <div class="chk-pay-ico" aria-hidden="true">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- CATATAN PENGAMBILAN & PERSETUJUAN --}}
                    <section class="chk-card">
                        <div class="chk-notes-head">
                            <label for="pickupNotes">Catatan Pengambilan / Instruksi Khusus (Opsional)</label>
                            <span>Maks. 200 karakter</span>
                        </div>
                        <textarea name="notes" id="pickupNotes" rows="2" maxlength="200" class="chk-textarea" placeholder="Contoh: Mohon siapkan header pin terpisah, pengambilan jam 14.00 WIB...">{{ old('notes') }}</textarea>

                        <label class="chk-agree-box">
                            <input type="checkbox" name="agree_terms" required checked>
                            <span>
                                Saya memahami bahwa pengambilan komponen di <strong>Smart Locker Lab</strong> diverifikasi menggunakan <strong>QR petugas lab</strong> dan bukti transaksi aktif selama <strong>24 jam</strong> setelah konfirmasi.
                            </span>
                        </label>
                    </section>
                </div>

                {{-- KOLOM KANAN: RINGKASAN BIAYA --}}
                <aside class="chk-sidebar">
                    <div class="chk-summary-card">
                        <div class="chk-sum-head">
                            <h3>
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#7DD3FC" stroke-width="2.2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                                <span>Ringkasan Biaya</span>
                            </h3>
                            <span class="chk-ppn-badge">PPN 0% (Lab)</span>
                        </div>

                        <div class="chk-sum-body">
                            <div class="chk-sum-rows">
                                <div class="chk-sum-row">
                                    <span id="summaryItemCountLabel">Subtotal Produk ({{ $checkoutItems->sum(fn($i) => max(1, (int)($i['qty'] ?? 1))) }} Unit)</span>
                                    <strong id="summarySubtotalText">Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
                                </div>
                                <div class="chk-sum-row">
                                    <span>Biaya Layanan Smart Locker</span>
                                    <strong class="text-emerald">GRATIS</strong>
                                </div>
                                <div class="chk-sum-row" id="discountRow" style="{{ $studentDiscount > 0 ? '' : 'display:none;' }}">
                                    <span>Potongan Voucher</span>
                                    <strong class="text-emerald" id="summaryDiscountText">-Rp {{ number_format($studentDiscount, 0, ',', '.') }}</strong>
                                </div>
                            </div>

                            <div class="chk-voucher-wrap">
                                <div class="chk-voucher-row">
                                    <input type="text" id="voucherCodeInput" placeholder="Kode promo (coba: IOTLAB10)...">
                                    <button type="button" class="chk-voucher-btn"
                                            onclick="const code=document.getElementById('voucherCodeInput').value.trim().toUpperCase(), fb=document.getElementById('voucherFeedback'), dRow=document.getElementById('discountRow'), dTxt=document.getElementById('summaryDiscountText'), dInp=document.getElementById('inputDiscountAmount'); document.getElementById('appliedVoucher').value = ''; if(!code){dInp.value=0;dRow.style.display='none';window.recalcNow();fb.textContent='Masukkan kode voucher terlebih dahulu.';fb.style.color='#dc2626';return;} if(code==='IOTLAB10'||code==='MAHASISWA'){document.getElementById('appliedVoucher').value=code;dInp.value=10000;dRow.style.display='flex';dTxt.textContent='-Rp 10.000';fb.textContent='✓ Kode '+code+' diterapkan (-Rp 10.000).';fb.style.color='#059669';}else{dInp.value=0;dRow.style.display='none';fb.textContent='Kode voucher tidak dikenal.';fb.style.color='#1d4ed8';} window.recalcNow();">
                                        Terapkan
                                    </button>
                                </div>
                                <small id="voucherFeedback" class="chk-voucher-msg"></small>
                            </div>

                            <div class="chk-total-box">
                                <span class="chk-total-lbl">TOTAL PEMBAYARAN</span>
                                <div class="chk-total-amount" id="grandTotalText">
                                    Rp {{ number_format($grandTotal, 0, ',', '.') }}
                                </div>
                            </div>

                            <button type="submit" class="chk-pay-submit" id="btnSubmitCheckout" @disabled($checkoutItems->isEmpty())>
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                <span>Bayar &amp; Konfirmasi Pengambilan</span>
                            </button>

                            <div class="chk-proc-box">
                                <strong>Prosedur Pengambilan Mandiri:</strong>
                                <ol>
                                    <li>Periksa subtotal pesanan <strong id="procedureAmountText" style="display:inline;">Rp {{ number_format($grandTotal, 0, ',', '.') }}</strong>.</li>
                                    <li>Untuk QRIS, bayar sesuai total akhir pada invoice Meldapay.</li>
                                    <li>Pantau status pesanan di riwayat transaksi sebelum mengambil komponen.</li>
                                </ol>
                            </div>

                            <ul class="chk-sec-notes">
                                <li>✓ Enkripsi Transaksi Terverifikasi</li>
                                <li>✓ Garansi Komponen 100% Teruji Lab</li>
                                <li>✓ Terbuka untuk Mahasiswa &amp; Umum</li>
                            </ul>
                        </div>
                    </div>

                    <div class="chk-help-card">
                        <div>
                            <strong>Butuh bantuan loker?</strong>
                            <span>Tanya stok atau wiring via Asisten AI</span>
                        </div>
                        <a href="{{ $aiHelpUrl }}" class="chk-help-btn">Tanya AI</a>
                    </div>
                </aside>
            </div>
        </form>
    </div>
</div>
@endsection