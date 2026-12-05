@extends('layouts.admin')
@php($edit = $galeri->exists)
@section('title', $edit ? 'Ubah Foto Galeri' : 'Tambah Foto Galeri')
@section('heading', $edit ? 'Ubah Foto Galeri' : 'Tambah Foto Galeri')
@section('content')
<div class="panel">
    <form action="{{ $edit ? route('admin.galeri.update', $galeri) : route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @if ($edit) @method('PUT') @endif

        <div class="mb-3">
            <label for="judul" class="form-label fw-semibold">Judul <span class="text-danger">*</span></label>
            <input type="text" id="judul" name="judul" value="{{ old('judul', $galeri->judul) }}" class="form-control @error('judul') is-invalid @enderror">
            @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="deskripsi" class="form-label fw-semibold">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $galeri->deskripsi) }}</textarea>
            @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label for="gambar" class="form-label fw-semibold">Foto @if (! $edit)<span class="text-danger">*</span>@endif <span class="text-secondary fw-normal">(maks. 2 MB)</span></label>
            <input type="file" id="gambar" name="gambar" accept="image/*" class="form-control @error('gambar') is-invalid @enderror">
            @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
            @if ($edit && $galeri->gambar)
                <div class="mt-2"><img src="{{ asset($galeri->gambar) }}" class="thumb-lg" alt="Foto saat ini"><div class="form-text">Foto saat ini. Pilih file baru untuk menggantinya.</div></div>
            @endif
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-kai">{{ $edit ? 'Simpan Perubahan' : 'Simpan' }}</button>
            <a href="{{ route('admin.galeri.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
