<?php

namespace App\Filament\Resources\Konselors\Pages;

use App\Filament\Resources\Konselors\KonselorResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditKonselor extends EditRecord
{
    protected static string $resource = KonselorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
