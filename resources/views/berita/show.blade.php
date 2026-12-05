@extends('layouts.app')
@section('title', $artikel->judul)
@section('content')
<section class="page-banner"><div class="container py-4"><a href="{{ route('berita.index') }}" class="back-link">← Kembali ke berita</a><h1 class="fw-bold display-6 mt-3">{{ $artikel->judul }}</h1><p class="lead mb-0">{{ $artikel->created_at?->format('d-m-Y') }}</p></div></section>
<section class="container py-5">
    <div class="row justify-content-center"><div class="col-lg-9">
        @if ($artikel->gambar)<img src="{{ asset($artikel->gambar) }}" class="img-fluid detail-image mb-4" alt="{{ $artikel->judul }}">@endif
        <div class="article-body">{{ $artikel->isi }}</div>
    </div></div>
</section>
@endsection
