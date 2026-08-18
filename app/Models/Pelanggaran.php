<?php

namespace App\Models;

use App\Models\Concerns\EnforcesOwnKonselorId;
use App\Models\Concerns\ScopedToOwnKonselor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Pelanggaran extends Model
{
    use EnforcesOwnKonselorId, HasFactory, LogsActivity, ScopedToOwnKonselor;

    protected $fillable = [
        'siswa_id',
        'konselor_id',
        'tanggal_kejadian',
        'kategori',
        'deskripsi',
        'poin_pelanggaran',
        'tindak_lanjut',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kejadian' => 'date',
        ];
    }

    protected static function booted(): void
    {
        // Kalau siswa_id Pelanggaran diganti, Surat Panggilan yang sudah
        // dibuat dari record ini jadi salah kutip (nama siswa di surat tetap
        // siswa lama, tapi "Terkait Pelanggaran" narik data siswa baru).
        // Lepas tautannya biar surat tetap ada tapi tidak nampilin data
        // pelanggaran siswa lain — lihat juga SuratPanggilan::booted(), yang
        // jaga arah sebaliknya (ganti siswa/pelanggaran di form Surat
        // Panggilan) lewat hook 'saving' di model itu sendiri, bukan lagi
        // trait Filament-only.
        static::updated(function (self $pelanggaran): void {
            if ($pelanggaran->wasChanged('siswa_id')) {
                $pelanggaran->suratPanggilans()->update(['pelanggaran_id' => null]);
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

    public function suratPanggilans(): HasMany
    {
        return $this->hasMany(SuratPanggilan::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->logOnlyDirty();
    }
}
