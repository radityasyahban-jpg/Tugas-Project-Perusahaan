@extends('layouts.app')
@section('title', 'Profil Perusahaan')
@section('content')
@if ($profil)
<section class="page-banner"><div class="container py-5"><span class="eyebrow">PROFIL PERUSAHAAN</span><h1 class="fw-bold display-5 mt-2">{{ $profil->nama_perusahaan }}</h1>@if ($profil->tagline)<p class="lead mb-0">{{ $profil->tagline }}</p>@endif</div></section>
<section class="container py-5">
    <div class="row g-5 align-items-start">
        <div class="col-lg-5">
            <img class="img-fluid profile-image" src="{{ asset($profil->logo ?: 'images/layanan/LAYANAN STASIUN KAI.jpg') }}" alt="{{ $profil->nama_perusahaan }}">
        </div>
        <div class="col-lg-7">
            <h2 class="fw-bold">Tentang Kami</h2>
            @foreach (preg_split('/\R{2,}/', trim($profil->deskripsi)) as $paragraf)
                <p>{{ $paragraf }}</p>
            @endforeach
            @if ($profil->alamat || $profil->telepon || $profil->email || $profil->website)
            <div class="info-strip">
                @if ($profil->alamat)<div><strong>Alamat:</strong> {{ $profil->alamat }}</div>@endif
                @if ($profil->telepon)<div><strong>Telepon:</strong> {{ $profil->telepon }}</div>@endif
                @if ($profil->email)<div><strong>Email:</strong> {{ $profil->email }}</div>@endif
                @if ($profil->website)<div><strong>Website:</strong> <a href="{{ $profil->website }}" target="_blank" rel="noopener">{{ $profil->website }}</a></div>@endif
            </div>
            @endif
        </div>
    </div>
    @if ($profil->visi || $profil->misi)
    <div class="row g-4 mt-4">
        @if ($profil->visi)
        <div class="col-md-6"><div class="feature-card h-100"><h5>Visi</h5><p class="mb-0 text-secondary">{{ $profil->visi }}</p></div></div>
        @endif
        @if ($profil->misi)
        <div class="col-md-6"><div class="feature-card h-100"><h5>Misi</h5>
            <ul class="mb-0 text-secondary">
                @foreach (preg_split('/\R/', trim($profil->misi)) as $baris)
                    @if (trim($baris) !== '')<li>{{ trim($baris) }}</li>@endif
                @endforeach
            </ul>
        </div></div>
        @endif
    </div>
    @endif
</section>
@else
<section class="page-banner"><div class="container py-5"><span class="eyebrow">PROFIL PERUSAHAAN</span><h1 class="fw-bold display-5 mt-2">PT Kereta Api Indonesia (Persero)</h1><p class="lead mb-0">Mengenal perusahaan dan peran kereta api dalam mendukung mobilitas Indonesia.</p></div></section>
<section class="container py-5">
    <div class="row g-5 align-items-center">
        <div class="col-lg-5"><img class="img-fluid profile-image" src="{{ asset('images/layanan/LAYANAN STASIUN KAI.jpg') }}" alt="Loket dan layanan pelanggan KAI"></div>
        <div class="col-lg-7"><h2 class="fw-bold">Tentang KAI</h2><p>PT Kereta Api Indonesia (Persero) merupakan badan usaha milik negara yang bergerak di bidang jasa transportasi perkeretaapian. KAI menyediakan layanan angkutan penumpang dan barang serta terus mendukung perkembangan transportasi berbasis rel.</p><p>Melalui operasional perjalanan dan pelayanan di stasiun, KAI berperan dalam membantu masyarakat bepergian dan mendukung aktivitas ekonomi.</p><div class="info-strip"><strong>Fokus layanan</strong><br>Keselamatan, kenyamanan, pelayanan pelanggan, dan konektivitas.</div></div>
    </div>
    <div class="row g-4 mt-4">
        <div class="col-md-6"><div class="feature-card h-100"><h5>Visi layanan</h5><p class="mb-0 text-secondary">Mendukung transportasi publik yang andal dan berorientasi pada kebutuhan pelanggan.</p></div></div>
        <div class="col-md-6"><div class="feature-card h-100"><h5>Komitmen</h5><p class="mb-0 text-secondary">Mengutamakan keselamatan, peningkatan kualitas pelayanan, dan pengembangan berkelanjutan.</p></div></div>
    </div>
    <p class="small text-secondary mt-4">Catatan: uraian di halaman ini disusun untuk kebutuhan tugas akademik. Silakan verifikasi dan sesuaikan dengan sumber resmi jika digunakan untuk publikasi.</p>
</section>
@endif
<section class="section-pad section-soft">
    <div class="container">
        <div class="section-heading mb-4"><span class="eyebrow">Nilai Perusahaan</span><h2 class="section-title mt-2">Budaya kerja CITAR</h2><p class="text-secondary">Commitment, Integrity, Teamwork, Accountability, dan Responsibility.</p></div>
        <img src="{{ asset('images/layanan/Tentang KAI.png') }}" class="img-fluid" style="border-radius:20px;border:1px solid var(--kai-line);background:#fff" alt="Nilai-nilai perusahaan CITAR">
    </div>
</section>
@endsection