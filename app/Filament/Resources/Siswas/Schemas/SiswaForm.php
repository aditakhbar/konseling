<?php

namespace App\Filament\Resources\Siswas\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SiswaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama')
                    ->required(),
                TextInput::make('nisn')
                    ->label('NISN')
                    ->required()
                    ->unique(ignoreRecord: true),
                Select::make('jenis_kelamin')
                    ->options([
                        'L' => 'Laki-laki',
                        'P' => 'Perempuan',
                    ])
                    ->required(),
                Select::make('kelas_id')
                    ->label('Kelas')
                    ->relationship('kelas', 'nama_kelas')
                    // Nonaktifkan widget searchable (ikon "x" clear + panah) khusus
                    // di halaman View: field ini sudah disabled total di sana (lihat
                    // ViewRecord::form()), jadi widget interaktifnya cuma kosmetik
                    // menyesatkan — bikin field kelihatan bisa diubah padahal tidak.
                    ->searchable(fn (?string $operation): bool => $operation !== 'view')
                    ->preload()
                    ->required(),
                TextInput::make('nama_ortu')
                    ->label('Nama Orang Tua/Wali'),
                TextInput::make('no_hp_ortu')
                    ->label('No. HP Orang Tua/Wali')
                    ->tel(),
            ]);
    }
}
