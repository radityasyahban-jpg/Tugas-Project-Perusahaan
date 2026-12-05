@extends('layouts.app')
@section('title', 'Galeri')
@section('content')
<section class="page-banner"><div class="container py-5"><span class="eyebrow">GALERI</span><h1 class="fw-bold display-5 mt-2">Galeri Foto</h1><p class="lead mb-0">Dokumentasi layanan dan fasilitas perjalanan kereta api.</p></div></section>
<section class="container py-5">
    <div class="row g-4">
        @forelse ($galeris as $galeri)
        <div class="col-sm-6 col-lg-4">
            <figure class="gallery-item mb-0">
                <img src="{{ asset($galeri->gambar) }}" alt="{{ $galeri->judul }}">
                <figcaption class="mt-2"><strong>{{ $galeri->judul }}</strong><div class="small text-secondary">{{ $galeri->deskripsi }}</div></figcaption>
            </figure>
        </div>
        @empty
        <div class="col-12"><div class="alert alert-info">Belum ada foto di galeri.</div></div>
        @endforelse
    </div>
</section>
@endsection
