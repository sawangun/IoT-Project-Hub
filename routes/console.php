<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('meldapay:sync', function () {
    $failures = 0;
    DB::table('orders')->where('status', 'pending')->whereNotNull('meldapay_id')
        ->chunkById(100, function ($orders) use (&$failures) {
            foreach ($orders as $order) {
                try {
                    app(\App\Services\Meldapay::class)->sync($order);
                } catch (\Illuminate\Validation\ValidationException $error) {
                    $this->warn("Belum dapat memeriksa pesanan #{$order->id}.");
                    $failures++;
                }
            }
        });
    return $failures ? 1 : 0;
})->purpose('Periksa status invoice QRIS yang masih tertunda');



Artisan::command('telegram:orders:sync', function () {
    if (!config('services.telegram.bot_token') || !config('services.telegram.order_chat_id')) {
        $this->warn('Telegram belum dikonfigurasi. Pesanan menunggu konfigurasi.');
        return 0;
    }
    $bot = app(\App\Services\TelegramOrderBot::class);
    $attempted = 0;
    DB::table('orders')->whereIn('status', ['paid', 'processing', 'shipped', 'completed'])
        ->where(function ($q) {
            $q->whereIn('telegram_notification_status', ['pending', 'failed'])
                ->orWhere(function ($stale) {
                    $stale->where('telegram_notification_status', 'sending')
                        ->where('telegram_last_attempt_at', '<', now()->subMinutes(5));
                });
        })->orderBy('id')->chunkById(50, function ($orders) use ($bot, &$attempted) {
            foreach ($orders as $order) {
                $bot->notifyPaidOrder((int) $order->id);
                $attempted++;
            }
        });
    $this->info("Pesanan Telegram diperiksa: {$attempted}.");
})->purpose('Kirim ulang notifikasi pesanan lunas yang belum terkirim');

Artisan::command('telegram:webhook:set', function () {
    $token = (string) config('services.telegram.bot_token');
    $secret = (string) config('services.telegram.webhook_secret');
    $url = rtrim((string) config('app.url'), '/').'/telegram/webhook';
    if ($token === '' || $secret === '' || !str_starts_with($url, 'https://')) {
        $this->error('Atur TELEGRAM_BOT_TOKEN, TELEGRAM_WEBHOOK_SECRET, dan APP_URL HTTPS.');
        return 1;
    }
    $response = Http::asForm()->acceptJson()->connectTimeout(3)->timeout(12)
        ->post('https://api.telegram.org/bot'.$token.'/setWebhook', [
            'url' => $url, 'secret_token' => $secret,
            'allowed_updates' => json_encode(['callback_query'], JSON_THROW_ON_ERROR),
            'drop_pending_updates' => false,
        ]);
    if (!$response->successful() || ($response->json('ok') ?? false) !== true) {
        $this->error('Gagal memasang webhook: '.($response->json('description') ?? 'Telegram API error.'));
        return 1;
    }
    $this->info('Telegram webhook aktif: '.$url);
    return 0;
})->purpose('Daftarkan endpoint webhook Telegram');

Artisan::command('peminjaman:rapikan', function () {
    $expired = \App\Support\LoanMaintenance::expireTickets();
    $late = \App\Support\LoanMaintenance::markOverdue();
    $this->info("Tiket kedaluwarsa dibatalkan: {$expired}. Ditandai terlambat: {$late}.");
})->purpose('Batalkan tiket QR yang kedaluwarsa dan tandai peminjaman yang terlambat');

\Illuminate\Support\Facades\Schedule::command('meldapay:sync')->everyMinute()->withoutOverlapping(60);
\Illuminate\Support\Facades\Schedule::command('telegram:orders:sync')->everyMinute()->withoutOverlapping(60);
\Illuminate\Support\Facades\Schedule::command('peminjaman:rapikan')->everyTenMinutes()->withoutOverlapping(30);
