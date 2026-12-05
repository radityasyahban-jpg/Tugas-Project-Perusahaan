@extends('layouts.admin')
@section('title', 'Artikel / Berita')
@section('heading', 'Artikel / Berita')
@section('content')
<div class="panel">
    <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari judul...">
            <button class="btn btn-outline-secondary btn-sm">Cari</button>
        </form>
        <a href="{{ route('admin.artikel.create') }}" class="btn btn-kai btn-sm">+ Tambah Artikel</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>#</th><th>Gambar</th><th>Judul</th><th>Status</th><th>Dibuat</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse ($artikels as $artikel)
                <tr>
                    <td>{{ $artikels->firstItem() + $loop->index }}</td>
                    <td>@if ($artikel->gambar)<img src="{{ asset($artikel->gambar) }}" class="thumb" alt="">@else<span class="text-secondary small">-</span>@endif</td>
                    <td><strong>{{ $artikel->judul }}</strong><div class="small text-secondary">{{ $artikel->ringkasan(80) }}</div></td>
                    <td><span class="badge {{ $artikel->status === 'Terbit' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $artikel->status }}</span></td>
                    <td class="small">{{ $artikel->created_at?->format('d-m-Y') }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.artikel.edit', $artikel) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                        <form action="{{ route('admin.artikel.destroy', $artikel) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus artikel ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada data artikel.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $artikels->links() }}
</div>
@endsection
