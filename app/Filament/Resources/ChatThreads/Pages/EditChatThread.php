<?php

namespace App\Filament\Resources\ChatThreads\Pages;

use App\Filament\Resources\ChatThreads\ChatThreadResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditChatThread extends EditRecord
{
    protected static string $resource = ChatThreadResource::class;

    public function getTitle(): string
    {
        $namaSiswa = $this->getRecord()->siswa?->nama;

        return $namaSiswa ? "Percakapan dengan {$namaSiswa}" : 'Percakapan';
    }

    public function getBreadcrumb(): string
    {
        return 'Percakapan';
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['siswa'] = ['nama' => $this->getRecord()->siswa?->nama];
        $data['konselor'] = ['nama' => $this->getRecord()->konselor?->nama];

        return $data;
    }
}
