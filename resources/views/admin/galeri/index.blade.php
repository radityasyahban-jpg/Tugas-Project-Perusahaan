@extends('layouts.admin')
@section('title', 'Galeri')
@section('heading', 'Galeri')
@section('content')
<div class="panel">
    <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari judul...">
            <button class="btn btn-outline-secondary btn-sm">Cari</button>
        </form>
        <a href="{{ route('admin.galeri.create') }}" class="btn btn-kai btn-sm">+ Tambah Foto</a>
    </div>
    <div class="row g-3 gallery-admin">
        @forelse ($galeris as $galeri)
            <div class="col-sm-6 col-lg-4 col-xl-3">
                <div class="border rounded-3 h-100 bg-white">
                    <img src="{{ asset($galeri->gambar) }}" alt="{{ $galeri->judul }}">
                    <div class="p-3">
                        <strong>{{ $galeri->judul }}</strong>
                        <div class="small text-secondary mb-2">{{ $galeri->deskripsi }}</div>
                        <a href="{{ route('admin.galeri.edit', $galeri) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                        <form action="{{ route('admin.galeri.destroy', $galeri) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus foto ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center text-secondary py-4">Belum ada foto galeri.</div>
        @endforelse
    </div>
    <div class="mt-3">{{ $galeris->links() }}</div>
</div>
@endsection
