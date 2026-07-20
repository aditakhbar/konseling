<?php

namespace App\Filament\Pages;

use App\Models\AlihTanganKasus;
use App\Models\BimbinganKlasikal;
use App\Models\HomeVisit;
use App\Models\Konselor;
use App\Models\KonselingKelompok;
use App\Models\Pelanggaran;
use App\Models\SesiKonseling;
use BackedEnum;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class LaporanBulanan extends Page
{
    protected string $view = 'filament.pages.laporan-bulanan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentChartBar;

    protected static ?string $navigationLabel = 'Laporan Bulanan';

    protected static ?string $title = 'Laporan Bulanan/Semester';

    public ?int $bulan = null;

    public ?int $tahun = null;

    public ?int $konselorId = null;

    public function mount(): void
    {
        $this->bulan = now()->month;
        $this->tahun = now()->year;
    }

    public function getKonselors(): Collection
    {
        return Konselor::orderBy('nama')->pluck('nama', 'id');
    }

    public function getBulanOptions(): array
    {
        return [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
    }

    public function getTahunOptions(): array
    {
        $tahunSekarang = (int) now()->year;

        return collect(range($tahunSekarang - 2, $tahunSekarang + 1))
            ->mapWithKeys(fn (int $tahun): array => [$tahun => (string) $tahun])
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    public function getRingkasan(): array
    {
        $filterKonselor = fn (Builder $query): Builder => $this->konselorId
            ? $query->where('konselor_id', $this->konselorId)
            : $query;

        return [
            'sesi_konseling' => $filterKonselor(SesiKonseling::query())
                ->whereMonth('jadwal', $this->bulan)
                ->whereYear('jadwal', $this->tahun)
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status'),
            'pelanggaran' => $filterKonselor(Pelanggaran::query())
                ->whereMonth('tanggal_kejadian', $this->bulan)
                ->whereYear('tanggal_kejadian', $this->tahun)
                ->selectRaw('kategori, count(*) as total')
                ->groupBy('kategori')
                ->pluck('total', 'kategori'),
            'home_visit' => $filterKonselor(HomeVisit::query())
                ->whereMonth('tanggal', $this->bulan)
                ->whereYear('tanggal', $this->tahun)
                ->count(),
            'bimbingan_klasikal' => $filterKonselor(BimbinganKlasikal::query())
                ->whereMonth('tanggal', $this->bulan)
                ->whereYear('tanggal', $this->tahun)
                ->count(),
            'konseling_kelompok' => $filterKonselor(KonselingKelompok::query())
                ->whereMonth('tanggal', $this->bulan)
                ->whereYear('tanggal', $this->tahun)
                ->count(),
            'alih_tangan_kasus' => $filterKonselor(AlihTanganKasus::query())
                ->whereMonth('tanggal_rujukan', $this->bulan)
                ->whereYear('tanggal_rujukan', $this->tahun)
                ->count(),
        ];
    }

    public function exportPdf()
    {
        $pdf = Pdf::loadView('pdf.laporan-bulanan', [
            'bulanLabel' => $this->getBulanOptions()[$this->bulan] ?? $this->bulan,
            'tahun' => $this->tahun,
            'konselor' => $this->konselorId ? Konselor::find($this->konselorId) : null,
            'ringkasan' => $this->getRingkasan(),
        ]);

        return response()->streamDownload(
            fn () => print($pdf->output()),
            "laporan-bulanan-{$this->bulan}-{$this->tahun}.pdf"
        );
    }
}
