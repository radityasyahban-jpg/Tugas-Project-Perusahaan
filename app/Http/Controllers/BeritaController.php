<?php

namespace App\Http\Controllers;

use App\Models\Artikel;

class BeritaController extends Controller
{
    public function index()
    {
        $artikels = Artikel::where('status', 'Terbit')->latest()->paginate(6);

        return view('berita.index', compact('artikels'));
    }

    public function show(Artikel $artikel)
    {
        abort_unless($artikel->status === 'Terbit', 404);

        return view('berita.show', compact('artikel'));
    }
}
