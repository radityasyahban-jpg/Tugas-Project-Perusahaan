<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use App\Support\FileUpload;
use App\Support\PesanValidasi;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    private function aturan(bool $gambarWajib): array
    {
        return [
            'nama' => 'required|string|max:150',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'rute' => 'nullable|string|max:255',
            'jam_operasional' => 'nullable|string|max:255',
            'status' => 'required|in:Aktif,Informasi,Nonaktif',
            'url_pemesanan' => 'nullable|url|max:255',
            'gambar' => ($gambarWajib ? 'required' : 'nullable') . '|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function index(Request $request)
    {
        $layanans = Layanan::query()
            ->when($request->q, function ($q, $cari) {
                $q->where(function ($w) use ($cari) {
                    $w->where('nama', 'like', "%{$cari}%")->orWhere('kategori', 'like', "%{$cari}%");
                });
            })
            ->orderBy('kategori')
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.layanan.index', compact('layanans'));
    }

    public function create()
    {
        return view('admin.layanan.form', ['layanan' => new Layanan(['status' => 'Aktif'])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(true), PesanValidasi::pesan());
        $data['gambar'] = FileUpload::simpan($request->file('gambar'), 'layanan');

        Layanan::create($data);

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Layanan $layanan)
    {
        return view('admin.layanan.form', compact('layanan'));
    }

    public function update(Request $request, Layanan $layanan)
    {
        $data = $request->validate($this->aturan(false), PesanValidasi::pesan());

        if ($request->hasFile('gambar')) {
            FileUpload::hapus($layanan->gambar);
            $data['gambar'] = FileUpload::simpan($request->file('gambar'), 'layanan');
        }

        $layanan->update($data);

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Layanan $layanan)
    {
        FileUpload::hapus($layanan->gambar);
        $layanan->delete();

        return redirect()->route('admin.layanan.index')->with('success', 'Layanan berhasil dihapus.');
    }
}
