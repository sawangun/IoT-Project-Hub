<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Pesan dalam percakapan Asisten AI (role: user | model | system).
 * Tabel hanya memiliki created_at, tanpa updated_at.
 */
class AiMessage extends Model
{
    public const UPDATED_AT = null;

    protected $connection = 'pgsql_ai';
    protected $table = 'ai_messages';
    public $timestamps = true;

    protected $fillable = ['conversation_id', 'role', 'content', 'model_used', 'tokens_used'];

    protected $casts = [
        'id' => 'integer',
        'tokens_used' => 'integer',
        'created_at' => 'datetime',
    ];

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(AiConversation::class, 'conversation_id', 'id');
    }
}
