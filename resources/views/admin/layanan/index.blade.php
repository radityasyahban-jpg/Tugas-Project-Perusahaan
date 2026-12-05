@extends('layouts.admin')
@section('title', 'Produk / Layanan')
@section('heading', 'Produk / Layanan')
@section('content')
<div class="panel">
    <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari nama / kategori...">
            <button class="btn btn-outline-secondary btn-sm">Cari</button>
        </form>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.laporan.layanan') }}" class="btn btn-outline-kai btn-sm">Laporan PDF</a>
            <a href="{{ route('admin.layanan.create') }}" class="btn btn-kai btn-sm">+ Tambah Layanan</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>#</th><th>Gambar</th><th>Nama</th><th>Kategori</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse ($layanans as $layanan)
                <tr>
                    <td>{{ $layanans->firstItem() + $loop->index }}</td>
                    <td><img src="{{ asset($layanan->gambar) }}" class="thumb" alt=""></td>
                    <td><strong>{{ $layanan->nama }}</strong><div class="small text-secondary">{{ $layanan->rute }}</div></td>
                    <td>{{ $layanan->kategori }}</td>
                    <td><span class="badge {{ $layanan->status === 'Aktif' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $layanan->status }}</span></td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.layanan.edit', $layanan) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                        <form action="{{ route('admin.layanan.destroy', $layanan) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus layanan ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada data layanan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $layanans->links() }}
</div>
@endsection
