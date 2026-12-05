<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Galeri;
use App\Models\Layanan;
use App\Models\ProfilPerusahaan;

class CompanyProfileController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'profil' => ProfilPerusahaan::orderBy('id')->first(),
            'layananUtama' => Layanan::where('status', 'Aktif')->orderBy('id')->take(3)->get(),
            'galeris' => Galeri::latest()->take(8)->get(),
            'beritaTerbaru' => Artikel::where('status', 'Terbit')->latest()->take(3)->get(),
            'jumlah' => [
                'layanan' => Layanan::count(),
                'berita' => Artikel::where('status', 'Terbit')->count(),
                'galeri' => Galeri::count(),
            ],
        ]);
    }

    public function profile()
    {
        // Profil yang tampil di website = data pertama di tabel profil_perusahaans.
        $profil = ProfilPerusahaan::orderBy('id')->first();

        return view('pages.profile', compact('profil'));
    }

    public function contact()
    {
        $profil = ProfilPerusahaan::orderBy('id')->first();

        return view('pages.contact', compact('profil'));
    }
}