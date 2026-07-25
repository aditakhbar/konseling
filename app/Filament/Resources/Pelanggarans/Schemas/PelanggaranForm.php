<?php

namespace App\Filament\Resources\Pelanggarans\Schemas;

use App\Models\Konselor;
use App\Models\Siswa;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PelanggaranForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('siswa_id')
                    ->label('Siswa')
                    ->options(fn () => Siswa::orderBy('nama')->pluck('nama', 'id'))
                    ->searchable()
                    ->required(),
                Select::make('konselor_id')
                    ->label('Konselor')
                    ->options(fn () => Konselor::orderBy('nama')->pluck('nama', 'id'))
                    ->default(fn () => auth()->user()?->scopedKonselorId())
                    ->disabled(fn () => filled(auth()->user()?->scopedKonselorId()))
                    ->dehydrated()
                    ->searchable()
                    ->required(),
                DatePicker::make('tanggal_kejadian')
                    ->required(),
                Select::make('kategori')
                    ->options([
                        'ringan' => 'Ringan',
                        'sedang' => 'Sedang',
                        'berat' => 'Berat',
                    ])
                    ->required(),
                TextInput::make('poin_pelanggaran')
                    ->label('Poin Pelanggaran')
                    ->numeric()
                    ->minValue(0)
                    ->required(),
                Select::make('status')
                    ->options([
                        'baru' => 'Baru',
                        'diproses' => 'Diproses',
                        'selesai' => 'Selesai',
                    ])
                    ->default('baru')
                    ->required(),
                Textarea::make('deskripsi')
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('tindak_lanjut')
                    ->label('Tindak Lanjut')
                    ->helperText('Tindakan yang telah/akan dilakukan pihak sekolah (opsional).')
                    ->columnSpanFull(),
            ]);
    }
}
