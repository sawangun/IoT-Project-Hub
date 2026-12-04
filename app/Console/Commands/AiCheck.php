<?php

namespace App\Console\Commands;

use App\Services\AiAssistantService;
use Illuminate\Console\Command;
use Throwable;

class AiCheck extends Command
{
    protected $signature = 'ai:check
        {--no-probe : Hanya tampilkan daftar model aktif, tanpa uji panggil}
        {--ask= : Kirim pesan uji lewat AiAssistantService::reply() dan tampilkan model yang menjawab}';

    protected $description = 'Cek model Gemini/Groq yang aktif, uji tiap model, dan (opsional) uji reply()';

    public function handle(AiAssistantService $ai): int
    {
        $report = $ai->diagnose(! $this->option('no-probe'));

        foreach (['gemini' => 'GEMINI', 'groq' => 'GROQ'] as $provider => $label) {
            $info = $report[$provider];
            $this->newLine();
            $this->info("== {$label} ({$info['keys']} key) ==");

            if ($info['keys'] === 0) {
                $this->warn('Tidak ada API key yang terbaca dari .env/config.');
                continue;
            }

            $this->line('Model aktif di akun (' . count($info['live']) . '): ' . ($info['live'] === [] ? '(gagal mengambil daftar)' : implode(', ', array_slice($info['live'], 0, 25))));
            $this->line('Urutan cascade dipakai: ' . implode(' -> ', $info['cascade']));

            if ($info['probe'] !== []) {
                $rows = [];
                foreach ($info['probe'] as $model => $r) {
                    $rows[] = [$model, $r['ok'] ? 'OK' : 'GAGAL', $r['detail']];
                }
                $this->table(['Model', 'Status', 'Detail'], $rows);
            }
        }

        $ask = $this->option('ask');
        if ($ask !== null && $ask !== '') {
            $this->newLine();
            $this->info("== Uji reply([], '{$ask}') ==");
            try {
                $t = microtime(true);
                $r = $ai->reply([], (string) $ask);
                $this->line('Model yang menjawab : ' . $r['model_used']);
                $this->line('Token terpakai      : ' . ($r['tokens_used'] ?? '?'));
                $this->line('Waktu               : ' . round(microtime(true) - $t, 2) . ' dtk');
                $this->line('Jawaban             : ' . mb_substr($r['content'], 0, 400));
            } catch (Throwable $e) {
                $this->error('reply() gagal: ' . $e->getMessage() . ' (lihat storage/logs/laravel.log)');

                return self::FAILURE;
            }
        }

        return self::SUCCESS;
    }
}
