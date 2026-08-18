<?php

namespace App\Filament\Concerns;

/**
 * Dipakai di halaman/komponen yang formnya punya field konselor_id yang
 * dikunci ke identitas Guru BK yang login (lihat User::lockedKonselorId()).
 *
 * ->disabled() pada field itu cuma pengaman di sisi client (Livewire).
 * overrideKonselorIdWithOwnIfLocked() di bawah ini menimpa ulang konselor_id
 * di server tepat sebelum data disimpan, supaya request yang dimanipulasi
 * tidak bisa menimpakan record ke konselor lain — Admin dan akun yang belum
 * ditautkan konselor (lockedKonselorId() bernilai null) tetap bebas memilih
 * apa pun yang mereka kirim.
 *
 * `use` trait ini saja TIDAK CUKUP untuk field yang ->disabled() di form —
 * trait ini sengaja tidak mendefinisikan mutateFormDataBeforeCreate()/
 * mutateFormDataBeforeSave() sendiri (supaya tidak diam-diam menimpa override
 * milik kelas yang butuh menggabungkannya dengan mutasi lain, seperti
 * CreateSuratPanggilan). Panggil overrideKonselorIdWithOwnIfLocked() secara
 * eksplisit di setiap kelas/komponen pemakai:
 * - CreateRecord/EditRecord: definisikan mutateFormDataBeforeCreate()/
 *   mutateFormDataBeforeSave() sendiri yang memanggilnya (lihat
 *   CreatePelanggaran/EditPelanggaran, CreateSesiKonseling/EditSesiKonseling).
 * - RelationManager: panggil lewat ->mutateFormDataUsing() di setiap
 *   CreateAction/EditAction-nya (lihat SesiKonselingsRelationManager &
 *   PelanggaransRelationManager).
 *
 * Sebagai jaring pengaman terakhir kalau ada titik panggil baru yang lupa
 * memasang ini, model-model terkait (SesiKonseling, Pelanggaran,
 * SuratPanggilan) juga memakai App\Models\Concerns\EnforcesOwnKonselorId,
 * yang menegakkan aturan yang sama lewat hook 'saving' di level model —
 * berlaku untuk semua jalur tulis, bukan cuma yang memanggil trait ini.
 */
trait EnforcesOwnKonselorId
{
    protected function overrideKonselorIdWithOwnIfLocked(array $data): array
    {
        $lockedKonselorId = auth()->user()?->lockedKonselorId();

        if ($lockedKonselorId !== null) {
            $data['konselor_id'] = $lockedKonselorId;
        }

        return $data;
    }
}
