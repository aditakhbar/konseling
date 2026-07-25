<?php

namespace App\Filament\Resources\ChatThreads\RelationManagers;

use App\Models\ChatThread;
use App\Models\User;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\View as SchemaView;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class MessagesRelationManager extends RelationManager
{
    protected static string $relationship = 'messages';

    protected static ?string $title = 'Percakapan';

    protected static bool $isLazy = false;

    public string $newMessage = '';

    public function content(Schema $schema): Schema
    {
        /** @var ChatThread $thread */
        $thread = $this->getOwnerRecord();

        return $schema
            ->components([
                SchemaView::make('filament.relation-managers.chat-messages')
                    ->viewData(fn () => [
                        'thread' => $thread->refresh()->loadMissing('siswa', 'konselor'),
                        'messages' => $thread->messages()->with('sender')->orderBy('created_at')->get(),
                    ]),
            ]);
    }

    public function sendReply(): void
    {
        $data = $this->validate([
            'newMessage' => ['required', 'string', 'max:2000'],
        ]);

        /** @var ChatThread $thread */
        $thread = $this->getOwnerRecord();

        $thread->messages()->create([
            'sender_type' => User::class,
            'sender_id' => Auth::id(),
            'message' => $data['newMessage'],
        ]);

        $thread->update([
            'konselor_id' => $thread->konselor_id ?? Auth::user()?->konselor_id,
            'status' => 'ditangani',
            'last_message_at' => now(),
        ]);

        $this->newMessage = '';

        $this->dispatch('chat-message-sent');
    }
}
