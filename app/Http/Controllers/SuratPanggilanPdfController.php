<?php

namespace App\Http\Controllers;

use App\Models\SuratPanggilan;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\Response;

class SuratPanggilanPdfController extends Controller
{
    public function __invoke(SuratPanggilan $suratPanggilan): Response
    {
        $pdf = Pdf::loadView('pdf.surat-panggilan', [
            'surat' => $suratPanggilan->load(['siswa.kelas', 'konselor', 'pelanggaran']),
        ]);

        return $pdf->stream('surat-panggilan-' . str($suratPanggilan->nomor_surat)->slug() . '.pdf');
    }
}
