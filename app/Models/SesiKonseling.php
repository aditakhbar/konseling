<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class SesiKonseling extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'siswa_id',
        'konselor_id',
        'jadwal',
        'kategori_masalah',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'jadwal' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::deleting(function (SesiKonseling $sesi) {
            PengajuanKonseling::releaseFromSesi($sesi->id);
        });
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function konselor(): BelongsTo
    {
        return $this->belongsTo(Konselor::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->logOnlyDirty();
    }
}
