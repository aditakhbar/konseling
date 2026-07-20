<?php

namespace App\Filament\Resources\SuratPanggilans\Pages;

use App\Filament\Resources\SuratPanggilans\SuratPanggilanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSuratPanggilan extends EditRecord
{
    protected static string $resource = SuratPanggilanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
