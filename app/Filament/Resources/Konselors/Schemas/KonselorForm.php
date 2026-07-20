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
                    ->unique(ignoreRecord: true),
                TextInput::make('no_hp'),
                TextInput::make('bidang_keahlian'),
            ]);
    }
}
