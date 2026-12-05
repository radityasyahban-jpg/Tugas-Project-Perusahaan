@extends('layouts.app')
@section('title', 'Berita')
@section('content')
<section class="page-banner"><div class="container py-5"><span class="eyebrow">BERITA &amp; ARTIKEL</span><h1 class="fw-bold display-5 mt-2">Berita Terbaru</h1><p class="lead mb-0">Informasi dan artikel seputar layanan perjalanan kereta api.</p></div></section>
<section class="container py-5">
    <div class="row g-4">
        @forelse ($artikels as $artikel)
        <div class="col-md-6 col-lg-4">
            <article class="service-card h-100">
                @if ($artikel->gambar)<img src="{{ asset($artikel->gambar) }}" class="public-thumb" alt="{{ $artikel->judul }}">@endif
                <div class="p-4 d-flex flex-column">
                    <span class="status-text mb-1">{{ $artikel->created_at?->format('d-m-Y') }}</span>
                    <h5 class="fw-bold">{{ $artikel->judul }}</h5>
                    <p class="text-secondary flex-grow-1">{{ $artikel->ringkasan() }}</p>
                    <a href="{{ route('berita.show', $artikel) }}" class="btn btn-outline-kai mt-2">Baca selengkapnya <span aria-hidden="true">→</span></a>
                </div>
            </article>
        </div>
        @empty
        <div class="col-12"><div class="alert alert-info">Belum ada berita yang diterbitkan.</div></div>
        @endforelse
    </div>
    <div class="mt-4">{{ $artikels->links() }}</div>
</section>
@endsection
