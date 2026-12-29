<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/** Perantara data wilayah Indonesia (provinsi → kota → kecamatan → desa), di-cache di server. */
class WilayahController extends Controller
{
    public function __invoke(string $level, ?string $code = null)
    {
        abort_if($level !== 'provinces' && ! $code, 404);
        $key = "wilayah.$level." . ($code ?? 'all');
        $rows = Cache::get($key);

        if (! $rows) {
            $base = rtrim((string) config('services.wilayah_url'), '/');
            $url = $level === 'provinces' ? "$base/provinces.json" : "$base/$level/$code.json";
            try {
                $response = Http::timeout(10)->retry(2, 300)->get($url)->throw();
            } catch (\Throwable $e) {
                report($e);

                return response()->json(['message' => 'Data wilayah belum bisa dimuat. Coba lagi.'], 502);
            }
            $rows = collect($response->json())->map(fn ($r) => [
                'code' => (string) $r['id'],
                'name' => preg_replace(['/^Dki /', '/^Di /'], ['DKI ', 'DI '], mb_convert_case($r['name'], MB_CASE_TITLE)),
            ])->sortBy('name')->values()->all();
            if (! $rows) return response()->json(['message' => 'Data wilayah kosong.'], 502);
            Cache::put($key, $rows, now()->addDays(30));
        }

        return response()->json($rows)->header('Cache-Control', 'private, max-age=86400');
    }
}
