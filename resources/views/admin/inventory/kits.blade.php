@extends('layouts.admin')
@section('title','Kits & Components Management | Sawangun IoT Hub')
@push('styles')<link rel="stylesheet" href="{{ asset('css/admin-inventory.css') }}?v=1">@endpush
@section('content')
<div class="inv-page"><div class="inv-breadcrumb">Admin Panel <b>/</b> <strong>Kits & Components</strong></div>@if(session('success'))<div class="inv-alert">✓ {{ session('success') }}</div>@endif
<section class="inv-heading"><div><p class="inv-eyebrow">INVENTORY / LAB HARDWARE</p><h1>Katalog Kit &amp; Komponen IoT Lab</h1><p>Kelola paket kit, sensor, dan komponen yang digunakan untuk proyek IoT.</p></div><div class="inv-heading-actions"><a class="inv-btn secondary" href="{{ route('admin.inventory.component-create') }}">＋ Tambah Komponen</a><a class="inv-btn primary" href="{{ route('admin.inventory.kit-create') }}">＋ Buat Paket Kit</a></div></section>
<section class="inv-stats"><article><span>Total paket kit</span><strong>{{ $all->count() }}</strong><small>Jenis paket terdaftar</small></article><article><span>Total komponen</span><strong>{{ $components->count() }}</strong><small>Jenis komponen & sensor</small></article><article><span>Stok kit tersedia</span><strong>{{ $all->sum('quantity') }}</strong><small class="green">Unit paket</small></article><article><span>Stok komponen rendah</span><strong>{{ $components->where('condition','low')->count() }}</strong><small class="red">Perlu restock</small></article></section>
<section class="inv-panel"><div class="inv-panel-head"><div><h2>Kit Riset Paketan Unggulan</h2><p>Ringkasan paket yang tersedia untuk kebutuhan praktikum dan peminjaman.</p></div><span class="inv-chip">{{ $kits->count() }} paket ditampilkan</span></div><form class="inv-filters" method="GET"><input name="q" value="{{ $q }}" placeholder="Cari nama kit, kode, komponen..."><select name="category"><option value="">Semua kategori</option>@foreach($all->pluck('category')->unique() as $cat)<option value="{{ $cat }}" @selected($category===$cat)>{{ $cat }}</option>@endforeach</select><button class="inv-btn secondary">Filter</button>@if($q||$category)<a class="inv-btn quiet" href="{{ route('admin.inventory.kits') }}">Reset</a>@endif</form>
<div class="sw-kits">
    @forelse($kits as $kit)
        <article>
            <div class="sw-kit-cover"><small>{{ $kit['category'] }}</small><strong>{{ $kit['code'] }}</strong></div>
            <div class="sw-kit-copy">
                <h3>{{ $kit['name'] }}</h3>
                <p>{{ $kit['description'] }}</p>
                <details><summary>Komponen dalam kit</summary><p>{{ $kit['items'] ?: 'Belum ada komponen.' }}</p></details>
                <div class="sw-line"><b>{{ $kit['quantity'] }} unit</b>
                    <span class="inv-status {{ $kit['status'] }}">{{ $kit['status']==='low'?'Stok rendah':'Tersedia' }}</span>
                </div>
            </div>
        </article>
    @empty
        <p class="inv-empty">Tidak ada paket yang cocok.</p>
    @endforelse
</div>
</section>
<section class="inv-panel"><div class="inv-panel-head"><div><h2>Komponen Eceran, Sensor &amp; Modul Lab</h2><p>Daftar stok, batas minimum, dan lokasi penyimpanan komponen.</p></div><a class="inv-btn primary" href="{{ route('admin.inventory.component-create') }}">＋ Tambah Komponen Baru</a></div><div class="inv-table-wrap"><table class="inv-table"><thead><tr><th>KOMPONEN</th><th>KATEGORI</th><th>LOKASI</th><th>STOK</th><th>STATUS</th></tr></thead><tbody>@foreach($components as $component)<tr><td><strong>{{ $component['name'] }}</strong><small>{{ $component['code'] }}</small></td><td>{{ $component['category'] }}</td><td>{{ $component['location'] }}</td><td><b>{{ $component['stock'] }}</b> {{ $component['unit'] }}<small>Minimum {{ $component['minimum'] }}</small></td><td><span class="inv-status {{ $component['condition'] }}">{{ $component['condition']==='low'?'Stok rendah':'Tersedia' }}</span></td></tr>@endforeach</tbody></table></div><p class="inv-note">Data inventaris dibaca dan disimpan langsung pada database Supabase.</p></section></div>
@endsection
