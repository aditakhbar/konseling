<?php

namespace App\Models;

use App\Models\Concerns\EnforcesOwnKonselorId;
use App\Models\Concerns\ScopedToOwnKonselor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class SuratPanggilan extends Model
{
    use EnforcesOwnKonselorId, HasFactory, LogsActivity, ScopedToOwnKonselor;

    protected $fillable = [
        'nomor_surat',
        'siswa_id',
        'konselor_id',
        'pelanggaran_id',
        'perihal',
        'keterangan',
        'tanggal_surat',
        'tanggal_pertemuan',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_surat' => 'date',
            'tanggal_pertemuan' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        // Satu-satunya penjaga arah "SuratPanggilan ditulis dengan
        // pelanggaran_id yang tidak match siswa_id-nya" — sebelumnya ini
        // logika Filament-only (ClearsMismatchedPelanggaranSiswa) yang cuma
        // jalan kalau CreateSuratPanggilan/EditSuratPanggilan ingat
        // memanggilnya. Dipindah ke hook 'saving' di sini supaya berlaku
        // untuk semua jalur tulis Eloquent (RelationManager baru, Artisan
        // command, dst), bukan cuma dua halaman Filament itu. Arah
        // sebaliknya (Pelanggaran.siswa_id berubah duluan) dijaga terpisah
        // di Pelanggaran::booted() — lihat komentar di sana.
        static::saving(function (self $suratPanggilan): void {
            if (blank($suratPanggilan->pelanggaran_id)) {
                return;
            }

            $pelanggaran = Pelanggaran::find($suratPanggilan->pelanggaran_id);

            if (! $pelanggaran || (string) $pelanggaran->siswa_id !== (string) $suratPanggilan->siswa_id) {
                $suratPanggilan->pelanggaran_id = null;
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

    public function pelanggaran(): BelongsTo
    {
        return $this->belongsTo(Pelanggaran::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->logOnlyDirty();
    }
}
