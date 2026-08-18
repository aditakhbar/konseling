<?php

namespace App\Filament\Concerns;

use Illuminate\Auth\Access\Response;
use Illuminate\Database\Eloquent\Model;

/**
 * Untuk Resource yang datanya boleh DIBACA semua staf BK, tapi
 * dibuat/diubah/dihapus dibatasi Admin saja (Kelas, Siswa) — biodata master
 * tetap satu sumber kebenaran.
 *
 * Sengaja override getAuthorizationResponse() (bukan canCreate/canEdit/
 * canDelete/canDeleteAny satu-satu): tombol Edit dan aksi bulk Delete di
 * tabel Filament resolve otorisasinya lewat getEditAuthorizationResponse()/
 * getDeleteAnyAuthorizationResponse(), bukan lewat canEdit()/canDeleteAny().
 * Override canX() saja akan mengamankan route halaman tapi tidak
 * mengamankan tombol tabelnya.
 *
 * Resource yang aturannya sudah beda bentuk (KonselorResource, punya
 * pengecualian self-edit; UserResource, deny total non-Admin; LoginHistoryResource,
 * create/update selalu ditolak) SENGAJA tidak dipaksa pakai trait ini — akan
 * lebih membingungkan daripada menyalin ~8 baris identik ini apa adanya.
 */
trait RestrictsMutationsToAdmin
{
    public static function getAuthorizationResponse(string $action, ?Model $record = null): Response
    {
        if (in_array($action, ['create', 'update', 'delete', 'deleteAny'], true)
            && ! (auth()->user()?->hasRole('Admin') ?? false)) {
            return Response::deny();
        }

        return parent::getAuthorizationResponse($action, $record);
    }
}
