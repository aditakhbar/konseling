<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class PengajuanKonseling extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'nama',
        'nisn',
        'kelas',
        'kategori_masalah',
        'keluhan',
        'kontak_wa',
        'jadwal_diinginkan',
        'status',
        'siswa_id',
        'sesi_konseling_id',
        'catatan_admin',
    ];

    protected function casts(): array
    {
        return [
            'jadwal_diinginkan' => 'datetime',
        ];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function sesiKonseling(): BelongsTo
    {
        return $this->belongsTo(SesiKonseling::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->logOnlyDirty();
    }
}
