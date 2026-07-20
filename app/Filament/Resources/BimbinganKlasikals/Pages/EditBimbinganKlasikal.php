<?php

namespace App\Filament\Resources\BimbinganKlasikals\Pages;

use App\Filament\Resources\BimbinganKlasikals\BimbinganKlasikalResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBimbinganKlasikal extends EditRecord
{
    protected static string $resource = BimbinganKlasikalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
