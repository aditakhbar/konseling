<?php

namespace App\Filament\Resources\ChatThreads\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Schema;

class ChatThreadForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('siswa.nama')
                    ->label('Siswa')
                    ->disabled(),
                Select::make('konselor_id')
                    ->label('Konselor Penanggung Jawab')
                    ->relationship('konselor', 'nama')
                    ->default(fn () => auth()->user()?->scopedKonselorId())
                    ->afterStateHydrated(function (Component $component) {
                        if (blank($component->getState()) && filled($konselorId = auth()->user()?->scopedKonselorId())) {
                            $component->state($konselorId);
                        }
                    })
                    ->disabled(fn () => filled(auth()->user()?->scopedKonselorId()))
                    ->dehydrated()
                    ->searchable()
                    ->preload(),
                Select::make('status')
                    ->options([
                        'baru' => 'Baru',
                        'ditangani' => 'Ditangani',
                        'selesai' => 'Selesai',
                    ])
                    ->required(),
            ]);
    }
}
