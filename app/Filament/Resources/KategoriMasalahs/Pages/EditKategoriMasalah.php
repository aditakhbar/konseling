<?php

namespace App\Filament\Resources\KategoriMasalahs\Pages;

use App\Filament\Resources\KategoriMasalahs\KategoriMasalahResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditKategoriMasalah extends EditRecord
{
    protected static string $resource = KategoriMasalahResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
