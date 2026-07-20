<?php

namespace App\Filament\Resources\SuratPanggilans\Pages;

use App\Filament\Resources\SuratPanggilans\SuratPanggilanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSuratPanggilans extends ListRecords
{
    protected static string $resource = SuratPanggilanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
