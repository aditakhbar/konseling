<?php

namespace App\Filament\Resources\KonselingKelompoks\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class KonselingKelompokForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('konselor_id')
                    ->relationship('konselor', 'nama')
                    ->searchable()
                    ->preload()
                    ->required(),
                DateTimePicker::make('tanggal')
                    ->required(),
                Select::make('kategori_masalah')
                    ->options([
                        'akademik' => 'Akademik',
                        'pribadi' => 'Pribadi',
                        'sosial' => 'Sosial',
                        'karir' => 'Karir',
                        'lainnya' => 'Lainnya',
                    ])
                    ->required(),
                Select::make('siswas')
                    ->label('Siswa')
                    ->relationship('siswas', 'nama')
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->required(),
                Textarea::make('catatan')
                    ->columnSpanFull(),
            ]);
    }
}
