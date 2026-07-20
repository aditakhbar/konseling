<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Konselor extends Model
{
    use LogsActivity;

    protected $fillable = [
        'nama',
        'nip',
        'no_hp',
        'bidang_keahlian',
    ];

    public function sesiKonselings(): HasMany
    {
        return $this->hasMany(SesiKonseling::class);
    }

    public function pelanggarans(): HasMany
    {
        return $this->hasMany(Pelanggaran::class);
    }

    public function bimbinganKlasikals(): HasMany
    {
        return $this->hasMany(BimbinganKlasikal::class);
    }

    public function konselingKelompoks(): HasMany
    {
        return $this->hasMany(KonselingKelompok::class);
    }

    public function alihTanganKasus(): HasMany
    {
        return $this->hasMany(AlihTanganKasus::class);
    }

    public function homeVisits(): HasMany
    {
        return $this->hasMany(HomeVisit::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->logOnlyDirty();
    }
}
