<?php

namespace App\Filament\Concerns;

use App\Models\Pelanggaran;

/**
 * Dipakai di halaman form SuratPanggilan. Field "Terkait Pelanggaran"
 * difilter berdasarkan siswa yang dipilih, tapi kalau siswa diganti tanpa
 * pelanggaran_id ikut ter-reset (mis. lewat request yang dimanipulasi),
 * jangan sampai kesimpan surat panggilan untuk satu siswa yang "terkait
 * pelanggaran" milik siswa lain.
 */
trait ClearsMismatchedPelanggaranSiswa
{
    private function clearPelanggaranIfMismatchedSiswa(array $data): array
    {
        if (blank($data['pelanggaran_id'] ?? null)) {
            return $data;
        }

        $pelanggaran = Pelanggaran::find($data['pelanggaran_id']);

        // siswa_id dari form Livewire datang sebagai string, sedangkan
        // Pelanggaran::siswa_id di-load sebagai int dari database — bandingkan
        // sebagai string biar tidak false-positive dianggap mismatch.
        if (! $pelanggaran || (string) $pelanggaran->siswa_id !== (string) $data['siswa_id']) {
            $data['pelanggaran_id'] = null;
        }

        return $data;
    }
}
