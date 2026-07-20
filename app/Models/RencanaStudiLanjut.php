<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RencanaStudiLanjut extends Model
{
    protected $fillable = [
        'siswa_id',
        'minat_jurusan',
        'rencana_perguruan_tinggi',
        'catatan_konselor',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }
}
