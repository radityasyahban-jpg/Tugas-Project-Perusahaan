@extends('layouts.admin')
@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('content')
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3"><a href="{{ route('admin.artikel.index') }}" class="stat-card"><div class="stat-number">{{ $total['artikel'] }}</div><div class="stat-label">Artikel / Berita <span class="text-secondary">({{ $artikelTerbit }} terbit)</span></div></a></div>
    <div class="col-sm-6 col-xl-3"><a href="{{ route('admin.layanan.index') }}" class="stat-card"><div class="stat-number">{{ $total['layanan'] }}</div><div class="stat-label">Produk / Layanan</div></a></div>
    <div class="col-sm-6 col-xl-3"><a href="{{ route('admin.galeri.index') }}" class="stat-card"><div class="stat-number">{{ $total['galeri'] }}</div><div class="stat-label">Foto Galeri</div></a></div>
    <div class="col-sm-6 col-xl-3"><a href="{{ route('admin.profil.index') }}" class="stat-card"><div class="stat-number">{{ $total['profil'] }}</div><div class="stat-label">Profil Perusahaan</div></a></div>
</div>

<div class="panel mb-4">
    <h5 class="mb-3">Menu Pengelolaan</h5>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.artikel.create') }}" class="btn btn-kai btn-sm">+ Tambah Artikel</a>
        <a href="{{ route('admin.layanan.create') }}" class="btn btn-kai btn-sm">+ Tambah Layanan</a>
        <a href="{{ route('admin.galeri.create') }}" class="btn btn-kai btn-sm">+ Tambah Foto</a>
        <a href="{{ route('admin.profil.index') }}" class="btn btn-outline-kai btn-sm">Kelola Profil</a>
        <a href="{{ route('admin.laporan.layanan') }}" class="btn btn-outline-kai btn-sm">Laporan Layanan (PDF)</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="panel h-100">
            <h5>Artikel Terbaru</h5>
            <table class="table table-sm mb-0">
                <thead><tr><th>Judul</th><th>Status</th></tr></thead>
                <tbody>
                @forelse ($artikelTerbaru as $a)
                    <tr><td>{{ $a->judul }}</td><td><span class="badge {{ $a->status === 'Terbit' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $a->status }}</span></td></tr>
                @empty
                    <tr><td colspan="2" class="text-secondary">Belum ada artikel.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="panel h-100">
            <h5>Layanan Terbaru</h5>
            <table class="table table-sm mb-0">
                <thead><tr><th>Nama</th><th>Kategori</th></tr></thead>
                <tbody>
                @forelse ($layananTerbaru as $l)
                    <tr><td>{{ $l->nama }}</td><td>{{ $l->kategori }}</td></tr>
                @empty
                    <tr><td colspan="2" class="text-secondary">Belum ada layanan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
