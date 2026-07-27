<?php

namespace App\Filament\Resources\PengajuanKonselings\Schemas;

use App\Models\KategoriMasalah;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PengajuanKonselingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama')
                    ->required(),
                TextInput::make('nisn')
                    ->label('NISN'),
                TextInput::make('kelas'),
                Select::make('kategori_masalah')
                    ->options(fn (): array => KategoriMasalah::orderBy('nama')->pluck('nama', 'nama')->map(fn (string $nama): string => ucfirst($nama))->all())
                    ->required(),
                Textarea::make('keluhan')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('kontak_wa')
                    ->label('No. WhatsApp')
                    ->tel()
                    ->required(),
                DateTimePicker::make('jadwal_diinginkan')
                    ->native(false)
                    ->displayFormat('d/m/Y H:i:s'),
                Select::make('status')
                    ->options([
                        'baru' => 'Baru',
                        'diproses' => 'Diproses',
                        'ditindaklanjuti' => 'Ditindaklanjuti',
                        'ditolak' => 'Ditolak',
                    ])
                    ->default('baru')
                    ->required(),
                Textarea::make('catatan_admin')
                    ->label('Catatan Admin')
                    ->columnSpanFull(),
            ]);
    }
}
