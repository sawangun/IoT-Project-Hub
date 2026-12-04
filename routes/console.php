<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\DB;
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

\Illuminate\Support\Facades\Schedule::command('meldapay:sync')->everyMinute()->withoutOverlapping(60);
