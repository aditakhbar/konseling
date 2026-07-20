<?php

namespace App\Filament\Resources\AlihTanganKasuses\Pages;

use App\Filament\Resources\AlihTanganKasuses\AlihTanganKasusResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAlihTanganKasuses extends ListRecords
{
    protected static string $resource = AlihTanganKasusResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
