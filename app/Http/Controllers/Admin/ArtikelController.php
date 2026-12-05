<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Support\FileUpload;
use App\Support\PesanValidasi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArtikelController extends Controller
{
    private function aturan(): array
    {
        return [
            'judul' => 'required|string|max:150',
            'isi' => 'required|string',
            'status' => 'required|in:Terbit,Draft',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function index(Request $request)
    {
        $artikels = Artikel::query()
            ->when($request->q, fn ($q, $cari) => $q->where('judul', 'like', "%{$cari}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.artikel.index', compact('artikels'));
    }

    public function create()
    {
        return view('admin.artikel.form', ['artikel' => new Artikel(['status' => 'Terbit'])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(), PesanValidasi::pesan());

        if ($request->hasFile('gambar')) {
            $data['gambar'] = FileUpload::simpan($request->file('gambar'), 'artikel');
        }
        $data['slug'] = $this->buatSlug($data['judul']);

        Artikel::create($data);

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Artikel $artikel)
    {
        return view('admin.artikel.form', compact('artikel'));
    }

    public function update(Request $request, Artikel $artikel)
    {
        $data = $request->validate($this->aturan(), PesanValidasi::pesan());

        if ($request->hasFile('gambar')) {
            FileUpload::hapus($artikel->gambar);
            $data['gambar'] = FileUpload::simpan($request->file('gambar'), 'artikel');
        }

        $artikel->update($data);

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Artikel $artikel)
    {
        FileUpload::hapus($artikel->gambar);
        $artikel->delete();

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil dihapus.');
    }

    private function buatSlug(string $judul): string
    {
        $dasar = Str::slug($judul) ?: 'artikel';
        $slug = $dasar;
        $i = 2;

        while (Artikel::where('slug', $slug)->exists()) {
            $slug = $dasar . '-' . $i++;
        }

        return $slug;
    }
}
