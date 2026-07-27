<?php

namespace App\Filament\Resources\Konselors\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class KonselorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama')
                    ->required(),
                TextInput::make('nip')
                    ->label('NIP')
                    ->unique(ignoreRecord: true),
                TextInput::make('no_hp')
                    ->label('No. HP')
                    ->tel(),
                TextInput::make('jadwal')
                    ->label('Jadwal Piket')
                    ->placeholder('Contoh: Senin & Rabu, 08.00-11.00 WIB')
                    ->maxLength(255),
            ]);
    }
}
