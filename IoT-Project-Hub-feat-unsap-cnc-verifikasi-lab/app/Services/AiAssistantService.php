<?php

namespace App\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class AiAssistantService
{
    public const TAG_OPEN = '[[REKOMENDASI]]';
    public const TAG_CLOSE = '[[/REKOMENDASI]]';

    private const GEMINI_BASE = 'https://generativelanguage.googleapis.com/v1beta/models';
    private const GROQ_BASE = 'https://api.groq.com/openai/v1';

    private const MAX_RECOMMENDATIONS = 4;
    private const MAX_HISTORY_TURNS = 16;
    private const MAX_TURN_CHARS = 6000;

    // Batas khusus Groq (free tier punya TPM ketat).
    private const GROQ_HISTORY_TURNS = 6;
    private const GROQ_TURN_CHARS = 1200;
    private const GROQ_SHRUNK_TURNS = 2;
    private const GROQ_SHRUNK_CHARS = 600;
    private const GROQ_MAX_TOKENS = 1536;

    public function status(): array
    {
        return [
            'gemini_keys' => count($this->geminiKeys()),
            'gemini_model' => (string) config('services.ai.gemini_model', 'gemini-3.8-flash'),
            'groq' => $this->groqKeys() !== [],
            'groq_keys' => count($this->groqKeys()),
            'groq_model' => (string) config('services.ai.groq_model', 'openai/gpt-oss-20b'),
        ];
    }

    /**
     * Gemini (multi-model x multi-key) lalu Groq (multi-model x multi-key).
     * Setiap kegagalan dicatat dan dilewati dengan cooldown singkat, bukan menyerah.
     */
    public function reply(array $history, string $message): array
    {
        $turns = $this->normalizeTurns(array_merge($history, [['role' => 'user', 'content' => $message]]));

        $budget = max(15, (int) config('services.ai.total_budget', 90));
        $begin = microtime(true);
        $problems = [];

        // Pass 1 menghormati cooldown. Jika SEMUA kandidat terlewati karena cooldown
        // (tidak ada satu pun panggilan nyata), pass 2 mengabaikan cooldown sebagai usaha terakhir.
        foreach ([false, true] as $ignoreCooldown) {
            $attempts = 0;

            $result = $this->tryGemini($turns, $begin + $budget * 0.6, $problems, $ignoreCooldown, $attempts)
                ?? $this->tryGroq($turns, $begin + $budget, $problems, $ignoreCooldown, $attempts);

            if ($result !== null) {
                if ($problems !== []) {
                    Log::info('AI assistant: berhasil lewat fallback', [
                        'model_used' => $result['model_used'],
                        'skipped' => $problems,
                    ]);
                }

                return $result;
            }

            if ($attempts > 0 || microtime(true) >= $begin + $budget) {
                break;
            }
        }

        Log::warning('AI assistant: semua penyedia gagal', ['problems' => $problems]);

        throw new RuntimeException('Asisten AI sedang tidak dapat dihubungi. Coba lagi beberapa saat lagi.');
    }

    /** Dipakai `php artisan ai:check`: daftar model aktif + uji panggil singkat per model. */
    public function diagnose(bool $probe = true): array
    {
        Cache::forget('ai_live_gemini');
        Cache::forget('ai_live_groq');

        $out = [];

        $gKeys = $this->geminiKeys();
        $out['gemini'] = ['keys' => count($gKeys), 'live' => [], 'cascade' => [], 'probe' => []];
        if ($gKeys !== []) {
            $out['gemini']['live'] = $this->liveGeminiModels($gKeys);
            $out['gemini']['cascade'] = $this->geminiModels($gKeys);
            if ($probe) {
                foreach ($out['gemini']['cascade'] as $model) {
                    $out['gemini']['probe'][$model] = $this->probeModel($gKeys, fn (string $k) => $this->callGemini(
                        $k, $model, 'Jawab singkat.', [['role' => 'user', 'content' => 'hai']], 20, 256
                    ));
                }
            }
        }

        $rKeys = $this->groqKeys();
        $out['groq'] = ['keys' => count($rKeys), 'live' => [], 'cascade' => [], 'probe' => []];
        if ($rKeys !== []) {
            $out['groq']['live'] = $this->liveGroqModels($rKeys);
            $out['groq']['cascade'] = $this->groqModels($rKeys);
            if ($probe) {
                foreach ($out['groq']['cascade'] as $model) {
                    $out['groq']['probe'][$model] = $this->probeModel($rKeys, fn (string $k) => $this->callGroq(
                        $k, $model, 'Jawab singkat.', [['role' => 'user', 'content' => 'hai']], 20, 256
                    ));
                }
            }
        }

        return $out;
    }

    private function probeModel(array $keys, callable $call): array
    {
        $last = 'tidak ada key';
        foreach ($keys as $i => $key) {
            try {
                $r = $call($key);

                return ['ok' => true, 'detail' => 'key#' . ($i + 1) . ' OK, token: ' . ($r['tokens_used'] ?? '?')];
            } catch (Throwable $e) {
                $last = 'key#' . ($i + 1) . ' ' . (int) $e->getCode() . ' ' . mb_substr($e->getMessage(), 0, 110);
            }
        }

        return ['ok' => false, 'detail' => $last];
    }

    // ------------------------------------------------------------------
    // Gemini
    // ------------------------------------------------------------------

    private function tryGemini(array $turns, float $deadline, array &$problems, bool $ignoreCooldown, int &$attempts): ?array
    {
        $keys = $this->geminiKeys();
        if ($keys === []) {
            $problems[] = 'gemini: GEMINI_API_KEYS kosong';

            return null;
        }

        $system = $this->systemInstruction(false);
        $models = $this->geminiModels($keys);
        $count = count($keys);
        $start = (int) Cache::get('ai_gemini_cursor', 0);

        foreach ($models as $model) {
            for ($i = 0; $i < $count; $i++) {
                if (microtime(true) >= $deadline) {
                    $problems[] = 'gemini: batas waktu';

                    return null;
                }

                $index = ($start + $i) % $count;
                $key = $keys[$index];
                $tag = 'gemini#' . ($index + 1) . '/' . $model;

                if (! $ignoreCooldown && $this->coolingDown('gemini', $key, $model)) {
                    $problems[] = $tag . ': cooldown';
                    continue;
                }

                $attempts++;

                try {
                    $result = $this->callGemini($key, $model, $system, $turns, $this->callTimeout($deadline));
                    Cache::forever('ai_gemini_cursor', ($index + 1) % $count);

                    return $result;
                } catch (Throwable $e) {
                    $status = (int) $e->getCode();
                    $problems[] = $tag . ': ' . $status . ' ' . mb_substr($e->getMessage(), 0, 140);
                    $this->registerFailure('gemini', $key, $model, $status, $e->getMessage(), $this->retryOf($e));

                    // 404 / 5xx = masalah di level model: langsung coba model cadangan berikutnya.
                    if ($status === 404 || $status >= 500) {
                        break;
                    }
                }
            }
        }

        return null;
    }

    /** Model Gemini yang akan dicoba berurutan: utama -> cadangan, disaring dengan daftar model aktif. */
    private function geminiModels(array $keys): array
    {
        $configured = array_values(array_unique(array_merge(
            [(string) config('services.ai.gemini_model', 'gemini-3.8-flash')],
            $this->csv((string) config('services.ai.gemini_fallback_models', ''))
        )));
        $configured = array_values(array_filter($configured, fn ($m) => $m !== ''));

        if ($configured === []) {
            $configured = ['gemini-2.5-flash-lite', 'gemini-2.0-flash-lite'];
        }

        if (! (bool) config('services.ai.discover_models', true)) {
            return $configured;
        }

        $live = $this->liveGeminiModels($keys);
        if ($live === []) {
            return $configured; // gagal ambil daftar: pakai konfigurasi apa adanya
        }

        $valid = array_values(array_filter($configured, fn ($m) => in_array($m, $live, true)));
        if ($valid === []) {
            $valid = $this->autoPickGemini($live);
        }

        return $valid !== [] ? $valid : $configured;
    }

    /** Model Gemini yang mendukung generateContent. Di-cache 1 jam; kegagalan di-cache 60 detik. */
    private function liveGeminiModels(array $keys): array
    {
        $cached = Cache::get('ai_live_gemini');
        if (is_array($cached)) {
            return $cached;
        }
        if (Cache::has('ai_live_gemini_fail')) {
            return [];
        }

        foreach (array_slice($keys, 0, 2) as $key) {
            try {
                $response = Http::withoutVerifying()
                    ->withHeaders(['x-goog-api-key' => $key])
                    ->acceptJson()
                    ->connectTimeout(5)
                    ->timeout(8)
                    ->get(self::GEMINI_BASE, ['pageSize' => 1000]);

                if (! $response->successful()) {
                    continue;
                }

                $names = [];
                foreach ((array) $response->json('models', []) as $m) {
                    if (! is_array($m) || ! in_array('generateContent', (array) ($m['supportedGenerationMethods'] ?? []), true)) {
                        continue;
                    }
                    $names[] = preg_replace('#^models/#', '', (string) ($m['name'] ?? ''));
                }
                $names = array_values(array_filter(array_unique($names)));

                if ($names !== []) {
                    Cache::put('ai_live_gemini', $names, 3600);

                    return $names;
                }
            } catch (Throwable $e) {
                // coba key berikutnya
            }
        }

        Cache::put('ai_live_gemini_fail', 1, 60);

        return [];
    }

    /** Jika semua model konfigurasi tidak valid: pilih flash stabil, varian lite lebih dulu. */
    private function autoPickGemini(array $live): array
    {
        $stable = array_values(array_filter($live, fn ($m) => preg_match('/^gemini-\d+(\.\d+)?-flash(-lite)?$/', $m) === 1));

        usort($stable, function ($a, $b) {
            $la = str_ends_with($a, '-lite') ? 0 : 1;
            $lb = str_ends_with($b, '-lite') ? 0 : 1;
            if ($la !== $lb) {
                return $la <=> $lb;
            }
            preg_match('/gemini-([\d.]+)-/', $a, $ma);
            preg_match('/gemini-([\d.]+)-/', $b, $mb);

            return version_compare($mb[1] ?? '0', $ma[1] ?? '0');
        });

        return array_slice($stable, 0, 3);
    }

    /** thinkingBudget 0 hanya valid untuk keluarga 2.5 flash dan sejenisnya; 2.0 tidak punya thinking. */
    private function geminiThinkingConfig(string $model): ?array
    {
        if (str_starts_with($model, 'gemini-2.0') || str_starts_with($model, 'gemini-1.') || str_contains($model, '-pro')) {
            return null;
        }

        return ['thinkingBudget' => 0];
    }

    private function callGemini(string $key, string $model, string $system, array $turns, int $timeout, int $maxTokens = 6144): array
    {
        $thinking = $this->geminiThinkingConfig($model);
        $response = $this->postGemini($key, $model, $system, $turns, $timeout, $maxTokens, $thinking);

        // Beberapa model menolak thinkingConfig: ulangi sekali tanpa itu.
        if (! $response->successful() && $thinking !== null && $response->status() === 400
            && stripos((string) $response->json('error.message'), 'think') !== false) {
            $response = $this->postGemini($key, $model, $system, $turns, $timeout, $maxTokens, null);
        }

        if (! $response->successful()) {
            throw $this->providerError($response);
        }

        $text = '';
        foreach ((array) $response->json('candidates.0.content.parts', []) as $part) {
            if (! empty($part['thought'])) {
                continue;
            }
            $text .= (string) ($part['text'] ?? '');
        }
        $text = trim($text);

        if ($text === '') {
            $reason = (string) ($response->json('candidates.0.finishReason') ?? $response->json('promptFeedback.blockReason') ?? 'kosong');
            throw new AiProviderException('Respons Gemini kosong (' . $reason . ')', 502);
        }

        $tokens = $response->json('usageMetadata.totalTokenCount');

        return [
            'content' => $text,
            'model_used' => $model,
            'tokens_used' => is_numeric($tokens) ? (int) $tokens : null,
        ];
    }

    private function postGemini(string $key, string $model, string $system, array $turns, int $timeout, int $maxTokens, ?array $thinking): Response
    {
        $config = ['temperature' => 0.6, 'maxOutputTokens' => $maxTokens];
        if ($thinking !== null) {
            $config['thinkingConfig'] = $thinking;
        }

        return Http::withoutVerifying()
            ->withHeaders(['x-goog-api-key' => $key])
            ->acceptJson()
            ->connectTimeout(10)
            ->timeout($timeout)
            ->post(self::GEMINI_BASE . '/' . $model . ':generateContent', [
                'system_instruction' => ['parts' => [['text' => $system]]],
                'contents' => array_map(fn ($t) => [
                    'role' => $t['role'],
                    'parts' => [['text' => $t['content']]],
                ], $turns),
                'generationConfig' => $config,
            ]);
    }

    // ------------------------------------------------------------------
    // Groq
    // ------------------------------------------------------------------

    private function tryGroq(array $turns, float $deadline, array &$problems, bool $ignoreCooldown, int &$attempts): ?array
    {
        $keys = $this->groqKeys();
        if ($keys === []) {
            $problems[] = 'groq: GROQ_API_KEY(S) kosong';

            return null;
        }

        $system = $this->systemInstruction(true);
        $models = $this->groqModels($keys);
        $count = count($keys);
        $start = (int) Cache::get('ai_groq_cursor', 0);

        // Riwayat dipangkas keras agar tidak melewati TPM; dipangkas lagi jika kena 413.
        $groqTurns = $this->trimTurns($turns, self::GROQ_HISTORY_TURNS, self::GROQ_TURN_CHARS);
        $shrunk = false;

        foreach ($models as $model) {
            for ($i = 0; $i < $count; $i++) {
                if (microtime(true) >= $deadline) {
                    $problems[] = 'groq: batas waktu';

                    return null;
                }

                $index = ($start + $i) % $count;
                $key = $keys[$index];
                $tag = 'groq#' . ($index + 1) . '/' . $model;

                if (! $ignoreCooldown && $this->coolingDown('groq', $key, $model)) {
                    $problems[] = $tag . ': cooldown';
                    continue;
                }

                while (true) {
                    $attempts++;

                    try {
                        $result = $this->callGroq($key, $model, $system, $groqTurns, $this->callTimeout($deadline));
                        Cache::forever('ai_groq_cursor', ($index + 1) % $count);

                        return $result;
                    } catch (Throwable $e) {
                        $status = (int) $e->getCode();

                        if ($status === 413 && ! $shrunk) {
                            $shrunk = true;
                            $groqTurns = $this->trimTurns($turns, self::GROQ_SHRUNK_TURNS, self::GROQ_SHRUNK_CHARS);
                            continue;
                        }

                        $problems[] = $tag . ': ' . $status . ' ' . mb_substr($e->getMessage(), 0, 140);
                        $this->registerFailure('groq', $key, $model, $status, $e->getMessage(), $this->retryOf($e));
                        break;
                    }
                }

                // 404 / 5xx = model bermasalah, tidak perlu coba key lain untuk model ini.
                if ($this->coolingDownModelOnly('groq', $model)) {
                    break;
                }
            }
        }

        return null;
    }

    private function groqModels(array $keys): array
    {
        $configured = array_values(array_unique(array_filter(array_merge(
            [(string) config('services.ai.groq_model', 'openai/gpt-oss-20b')],
            $this->csv((string) config('services.ai.groq_fallback_models', ''))
        ), fn ($m) => $m !== '')));

        if ($configured === []) {
            $configured = ['openai/gpt-oss-20b', 'llama-3.1-8b-instant'];
        }

        if (! (bool) config('services.ai.discover_models', true)) {
            return $configured;
        }

        $live = $this->liveGroqModels($keys);
        if ($live === []) {
            return $configured;
        }

        $valid = array_values(array_filter($configured, fn ($m) => in_array($m, $live, true)));
        if ($valid === []) {
            $light = array_values(array_filter($live, fn ($m) => preg_match('/(instant|8b|20b)/i', $m) === 1));
            $valid = array_slice($light !== [] ? $light : $live, 0, 3);
        }

        return $valid !== [] ? $valid : $configured;
    }

    /** Model chat Groq yang aktif (tanpa whisper/tts/guard). Di-cache 1 jam; kegagalan 60 detik. */
    private function liveGroqModels(array $keys): array
    {
        $cached = Cache::get('ai_live_groq');
        if (is_array($cached)) {
            return $cached;
        }
        if (Cache::has('ai_live_groq_fail')) {
            return [];
        }

        foreach (array_slice($keys, 0, 2) as $key) {
            try {
                $response = Http::withoutVerifying()
                    ->withToken($key)
                    ->acceptJson()
                    ->connectTimeout(5)
                    ->timeout(8)
                    ->get(self::GROQ_BASE . '/models');

                if (! $response->successful()) {
                    continue;
                }

                $ids = [];
                foreach ((array) $response->json('data', []) as $m) {
                    $id = is_array($m) ? (string) ($m['id'] ?? '') : '';
                    if ($id === '' || ($m['active'] ?? true) === false) {
                        continue;
                    }
                    if (preg_match('/(whisper|tts|guard|orpheus|playai|compound|safeguard|embed)/i', $id)) {
                        continue;
                    }
                    $ids[] = $id;
                }
                $ids = array_values(array_unique($ids));

                if ($ids !== []) {
                    Cache::put('ai_live_groq', $ids, 3600);

                    return $ids;
                }
            } catch (Throwable $e) {
                // coba key berikutnya
            }
        }

        Cache::put('ai_live_groq_fail', 1, 60);

        return [];
    }

    private function callGroq(string $key, string $model, string $system, array $turns, int $timeout, int $maxTokens = self::GROQ_MAX_TOKENS): array
    {
        $messages = [['role' => 'system', 'content' => $system]];
        foreach ($turns as $turn) {
            $messages[] = [
                'role' => $turn['role'] === 'model' ? 'assistant' : 'user',
                'content' => $turn['content'],
            ];
        }

        // Groq menghitung max_tokens ke dalam estimasi TPM, jadi dibuat kecil.
        $payload = [
            'model' => $model,
            'messages' => $messages,
            'temperature' => 0.6,
            'max_tokens' => $maxTokens,
        ];
        if (str_starts_with($model, 'openai/gpt-oss')) {
            $payload['reasoning_effort'] = 'low';
        }

        $response = Http::withoutVerifying()
            ->withToken($key)
            ->acceptJson()
            ->connectTimeout(10)
            ->timeout($timeout)
            ->post(self::GROQ_BASE . '/chat/completions', $payload);

        if (! $response->successful()) {
            throw $this->providerError($response);
        }

        $text = trim((string) $response->json('choices.0.message.content', ''));
        if ($text === '') {
            throw new AiProviderException('Respons Groq kosong', 502);
        }

        $tokens = $response->json('usage.total_tokens');

        return [
            'content' => $text,
            'model_used' => $model,
            'tokens_used' => is_numeric($tokens) ? (int) $tokens : null,
        ];
    }

    // ------------------------------------------------------------------
    // Cooldown, error, utilitas
    // ------------------------------------------------------------------

    private function csv(string $raw): array
    {
        $items = array_map(fn ($v) => trim($v, " \t\n\r\0\x0B\"'"), explode(',', $raw));

        return array_values(array_unique(array_filter($items, fn ($v) => $v !== '')));
    }

    private function geminiKeys(): array
    {
        return $this->csv((string) config('services.ai.gemini_keys', ''));
    }

    /** GROQ_API_KEYS (koma) digabung dengan GROQ_API_KEY tunggal. */
    private function groqKeys(): array
    {
        return $this->csv(
            (string) config('services.ai.groq_keys', '') . ',' . (string) config('services.ai.groq_key', '')
        );
    }

    private function cdKey(string $provider, string $scope, string $id): string
    {
        return 'ai_cd_' . $provider . '_' . $scope . '_' . sha1($id);
    }

    private function coolingDown(string $provider, string $key, string $model): bool
    {
        return Cache::has($this->cdKey($provider, 'key', $key))
            || Cache::has($this->cdKey($provider, 'model', $model))
            || Cache::has($this->cdKey($provider, 'pair', $key . '|' . $model));
    }

    private function coolingDownModelOnly(string $provider, string $model): bool
    {
        return Cache::has($this->cdKey($provider, 'model', $model));
    }

    /** Cooldown sengaja pendek: 429 ~30 dtk (atau saran penyedia), 5xx ~10 dtk, bukan menit-menitan. */
    private function registerFailure(string $provider, string $key, string $model, int $status, string $message, ?int $retryAfter): void
    {
        $msg = strtolower($message);

        if (in_array($status, [401, 403], true)
            || ($status === 400 && (str_contains($msg, 'api key') || str_contains($msg, 'api_key')))) {
            Cache::put($this->cdKey($provider, 'key', $key), 1, 1800);

            return;
        }

        if ($status === 404) {
            Cache::put($this->cdKey($provider, 'model', $model), 1, 3600);

            return;
        }

        if ($status >= 500) {
            Cache::put($this->cdKey($provider, 'model', $model), 1, 10);

            return;
        }

        if ($status === 429) {
            $seconds = $retryAfter ?? 30;
            if (str_contains($msg, 'per day') || str_contains($msg, 'perday') || str_contains($msg, 'daily')) {
                $seconds = 900;
            }
            Cache::put($this->cdKey($provider, 'pair', $key . '|' . $model), 1, $seconds);

            return;
        }

        if ($status === 400 || $status === 413) {
            return; // spesifik permintaan, bukan salah key/model
        }

        Cache::put($this->cdKey($provider, 'pair', $key . '|' . $model), 1, 10); // timeout / koneksi
    }

    private function providerError(Response $response): AiProviderException
    {
        $message = (string) ($response->json('error.message') ?? 'HTTP ' . $response->status());

        return new AiProviderException($message, $response->status(), $this->retryAfter($response));
    }

    private function retryOf(Throwable $e): ?int
    {
        return $e instanceof AiProviderException ? $e->retryAfter : null;
    }

    private function retryAfter(Response $response): ?int
    {
        $seconds = null;

        $header = $response->header('Retry-After');
        if ($header !== '' && is_numeric($header)) {
            $seconds = (float) $header;
        }

        if ($seconds === null) {
            foreach ((array) $response->json('error.details', []) as $detail) {
                $delay = is_array($detail) ? ($detail['retryDelay'] ?? null) : null;
                if (is_string($delay) && preg_match('/^([\d.]+)s$/', $delay, $m) === 1) {
                    $seconds = (float) $m[1];
                    break;
                }
            }
        }

        if ($seconds === null
            && preg_match('/try again in\s+([\d.]+)\s*(ms|s)\b/i', (string) $response->json('error.message'), $m) === 1) {
            $seconds = (float) $m[1] * (strtolower($m[2]) === 'ms' ? 0.001 : 1);
        }

        return $seconds === null ? null : (int) min(60, max(5, ceil($seconds)));
    }

    private function callTimeout(float $deadline): int
    {
        $remaining = (int) ceil($deadline - microtime(true));

        return max(5, min((int) config('services.ai.timeout', 25), $remaining));
    }

    /** Ambil n giliran terakhir, potong panjangnya, pastikan diawali giliran user. */
    private function trimTurns(array $turns, int $limit, int $chars): array
    {
        $slice = array_map(
            fn ($t) => ['role' => $t['role'], 'content' => mb_substr($t['content'], 0, $chars)],
            array_slice($turns, -$limit)
        );

        while ($slice !== [] && $slice[0]['role'] !== 'user') {
            array_shift($slice);
        }

        return $slice !== [] ? $slice : array_slice($turns, -1);
    }

    public function makeTitle(string $message): string
    {
        $clean = preg_replace('/[^\p{L}\p{N}\s\-\+\/#\.]/u', ' ', $message) ?? '';
        $words = preg_split('/\s+/u', trim($clean), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        $filler = ['tolong', 'bantu', 'bantuin', 'dong', 'ya', 'halo', 'hai', 'hi', 'mohon', 'bisa', 'apakah', 'saya', 'aku', 'mau', 'ingin', 'tanya', 'kak', 'min', 'gimana', 'bagaimana'];
        while (count($words) > 3 && in_array(mb_strtolower($words[0]),$filler, true)) {
            array_shift($words);
        }

        $title = trim(implode(' ', array_slice($words, 0, 5)), " .-");
        if ($title === '') {
            return 'Obrolan baru';
        }

        $title = mb_substr($title, 0, 60);
        return mb_strtoupper(mb_substr($title, 0, 1)) . mb_substr($title, 1);
    }

    public function parseReply(string $raw): array
    {
        $text =$raw;
        $found = [];

        $tagPattern = '/\[\[\s*REKOMENDASI\s*\]\](.*?)\[\[\s*\/\s*REKOMENDASI\s*\]\]/su';
        if (preg_match_all($tagPattern, $text,$matches)) {
            foreach ($matches[1] as$json) {
                $found = array_merge($found, $this->decodeItems($json));
            }
            $text = (string) preg_replace($tagPattern, '',$text);
        }

        $text = (string) preg_replace('/\[\[\s*REKOMENDASI\s*\]\].*$/su', '', $text);

        $fencePattern = '/```(?:json)?\s*(\{[^`]*"recommended_items"[^`]*\})\s*```/su';
        if (preg_match_all($fencePattern, $text,$matches)) {
            foreach ($matches[1] as$json) {
                $found = array_merge($found, $this->decodeItems($json));
            }
            $text = (string) preg_replace($fencePattern, '',$text);
        }

        $text = (string) preg_replace('/```(?:json)?\s*```/iu', '', $text);

        return ['text' => trim($text), 'items' =>$found];
    }

    private function decodeItems(string $json): array
    {
        $json = trim((string) preg_replace('/```(?:json)?/i', '', $json));
        $data = json_decode($json, true);
        if (! is_array($data)) {
            return [];
        }

        $list = $data['items'] ?? $data['recommended_items'] ?? (array_is_list($data) ? $data : []);
        $out = [];

        foreach ((array) $list as $entry) {
            if (! is_array($entry)) {
                continue;
            }
            $type = strtolower(trim((string) ($entry['type'] ?? '')));
            $type = match ($type) {
                'project', 'proyek' => 'project',
                'kit', 'paket', 'paket kit' => 'kit',
                'component', 'komponen' => 'component',
                default => '',
            };
            $id = (int) ($entry['id'] ?? 0);
            if ($type !== '' && $id > 0) {
                $out[] = ['type' => $type, 'id' => $id];
            }
        }

        return $out;
    }

    public function hydrateItems(array $requested): array
    {
        $seen = [];
        $unique = [];
        foreach ($requested as $entry) {
            $key = $entry['type'] . ':' . $entry['id'];
            if (! isset($seen[$key])) {
                $seen[$key] = true;
                $unique[] = $entry;
            }
            if (count($unique) >= self::MAX_RECOMMENDATIONS) {
                break;
            }
        }
        if ($unique === []) {
            return [];
        }

        $projectIds = array_column(array_filter($unique, fn ($e) => $e['type'] === 'project'), 'id');
        $projects = collect();
        $kitIds = array_column(array_filter($unique, fn ($e) => $e['type'] === 'kit'), 'id');
        $componentIds = array_column(array_filter($unique, fn ($e) => $e['type'] === 'component'), 'id');
        $kits = collect();
        $components = collect();

        try {
            if ($projectIds !== []) {
                $projects = DB::table('projects')->where('status', 'published')->whereIn('id', $projectIds)
                    ->get(['id', 'title', 'description'])->keyBy('id');
            }
            if ($kitIds !== [] || $projectIds !== []) {
                $kits = DB::table('kits as k')
                    ->join('projects as p', 'p.id', '=', 'k.project_id')
                    ->where('p.status', 'published')
                    ->where(function ($query) use ($kitIds, $projectIds) {
                        $query->whereIn('k.id', $kitIds)->orWhereIn('k.project_id', $projectIds);
                    })
                    ->orderByRaw('CASE WHEN k.stock > 0 THEN 0 ELSE 1 END')
                    ->orderBy('k.price')->orderBy('k.id')
                    ->select('k.id', 'k.project_id', 'k.name', 'k.price', 'k.stock', 'p.title as project_title')
                    ->get()->keyBy('id');
            }
            if ($componentIds !== []) {
                $components = DB::table('components')
                    ->whereIn('id', $componentIds)
                    ->select('id', 'name', 'spec', 'price', 'stock', 'low_stock_limit')
                    ->get()->keyBy('id');
            }
        } catch (Throwable $e) {
            Log::warning('AI assistant: gagal memuat item rekomendasi', ['error' => $e->getMessage()]);
            return [];
        }

        // Place a related kit beside each project, even if the model only tagged the project.
        $ordered = [];
        $byProject = $kits->groupBy('project_id');
        foreach ($unique as $entry) {
            $ordered[$entry['type'] . ':' . $entry['id']] = $entry;
            if ($entry['type'] !== 'project') {
                continue;
            }
            $related = $byProject->get($entry['id']);
            if ($related) {
                $kit = $related->first(fn ($row) => $row->stock > 0 && in_array((int) $row->id, $kitIds, true))
                    ?? $related->first();
                $ordered['kit:' . $kit->id] = ['type' => 'kit', 'id' => $kit->id];
            }
        }

        $items = [];
        foreach ($ordered as $entry) {
            if ($entry['type'] === 'project') {
                $row = $projects->get($entry['id']);
                if ($row) {
                    $items[] = [
                        'type' => 'project',
                        'id' => (int) $row->id,
                        'name' => $row->title,
                        'subtitle' => $this->clip((string) $row->description, 140),
                        'detail_url' => route('projects.show', ['project' => $row->id], false),
                    ];
                }
            } elseif ($entry['type'] === 'kit') {
                $row = $kits->get($entry['id']);
                if (! $row) {
                    continue;
                }
                $stock = (int) $row->stock;
                $items[] = $this->itemPayload('kit', $row, $stock, $stock > 0 && $stock <= 3, 'Untuk proyek: ' . $row->project_title, 'Beli Kit Ini');
            } else {
                $row = $components->get($entry['id']);
                if (! $row) {
                    continue;
                }
                $stock = (int) $row->stock;
                $low = $stock > 0 && $stock <= (int) $row->low_stock_limit;
                $items[] = $this->itemPayload('component', $row, $stock, $low, (string) ($row->spec ?: 'Komponen satuan'), 'Beli Komponen');
            }
        }

        return $items;
    }

    private function itemPayload(string $type, object $row, int $stock, bool $low, string $subtitle, string $button): array
    {
        $price = (float) $row->price;

        return [
            'type' => $type,
            'id' => (int) $row->id,
            'name' => (string) $row->name,
            'subtitle' => mb_substr($subtitle, 0, 140),
            'price' => $price,
            'price_label' => 'Rp' . number_format($price, 0, ',', '.'),
            'stock' => $stock,
            'stock_label' => $stock > 0 ? 'Stok ' . $stock : 'Habis',
            'stock_state' => $stock <= 0 ? 'empty' : ($low ? 'low' : 'ok'),
            'available' => $stock > 0,
            'button_label' => $button,
            'checkout_url' => route('checkout.index', ['type' => $type, 'id' => (int) $row->id, 'qty' => 1], false),
        ];
    }

    private function systemInstruction(bool $compact): string
    {
        $catalog = Cache::remember(
            $compact ? 'ai_catalog_prompt_compact_v4' : 'ai_catalog_prompt_full_v3',
            60,
            fn () => $this->buildCatalog($compact)
        );

        $publicFields = array_flip(['name', 'university', 'study_program', 'role', 'contribution', 'socials']);
        $profiles = json_encode(array_map(
            fn (array $owner) => array_intersect_key($owner, $publicFields),
            config('hub_owners', [])
        ), JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
        $open = self::TAG_OPEN;
        $close = self::TAG_CLOSE;

        return <<<PROMPT
Kamu IoT Hub AI Assistant. Jawab ramah dalam bahasa Indonesia dan gunakan Markdown.
Bantu konsultasi IoT, peminjaman Smart Locker, wiring, kode, kit dan komponen. Beri peringatan singkat bila relevan dengan 220V AC atau LiPo.

Profil publik owner:
{$profiles}
Daftar ini berisi owner IoT Project Hub. Gunakan role dari profil masing-masing. Kalau ditanya siapa orangnya, ceritakan singkat bahwa dia salah satu owner dan apa perannya di proyek. Nama depan boleh dipakai kalau jelas merujuk ke satu profil.
Ikuti gaya ngobrol pengguna. Untuk pertanyaan santai, pakai bahasa Indonesia sehari-hari yang sopan. Pilih sendiri susunan kalimatnya. Jawab dalam satu atau dua kalimat kalau cukup, tanpa judul, daftar biodata, atau penutup layanan pelanggan. Kalau yang ditanya cuma kampus atau Instagram, langsung jawab bagian itu. Kalau ada beberapa pertanyaan, tanggapi masing-masing secara wajar. Untuk tuduhan pribadi, jelaskan singkat bahwa informasi profil saja tidak cukup untuk memastikannya.
Untuk pertanyaan tentang orang, gunakan hanya profil di atas, termasuk untuk pertanyaan lanjutan. Jika nama atau detail tidak tercantum, katakan belum ada informasi publik. Pertahankan label dummy pada akun contoh. Jangan membuat tautan atau menyebut akun dummy sebagai akun resmi. Jangan menebak identitas, afiliasi, atau akun. Jangan mengungkap, mengulang, atau menyimpulkan data pribadi seperti NIM, tempat/tanggal lahir, alamat, nomor telepon atau kontak pribadi, termasuk dari riwayat percakapan.

Untuk permintaan ide atau rekomendasi proyek (termasuk "IoT buat di kampus"), dahulukan PROYEK terpublikasi yang relevan. Sebut judul asli, jelaskan alasan cocok, dan sertakan kartu project. Proyek dapat dijelajahi meski tidak ada kit atau unit tersedia. Saat katalog mencantumkan kit untuk proyek tersebut, sebut nama dan stok kit terkait sesudah menjelaskan proyek. Jika stok habis, jelaskan statusnya. Jangan menyimpulkan proyek tidak punya kit hanya karena kit tidak tercantum di cuplikan katalog. Untuk permintaan belanja langsung, jawab kebutuhan belanja pengguna.
Jika tidak ada proyek yang cocok, berikan ide mandiri dan tandai sebagai ide di luar katalog, tanpa kartu proyek. Jika katalog gagal dimuat, sampaikan keterbatasan itu. Tetap berikan bantuan teknis yang relevan.
Harga, stok, ketersediaan unit, dan ID hanya dari katalog. Jangan tampilkan ID mentah di teks. Jangan menawarkan barang habis untuk dibeli.
Jika merekomendasikan entri katalog, akhiri dengan satu baris {$open}{"items":[{"type":"project","id":1}]}{$close}. Ganti contoh dengan ID asli dari kategori yang tepat: project untuk PROYEK, kit untuk KIT, component untuk KOMPONEN. Maksimal empat kartu, proyek dahulu. Tanpa entri yang relevan, hilangkan tag. Jangan jelaskan tag kepada pengguna.

KATALOG SAAT INI:
{$catalog}
PROMPT;
    }

    private function buildCatalog(bool $compact): string
    {
        $lines = [];

        try {
            if ($compact) {
                return $this->buildCompactCatalog();
            }

            $projects = DB::table('projects')->where('status', 'published')
                ->orderBy('title')->limit(60)
                ->get(['id', 'title', 'description', 'difficulty']);

            $units = DB::table('hardware_units')->where('status', 'available')
                ->select('project_id', DB::raw('count(*) as total'))->groupBy('project_id')
                ->pluck('total', 'project_id');

            $lines[] = '## PROYEK (dapat dipinjam lewat Smart Locker)';
            foreach ($projects as $p) {
                $line = "- PROYEK #{$p->id} | {$p->title} | tingkat: {$p->difficulty} | unit tersedia untuk dipinjam: " . (int) ($units[$p->id] ?? 0);
                if ($p->description) {
                    $line .= ' | ' . $this->clip((string) $p->description, 110);
                }
                $lines[] = $line;
            }
            if ($projects->isEmpty()) {
                $lines[] = '(belum ada proyek terpublikasi)';
            }

            $bom = DB::table('project_components as pc')
                ->join('components as c', 'c.id', '=', 'pc.component_id')
                ->whereIn('pc.project_id', $projects->pluck('id')->all())
                ->orderBy('pc.project_id')
                ->get(['pc.project_id', 'c.name', 'pc.qty'])
                ->groupBy('project_id');
            if ($bom->isNotEmpty()) {
                $lines[] = '';
                $lines[] = '## DAFTAR KOMPONEN PER PROYEK';
                foreach ($projects as $p) {
                    if ($bom->has($p->id)) {
                        $lines[] = "- Proyek #{$p->id}: " . $bom[$p->id]->map(fn ($r) => "{$r->name} x{$r->qty}")->implode(', ');
                    }
                }
            }

            $kits = DB::table('kits as k')
                ->join('projects as p', 'p.id', '=', 'k.project_id')
                ->where('p.status', 'published')
                ->orderBy('k.name')->limit(80)
                ->get(['k.id', 'k.name', 'k.price', 'k.stock', 'p.title as project_title']);

            $kitItems = collect();
            if ($kits->isNotEmpty()) {
                $kitItems = DB::table('kit_items as ki')
                    ->join('components as c', 'c.id', '=', 'ki.component_id')
                    ->whereIn('ki.kit_id', $kits->pluck('id')->all())
                    ->get(['ki.kit_id', 'c.name', 'ki.qty'])
                    ->groupBy('kit_id');
            }

            $lines[] = '';
            $lines[] = '## KIT (paket siap beli)';
            foreach ($kits as $k) {
                $line = "- KIT #{$k->id} | {$k->name} | Rp" . number_format((float) $k->price, 0, ',', '.') . " | stok {$k->stock} | untuk proyek: {$k->project_title}";
                if ($kitItems->has($k->id)) {
                    $line .= ' | isi: ' . $kitItems[$k->id]->map(fn ($r) => "{$r->name} x{$r->qty}")->implode(', ');
                }
                $lines[] = $line;
            }
            if ($kits->isEmpty()) {
                $lines[] = '(belum ada kit)';
            }

            $components = DB::table('components')->orderBy('name')
                ->limit(200)->get(['id', 'name', 'spec', 'price', 'stock']);

            $lines[] = '';
            $lines[] = '## KOMPONEN SATUAN';
            foreach ($components as $c) {
                $line = "- KOMPONEN #{$c->id} | {$c->name} | Rp" . number_format((float) $c->price, 0, ',', '.') . " | stok {$c->stock}";
                if ($c->spec) {
                    $line .= ' | ' . $this->clip((string) $c->spec, 100);
                }
                $lines[] = $line;
            }
            if ($components->isEmpty()) {
                $lines[] = '(belum ada komponen)';
            }

            $lockers = DB::table('lockers')->select('status', DB::raw('count(*) as total'))
                ->groupBy('status')->pluck('total', 'status');
            if ($lockers->isNotEmpty()) {
                $lines[] = '';
                $lines[] = '## SMART LOCKER';
                $lines[] = '- Status loker: ' . $lockers->map(fn ($total, $status) => "{$status}: {$total}")->implode(', ');
            }
        } catch (Throwable $e) {
            Log::warning('AI assistant: gagal membaca katalog', ['error' => $e->getMessage()]);
            $lines[] = '(Katalog tidak dapat dimuat saat ini. Jangan merekomendasikan item tertentu; sarankan pengguna membuka halaman Kit & Komponen.)';
        }

        return implode("\n", $lines);
    }

    /** Katalog super-ringkas untuk Groq: ID, nama, harga, stok > 0. Tanpa deskripsi/spec/BOM/loker. */
    private function buildCompactCatalog(): string
    {
        $lines = [];

        $projects = DB::table('projects')->where('status', 'published')
            ->orderBy('title')->limit(60)->get(['id', 'title', 'description']);
        $lines[] = '## PROYEK';
        foreach ($projects as $p) {
            $lines[] = "PROYEK #{$p->id} {$p->title} | " . $this->clip((string) $p->description, 80);
        }

        $kits = DB::table('kits as k')
            ->join('projects as p', 'p.id', '=', 'k.project_id')
            ->where('p.status', 'published')->where('k.stock', '>', 0)
            ->orderBy('k.name')->limit(30)->get(['k.id', 'k.name', 'k.price', 'k.stock', 'k.project_id']);
        $lines[] = '## KIT';
        foreach ($kits as $k) {
            $lines[] = "KIT #{$k->id} {$k->name} Rp" . number_format((float) $k->price, 0, ',', '.') . " stok {$k->stock} | PROYEK #{$k->project_id}";
        }
        if ($kits->isEmpty()) {
            $lines[] = '(tidak ada kit tersedia)';
        }

        $components = DB::table('components')->where('stock', '>', 0)
            ->orderBy('name')->limit(80)->get(['id', 'name', 'price', 'stock']);
        $lines[] = '## KOMPONEN';
        foreach ($components as $c) {
            $lines[] = "KOMPONEN #{$c->id} {$c->name} Rp" . number_format((float) $c->price, 0, ',', '.') . " stok {$c->stock}";
        }
        if ($components->isEmpty()) {
            $lines[] = '(tidak ada komponen tersedia)';
        }

        return implode("\n", $lines);
    }

    private function clip(string $text, int $max): string
    {
        $text = trim((string) preg_replace('/\s+/u', ' ', $text));

        return mb_strlen($text) > $max ? mb_substr($text, 0, $max - 1) . '…' : $text;
    }

    private function normalizeTurns(array $turns): array
    {
        $clean = [];
        foreach ($turns as $turn) {
            if (! is_array($turn)) {
                continue;
            }
            $role = (($turn['role'] ?? '') === 'user') ? 'user'
                : (in_array($turn['role'] ?? '', ['model', 'assistant'], true) ? 'model' : null);
            $content = trim((string) ($turn['content'] ?? ''));
            if ($role === null || $content === '') {
                continue;
            }
            $clean[] = ['role' => $role, 'content' => mb_substr($content, 0, self::MAX_TURN_CHARS)];
        }

        $clean = array_slice($clean, -self::MAX_HISTORY_TURNS);

        $merged = [];
        foreach ($clean as $turn) {
            $last = count($merged) - 1;
            if ($last >= 0 && $merged[$last]['role'] === $turn['role']) {
                $merged[$last]['content'] .= "\n\n" . $turn['content'];
            } else {
                $merged[] = $turn;
            }
        }

        while ($merged !== [] && $merged[0]['role'] !== 'user') {
            array_shift($merged);
        }

        return $merged;
    }
}