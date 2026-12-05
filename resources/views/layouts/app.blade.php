<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'PT Kereta Api Indonesia') | Company Profile</title>
    <link rel="icon" href="{{ asset('images/layanan/LAMBANG KAI.jpg') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/kai.css') }}">
</head>
<body>
<div class="topbar d-none d-md-block">
    <div class="container d-flex justify-content-between align-items-center py-2">
        <span>Informasi perjalanan resmi: <a href="https://www.kai.id/" target="_blank" rel="noopener">www.kai.id</a></span>
        <span class="d-flex gap-4">
            <a href="https://booking.kai.id/" target="_blank" rel="noopener">Pesan Tiket</a>
            <a href="{{ route('kontak') }}">Hubungi Kami</a>
            @if (session()->has('admin_id'))
                <a href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
            @else
                <a href="{{ route('login') }}">Login Admin</a>
            @endif
        </span>
    </div>
</div>

<nav class="navbar navbar-expand-lg site-nav sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}"><img src="{{ asset('images/layanan/LAMBANG KAI.jpg') }}" class="logo-crop" alt="KAI"></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('profil') ? 'active' : '' }}" href="{{ route('profil') }}">Profil</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('layanan.*') ? 'active' : '' }}" href="{{ route('layanan.index') }}">Layanan</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('berita.*') ? 'active' : '' }}" href="{{ route('berita.index') }}">Berita</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('galeri.*') ? 'active' : '' }}" href="{{ route('galeri.index') }}">Galeri</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}" href="{{ route('kontak') }}">Kontak</a></li>
                <li class="nav-item ms-lg-3 mt-2 mt-lg-0"><a class="btn btn-kai btn-sm px-3" href="https://booking.kai.id/" target="_blank" rel="noopener">Pesan Tiket</a></li>
                <li class="nav-item ms-lg-1 mt-2 mt-lg-0">
                    @if (session()->has('admin_id'))
                        <a class="btn btn-outline-kai btn-sm px-3" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    @else
                        <a class="btn btn-outline-kai btn-sm px-3" href="{{ route('login') }}">Login Admin</a>
                    @endif
                </li>
            </ul>
        </div>
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer class="site-footer">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-4">
                <span class="logo-badge mb-3"><img src="{{ asset('images/layanan/LAMBANG KAI.jpg') }}" class="logo-crop" alt="KAI"></span>
                <p class="small mb-2"><strong class="text-white">PT Kereta Api Indonesia (Persero)</strong></p>
                <p class="small mb-1">Jl. Perintis Kemerdekaan No.1, Bandung 40117</p>
                <p class="small mb-1">Telepon kantor pusat: 022-423 0031</p>
                <p class="small mb-0">Contact center: 121 / (021) 121</p>
            </div>
            <div class="col-6 col-lg-2">
                <h6>MENU WEBSITE</h6>
                <ul>
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('profil') }}">Profil</a></li>
                    <li><a href="{{ route('layanan.index') }}">Layanan</a></li>
                    <li><a href="{{ route('berita.index') }}">Berita</a></li>
                    <li><a href="{{ route('galeri.index') }}">Galeri</a></li>
                    <li><a href="{{ route('kontak') }}">Kontak</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-3">
                <h6>INFORMASI PENUMPANG</h6>
                <ul>
                    <li><a href="https://booking.kai.id/" target="_blank" rel="noopener">Beli Tiket</a></li>
                    <li><a href="https://www.kai.id/layanan/access-by-kai" target="_blank" rel="noopener">Access by KAI</a></li>
                    <li><a href="https://www.kai.id/promo" target="_blank" rel="noopener">Promo</a></li>
                    <li><a href="https://www.kai.id/faq" target="_blank" rel="noopener">FAQ</a></li>
                    <li><a href="https://www.kai.id/hubungi-kami" target="_blank" rel="noopener">Hubungi Kami</a></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h6>ANAK PERUSAHAAN</h6>
                <ul>
                    <li><a href="https://kci.id/" target="_blank" rel="noopener">KAI Commuter</a></li>
                    <li><a href="https://www.railink.co.id/" target="_blank" rel="noopener">KAI Bandara</a></li>
                    <li><a href="https://kaiwisata.id/" target="_blank" rel="noopener">KAI Wisata</a></li>
                    <li><a href="https://kailogistik.id/" target="_blank" rel="noopener">KAI Logistik</a></li>
                    <li><a href="https://kaiproperti.id/" target="_blank" rel="noopener">KAI Properti</a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container py-3 d-flex flex-column flex-md-row justify-content-between gap-2">
            <span>© {{ date('Y') }} Website demo akademik Rekayasa Web, bukan situs resmi PT KAI.</span>
            <span><a href="{{ route('login') }}">Login Admin</a></span>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>