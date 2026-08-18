<?php

namespace App\Models;

use App\Models\Concerns\WrapsDeleteInTransaction;
use Illuminate\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Siswa extends Model implements AuthenticatableContract
{
    use Authenticatable, HasFactory, LogsActivity, WrapsDeleteInTransaction;

    protected $fillable = [
        'nama',
        'nisn',
        'jenis_kelamin',
        'kelas_id',
        'nama_ortu',
        'no_hp_ortu',
        'password',
        'must_change_password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'must_change_password' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Siswa $siswa) {
            if (empty($siswa->password)) {
                $siswa->password = $siswa->nisn;

                if (is_null($siswa->must_change_password)) {
                    $siswa->must_change_password = true;
                }
            }
        });

        static::deleting(function (Siswa $siswa) {
            // sesi_konselings.siswa_id pakai cascadeOnDelete(): menghapus
            // Siswa akan menghapus semua SesiKonseling miliknya langsung
            // lewat foreign key di database, tanpa lewat event Eloquent
            // (deleting) milik SesiKonseling satu per satu. Lepaskan dulu
            // pengajuan yang tertaut ke sesi-sesi itu di sini, sebelum
            // Siswa (dan cascade-nya) benar-benar terhapus. Lihat juga
            // Konselor::booted(), yang menangani jalur cascade yang sama
            // dari sisi konselor.
            PengajuanKonseling::releaseFromSesi($siswa->sesiKonselings()->pluck('id')->all());
        });
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    public function sesiKonselings(): HasMany
    {
        return $this->hasMany(SesiKonseling::class);
    }

    public function pengajuanKonselings(): HasMany
    {
        return $this->hasMany(PengajuanKonseling::class);
    }

    public function pelanggarans(): HasMany
    {
        return $this->hasMany(Pelanggaran::class);
    }

    public function suratPanggilans(): HasMany
    {
        return $this->hasMany(SuratPanggilan::class);
    }

    public function chatThreads(): HasMany
    {
        return $this->hasMany(ChatThread::class);
    }

    public function unreadChatMessagesCount(): int
    {
        return ChatMessage::query()
            ->whereHas('chatThread', fn ($query) => $query->where('siswa_id', $this->id))
            ->where('sender_type', '!=', self::class)
            ->whereNull('read_at')
            ->count();
    }

    public function unreadPengajuanCount(): int
    {
        return $this->pengajuanKonselings()->whereNull('siswa_read_at')->count();
    }

    public function getTotalPoinPelanggaranAttribute(): int
    {
        return (int) $this->pelanggarans()->sum('poin_pelanggaran');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->logOnlyDirty();
    }
}
