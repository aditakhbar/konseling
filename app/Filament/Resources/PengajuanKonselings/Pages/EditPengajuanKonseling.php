<?php

namespace App\Filament\Resources\PengajuanKonselings\Pages;

use App\Filament\Resources\PengajuanKonselings\PengajuanKonselingResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPengajuanKonseling extends EditRecord
{
    protected static string $resource = PengajuanKonselingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
