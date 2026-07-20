<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlihTanganKasus extends Model
{
    protected $table = 'alih_tangan_kasus';

    protected $fillable = [
        'siswa_id',
        'konselor_id',
        'tanggal_rujukan',
        'dirujuk_ke',
        'alasan',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_rujukan' => 'date',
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
}
