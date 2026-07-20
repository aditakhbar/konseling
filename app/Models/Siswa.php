<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Siswa extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'nama',
        'nisn',
        'jenis_kelamin',
        'kelas_id',
        'nama_ortu',
        'no_hp_ortu',
    ];

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    public function sesiKonselings(): HasMany
    {
        return $this->hasMany(SesiKonseling::class);
    }

    public function pelanggarans(): HasMany
    {
        return $this->hasMany(Pelanggaran::class);
    }

    public function suratPanggilans(): HasMany
    {
        return $this->hasMany(SuratPanggilan::class);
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
