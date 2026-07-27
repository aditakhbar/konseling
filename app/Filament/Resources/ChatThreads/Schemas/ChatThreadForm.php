<?php

namespace App\Filament\Resources\ChatThreads\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ChatThreadForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('siswa.nama')
                    ->label('Siswa')
                    ->disabled(),
                TextInput::make('konselor.nama')
                    ->label('Konselor Penanggung Jawab')
                    ->disabled(),
            ]);
    }
}
