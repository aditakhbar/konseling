<?php

namespace App\Filament\Resources\BimbinganKlasikals;

use App\Filament\Resources\BimbinganKlasikals\Pages\CreateBimbinganKlasikal;
use App\Filament\Resources\BimbinganKlasikals\Pages\EditBimbinganKlasikal;
use App\Filament\Resources\BimbinganKlasikals\Pages\ListBimbinganKlasikals;
use App\Filament\Resources\BimbinganKlasikals\Schemas\BimbinganKlasikalForm;
use App\Filament\Resources\BimbinganKlasikals\Tables\BimbinganKlasikalsTable;
use App\Models\BimbinganKlasikal;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BimbinganKlasikalResource extends Resource
{
    protected static ?string $model = BimbinganKlasikal::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPresentationChartBar;

    protected static string|\UnitEnum|null $navigationGroup = 'Konseling';

    protected static ?string $navigationLabel = 'Bimbingan Klasikal';

    protected static ?string $modelLabel = 'Bimbingan Klasikal';

    protected static ?string $pluralModelLabel = 'Bimbingan Klasikal';

    public static function form(Schema $schema): Schema
    {
        return BimbinganKlasikalForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BimbinganKlasikalsTable::configure($table);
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
            'index' => ListBimbinganKlasikals::route('/'),
            'create' => CreateBimbinganKlasikal::route('/create'),
            'edit' => EditBimbinganKlasikal::route('/{record}/edit'),
        ];
    }
}
