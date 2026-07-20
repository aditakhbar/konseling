<?php

namespace App\Filament\Resources\AlihTanganKasuses\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class AlihTanganKasusForm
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
                Select::make('konselor_id')
                    ->relationship('konselor', 'nama')
                    ->searchable()
                    ->preload()
                    ->required(),
                DatePicker::make('tanggal_rujukan')
                    ->required(),
                TextInput::make('dirujuk_ke')
                    ->required()
                    ->placeholder('Psikolog RS X'),
                Textarea::make('alasan')
                    ->required()
                    ->columnSpanFull(),
                Select::make('status')
                    ->options([
                        'diajukan' => 'Diajukan',
                        'diterima' => 'Diterima',
                        'selesai' => 'Selesai',
                    ])
                    ->default('diajukan')
                    ->required(),
            ]);
    }
}
