<?php

namespace App\Filament\Resources\HomeVisits;

use App\Filament\Resources\HomeVisits\Pages\CreateHomeVisit;
use App\Filament\Resources\HomeVisits\Pages\EditHomeVisit;
use App\Filament\Resources\HomeVisits\Pages\ListHomeVisits;
use App\Filament\Resources\HomeVisits\Schemas\HomeVisitForm;
use App\Filament\Resources\HomeVisits\Tables\HomeVisitsTable;
use App\Models\HomeVisit;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class HomeVisitResource extends Resource
{
    protected static ?string $model = HomeVisit::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHomeModern;

    protected static string|\UnitEnum|null $navigationGroup = 'Konseling';

    protected static ?string $navigationLabel = 'Home Visit';

    protected static ?string $modelLabel = 'Home Visit';

    protected static ?string $pluralModelLabel = 'Home Visit';

    public static function form(Schema $schema): Schema
    {
        return HomeVisitForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HomeVisitsTable::configure($table);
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
            'index' => ListHomeVisits::route('/'),
            'create' => CreateHomeVisit::route('/create'),
            'edit' => EditHomeVisit::route('/{record}/edit'),
        ];
    }
}
