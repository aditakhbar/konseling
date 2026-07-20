<?php

namespace App\Filament\Resources\KonselingKelompoks\Pages;

use App\Filament\Resources\KonselingKelompoks\KonselingKelompokResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditKonselingKelompok extends EditRecord
{
    protected static string $resource = KonselingKelompokResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
