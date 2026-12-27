<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class TelegramOrderBot
{
    public function notifyPaidOrder(int $orderId): bool
    {
        $claimed = DB::table('orders')->where('id', $orderId)
            ->whereIn('status', ['paid', 'processing', 'shipped', 'completed'])
            ->where(function ($q) {
                $q->whereIn('telegram_notification_status', ['pending', 'failed'])
                    ->orWhere(function ($stale) {
                        $stale->where('telegram_notification_status', 'sending')
                            ->where('telegram_last_attempt_at', '<', now()->subMinutes(5));
                    });
            })->update([
                'telegram_notification_status' => 'sending',
                'telegram_last_attempt_at' => now(),
                'telegram_notification_error' => null,
                'updated_at' => now(),
            ]);

        if ($claimed !== 1) return false;

        try {
            $chatId = trim((string) config('services.telegram.order_chat_id'));
            if ($chatId === '') throw new RuntimeException('TELEGRAM_ORDER_CHAT_ID belum dikonfigurasi.');
            $order = $this->loadOrder($orderId);
            if (!$order) throw new RuntimeException('Data pesanan tidak ditemukan.');

            if (($order->delivery_info['method'] ?? '') !== 'delivery') {
                DB::table('orders')->where('id', $orderId)->update([
                    'telegram_notification_status' => 'skipped',
                    'telegram_notification_error' => 'Bukan pesanan pengiriman.',
                    'updated_at' => now(),
                ]);
                return false;
            }

            $result = $this->api('sendMessage', [
                'chat_id' => $chatId,
                'text' => $this->renderMessage($order),
                'parse_mode' => 'HTML',
                'disable_web_page_preview' => true,
                'reply_markup' => $this->keyboard((string) $order->status, $orderId),
            ]);
            if (empty($result['message_id'])) throw new RuntimeException('Telegram tidak mengembalikan message_id.');

            DB::table('orders')->where('id', $orderId)->update([
                'telegram_notification_status' => 'sent',
                'telegram_chat_id' => $chatId,
                'telegram_message_id' => (int) $result['message_id'],
                'telegram_notified_at' => now(),
                'telegram_notification_error' => null,
                'updated_at' => now(),
            ]);
            return true;
        } catch (Throwable $e) {
            DB::table('orders')->where('id', $orderId)->update([
                'telegram_notification_status' => 'failed',
                'telegram_notification_error' => mb_substr($e->getMessage(), 0, 1000),
                'updated_at' => now(),
            ]);
            Log::warning('Telegram order notification failed.', ['order_id' => $orderId, 'error' => $e->getMessage()]);
            return false;
        }
    }

    public function handleCallback(array $callback): void
    {
        $callbackId = (string) ($callback['id'] ?? '');
        $answer = 'Permintaan tidak dapat diproses.';
        $alert = true;

        try {
            $allowed = array_filter(array_map('trim', explode(',', (string) config('services.telegram.allowed_user_ids', ''))));
            $actor = (string) ($callback['from']['id'] ?? '');
            if ($actor === '' || !in_array($actor, $allowed, true)) {
                throw new RuntimeException('Akun Telegram tidak diizinkan mengubah status.');
            }

            $message = $callback['message'] ?? [];
            $chatId = (string) ($message['chat']['id'] ?? '');
            $messageId = (int) ($message['message_id'] ?? 0);
            if ($chatId === '' || $chatId !== (string) config('services.telegram.order_chat_id') || $messageId < 1) {
                throw new RuntimeException('Tombol bukan berasal dari pesan grup order yang sah.');
            }

            if (!preg_match('/^iot:(processing|shipped|completed):([1-9][0-9]*)$/D', (string) ($callback['data'] ?? ''), $m)) {
                throw new RuntimeException('Tombol status tidak valid.');
            }
            $next = $m[1];
            $orderId = (int) $m[2];
            $previous = ['processing' => 'paid', 'shipped' => 'processing', 'completed' => 'shipped'][$next];

            $changed = DB::table('orders')->where('id', $orderId)->where('status', $previous)
                ->where('meldapay_status', 'paid')->where('telegram_notification_status', 'sent')
                ->where('telegram_chat_id', $chatId)->where('telegram_message_id', $messageId)
                ->update(['status' => $next, 'updated_at' => now()]);
            if ($changed !== 1) throw new RuntimeException('Status sudah berubah atau tombol sudah digunakan.');

            $order = $this->loadOrder($orderId);
            if (!$order) throw new RuntimeException('Pesanan tidak ditemukan.');
            $this->api('editMessageText', [
                'chat_id' => $chatId, 'message_id' => $messageId,
                'text' => $this->renderMessage($order), 'parse_mode' => 'HTML',
                'disable_web_page_preview' => true,
                'reply_markup' => $this->keyboard((string) $order->status, $orderId),
            ]);
            $answer = 'Status pesanan #'.$orderId.' diperbarui: '.$this->label($next).'.';
            $alert = false;
        } catch (Throwable $e) {
            Log::notice('Telegram order callback rejected/failed.', ['callback_id' => $callbackId, 'error' => $e->getMessage()]);
            $answer = $e->getMessage();
        }

        if ($callbackId !== '') {
            try {
                $this->api('answerCallbackQuery', [
                    'callback_query_id' => $callbackId, 'text' => mb_substr($answer, 0, 190), 'show_alert' => $alert,
                ]);
            } catch (Throwable $e) {
                Log::notice('Unable to answer Telegram callback.', ['error' => $e->getMessage()]);
            }
        }
    }

    private function loadOrder(int $id): ?object
    {
        $o = DB::table('orders as o')->join('profiles as p', 'p.id', '=', 'o.user_id')
            ->where('o.id', $id)->select('o.*', 'p.name as profile_name')->first();
        if (!$o) return null;

        $pickup = json_decode($o->pickup_details ?? 'null', true) ?: [];
        $details = isset($pickup['details']) && is_string($pickup['details']) ? decrypt($pickup['details']) : [];
        $o->delivery_info = ['method' => $pickup['method'] ?? null] + $details;
        $o->items = DB::table('order_items as oi')
            ->leftJoin('kits as k', 'k.id', '=', 'oi.kit_id')
            ->leftJoin('components as c', 'c.id', '=', 'oi.component_id')
            ->where('oi.order_id', $id)
            ->select('oi.qty', 'oi.unit_price', DB::raw("coalesce(k.name, c.name, 'Item') as item_name"))
            ->orderBy('oi.id')->get();
        return $o;
    }

    private function renderMessage(object $o): string
    {
        $i = $o->delivery_info;
        $a = $i['address'] ?? [];
        $e = static fn ($v) => htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $name = $e($i['name'] ?? $o->profile_name);
        $phone = $e($a['phone'] ?? '-');
        $address = implode(', ', array_filter([
            $a['street'] ?? null, $a['village'] ?? null, $a['district'] ?? null, $a['city'] ?? null, $a['province'] ?? null, $a['postal'] ?? null,
        ], fn ($v) => trim((string) $v) !== ''));

        $lines = [
            '<b>🛒 PESANAN IOT PROJECT HUB</b>',
            '<b>ID Pesanan: #'.str_pad((string) $o->id, 6, '0', STR_PAD_LEFT).'</b>',
            'Pembayaran: <b>LUNAS via QRIS</b>',
            'Status: <b>'.$e($this->label((string) $o->status)).'</b>',
            '', '<b>PEMBELI</b>', 'Nama: '.$name, 'Jenis: '.$e($i['type'] ?? '-'), 'No. HP: '.$phone,
            '', '<b>RINCIAN BARANG</b>',
        ];
        foreach ($o->items as $item) {
            $lines[] = '• '.$e($item->item_name).' × '.(int) $item->qty.' — Rp'.number_format((float) $item->unit_price * (int) $item->qty, 0, ',', '.');
        }
        $lines[] = '';
        $lines[] = '<b>Total barang: Rp'.number_format((float) $o->total, 0, ',', '.').'</b>';
        $lines[] = '';
        $lines[] = '<b>ALAMAT PENGIRIMAN</b>';
        $lines[] = $e($address ?: '-');
        $lines[] = 'Penerima: '.$name;
        $lines[] = 'Telepon: '.$phone;
        $lines[] = 'Catatan: '.$e($i['notes'] ?? '-');
        $lines[] = '';
        $lines[] = 'Perbarui progres melalui tombol berikut.';
        return mb_substr(implode("\n", $lines), 0, 3900);
    }

    private function label(string $status): string
    {
        return [
            'paid' => 'Lunas — menunggu dikemas', 'processing' => 'Sedang dikemas',
            'shipped' => 'Dalam pengiriman', 'completed' => 'Selesai',
        ][$status] ?? ucfirst(str_replace('_', ' ', $status));
    }

    private function keyboard(string $status, int $id): array
    {
        $next = [
            'paid' => ['processing', '📦 Mulai dikemas'],
            'processing' => ['shipped', '🚚 Tandai dikirim'],
            'shipped' => ['completed', '✅ Tandai selesai'],
        ][$status] ?? null;
        return ['inline_keyboard' => $next ? [[[
            'text' => $next[1], 'callback_data' => 'iot:'.$next[0].':'.$id,
        ]]] : []];
    }

    private function api(string $method, array $payload): array
    {
        $token = trim((string) config('services.telegram.bot_token'));
        if ($token === '') throw new RuntimeException('TELEGRAM_BOT_TOKEN belum dikonfigurasi.');
        $r = Http::acceptJson()->asJson()->connectTimeout(3)->timeout(12)
            ->post('https://api.telegram.org/bot'.$token.'/'.$method, $payload);
        $data = $r->json();
        if (!$r->successful() || !is_array($data) || ($data['ok'] ?? false) !== true) {
            throw new RuntimeException(is_array($data) ? (string) ($data['description'] ?? 'Telegram API error.') : 'Respons Telegram tidak valid.');
        }
        return is_array($data['result'] ?? null) ? $data['result'] : [];
    }
}
