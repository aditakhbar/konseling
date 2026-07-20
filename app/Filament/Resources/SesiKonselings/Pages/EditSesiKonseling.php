<?php

namespace App\Filament\Resources\SesiKonselings\Pages;

use App\Filament\Resources\SesiKonselings\SesiKonselingResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSesiKonseling extends EditRecord
{
    protected static string $resource = SesiKonselingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
