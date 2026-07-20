<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kelas extends Model
{
    protected $fillable = [
        'nama_kelas',
        'tingkat',
        'wali_kelas',
    ];

    public function siswas(): HasMany
    {
        return $this->hasMany(Siswa::class);
    }

    public function bimbinganKlasikals(): HasMany
    {
        return $this->hasMany(BimbinganKlasikal::class);
    }
}
