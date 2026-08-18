<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * Local scope untuk model yang datanya dibatasi per-konselor lewat kolom
 * konselor_id langsung (SesiKonseling, Pelanggaran, SuratPanggilan,
 * ChatThread).
 *
 * Sebelumnya pola "$konselorId = auth()->user()?->scopedKonselorId(); if
 * ($konselorId !== null) { $query->where('konselor_id', $konselorId); }"
 * disalin-tempel di banyak tempat berbeda (getEloquentQuery() tiap resource,
 * modifyQueryUsing() tiap RelationManager, opsi Select form, stats widget).
 * Kalau aturan scoping berubah, semua titik itu harus ikut diedit serentak —
 * kelewat satu berarti kebocoran data lintas konselor yang diam-diam, persis
 * kelas bug yang harus diperbaiki di commit 60519bd. Sekarang cukup satu
 * definisi di sini, dipakai lewat ->visibleToScopedKonselor().
 *
 * Siswa dan PengajuanKonseling SENGAJA tidak pakai trait ini — keduanya tidak
 * punya kolom konselor_id langsung; scoping-nya lewat whereHas ke relasi lain
 * (lihat SiswaResource/PengajuanKonselingResource).
 */
trait ScopedToOwnKonselor
{
    public function scopeVisibleToScopedKonselor(Builder $query): Builder
    {
        $konselorId = auth()->user()?->scopedKonselorId();

        if ($konselorId !== null) {
            $query->where('konselor_id', $konselorId);
        }

        return $query;
    }
}
