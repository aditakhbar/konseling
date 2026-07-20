<?php

namespace App\Http\Controllers;

use App\Models\Konselor;
use Illuminate\Contracts\View\View;

class FrontendController extends Controller
{
    public function beranda(): View
    {
        return view('frontend.beranda');
    }

    public function profil(): View
    {
        return view('frontend.profil', [
            'konselors' => Konselor::orderBy('nama')->get(),
        ]);
    }
}
