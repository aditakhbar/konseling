<?php

namespace App\Filament\Resources\Pelanggarans\Pages;

use App\Filament\Concerns\EnforcesOwnKonselorId;
use App\Filament\Resources\Pelanggarans\PelanggaranResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPelanggaran extends EditRecord
{
    use EnforcesOwnKonselorId;

    protected static string $resource = PelanggaranResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return $this->overrideKonselorIdWithOwnIfLocked($data);
    }
}
