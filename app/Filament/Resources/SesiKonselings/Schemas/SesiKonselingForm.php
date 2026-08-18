<?php

namespace App\Filament\Resources\SesiKonselings\Schemas;

use App\Models\KategoriMasalah;
use App\Models\SesiKonseling;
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
                    ->default(fn () => auth()->user()?->lockedKonselorId())
                    ->disabled(fn () => filled(auth()->user()?->lockedKonselorId()))
                    ->dehydrated()
                    ->searchable()
                    ->preload()
                    ->required(),
                DateTimePicker::make('jadwal')
                    ->native(false)
                    ->displayFormat('d/m/Y H:i:s')
                    ->required(),
                Select::make('kategori_masalah')
                    ->options(function (?SesiKonseling $record): array {
                        $options = KategoriMasalah::orderBy('nama')->pluck('nama', 'nama')->map(fn (string $nama): string => ucfirst($nama))->all();

                        // sesi_konselings.kategori_masalah cuma string bebas
                        // (bukan FK ke kategori_masalahs) — kalau kategori asli
                        // record ini sudah di-rename/dihapus di data master,
                        // tetap sertakan nilai lamanya di opsi supaya field
                        // required ini tidak kehilangan nilai saat form dibuka.
                        // Sama seperti SesiKonselingsRelationManager.
                        if ($record !== null && filled($record->kategori_masalah) && ! isset($options[$record->kategori_masalah])) {
                            $options[$record->kategori_masalah] = ucfirst($record->kategori_masalah).' (kategori sudah tidak tersedia)';
                        }

                        return $options;
                    })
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
