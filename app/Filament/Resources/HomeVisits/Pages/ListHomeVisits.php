<?php

namespace App\Filament\Resources\HomeVisits\Pages;

use App\Filament\Resources\HomeVisits\HomeVisitResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListHomeVisits extends ListRecords
{
    protected static string $resource = HomeVisitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
