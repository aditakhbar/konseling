<?php

namespace App\Filament\Resources\KonselingKelompoks\Pages;

use App\Filament\Resources\KonselingKelompoks\KonselingKelompokResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKonselingKelompoks extends ListRecords
{
    protected static string $resource = KonselingKelompokResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
