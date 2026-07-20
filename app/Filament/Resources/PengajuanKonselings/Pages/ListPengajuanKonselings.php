<?php

namespace App\Filament\Resources\PengajuanKonselings\Pages;

use App\Filament\Resources\PengajuanKonselings\PengajuanKonselingResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPengajuanKonselings extends ListRecords
{
    protected static string $resource = PengajuanKonselingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
