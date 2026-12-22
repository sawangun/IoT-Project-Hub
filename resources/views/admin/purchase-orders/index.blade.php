@extends('layouts.admin')
@section('title', 'Pesanan Pembelian')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin-borrowings.css') }}">
@endpush
@section('content')
<div class="br-page">
 <div class="br-heading"><div><span class="br-eyebrow">MANAJEMEN TRANSAKSI</span><h1 class="h3 mb-1">Pesanan Kit & Komponen</h1><p class="text-muted mb-0">Pesanan pengiriman diteruskan otomatis ke grup Telegram setelah pembayaran lunas.</p></div></div>
 @if(session('success'))<div class="br-alert">{{ session('success') }}</div>@endif
 @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
 <div class="br-table-section"><div class="br-table-wrap"><table class="br-table"><thead><tr><th>No. Pesanan</th><th>Pemesan</th><th>Item</th><th>Jumlah</th><th>Total</th><th>Metode</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
 @forelse($orders as $order)
 <tr><td>#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}<br><small class="text-muted">{{ \Illuminate\Support\Carbon::parse($order->created_at)->format('d/m/Y H:i') }}</small></td><td>{{ $order->customer_name }}<br><small>{{ $order->customer_email }}</small></td><td>{{ $order->item_name }}<br>@php($pickup = json_decode($order->pickup_details ?? 'null', true))
 @if(isset($order->delivery))
 <details><summary>Pengiriman CNC</summary>
 <small>Pemesan {{ $order->delivery['name'] }} · {{ $order->delivery['type'] }}</small>
 <small>{{ $order->delivery['address']['recipient'] }} · {{ $order->delivery['address']['phone'] }}</small>
 <small>{{ $order->destination }}</small><small>{{ $order->delivery['notes'] }}</small>
 </details>
 @elseif($pickup)
 <small>{{ $pickup['method'] === 'smart_locker' ? 'Preferensi loker '.$pickup['locker'] : 'Meja pelayanan lab' }}</small>
 <small>{{ $pickup['name'] }} · {{ $pickup['phone'] }}</small>
 @if($pickup['notes'])<small>{{ $pickup['notes'] }}</small>@endif
 @endif</td><td>{{ $order->quantity }}</td><td>Rp{{ number_format((float)$order->total, 0, ',', '.') }}</td><td>{{ strtoupper(str_replace('_', ' ', $order->payment_method)) }}<br><small class="text-muted">{{ $order->meldapay_status === 'paid' ? 'Lunas via Meldapay' : ($order->status === 'paid' ? 'Lunas (simulasi)' : 'Transaksi Supabase') }}</small></td><td><span class="br-state">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</span>
 @if(isset($order->delivery))
 <small class="d-block text-muted mt-1">Telegram: {{ $order->telegram_notification_status === 'sent' ? 'Terkirim ke grup' : ($order->telegram_notification_status === 'failed' ? 'Menunggu kirim ulang' : ($order->telegram_notification_status === 'sending' ? 'Sedang dikirim' : 'Menunggu notifikasi')) }}</small>
 @endif
 </td><td>
 @if(isset($order->delivery))
 @if($order->meldapay_status === 'paid' && $order->telegram_notification_status === 'sent' && in_array($order->status,['paid','processing','shipped'],true))
 <small>Perbarui status melalui tombol pada pesan pesanan di grup Telegram.</small>
 @elseif($order->meldapay_status !== 'paid')
 <small class="text-muted">Menunggu pembayaran terverifikasi.</small>
 @elseif($order->telegram_notification_status === 'failed')
 <small class="text-muted">Notifikasi gagal; sistem akan mencoba kembali.</small>
 @else
 <small class="text-muted">Pesanan {{ str_replace('_', ' ', $order->status) }}.</small>
 @endif
 @elseif(in_array($order->status, ['paid','processing','ready_pickup'], true))
 <form method="POST" action="{{ route('admin.purchase-orders.status', $order->id) }}" class="br-actions">@csrf @method('PATCH')<select name="status" class="form-select form-select-sm"><option value="processing" @selected($order->status==='processing')>Diproses</option><option value="ready_pickup">Siap diambil</option><option value="completed">Selesai</option><option value="cancelled">Dibatalkan</option></select><button class="br-filter-button" type="submit">Simpan</button></form>
 @else <span class="text-muted small">—</span> @endif
 </td></tr>
 @empty <tr><td colspan="8" class="text-center text-muted py-4">Belum ada pesanan pembelian.</td></tr>@endforelse
 </tbody></table></div></div>
</div>
@endsection
