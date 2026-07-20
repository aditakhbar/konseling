<?php

namespace App\Filament\Resources\AlihTanganKasuses;

use App\Filament\Resources\AlihTanganKasuses\Pages\CreateAlihTanganKasus;
use App\Filament\Resources\AlihTanganKasuses\Pages\EditAlihTanganKasus;
use App\Filament\Resources\AlihTanganKasuses\Pages\ListAlihTanganKasuses;
use App\Filament\Resources\AlihTanganKasuses\Schemas\AlihTanganKasusForm;
use App\Filament\Resources\AlihTanganKasuses\Tables\AlihTanganKasusesTable;
use App\Models\AlihTanganKasus;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AlihTanganKasusResource extends Resource
{
    protected static ?string $model = AlihTanganKasus::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShare;

    protected static string|\UnitEnum|null $navigationGroup = 'Konseling';

    protected static ?string $navigationLabel = 'Alih Tangan Kasus';

    protected static ?string $modelLabel = 'Alih Tangan Kasus';

    protected static ?string $pluralModelLabel = 'Alih Tangan Kasus';

    public static function form(Schema $schema): Schema
    {
        return AlihTanganKasusForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AlihTanganKasusesTable::configure($table);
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
            'index' => ListAlihTanganKasuses::route('/'),
            'create' => CreateAlihTanganKasus::route('/create'),
            'edit' => EditAlihTanganKasus::route('/{record}/edit'),
        ];
    }
}
