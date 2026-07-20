<?php

namespace App\Filament\Resources\SesiKonselings\Pages;

use App\Filament\Resources\SesiKonselings\SesiKonselingResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSesiKonselings extends ListRecords
{
    protected static string $resource = SesiKonselingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
