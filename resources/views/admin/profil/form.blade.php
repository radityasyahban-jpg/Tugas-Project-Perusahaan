@extends('layouts.admin')
@php($edit = $profil->exists)
@section('title', $edit ? 'Ubah Profil Perusahaan' : 'Tambah Profil Perusahaan')
@section('heading', $edit ? 'Ubah Profil Perusahaan' : 'Tambah Profil Perusahaan')
@section('content')
<div class="panel">
    <form action="{{ $edit ? route('admin.profil.update', $profil) : route('admin.profil.store') }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @if ($edit) @method('PUT') @endif

        <div class="row g-3 mb-3">
            <div class="col-md-7">
                <label for="nama_perusahaan" class="form-label fw-semibold">Nama Perusahaan <span class="text-danger">*</span></label>
                <input type="text" id="nama_perusahaan" name="nama_perusahaan" value="{{ old('nama_perusahaan', $profil->nama_perusahaan) }}" class="form-control @error('nama_perusahaan') is-invalid @enderror">
                @error('nama_perusahaan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-5">
                <label for="tagline" class="form-label fw-semibold">Tagline</label>
                <input type="text" id="tagline" name="tagline" value="{{ old('tagline', $profil->tagline) }}" class="form-control @error('tagline') is-invalid @enderror">
                @error('tagline')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="deskripsi" class="form-label fw-semibold">Deskripsi <span class="text-danger">*</span></label>
            <textarea id="deskripsi" name="deskripsi" rows="5" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $profil->deskripsi) }}</textarea>
            @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="visi" class="form-label fw-semibold">Visi</label>
                <textarea id="visi" name="visi" rows="3" class="form-control @error('visi') is-invalid @enderror">{{ old('visi', $profil->visi) }}</textarea>
                @error('visi')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label for="misi" class="form-label fw-semibold">Misi <span class="text-secondary fw-normal">(satu poin per baris)</span></label>
                <textarea id="misi" name="misi" rows="3" class="form-control @error('misi') is-invalid @enderror">{{ old('misi', $profil->misi) }}</textarea>
                @error('misi')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="alamat" class="form-label fw-semibold">Alamat</label>
                <input type="text" id="alamat" name="alamat" value="{{ old('alamat', $profil->alamat) }}" class="form-control @error('alamat') is-invalid @enderror">
                @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label for="telepon" class="form-label fw-semibold">Telepon</label>
                <input type="text" id="telepon" name="telepon" value="{{ old('telepon', $profil->telepon) }}" class="form-control @error('telepon') is-invalid @enderror">
                @error('telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label for="email" class="form-label fw-semibold">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $profil->email) }}" class="form-control @error('email') is-invalid @enderror">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label for="website" class="form-label fw-semibold">Website</label>
                <input type="text" id="website" name="website" value="{{ old('website', $profil->website) }}" class="form-control @error('website') is-invalid @enderror" placeholder="https://www.contoh.com">
                @error('website')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label for="logo" class="form-label fw-semibold">Logo (opsional, maks. 2 MB)</label>
                <input type="file" id="logo" name="logo" accept="image/*" class="form-control @error('logo') is-invalid @enderror">
                @error('logo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                @if ($edit && $profil->logo)
                    <div class="mt-2"><img src="{{ asset($profil->logo) }}" class="thumb-lg" alt="Logo saat ini"></div>
                @endif
            </div>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-kai">{{ $edit ? 'Simpan Perubahan' : 'Simpan' }}</button>
            <a href="{{ route('admin.profil.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
