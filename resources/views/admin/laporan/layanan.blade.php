@extends('layouts.admin')
@section('title', 'Laporan Layanan')
@section('heading', 'Laporan Data Layanan')
@section('content')
<div class="panel">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
        <form method="GET" class="d-flex gap-2 align-items-end">
            <div>
                <label for="kategori" class="form-label small mb-1">Filter kategori</label>
                <select id="kategori" name="kategori" class="form-select form-select-sm">
                    <option value="">Semua kategori</option>
                    @foreach ($daftarKategori as $k)
                        <option value="{{ $k }}" @selected(request('kategori') === $k)>{{ $k }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn btn-outline-secondary btn-sm">Tampilkan</button>
        </form>
        <a href="{{ route('admin.laporan.layanan.pdf', ['kategori' => request('kategori')]) }}" target="_blank" class="btn btn-kai btn-sm">⬇ Cetak / Export PDF</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light"><tr><th>No</th><th>Nama Layanan</th><th>Kategori</th><th>Rute / Cakupan</th><th>Jam Operasional</th><th>Status</th></tr></thead>
            <tbody>
            @forelse ($layanans as $l)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $l->nama }}</td>
                    <td>{{ $l->kategori }}</td>
                    <td>{{ $l->rute ?: '-' }}</td>
                    <td>{{ $l->jam_operasional ?: '-' }}</td>
                    <td>{{ $l->status }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">Tidak ada data.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="small text-secondary">Total: {{ $layanans->count() }} layanan</div>
</div>
@endsection
