@extends('layouts.app')

@section('title', 'Akses Ditolak (403) - Lost & Found Kampus')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card text-center p-4">
                <div class="card-body">
                    <div class="d-inline-flex align-items-center justify-content-center bg-danger-subtle text-danger rounded-circle mb-3"
                         style="width:68px;height:68px;">
                        <i class="bi bi-shield-x fs-2"></i>
                    </div>
                    <h4 class="fw-bold mb-2">Akses Ditolak (403)</h4>
                    <p class="text-muted mb-4">
                        @if(Auth::check())
                            Anda saat ini masuk sebagai <strong>{{ Auth::user()->nama }}</strong>
                            (role: <span class="badge bg-secondary">{{ Auth::user()->role }}</span>),
                            sehingga tidak memiliki akses ke halaman ini.
                        @else
                            Anda tidak memiliki izin untuk mengakses halaman ini.
                        @endif
                    </p>

                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        @if(Auth::check())
                            <a href="{{ Auth::user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}"
                               class="btn btn-primary">
                                <i class="bi bi-house-door me-1"></i> Kembali ke Dashboard Saya
                            </a>
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-secondary">
                                    <i class="bi bi-box-arrow-right me-1"></i> Keluar &amp; Ganti Akun
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary">Masuk ke Sistem</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
