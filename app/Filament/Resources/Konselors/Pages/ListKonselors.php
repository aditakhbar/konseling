<?php

namespace App\Filament\Resources\Konselors\Pages;

use App\Filament\Resources\Konselors\KonselorResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKonselors extends ListRecords
{
    protected static string $resource = KonselorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
