<?php

namespace App\Filament\Resources\PengajuanKonselings\Pages;

use App\Filament\Resources\PengajuanKonselings\PengajuanKonselingResource;
use Filament\Resources\Pages\ListRecords;

class ListPengajuanKonselings extends ListRecords
{
    protected static string $resource = PengajuanKonselingResource::class;

    protected function getHeaderActions(): array
    {
        // Pengajuan hanya boleh dibuat oleh siswa lewat form publik (lihat canCreate()).
        return [];
    }
}
