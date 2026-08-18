<?php

namespace App\Filament\Resources\SuratPanggilans\Pages;

use App\Filament\Concerns\EnforcesOwnKonselorId;
use App\Filament\Resources\SuratPanggilans\SuratPanggilanResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSuratPanggilan extends CreateRecord
{
    use EnforcesOwnKonselorId;

    protected static string $resource = SuratPanggilanResource::class;

    // Pencocokan pelanggaran_id <-> siswa_id (dulu ClearsMismatchedPelanggaranSiswa
    // di sini) sekarang dijaga di SuratPanggilan::booted() lewat hook
    // 'saving', jadi berlaku otomatis di sini juga tanpa perlu dipanggil manual.
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return $this->overrideKonselorIdWithOwnIfLocked($data);
    }
}
