@extends('layouts.admin')
@php($edit = $layanan->exists)
@section('title', $edit ? 'Ubah Layanan' : 'Tambah Layanan')
@section('heading', $edit ? 'Ubah Layanan' : 'Tambah Layanan')
@section('content')
<div class="panel">
    <form action="{{ $edit ? route('admin.layanan.update', $layanan) : route('admin.layanan.store') }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @if ($edit) @method('PUT') @endif

        <div class="row g-3 mb-3">
            <div class="col-md-8">
                <label for="nama" class="form-label fw-semibold">Nama Layanan <span class="text-danger">*</span></label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $layanan->nama) }}" class="form-control @error('nama') is-invalid @enderror">
                @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label for="kategori" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                <input type="text" id="kategori" name="kategori" value="{{ old('kategori', $layanan->kategori) }}" class="form-control @error('kategori') is-invalid @enderror" placeholder="Contoh: Antarkota">
                @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="deskripsi" class="form-label fw-semibold">Deskripsi <span class="text-danger">*</span></label>
            <textarea id="deskripsi" name="deskripsi" rows="4" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
            @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="rute" class="form-label fw-semibold">Rute / Cakupan</label>
                <input type="text" id="rute" name="rute" value="{{ old('rute', $layanan->rute) }}" class="form-control @error('rute') is-invalid @enderror">
                @error('rute')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label for="jam_operasional" class="form-label fw-semibold">Jam Operasional</label>
                <input type="text" id="jam_operasional" name="jam_operasional" value="{{ old('jam_operasional', $layanan->jam_operasional) }}" class="form-control @error('jam_operasional') is-invalid @enderror">
                @error('jam_operasional')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <label for="status" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                    @foreach (['Aktif', 'Informasi', 'Nonaktif'] as $s)
                        <option value="{{ $s }}" @selected(old('status', $layanan->status) === $s)>{{ $s }}</option>
                    @endforeach
                </select>
                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-9">
                <label for="url_pemesanan" class="form-label fw-semibold">URL Pemesanan / Kanal Terkait</label>
                <input type="text" id="url_pemesanan" name="url_pemesanan" value="{{ old('url_pemesanan', $layanan->url_pemesanan) }}" class="form-control @error('url_pemesanan') is-invalid @enderror" placeholder="https://...">
                @error('url_pemesanan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label for="gambar" class="form-label fw-semibold">Gambar @if (! $edit)<span class="text-danger">*</span>@endif <span class="text-secondary fw-normal">(maks. 2 MB)</span></label>
                <input type="file" id="gambar" name="gambar" accept="image/*" class="form-control @error('gambar') is-invalid @enderror">
                @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                @if ($edit && $layanan->gambar)
                    <div class="mt-2"><img src="{{ asset($layanan->gambar) }}" class="thumb-lg" alt="Gambar saat ini"><div class="form-text">Gambar saat ini. Pilih file baru untuk menggantinya.</div></div>
                @endif
            </div>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-kai">{{ $edit ? 'Simpan Perubahan' : 'Simpan' }}</button>
            <a href="{{ route('admin.layanan.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
