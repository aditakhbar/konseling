<?php

namespace App\Filament\Resources\Artikels\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class ArtikelForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('judul')
                    ->required()
                    ->maxLength(150)
                    ->columnSpanFull(),
                TextInput::make('slug')
                    ->helperText('Kosongkan untuk dibuat otomatis dari judul.')
                    ->maxLength(150)
                    ->columnSpanFull(),
                TextInput::make('ringkasan')
                    ->label('Ringkasan')
                    ->helperText('Cuplikan singkat yang tampil di daftar artikel.')
                    ->maxLength(200)
                    ->columnSpanFull(),
                FileUpload::make('gambar_sampul')
                    ->label('Gambar Sampul')
                    ->image()
                    ->disk('public')
                    ->directory('artikel')
                    ->columnSpanFull(),
                RichEditor::make('konten')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('penulis')
                    ->default(fn () => Auth::user()?->name)
                    ->required(),
                Select::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Terbit',
                    ])
                    ->default('draft')
                    ->required(),
            ]);
    }
}
