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
        'siswa_read_at',
    ];

    protected function casts(): array
    {
        return [
            'jadwal_diinginkan' => 'datetime',
            'siswa_read_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (PengajuanKonseling $pengajuan) {
            // Siswa baru saja mengirim pengajuan ini sendiri, jadi status
            // awalnya ("baru") tidak perlu ditandai sebagai pembaruan baru.
            if (is_null($pengajuan->siswa_read_at)) {
                $pengajuan->siswa_read_at = now();
            }
        });

        static::updating(function (PengajuanKonseling $pengajuan) {
            if ($pengajuan->isDirty(['status', 'catatan_admin', 'sesi_konseling_id']) && ! $pengajuan->isDirty('siswa_read_at')) {
                $pengajuan->siswa_read_at = null;
            }
        });
    }

    /**
     * Kembalikan pengajuan yang terhubung ke sesi konseling ini (lewat
     * sesi_konseling_id) ke status "baru" dan lepaskan tautannya. Dipakai
     * saat SesiKonseling dihapus — baik langsung, maupun cascade lewat
     * penghapusan Konselor — supaya pengajuan yang tadinya sudah
     * ditindaklanjuti tidak nyangkut selamanya di status "ditindaklanjuti"
     * dengan sesi_konseling_id yang sudah tidak ada (nullOnDelete() di DB
     * cuma meng-null-kan kolomnya, tidak lewat event Eloquent).
     *
     * @param  int|array<int>  $sesiKonselingIds
     */
    public static function releaseFromSesi(int|array $sesiKonselingIds): void
    {
        static::whereIn('sesi_konseling_id', (array) $sesiKonselingIds)
            ->get()
            ->each(fn (self $pengajuan) => $pengajuan->update([
                'sesi_konseling_id' => null,
                'status' => 'baru',
            ]));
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
