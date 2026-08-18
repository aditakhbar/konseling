<?php

namespace App\Filament\Resources\Konselors\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class KonselorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('foto')
                    ->label('Foto')
                    ->image()
                    ->avatar()
                    ->disk('public')
                    ->directory('konselor')
                    ->helperText('Ditampilkan di halaman Profil BK publik. Kosongkan untuk memakai avatar inisial nama.'),
                TextInput::make('nama')
                    ->required()
                    // Guru BK boleh edit profilnya sendiri (lihat
                    // KonselorResource::getAuthorizationResponse()), tapi
                    // identitas resmi (nama, NIP) tetap Admin-only — sama
                    // seperti biodata Siswa yang juga dikunci ke Admin.
                    // Guru BK cukup bisa ubah foto/no. HP/jadwal piket.
                    ->disabled(fn (): bool => ! (auth()->user()?->hasRole('Admin') ?? false)),
                TextInput::make('nip')
                    ->label('NIP')
                    ->unique(ignoreRecord: true)
                    ->disabled(fn (): bool => ! (auth()->user()?->hasRole('Admin') ?? false)),
                TextInput::make('no_hp')
                    ->label('No. HP')
                    ->tel(),
                TextInput::make('jadwal')
                    ->label('Jadwal Piket')
                    ->placeholder('Contoh: Senin & Rabu, 08.00-11.00 WIB')
                    ->maxLength(255),
            ]);
    }
}
