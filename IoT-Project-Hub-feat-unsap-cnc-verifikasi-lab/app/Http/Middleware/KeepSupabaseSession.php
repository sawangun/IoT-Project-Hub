<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Http;
use Throwable;

/** Memperpanjang sesi Supabase; memulihkannya dari cookie "Ingat saya". */
class KeepSupabaseSession
{
    public const COOKIE = 'hub_remember';
    public const MINUTES = 60 * 24 * 30;

    public function handle(Request $request, Closure $next)
    {
        $remembered = $request->cookie(self::COOKIE);
        $refresh = $request->session()->get('supabase_refresh_token') ?: $remembered;

        if ($refresh && $this->expired($request->session()->get('supabase_access_token'))) {
            $this->refresh($request, $refresh, (bool) $remembered);
        }

        return $next($request);
    }

    private function expired(?string $token): bool
    {
        $payload = json_decode(base64_decode(strtr(explode('.', (string) $token)[1] ?? '', '-_', '+/')), true);

        return ($payload['exp'] ?? 0) < time() + 60;
    }

    private function refresh(Request $request, string $refresh, bool $remember): void
    {
        $url = rtrim((string) config('services.supabase.url'), '/');
        $key = (string) config('services.supabase.key');

        try {
            $response = Http::withHeaders(['apikey' => $key])->timeout(10)
                ->post($url . '/auth/v1/token?grant_type=refresh_token', ['refresh_token' => $refresh]);

            if (in_array($response->status(), [400, 401, 403], true)) {
                Cookie::queue(Cookie::forget(self::COOKIE));
                $request->session()->forget(['supabase_access_token', 'supabase_refresh_token']);
                return;
            }
            if (! $response->successful()) {
                return;
            }

            $auth = $response->json();
            $profile = Http::withHeaders(['apikey' => $key, 'Authorization' => 'Bearer ' . $auth['access_token']])
                ->timeout(10)
                ->get($url . '/rest/v1/profiles', ['id' => 'eq.' . $auth['user']['id'], 'select' => '*', 'limit' => 1]);

            $request->session()->put([
                'supabase_access_token' => $auth['access_token'],
                'supabase_refresh_token' => $auth['refresh_token'],
                'supabase_user_id' => $auth['user']['id'],
            ]);
            if ($remember) {
                Cookie::queue(self::COOKIE, $auth['refresh_token'], self::MINUTES);
            }
            if ($profile->successful() && ! empty($profile->json()[0])) {
                Auth::login(new User($profile->json()[0]));
            }
        } catch (Throwable $e) {
            report($e); // Gangguan jaringan: cookie dipertahankan.
        }
    }
}
