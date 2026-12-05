@extends('layouts.admin')
@php($edit = $artikel->exists)
@section('title', $edit ? 'Ubah Artikel' : 'Tambah Artikel')
@section('heading', $edit ? 'Ubah Artikel' : 'Tambah Artikel')
@section('content')
<div class="panel">
    <form action="{{ $edit ? route('admin.artikel.update', $artikel) : route('admin.artikel.store') }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @if ($edit) @method('PUT') @endif

        <div class="mb-3">
            <label for="judul" class="form-label fw-semibold">Judul <span class="text-danger">*</span></label>
            <input type="text" id="judul" name="judul" value="{{ old('judul', $artikel->judul) }}" class="form-control @error('judul') is-invalid @enderror">
            @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="isi" class="form-label fw-semibold">Isi Artikel <span class="text-danger">*</span></label>
            <textarea id="isi" name="isi" rows="8" class="form-control @error('isi') is-invalid @enderror">{{ old('isi', $artikel->isi) }}</textarea>
            @error('isi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                    @foreach (['Terbit', 'Draft'] as $s)
                        <option value="{{ $s }}" @selected(old('status', $artikel->status) === $s)>{{ $s }}</option>
                    @endforeach
                </select>
                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-8">
                <label for="gambar" class="form-label fw-semibold">Gambar (opsional, maks. 2 MB)</label>
                <input type="file" id="gambar" name="gambar" accept="image/*" class="form-control @error('gambar') is-invalid @enderror">
                @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                @if ($edit && $artikel->gambar)
                    <div class="mt-2"><img src="{{ asset($artikel->gambar) }}" class="thumb-lg" alt="Gambar saat ini"><div class="form-text">Gambar saat ini. Pilih file baru untuk menggantinya.</div></div>
                @endif
            </div>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-kai">{{ $edit ? 'Simpan Perubahan' : 'Simpan' }}</button>
            <a href="{{ route('admin.artikel.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
