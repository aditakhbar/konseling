<?php

namespace App\Filament\Resources\SuratPanggilans\Pages;

use App\Filament\Concerns\ClearsMismatchedPelanggaranSiswa;
use App\Filament\Concerns\EnforcesOwnKonselorId;
use App\Filament\Resources\SuratPanggilans\SuratPanggilanResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSuratPanggilan extends CreateRecord
{
    use ClearsMismatchedPelanggaranSiswa, EnforcesOwnKonselorId;

    protected static string $resource = SuratPanggilanResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return $this->clearPelanggaranIfMismatchedSiswa(
            $this->overrideKonselorIdWithOwnIfLocked($data)
        );
    }
}
