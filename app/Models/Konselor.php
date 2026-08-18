<?php

namespace App\Models;

use App\Models\Concerns\WrapsDeleteInTransaction;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Konselor extends Model
{
    use HasFactory, LogsActivity, WrapsDeleteInTransaction;

    protected $fillable = [
        'nama',
        'nip',
        'no_hp',
        'jadwal',
        'foto',
    ];

    protected static function booted(): void
    {
        static::deleting(function (Konselor $konselor) {
            // sesi_konselings.konselor_id pakai cascadeOnDelete(): menghapus
            // Konselor akan menghapus semua SesiKonseling miliknya langsung
            // lewat foreign key di database, tanpa lewat event Eloquent
            // (deleting) milik SesiKonseling satu per satu. Lepaskan dulu
            // pengajuan yang tertaut ke sesi-sesi itu di sini, sebelum
            // Konselor (dan cascade-nya) benar-benar terhapus.
            PengajuanKonseling::releaseFromSesi($konselor->sesiKonselings()->pluck('id')->all());
        });
    }

    public function sesiKonselings(): HasMany
    {
        return $this->hasMany(SesiKonseling::class);
    }

    public function pelanggarans(): HasMany
    {
        return $this->hasMany(Pelanggaran::class);
    }

    public function chatThreads(): HasMany
    {
        return $this->hasMany(ChatThread::class);
    }

    // Sama seperti Artikel::getGambarSampulUrlAttribute() — foto disimpan
    // sebagai path relatif di disk 'public' (lihat KonselorForm), aksesor ini
    // yang mengubahnya jadi URL absolut siap pakai di halaman Profil BK.
    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset('storage/'.$this->foto) : null;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->logOnlyDirty();
    }
}
