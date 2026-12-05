<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\Galeri;
use App\Models\Layanan;
use App\Models\ProfilPerusahaan;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'total' => [
                'artikel' => Artikel::count(),
                'layanan' => Layanan::count(),
                'galeri' => Galeri::count(),
                'profil' => ProfilPerusahaan::count(),
            ],
            'artikelTerbit' => Artikel::where('status', 'Terbit')->count(),
            'artikelTerbaru' => Artikel::latest()->take(5)->get(),
            'layananTerbaru' => Layanan::latest()->take(5)->get(),
        ]);
    }
}
