<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class Meldapay
{
    private function request(string $path, array $params): array
    {
        $key = config('services.meldapay.key');
        if (!$key) {
            throw ValidationException::withMessages(['payment' => 'QRIS belum dikonfigurasi oleh pengelola.']);
        }
        try {
            $response = Http::acceptJson()->connectTimeout(3)->timeout(8)
                ->withoutRedirecting()->get('https://meldapay.com/api/'.$path, ['apikey' => $key] + $params);
        } catch (ConnectionException) {
            $response = null;
        }
        if (!$response?->successful() || !is_array($response->json())) {
            throw ValidationException::withMessages(['payment' => 'Meldapay belum dapat dihubungi. Coba kembali sebentar lagi.']);
        }
        return $response->json();
    }

    public function issue(int $orderId, int $amount): void
    {
        $data = $this->request('invoice', ['amount' => $amount]);
        if (($data['success'] ?? false) !== true || !is_string($data['invoice_id'] ?? null)
            || trim($data['invoice_id']) === '' || !$this->matchesAmount($data, $amount)
            || !$this->httpsUrl($data['qris_image'] ?? null) || !$this->httpsUrl($data['payment_link'] ?? null)) {
            throw ValidationException::withMessages(['payment' => 'Meldapay belum memberikan invoice QRIS yang valid.']);
        }
        DB::table('orders')->where('id', $orderId)->update([
            'meldapay_id' => $data['invoice_id'], 'meldapay_status' => 'pending',
            'meldapay_fee' => $data['fee'], 'meldapay_total' => $data['total'],
            'meldapay_qr' => $data['qris_image'], 'meldapay_link' => $data['payment_link'],
            'meldapay_expiry' => $data['expired_at'] ?? null,
        ]);
    }

    private function httpsUrl(mixed $value): bool
    {
        return is_string($value) && filter_var($value, FILTER_VALIDATE_URL)
            && parse_url($value, PHP_URL_SCHEME) === 'https';
    }

    private function matchesAmount(array $data, int $amount): bool
    {
        foreach (['amount', 'fee', 'total'] as $field) {
            if (filter_var($data[$field] ?? null, FILTER_VALIDATE_INT) === false || $data[$field] < 0) {
                return false;
            }
        }
        return (int) $data['amount'] === $amount && $amount + (int) $data['fee'] === (int) $data['total'];
    }

    public function sync(object $order): void
    {
        if ($order->status !== 'pending' || !$order->meldapay_id) {
            return;
        }
        $data = $this->request('invoice/status', ['invoice_id' => $order->meldapay_id]);
        $status = $data['status'] ?? null;
        if (($data['invoice_id'] ?? null) !== $order->meldapay_id
            || !$this->matchesAmount($data, (int) $order->total)
            || (int) $data['total'] !== (int) $order->meldapay_total
            || !in_array($status, ['paid', 'expired', 'cancelled', 'pending'], true)) {
            throw ValidationException::withMessages(['payment' => 'Rincian status belum cocok dengan invoice. Cek kembali nanti.']);
        }
        if ($status !== 'pending') {
            // The existing Supabase cancellation trigger returns reserved stock once.
            $updated = DB::table('orders')->where('id', $order->id)->where('status', 'pending')
                ->where('meldapay_id', $order->meldapay_id)->update([
                    'status' => $status === 'paid' ? 'paid' : 'cancelled',
                    'meldapay_status' => $status, 'updated_at' => now(),
                ]);
            if ($status === 'paid' && $updated > 0) {
                app(TelegramOrderBot::class)->notifyPaidOrder((int) $order->id);
            }
        }
    }
}
