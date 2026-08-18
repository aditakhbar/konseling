<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\DB;

/**
 * delete() bawaan Eloquent TIDAK dibungkus transaksi implisit (hanya
 * deleteOrFail() yang begitu, dan Filament's DeleteAction memanggil delete()
 * biasa). Model yang hook 'deleting'-nya melakukan side effect lain (mis.
 * melepas tautan PengajuanKonseling lewat PengajuanKonseling::releaseFromSesi())
 * sebelum baris ini benar-benar terhapus butuh keduanya atomik — kalau
 * delete()-nya gagal, side effect tadi ikut di-rollback, bukan malah
 * kepentok jadi state setengah jalan.
 *
 * Dipakai oleh Konselor & Siswa (keduanya cascade-delete SesiKonseling lewat
 * foreign key, jadi butuh melepas PengajuanKonseling terkait lebih dulu di
 * hook 'deleting') dan oleh SesiKonseling sendiri (hook 'deleting'-nya juga
 * melepas PengajuanKonseling terkait). Kalau model lain nanti butuh pola yang
 * sama, tinggal `use` trait ini alih-alih menyalin ulang override delete()-nya.
 */
trait WrapsDeleteInTransaction
{
    public function delete(): ?bool
    {
        return DB::transaction(fn () => parent::delete());
    }
}
