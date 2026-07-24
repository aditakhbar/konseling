<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Illuminate\Contracts\View\View;

class ArtikelController extends Controller
{
    public function index(): View
    {
        return view('frontend.artikel.index', [
            'artikels' => Artikel::published()
                ->orderByDesc('published_at')
                ->paginate(9),
        ]);
    }

    public function show(Artikel $artikel): View
    {
        abort_unless($artikel->status === 'published', 404);

        return view('frontend.artikel.show', [
            'artikel' => $artikel,
            'artikelLain' => Artikel::published()
                ->where('id', '!=', $artikel->id)
                ->orderByDesc('published_at')
                ->limit(3)
                ->get(),
        ]);
    }
}
