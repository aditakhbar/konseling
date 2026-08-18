<?php

namespace App\Models;

use App\Models\Concerns\EnforcesOwnKonselorId;
use App\Models\Concerns\ScopedToOwnKonselor;
use App\Models\Concerns\WrapsDeleteInTransaction;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class SesiKonseling extends Model
{
    use EnforcesOwnKonselorId, HasFactory, LogsActivity, ScopedToOwnKonselor, WrapsDeleteInTransaction;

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

        // Kalau siswa_id sesi ini diganti, Pengajuan Konseling yang masih
        // tertaut ke sini (lewat sesi_konseling_id) jadi nampilin catatan
        // konselor milik siswa yang salah di portal riwayat pengajuan siswa
        // lama — itu bocor privasi, bukan cuma salah kutip. Lepas tautannya
        // sama seperti saat sesi dihapus.
        static::updated(function (SesiKonseling $sesi) {
            if ($sesi->wasChanged('siswa_id')) {
                PengajuanKonseling::releaseFromSesi($sesi->id);
            }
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
