<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class LoginHistory extends Model
{
    protected $fillable = [
        'guard',
        'loginable_type',
        'loginable_id',
        'identifier',
        'status',
        'ip_address',
        'user_agent',
    ];

    public function loginable(): MorphTo
    {
        return $this->morphTo();
    }

    protected function displayName(): Attribute
    {
        return Attribute::make(
            get: fn (): ?string => match (true) {
                $this->loginable instanceof User => $this->loginable->name,
                $this->loginable instanceof Siswa => $this->loginable->nama,
                default => null,
            },
        );
    }
}
