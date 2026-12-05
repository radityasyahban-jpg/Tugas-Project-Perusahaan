@extends('layouts.app')
@section('title', 'Beranda')
@section('content')

{{-- ===== HERO ===== --}}
<section class="hero-kai">
    <div class="container py-5">
        <div class="row align-items-center g-4 py-lg-4 pb-5 mb-lg-3">
            <div class="col-lg-7">
                <span class="eyebrow">{{ $profil->tagline ?? 'Melaju untuk Indonesia' }}</span>
                <h1 class="display-4 mt-3">Perjalanan aman, nyaman, dan <span class="text-kai-orange">tepat waktu.</span></h1>
                <p class="lead mt-3">Kenali PT Kereta Api Indonesia (Persero), ragam layanan perjalanan, serta informasi terbaru seputar perkeretaapian.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="https://booking.kai.id/" target="_blank" rel="noopener" class="btn btn-kai btn-lg">Pesan Tiket</a>
                    <a href="{{ route('layanan.index') }}" class="btn btn-ghost-light btn-lg">Jelajahi Layanan</a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-img-wrap">
                    <img src="{{ asset('images/layanan/KERETA API JARAK JAUH.jpg') }}" alt="Kereta api jarak jauh">
                    <div class="hero-badge"><span>LAYANAN UTAMA</span>Kereta Api Jarak Jauh</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== STATISTIK (dari database) ===== --}}
<section class="container stat-strip">
    <div class="row g-3">
        <div class="col-md-4"><div class="stat-box"><div class="num">{{ $jumlah['layanan'] }}<small>+</small></div><div class="lbl">Layanan perjalanan &amp; pendukung</div></div></div>
        <div class="col-md-4"><div class="stat-box"><div class="num">{{ $jumlah['berita'] }}</div><div class="lbl">Berita &amp; artikel diterbitkan</div></div></div>
        <div class="col-md-4"><div class="stat-box"><div class="num">{{ $jumlah['galeri'] }}</div><div class="lbl">Foto dalam galeri</div></div></div>
    </div>
</section>

{{-- ===== TENTANG KAMI ===== --}}
<section class="section-pad">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <span class="eyebrow">Tentang Kami</span>
                <h2 class="section-title display-6 mt-2">{{ $profil->nama_perusahaan ?? 'PT Kereta Api Indonesia (Persero)' }}</h2>
                <p class="text-secondary mt-3">
                    {{ \Illuminate\Support\Str::limit($profil->deskripsi ?? 'PT Kereta Api Indonesia (Persero) merupakan badan usaha milik negara yang bergerak di bidang jasa transportasi perkeretaapian, melayani angkutan penumpang dan barang.', 320) }}
                </p>
                <a href="{{ route('profil') }}" class="btn btn-outline-kai mt-2">Selengkapnya tentang kami</a>
            </div>
            <div class="col-lg-6">
                <img src="{{ asset('images/layanan/LAYANAN STASIUN KAI.jpg') }}" class="about-img" alt="Layanan stasiun KAI">
            </div>
        </div>
    </div>
</section>

{{-- ===== LAYANAN UTAMA ===== --}}
@if ($layananUtama->isNotEmpty())
<section class="section-pad section-soft">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <div><span class="eyebrow">Layanan Utama</span><h2 class="section-title mt-2 mb-0">Kemudahan untuk setiap kebutuhan</h2></div>
            <a href="{{ route('layanan.index') }}" class="btn btn-outline-kai">Lihat semua layanan</a>
        </div>
        <div class="row g-4">
            @foreach ($layananUtama as $layanan)
            <div class="col-md-6 col-lg-4">
                <article class="service-card h-100">
                    <div class="service-image-wrap"><img src="{{ asset($layanan->gambar) }}" class="service-image" alt="{{ $layanan->nama }}"></div>
                    <div class="p-4">
                        <span class="category-pill mb-2">{{ $layanan->kategori }}</span>
                        <h5 class="fw-bold mt-2">{{ $layanan->nama }}</h5>
                        <p class="text-secondary">{{ \Illuminate\Support\Str::limit($layanan->deskripsi, 110) }}</p>
                        <a href="{{ route('layanan.show', $layanan) }}" class="btn btn-outline-kai btn-sm">Lihat detail →</a>
                    </div>
                </article>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ===== GALERI ===== --}}
@if ($galeris->isNotEmpty())
<section class="section-pad">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <div><span class="eyebrow">Galeri</span><h2 class="section-title mt-2 mb-0">Untuk pengalaman perjalanan yang lebih baik</h2></div>
            <a href="{{ route('galeri.index') }}" class="btn btn-outline-kai">Lihat galeri</a>
        </div>
        <div class="gallery-strip">
            @foreach ($galeris as $galeri)
            <figure><img src="{{ asset($galeri->gambar) }}" alt="{{ $galeri->judul }}"><figcaption>{{ $galeri->judul }}</figcaption></figure>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ===== BERITA TERBARU ===== --}}
@if ($beritaTerbaru->isNotEmpty())
<section class="section-pad section-soft">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <div><span class="eyebrow">Publikasi</span><h2 class="section-title mt-2 mb-0">Berita &amp; artikel terbaru</h2></div>
            <a href="{{ route('berita.index') }}" class="btn btn-outline-kai">Lihat semua</a>
        </div>
        <div class="row g-4">
            @foreach ($beritaTerbaru as $artikel)
            <div class="col-md-4">
                <article class="service-card h-100">
                    @if ($artikel->gambar)<img src="{{ asset($artikel->gambar) }}" class="public-thumb" alt="{{ $artikel->judul }}">@endif
                    <div class="p-4">
                        <span class="status-text">{{ $artikel->created_at?->format('d-m-Y') }}</span>
                        <h5 class="fw-bold mt-1">{{ $artikel->judul }}</h5>
                        <p class="text-secondary">{{ $artikel->ringkasan(100) }}</p>
                        <a href="{{ route('berita.show', $artikel) }}" class="btn btn-outline-kai btn-sm">Baca selengkapnya →</a>
                    </div>
                </article>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ===== FAQ ===== --}}
<section class="section-pad">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4">
                <span class="eyebrow">FAQ</span>
                <h2 class="section-title mt-2">Jawaban untuk pertanyaan umum</h2>
                <p class="text-secondary">Informasi lengkap tersedia di kanal resmi KAI.</p>
                <a href="https://www.kai.id/faq" target="_blank" rel="noopener" class="btn btn-outline-kai">FAQ resmi KAI</a>
            </div>
            <div class="col-lg-8">
                <div class="accordion" id="faqKai">
                    <div class="accordion-item">
                        <h3 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">Di mana saya bisa membeli tiket kereta api?</button></h3>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqKai"><div class="accordion-body text-secondary">Tiket dapat dipesan melalui kanal resmi KAI, yaitu situs booking.kai.id atau aplikasi Access by KAI.</div></div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">Bagaimana menghubungi layanan pelanggan?</button></h3>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqKai"><div class="accordion-body text-secondary">Pelanggan dapat menghubungi Contact Center KAI di nomor 121 atau (021) 121. Lihat juga halaman <a href="{{ route('kontak') }}">Kontak</a>.</div></div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">Apakah website ini situs resmi PT KAI?</button></h3>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqKai"><div class="accordion-body text-secondary">Bukan. Website ini adalah demo akademik untuk tugas Rekayasa Web. Untuk informasi resmi, kunjungi <a href="https://www.kai.id/" target="_blank" rel="noopener">www.kai.id</a>.</div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== CTA ===== --}}
<section class="container pb-5">
    <div class="cta-band d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div><h2 class="mb-1">Siap memulai perjalananmu?</h2><p class="mb-0">Pesan tiket melalui kanal resmi KAI.</p></div>
        <a href="https://booking.kai.id/" target="_blank" rel="noopener" class="btn btn-light-kai btn-lg">Pesan Sekarang</a>
    </div>
</section>
@endsection