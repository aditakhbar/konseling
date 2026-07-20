<?php

namespace App\Filament\Resources\AlihTanganKasuses\Pages;

use App\Filament\Resources\AlihTanganKasuses\AlihTanganKasusResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAlihTanganKasus extends EditRecord
{
    protected static string $resource = AlihTanganKasusResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
