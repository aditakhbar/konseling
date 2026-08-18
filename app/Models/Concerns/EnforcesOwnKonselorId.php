<?php

namespace App\Models\Concerns;

/**
 * Jaring pengaman terakhir di level model untuk kolom konselor_id, dipasang
 * di model yang datanya dibatasi ke identitas Guru BK yang login
 * (SesiKonseling, Pelanggaran, SuratPanggilan).
 *
 * Sebelumnya enforcement ini HANYA ada lewat method di
 * App\Filament\Concerns\EnforcesOwnKonselorId yang harus dipanggil manual di
 * setiap CreateRecord/EditRecord/RelationManager action (9 titik panggil) —
 * gampang lupa dipasang di titik baru. Hook 'saving' di sini jadi jaminan di
 * titik paling akhir sebelum data benar-benar ditulis ke database: apa pun
 * jalurnya (form Filament baru yang lupa memanggil override, RelationManager
 * action, Artisan command, bulk-edit), konselor_id tetap tidak bisa ditimpa
 * ke konselor lain atas nama akun yang terkunci.
 *
 * Trait Filament-nya sengaja tetap dipertahankan di titik-titik yang sudah
 * memanggilnya (defense-in-depth, dan supaya field yang ->disabled() di form
 * konsisten dengan nilai yang benar-benar tersimpan sebelum modal ditutup) —
 * trait ini adalah pengaman tambahan, bukan pengganti.
 *
 * Admin dan akun yang belum ditautkan konselor (lockedKonselorId() bernilai
 * null) tetap bebas menuliskan konselor_id apa pun, sama seperti trait
 * Filament-nya.
 */
trait EnforcesOwnKonselorId
{
    protected static function bootEnforcesOwnKonselorId(): void
    {
        static::saving(function ($model): void {
            $lockedKonselorId = auth()->user()?->lockedKonselorId();

            if ($lockedKonselorId !== null) {
                $model->konselor_id = $lockedKonselorId;
            }
        });
    }
}
