<?php

namespace App\Filament\Resources\Pelanggarans\Pages;

use App\Filament\Concerns\EnforcesOwnKonselorId;
use App\Filament\Resources\Pelanggarans\PelanggaranResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePelanggaran extends CreateRecord
{
    use EnforcesOwnKonselorId;

    protected static string $resource = PelanggaranResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return $this->overrideKonselorIdWithOwnIfLocked($data);
    }
}
