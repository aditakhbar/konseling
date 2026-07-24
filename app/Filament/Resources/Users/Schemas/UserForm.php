<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Spatie\Permission\Models\Role;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama')
                    ->required(),
                TextInput::make('email')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true),
                TextInput::make('password')
                    ->password()
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->helperText('Kosongkan jika tidak ingin mengubah password.'),
                Select::make('roles')
                    ->relationship('roles', 'name')
                    ->options(Role::pluck('name', 'id'))
                    ->multiple()
                    ->required()
                    ->label('Role'),
                Select::make('konselor_id')
                    ->relationship('konselor', 'nama')
                    ->searchable()
                    ->preload()
                    ->label('Data Konselor'),
            ]);
    }
}
