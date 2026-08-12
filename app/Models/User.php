<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'konselor_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->hasAnyRole(['Admin', 'Guru BK']);
    }

    public function konselor(): BelongsTo
    {
        return $this->belongsTo(Konselor::class);
    }

    /**
     * ID konselor yang membatasi visibilitas data untuk akun ini, atau null
     * jika akun ini (Admin) tidak dibatasi sama sekali.
     *
     * Akun Guru BK yang belum ditautkan ke record Konselor manapun
     * mengembalikan 0 (bukan null) agar tetap dibatasi — tidak melihat
     * apa pun — alih-alih diperlakukan sama seperti Admin.
     */
    public function scopedKonselorId(): ?int
    {
        if ($this->hasRole('Admin')) {
            return null;
        }

        return $this->konselor_id ?? 0;
    }

    /**
     * ID konselor yang mengunci field konselor_id pada form pembuatan data
     * (Sesi Konseling, Pelanggaran, Surat Panggilan, dst) ke identitas Guru
     * BK yang login, atau null jika field itu boleh dipilih bebas — baik
     * karena akun ini Admin, maupun karena belum ditautkan ke konselor
     * manapun sehingga tidak ada nilai identitas yang bisa dikunci.
     *
     * Jangan pakai method ini untuk membatasi visibilitas/query data —
     * pakai scopedKonselorId() untuk itu. Keduanya sengaja berbeda: yang
     * ini boleh "tidak mengunci apa-apa" untuk akun belum tertaut (supaya
     * form tidak mengirim FK palsu dan gagal dengan error mentah), sedangkan
     * scopedKonselorId() harus tetap membatasi akun itu agar tidak melihat
     * data siapa pun.
     */
    public function lockedKonselorId(): ?int
    {
        return $this->hasRole('Admin') ? null : $this->konselor_id;
    }
}
