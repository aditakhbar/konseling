<?php

namespace App\Filament\Resources\KategoriMasalahs\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class KategoriMasalahForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->helperText('Gunakan huruf kecil tanpa spasi, contoh: akademik, pribadi, sosial.'),
                Textarea::make('keterangan')
                    ->columnSpanFull(),
            ]);
    }
}
