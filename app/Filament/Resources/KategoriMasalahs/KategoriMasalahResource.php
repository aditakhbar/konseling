<?php

namespace App\Filament\Resources\KategoriMasalahs;

use App\Filament\Resources\KategoriMasalahs\Pages\CreateKategoriMasalah;
use App\Filament\Resources\KategoriMasalahs\Pages\EditKategoriMasalah;
use App\Filament\Resources\KategoriMasalahs\Pages\ListKategoriMasalahs;
use App\Filament\Resources\KategoriMasalahs\Schemas\KategoriMasalahForm;
use App\Filament\Resources\KategoriMasalahs\Tables\KategoriMasalahsTable;
use App\Models\KategoriMasalah;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class KategoriMasalahResource extends Resource
{
    protected static ?string $model = KategoriMasalah::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static string|\UnitEnum|null $navigationGroup = 'Konseling';

    protected static ?string $navigationLabel = 'Kategori Masalah';

    protected static ?string $modelLabel = 'Kategori Masalah';

    protected static ?string $pluralModelLabel = 'Kategori Masalah';

    public static function form(Schema $schema): Schema
    {
        return KategoriMasalahForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KategoriMasalahsTable::configure($table);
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
            'index' => ListKategoriMasalahs::route('/'),
            'create' => CreateKategoriMasalah::route('/create'),
            'edit' => EditKategoriMasalah::route('/{record}/edit'),
        ];
    }
}
