<?php

namespace App\Filament\Resources\RencanaStudiLanjuts\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class RencanaStudiLanjutForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('siswa_id')
                    ->relationship('siswa', 'nama')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('minat_jurusan')
                    ->required(),
                TextInput::make('rencana_perguruan_tinggi'),
                Textarea::make('catatan_konselor')
                    ->columnSpanFull(),
            ]);
    }
}
