<?php

namespace App\Services;

use RuntimeException;

/**
 * Error dari penyedia AI (Gemini/Groq). Kode = HTTP status (0 jika gagal koneksi).
 * retryAfter = saran jeda (detik) dari penyedia untuk error 429, jika ada.
 */
class AiProviderException extends RuntimeException
{
    public function __construct(string $message, int $status = 0, public readonly ?int $retryAfter = null)
    {
        parent::__construct($message, $status);
    }
}
