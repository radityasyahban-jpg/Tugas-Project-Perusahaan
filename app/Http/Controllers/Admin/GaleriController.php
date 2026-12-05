<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use App\Support\FileUpload;
use App\Support\PesanValidasi;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    private function aturan(bool $gambarWajib): array
    {
        return [
            'judul' => 'required|string|max:150',
            'deskripsi' => 'nullable|string|max:500',
            'gambar' => ($gambarWajib ? 'required' : 'nullable') . '|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function index(Request $request)
    {
        $galeris = Galeri::query()
            ->when($request->q, fn ($q, $cari) => $q->where('judul', 'like', "%{$cari}%"))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.galeri.index', compact('galeris'));
    }

    public function create()
    {
        return view('admin.galeri.form', ['galeri' => new Galeri()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(true), PesanValidasi::pesan());
        $data['gambar'] = FileUpload::simpan($request->file('gambar'), 'galeri');

        Galeri::create($data);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(Galeri $galeri)
    {
        return view('admin.galeri.form', compact('galeri'));
    }

    public function update(Request $request, Galeri $galeri)
    {
        $data = $request->validate($this->aturan(false), PesanValidasi::pesan());

        if ($request->hasFile('gambar')) {
            FileUpload::hapus($galeri->gambar);
            $data['gambar'] = FileUpload::simpan($request->file('gambar'), 'galeri');
        }

        $galeri->update($data);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(Galeri $galeri)
    {
        FileUpload::hapus($galeri->gambar);
        $galeri->delete();

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil dihapus.');
    }
}
