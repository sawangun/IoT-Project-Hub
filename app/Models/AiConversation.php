<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * Percakapan Asisten AI. Disimpan di database kedua (pgsql_ai), bukan database utama.
 */
class AiConversation extends Model
{
    protected $connection = 'pgsql_ai';
    protected $table = 'ai_conversations';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = true;

    protected $fillable = ['id', 'user_id', 'title', 'is_pinned'];

    protected $casts = [
        'is_pinned' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        // Primary key uuid dibuat di aplikasi agar tidak bergantung pada default kolom di database.
        static::creating(function (self $conversation): void {
            if (empty($conversation->id)) {
                $conversation->id = (string) Str::uuid();
            }
        });
    }

    public function messages(): HasMany
    {
        return $this->hasMany(AiMessage::class, 'conversation_id', 'id');
    }
}
