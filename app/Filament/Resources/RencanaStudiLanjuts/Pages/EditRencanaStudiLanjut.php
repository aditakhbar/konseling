<?php

namespace App\Filament\Resources\RencanaStudiLanjuts\Pages;

use App\Filament\Resources\RencanaStudiLanjuts\RencanaStudiLanjutResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRencanaStudiLanjut extends EditRecord
{
    protected static string $resource = RencanaStudiLanjutResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
