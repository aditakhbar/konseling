<?php

namespace App\Filament\Resources\SesiKonselings;

use App\Filament\Resources\SesiKonselings\Pages\CreateSesiKonseling;
use App\Filament\Resources\SesiKonselings\Pages\EditSesiKonseling;
use App\Filament\Resources\SesiKonselings\Pages\ListSesiKonselings;
use App\Filament\Resources\SesiKonselings\Schemas\SesiKonselingForm;
use App\Filament\Resources\SesiKonselings\Tables\SesiKonselingsTable;
use App\Models\SesiKonseling;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SesiKonselingResource extends Resource
{
    protected static ?string $model = SesiKonseling::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static string|\UnitEnum|null $navigationGroup = 'Konseling';

    protected static ?string $navigationLabel = 'Sesi Konseling';

    protected static ?string $modelLabel = 'Sesi Konseling';

    protected static ?string $pluralModelLabel = 'Sesi Konseling';

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $konselorId = auth()->user()?->scopedKonselorId();

        if ($konselorId !== null) {
            $query->where('konselor_id', $konselorId);
        }

        return $query;
    }

    public static function form(Schema $schema): Schema
    {
        return SesiKonselingForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SesiKonselingsTable::configure($table);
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
            'index' => ListSesiKonselings::route('/'),
            'create' => CreateSesiKonseling::route('/create'),
            'edit' => EditSesiKonseling::route('/{record}/edit'),
        ];
    }
}
