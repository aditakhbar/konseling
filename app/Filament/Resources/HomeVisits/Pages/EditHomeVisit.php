<?php

namespace App\Filament\Resources\HomeVisits\Pages;

use App\Filament\Resources\HomeVisits\HomeVisitResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditHomeVisit extends EditRecord
{
    protected static string $resource = HomeVisitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
