<?php

namespace App\Http\Controllers;

use App\Services\TelegramOrderBot;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TelegramWebhookController extends Controller
{
    public function handle(Request $request, TelegramOrderBot $bot): JsonResponse
    {
        $expected = (string) config('services.telegram.webhook_secret');
        $provided = (string) $request->header('X-Telegram-Bot-Api-Secret-Token', '');
        if ($expected === '' || $provided === '' || !hash_equals($expected, $provided)) {
            return response()->json(['ok' => false], 403);
        }
        $callback = $request->input('callback_query');
        if (is_array($callback)) $bot->handleCallback($callback);
        return response()->json(['ok' => true]);
    }
}
