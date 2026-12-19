@extends('layouts.app')

@section('title', 'Masuk - Lost & Found Kampus')

@section('content')
<div class="container py-4">

    <div class="row justify-content-center align-items-center">
        <div class="col-md-5 col-lg-4">
            <div class="text-center mb-3">
                <div class="mb-2">@include('partials.logo', ['size' => 44])</div>
                <h5 class="fw-bold mb-0" style="letter-spacing:-0.02em;">Lost &amp; Found Kampus</h5>
                <p class="text-muted small mb-0">Sistem Pengelolaan Barang Hilang &amp; Ditemukan</p>
            </div>

            <div class="card">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-1">Selamat Datang</h5>
                    <p class="text-muted small mb-3">Masuk menggunakan Email atau NPM/NIP terdaftar</p>

                    <form action="{{ route('login.post') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="login" class="form-label small fw-semibold">Email atau NPM / NIP</label>
                            <input type="text" id="login" name="login"
                                   class="form-control @error('login') is-invalid @enderror"
                                   value="{{ old('login') }}" placeholder="Email atau NPM / NIP" required autofocus>
                            @error('login') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label small fw-semibold">Kata Sandi</label>
                            <input type="password" id="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Masukkan kata sandi" required>
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label small text-muted" for="remember">Ingat saya</label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Sistem
                        </button>
                    </form>

                    <div class="text-center small mt-4 pt-3 border-top">
                        Belum punya akun mahasiswa? <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">Daftar sekarang</a>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-body py-2 px-3 small text-muted">
                    <div class="fw-semibold mb-1"><i class="bi bi-info-circle me-1 text-primary"></i>Panduan Penggunaan:</div>
                    <ul class="mb-0 ps-3">
                        <li>Mahasiswa baru dapat langsung membuat akun melalui menu <strong>Daftar sekarang</strong>.</li>
                        <li>Gunakan <strong>Email</strong> atau <strong>NPM/NIP</strong> yang terdaftar untuk masuk.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
