<?php

namespace App\Filament\Resources\SuratPanggilans\Pages;

use App\Filament\Concerns\ClearsMismatchedPelanggaranSiswa;
use App\Filament\Concerns\EnforcesOwnKonselorId;
use App\Filament\Resources\SuratPanggilans\SuratPanggilanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSuratPanggilan extends EditRecord
{
    use ClearsMismatchedPelanggaranSiswa, EnforcesOwnKonselorId;

    protected static string $resource = SuratPanggilanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return $this->clearPelanggaranIfMismatchedSiswa(
            $this->overrideKonselorIdWithOwnIfLocked($data)
        );
    }
}
