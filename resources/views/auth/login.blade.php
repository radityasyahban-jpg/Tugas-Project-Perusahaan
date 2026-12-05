@extends('layouts.app')
@section('title', 'Login Admin')
@section('content')
<section class="page-banner"><div class="container py-5"><span class="eyebrow">AREA ADMINISTRATOR</span><h1 class="fw-bold display-5 mt-2">Login Admin</h1><p class="lead mb-0">Masuk untuk mengelola konten website.</p></div></section>
<section class="container py-5">
    <div class="login-box">
        <div class="feature-card">
            @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

            <form action="{{ route('login.proses') }}" method="POST" novalidate>
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="admin@kai.test" autofocus>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label fw-semibold">Password</label>
                    <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan password">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button type="submit" class="btn btn-kai w-100">Login</button>
            </form>
        </div>
    </div>
</section>
@endsection
