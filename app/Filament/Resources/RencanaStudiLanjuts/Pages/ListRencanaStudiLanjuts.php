<?php

namespace App\Filament\Resources\RencanaStudiLanjuts\Pages;

use App\Filament\Resources\RencanaStudiLanjuts\RencanaStudiLanjutResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRencanaStudiLanjuts extends ListRecords
{
    protected static string $resource = RencanaStudiLanjutResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
