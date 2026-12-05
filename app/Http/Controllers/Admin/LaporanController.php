<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    private function dataLayanan(Request $request)
    {
        return Layanan::query()
            ->when($request->kategori, fn ($q, $kategori) => $q->where('kategori', $kategori))
            ->orderBy('kategori')
            ->orderBy('nama')
            ->get();
    }

    /** Tampilan laporan di browser (pratinjau). */
    public function layanan(Request $request)
    {
        return view('admin.laporan.layanan', [
            'layanans' => $this->dataLayanan($request),
            'daftarKategori' => Layanan::select('kategori')->distinct()->orderBy('kategori')->pluck('kategori'),
        ]);
    }

    /** Export laporan ke PDF memakai DomPDF. */
    public function layananPdf(Request $request)
    {
        $pdf = Pdf::loadView('admin.laporan.layanan-pdf', [
            'layanans' => $this->dataLayanan($request),
            'kategori' => $request->kategori,
            'dicetak' => now()->format('d-m-Y H:i'),
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-layanan-' . now()->format('Ymd') . '.pdf');
    }
}
