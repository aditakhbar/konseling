<?php

namespace App\Models;

use App\Models\Concerns\ScopedToOwnKonselor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class ChatThread extends Model
{
    use HasFactory, LogsActivity, ScopedToOwnKonselor;

    /**
     * Maximum number of consecutive messages a siswa may send while
     * waiting for a reply, to prevent flooding an unattended thread.
     */
    public const MAX_PENDING_MESSAGES = 3;

    /**
     * Hours of inactivity after which a thread is considered expired: the
     * siswa must pick a konselor again to start a fresh conversation.
     */
    public const EXPIRY_HOURS = 24;

    protected $fillable = [
        'siswa_id',
        'konselor_id',
        'status',
        'last_message_at',
    ];

    protected function casts(): array
    {
        return [
            'last_message_at' => 'datetime',
        ];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function konselor(): BelongsTo
    {
        return $this->belongsTo(Konselor::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ChatMessage::class);
    }

    public function pendingSiswaMessagesCount(): int
    {
        $lastReplyAt = $this->messages()->where('sender_type', User::class)->max('created_at');

        return $this->messages()
            ->where('sender_type', Siswa::class)
            ->when($lastReplyAt, fn ($query) => $query->where('created_at', '>', $lastReplyAt))
            ->count();
    }

    public function canSiswaSendMessage(): bool
    {
        return $this->pendingSiswaMessagesCount() < self::MAX_PENDING_MESSAGES;
    }

    /**
     * Tandai semua pesan dari siswa di thread ini sebagai sudah dibaca oleh
     * staf (Admin/Guru BK). Dipanggil saat staf membuka percakapan.
     */
    public function markSiswaMessagesAsRead(): void
    {
        $unread = $this->messages()
            ->where('sender_type', Siswa::class)
            ->whereNull('read_at');

        // Cek dulu sebelum UPDATE: content() di MessagesRelationManager
        // dipanggil ulang tiap wire:poll (tiap 6 detik) selama panel chat
        // terbuka, jadi tanpa guard ini query UPDATE tetap jalan tiap poll
        // walau tidak ada pesan yang perlu ditandai.
        if ($unread->exists()) {
            $unread->update(['read_at' => now()]);
        }
    }

    public function isExpired(): bool
    {
        $reference = $this->last_message_at ?? $this->created_at;

        return $reference !== null && $reference->lt(now()->subHours(self::EXPIRY_HOURS));
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->logOnlyDirty();
    }
}
