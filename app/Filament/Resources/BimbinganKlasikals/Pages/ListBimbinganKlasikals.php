<?php

namespace App\Filament\Resources\BimbinganKlasikals\Pages;

use App\Filament\Resources\BimbinganKlasikals\BimbinganKlasikalResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBimbinganKlasikals extends ListRecords
{
    protected static string $resource = BimbinganKlasikalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
