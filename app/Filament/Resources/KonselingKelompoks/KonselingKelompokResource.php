<?php

namespace App\Filament\Resources\KonselingKelompoks;

use App\Filament\Resources\KonselingKelompoks\Pages\CreateKonselingKelompok;
use App\Filament\Resources\KonselingKelompoks\Pages\EditKonselingKelompok;
use App\Filament\Resources\KonselingKelompoks\Pages\ListKonselingKelompoks;
use App\Filament\Resources\KonselingKelompoks\Schemas\KonselingKelompokForm;
use App\Filament\Resources\KonselingKelompoks\Tables\KonselingKelompoksTable;
use App\Models\KonselingKelompok;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class KonselingKelompokResource extends Resource
{
    protected static ?string $model = KonselingKelompok::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|\UnitEnum|null $navigationGroup = 'Konseling';

    protected static ?string $navigationLabel = 'Konseling Kelompok';

    protected static ?string $modelLabel = 'Konseling Kelompok';

    protected static ?string $pluralModelLabel = 'Konseling Kelompok';

    public static function form(Schema $schema): Schema
    {
        return KonselingKelompokForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KonselingKelompoksTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKonselingKelompoks::route('/'),
            'create' => CreateKonselingKelompok::route('/create'),
            'edit' => EditKonselingKelompok::route('/{record}/edit'),
        ];
    }
}
