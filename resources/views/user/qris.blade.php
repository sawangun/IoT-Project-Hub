@extends('layouts.app')
@section('title','Pembayaran QRIS | IoT Project Hub')
@section('content')
<section class="portal-container qris-page">
    <a href="{{ route('user.history') }}">Riwayat transaksi</a>
    <article class="checkout-panel qris-panel">
        <span class="portal-kicker">PESANAN #{{ $purchase->id }}</span>
        <h1>Pembayaran QRIS</h1>
        <p>{{ $purchase->item_name }} · {{ $purchase->quantity }} unit</p>
        @if($errors->any())<p role="alert">{{ $errors->first() }}</p>@endif
        <p>Subtotal barang <strong>Rp{{ number_format($purchase->total, 0, ',', '.') }}</strong></p>
        @if($purchase->meldapay_id)
            <p>Biaya Meldapay Rp{{ number_format($purchase->meldapay_fee, 0, ',', '.') }}</p>
            <h2>Total bayar Rp{{ number_format($purchase->meldapay_total, 0, ',', '.') }}</h2>
        @endif
        @if($purchase->status === 'pending')
            @if($purchase->meldapay_id)
                <p>Menunggu pembayaran · Invoice {{ $purchase->meldapay_id }}</p>
                <img src="{{ $purchase->meldapay_qr }}" alt="QRIS untuk pesanan {{ $purchase->id }}" width="260" style="max-width:100%;height:auto">
                <p>Berlaku sampai {{ $purchase->meldapay_expiry }}</p>
                <p><a href="{{ $purchase->meldapay_link }}" target="_blank" rel="noopener noreferrer">Buka halaman pembayaran Meldapay</a></p>
            @endif
            <form method="post" action="{{ route('checkout.payment.check', $purchase->id) }}" id="qris-check">
                @csrf
                <button class="portal-btn">{{ $purchase->meldapay_id ? 'Cek status pembayaran' : 'Buat invoice QRIS' }}</button>
            </form>
            @if($purchase->meldapay_id && !$errors->any())
                <script>setTimeout(() => { if (!document.hidden) document.getElementById('qris-check').requestSubmit(); }, 20000);</script>
            @endif
        @elseif(in_array($purchase->meldapay_status, ['expired','cancelled'], true))
            <p>{{ $purchase->meldapay_status === 'expired' ? 'Invoice kedaluwarsa.' : 'Invoice dibatalkan.' }} Buat pesanan baru jika masih ingin membeli.</p>
        @else
            <p>{{ $purchase->meldapay_status === 'paid' ? 'Pembayaran diterima Meldapay.' : 'Pesanan terdahulu.' }} Status pesanan <strong>{{ ucfirst(str_replace('_', ' ', $purchase->status)) }}</strong>.</p>
        @endif
        @if($confirmationUrl)
            <a class="portal-btn" href="{{ $confirmationUrl }}" target="_blank" rel="noopener noreferrer">Konfirmasi pembayaran via WhatsApp</a>
            <small>WhatsApp akan membuka pesan berisi rincian pesanan. Tekan Kirim untuk menyampaikannya ke admin.</small>
        @endif
    </article>
</section>
@endsection
