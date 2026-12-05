@extends('layouts.admin')
@section('title', 'Profil Perusahaan')
@section('heading', 'Profil Perusahaan')
@section('content')
<div class="panel">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="small text-secondary">Profil yang tampil di halaman <strong>Profil</strong> website adalah data paling atas.</div>
        <a href="{{ route('admin.profil.create') }}" class="btn btn-kai btn-sm">+ Tambah Profil</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>#</th><th>Logo</th><th>Nama Perusahaan</th><th>Kontak</th><th>Tampil</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse ($profils as $profil)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>@if ($profil->logo)<img src="{{ asset($profil->logo) }}" class="thumb" alt="">@else<span class="text-secondary small">-</span>@endif</td>
                    <td><strong>{{ $profil->nama_perusahaan }}</strong><div class="small text-secondary">{{ $profil->tagline }}</div></td>
                    <td class="small">{{ $profil->alamat }}<br>{{ $profil->telepon }} {{ $profil->email }}</td>
                    <td>@if ($loop->first)<span class="badge text-bg-success">Ditampilkan</span>@else<span class="badge text-bg-light border">-</span>@endif</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.profil.edit', $profil) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                        <form action="{{ route('admin.profil.destroy', $profil) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus profil ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada data profil perusahaan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
