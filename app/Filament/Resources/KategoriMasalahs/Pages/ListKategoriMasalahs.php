<?php

namespace App\Filament\Resources\KategoriMasalahs\Pages;

use App\Filament\Resources\KategoriMasalahs\KategoriMasalahResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKategoriMasalahs extends ListRecords
{
    protected static string $resource = KategoriMasalahResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
