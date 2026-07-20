<?php

namespace App\Filament\Resources\Konselors;

use App\Filament\Resources\Konselors\Pages\CreateKonselor;
use App\Filament\Resources\Konselors\Pages\EditKonselor;
use App\Filament\Resources\Konselors\Pages\ListKonselors;
use App\Filament\Resources\Konselors\Schemas\KonselorForm;
use App\Filament\Resources\Konselors\Tables\KonselorsTable;
use App\Models\Konselor;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class KonselorResource extends Resource
{
    protected static ?string $model = Konselor::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|\UnitEnum|null $navigationGroup = 'Data Master';

    protected static ?string $navigationLabel = 'Konselor';

    protected static ?string $modelLabel = 'Konselor';

    protected static ?string $pluralModelLabel = 'Konselor';

    public static function form(Schema $schema): Schema
    {
        return KonselorForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KonselorsTable::configure($table);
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
            'index' => ListKonselors::route('/'),
            'create' => CreateKonselor::route('/create'),
            'edit' => EditKonselor::route('/{record}/edit'),
        ];
    }
}
