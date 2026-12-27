<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Penyimpanan file yang tidak boleh hilang saat server di-deploy ulang.
 *
 * Bila SUPABASE_URL + SUPABASE_SERVICE_ROLE_KEY diisi, file masuk ke Supabase Storage.
 * Bila tidak (mis. di laptop), jatuh ke disk lokal "public" seperti sebelumnya.
 */
class MediaStorage
{
    private const PRIVATE_PREFIX = 'supabase://';

    public static function enabled(): bool
    {
        return config('services.supabase.url') && config('services.supabase.service_role_key');
    }

    private static function base(): string
    {
        return rtrim((string) config('services.supabase.url'), '/') . '/storage/v1/object';
    }

    private static function client()
    {
        $key = (string) config('services.supabase.service_role_key');

        return Http::withHeaders(['apikey' => $key, 'Authorization' => 'Bearer ' . $key])->timeout(30);
    }

    /** Gambar proyek: mengembalikan URL publik (atau path lokal). */
    public static function putPublic(UploadedFile $file, string $folder): string
    {
        if (! self::enabled()) return $file->store($folder, 'public');

        $bucket = config('services.supabase.public_bucket');
        $path = self::upload($file, $bucket, $folder);

        return self::base() . "/public/$bucket/$path";
    }

    /** File sensitif: mengembalikan "supabase://bucket/path" (atau path lokal). */
    public static function putPrivate(UploadedFile $file, string $folder): string
    {
        if (! self::enabled()) return $file->store($folder, 'public');

        $bucket = config('services.supabase.private_bucket');

        return self::PRIVATE_PREFIX . $bucket . '/' . self::upload($file, $bucket, $folder);
    }

    private static function upload(UploadedFile $file, string $bucket, string $folder): string
    {
        $path = trim($folder, '/') . '/' . Str::random(40) . '.' . ($file->guessExtension() ?: 'jpg');
        $response = self::client()->withBody($file->get(), $file->getMimeType() ?: 'application/octet-stream')
            ->post(self::base() . "/$bucket/$path");

        if (! $response->successful()) {
            report(new \RuntimeException("Upload ke bucket $bucket gagal: {$response->status()} {$response->body()}"));
            throw ValidationException::withMessages(['upload' => 'File gagal diunggah ke penyimpanan. Coba lagi.']);
        }

        return $path;
    }

    public static function isPrivate(string $stored): bool
    {
        return str_starts_with($stored, self::PRIVATE_PREFIX);
    }

    /** Ambil file privat untuk ditampilkan lewat route admin. */
    public static function downloadPrivate(string $stored)
    {
        $response = self::client()->get(self::base() . '/' . substr($stored, strlen(self::PRIVATE_PREFIX)));
        abort_unless($response->successful(), 404, 'File tidak ditemukan di penyimpanan.');

        return response($response->body(), 200, [
            'Content-Type' => $response->header('Content-Type') ?: 'image/jpeg',
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public static function delete(?string $stored): void
    {
        if (! $stored) return;

        $public = self::base() . '/public/';
        if (self::isPrivate($stored)) {
            self::client()->delete(self::base() . '/' . substr($stored, strlen(self::PRIVATE_PREFIX)));
        } elseif (self::enabled() && str_starts_with($stored, $public)) {
            self::client()->delete(self::base() . '/' . substr($stored, strlen($public)));
        } elseif (! preg_match('~^https?://~i', $stored)) {
            Storage::disk('public')->delete(ltrim($stored, '/'));
        }
    }
}
