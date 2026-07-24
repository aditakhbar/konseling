<?php

namespace App\Http\Controllers;

use App\Models\SuratPanggilan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SuratPanggilanPdfController extends Controller
{
    public function __invoke(SuratPanggilan $suratPanggilan): Response
    {
        $konselorId = Auth::user()?->scopedKonselorId();

        abort_unless(
            $konselorId === null || $suratPanggilan->konselor_id === $konselorId,
            403
        );

        $pdf = Pdf::loadView('pdf.surat-panggilan', [
            'surat' => $suratPanggilan->load(['siswa.kelas', 'konselor', 'pelanggaran']),
        ]);

        return $pdf->stream('surat-panggilan-' . str($suratPanggilan->nomor_surat)->slug() . '.pdf');
    }
}
