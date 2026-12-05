<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfilPerusahaan;
use App\Support\FileUpload;
use App\Support\PesanValidasi;
use Illuminate\Http\Request;

class ProfilPerusahaanController extends Controller
{
    private function aturan(): array
    {
        return [
            'nama_perusahaan' => 'required|string|max:150',
            'tagline' => 'nullable|string|max:150',
            'deskripsi' => 'required|string',
            'visi' => 'nullable|string',
            'misi' => 'nullable|string',
            'alamat' => 'nullable|string|max:255',
            'telepon' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:150',
            'website' => 'nullable|url|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function index()
    {
        $profils = ProfilPerusahaan::orderBy('id')->get();

        return view('admin.profil.index', compact('profils'));
    }

    public function create()
    {
        return view('admin.profil.form', ['profil' => new ProfilPerusahaan()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(), PesanValidasi::pesan());

        if ($request->hasFile('logo')) {
            $data['logo'] = FileUpload::simpan($request->file('logo'), 'profil');
        }

        ProfilPerusahaan::create($data);

        return redirect()->route('admin.profil.index')->with('success', 'Profil perusahaan berhasil ditambahkan.');
    }

    public function edit(ProfilPerusahaan $profil)
    {
        return view('admin.profil.form', compact('profil'));
    }

    public function update(Request $request, ProfilPerusahaan $profil)
    {
        $data = $request->validate($this->aturan(), PesanValidasi::pesan());

        if ($request->hasFile('logo')) {
            FileUpload::hapus($profil->logo);
            $data['logo'] = FileUpload::simpan($request->file('logo'), 'profil');
        }

        $profil->update($data);

        return redirect()->route('admin.profil.index')->with('success', 'Profil perusahaan berhasil diperbarui.');
    }

    public function destroy(ProfilPerusahaan $profil)
    {
        FileUpload::hapus($profil->logo);
        $profil->delete();

        return redirect()->route('admin.profil.index')->with('success', 'Profil perusahaan berhasil dihapus.');
    }
}
