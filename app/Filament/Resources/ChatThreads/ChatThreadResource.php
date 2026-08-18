<?php

namespace App\Filament\Resources\ChatThreads;

use App\Filament\Resources\ChatThreads\Pages\EditChatThread;
use App\Filament\Resources\ChatThreads\Pages\ListChatThreads;
use App\Filament\Resources\ChatThreads\RelationManagers\MessagesRelationManager;
use App\Filament\Resources\ChatThreads\Schemas\ChatThreadForm;
use App\Filament\Resources\ChatThreads\Tables\ChatThreadsTable;
use App\Models\ChatThread;
use App\Models\Siswa;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ChatThreadResource extends Resource
{
    protected static ?string $model = ChatThread::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static string|\UnitEnum|null $navigationGroup = 'Layanan Publik';

    protected static ?string $navigationLabel = 'Chat Siswa';

    protected static ?string $modelLabel = 'Chat';

    protected static ?string $pluralModelLabel = 'Chat Siswa';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withCount('messages')
            ->withExists(['messages as has_unread_siswa_messages' => fn (Builder $q) => $q
                ->where('sender_type', Siswa::class)
                ->whereNull('read_at')])
            ->visibleToScopedKonselor();
    }

    public static function getNavigationBadge(): ?string
    {
        // Dihitung dari pesan siswa yang belum dibaca staf, bukan cuma
        // status "baru" — supaya thread yang sudah "ditangani" tapi dapat
        // balasan susulan dari siswa tetap ikut ke-badge, bukan cuma thread
        // yang belum pernah disentuh sama sekali.
        //
        // Filament menghitung badge navigasi di setiap render halaman panel
        // (bukan cuma halaman chat) — sengaja TIDAK lewat getEloquentQuery()
        // di atas, supaya query badge ini tidak ikut menanggung beban
        // withCount('messages')/withExists(...) yang cuma relevan buat tabel
        // daftar chat, bukan buat badge ini. Scoping per-konselor tetap
        // dipakai ulang lewat scope model yang sama (visibleToScopedKonselor).
        $count = ChatThread::query()
            ->visibleToScopedKonselor()
            ->whereHas('messages', fn (Builder $q) => $q
                ->where('sender_type', Siswa::class)
                ->whereNull('read_at'))
            ->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return ChatThreadForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ChatThreadsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            MessagesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListChatThreads::route('/'),
            'edit' => EditChatThread::route('/{record}/edit'),
        ];
    }
}
