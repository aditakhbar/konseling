<?php

namespace App\Filament\Resources\HomeVisits\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class HomeVisitForm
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
                DatePicker::make('tanggal')
                    ->required(),
                Textarea::make('tujuan')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('hasil')
                    ->columnSpanFull(),
                Select::make('status')
                    ->options([
                        'direncanakan' => 'Direncanakan',
                        'selesai' => 'Selesai',
                        'dibatalkan' => 'Dibatalkan',
                    ])
                    ->default('direncanakan')
                    ->required(),
            ]);
    }
}
