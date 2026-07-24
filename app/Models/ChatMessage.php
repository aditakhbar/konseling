<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ChatMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'chat_thread_id',
        'sender_type',
        'sender_id',
        'message',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    public function chatThread(): BelongsTo
    {
        return $this->belongsTo(ChatThread::class);
    }

    public function sender(): MorphTo
    {
        return $this->morphTo();
    }

    public function getSenderNameAttribute(): string
    {
        return match (true) {
            $this->sender instanceof Siswa => $this->sender->nama,
            $this->sender instanceof User => $this->sender->name,
            default => 'Tidak diketahui',
        };
    }
}
