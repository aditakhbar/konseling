<?php

namespace App\Filament\Resources\SesiKonselings\Schemas;

use App\Models\KategoriMasalah;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class SesiKonselingForm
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
                    ->default(fn () => auth()->user()?->scopedKonselorId())
                    ->disabled(fn () => filled(auth()->user()?->scopedKonselorId()))
                    ->dehydrated()
                    ->searchable()
                    ->preload()
                    ->required(),
                DateTimePicker::make('jadwal')
                    ->native(false)
                    ->displayFormat('d/m/Y H:i:s')
                    ->required(),
                Select::make('kategori_masalah')
                    ->options(fn (): array => KategoriMasalah::orderBy('nama')->pluck('nama', 'nama')->map(fn (string $nama): string => ucfirst($nama))->all())
                    ->required(),
                Select::make('status')
                    ->options([
                        'terjadwal' => 'Terjadwal',
                        'selesai' => 'Selesai',
                        'dibatalkan' => 'Dibatalkan',
                        'tidak_hadir' => 'Tidak Hadir',
                    ])
                    ->default('terjadwal')
                    ->required(),
                Textarea::make('catatan')
                    ->columnSpanFull(),
            ]);
    }
}
