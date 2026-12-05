@extends('layouts.app')
@section('title', 'Kontak')
@section('content')
<section class="page-banner"><div class="container py-5"><span class="eyebrow">HUBUNGI KAMI</span><h1 class="fw-bold display-5 mt-2">Informasi dan bantuan</h1><p class="lead mb-0">Gunakan kanal resmi untuk informasi perjalanan dan bantuan pelanggan terbaru.</p></div></section>
<section class="container py-5">
    <div class="row g-4">
        <div class="col-lg-7"><div class="feature-card h-100"><h3 class="fw-bold">Butuh informasi perjalanan?</h3><p class="text-secondary">Informasi jadwal, tiket, dan layanan dapat berubah. Pastikan memeriksa kanal resmi sebelum melakukan perjalanan.</p><a class="btn btn-kai" href="https://www.kai.id/" target="_blank" rel="noopener">Kunjungi situs KAI</a></div></div>
        <div class="col-lg-5"><div class="contact-card"><div class="contact-symbol">i</div><h5>Kanal informasi</h5><p class="text-secondary">Situs web resmi PT KAI</p><a href="https://www.kai.id/" target="_blank" rel="noopener">www.kai.id</a>
            @if (isset($profil) && $profil && ($profil->alamat || $profil->telepon || $profil->email))
            <hr>
            @if ($profil->alamat)<p class="small mb-1"><strong>Alamat:</strong> {{ $profil->alamat }}</p>@endif
            @if ($profil->telepon)<p class="small mb-1"><strong>Telepon:</strong> {{ $profil->telepon }}</p>@endif
            @if ($profil->email)<p class="small mb-1"><strong>Email:</strong> {{ $profil->email }}</p>@endif
            @endif
            <hr><p class="small text-secondary mb-0">Website ini merupakan demo praktikum dan bukan kanal layanan pelanggan resmi.</p></div></div>
    </div>
</section>
@endsection
