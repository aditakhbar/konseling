<?php

namespace App\Filament\Resources\SuratPanggilans\Pages;

use App\Filament\Concerns\EnforcesOwnKonselorId;
use App\Filament\Resources\SuratPanggilans\SuratPanggilanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSuratPanggilan extends EditRecord
{
    use EnforcesOwnKonselorId;

    protected static string $resource = SuratPanggilanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    // Pencocokan pelanggaran_id <-> siswa_id (dulu ClearsMismatchedPelanggaranSiswa
    // di sini) sekarang dijaga di SuratPanggilan::booted() lewat hook
    // 'saving', jadi berlaku otomatis di sini juga tanpa perlu dipanggil manual.
    protected function mutateFormDataBeforeSave(array $data): array
    {
        return $this->overrideKonselorIdWithOwnIfLocked($data);
    }
}
