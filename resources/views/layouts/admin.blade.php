@extends('layouts.app')

@section('admin_layout', true)

@php
    $adminMenu = [
        'dashboard' => ['Dashboard', 'admin.dashboard', 'bi-grid-1x2'],
        'laporan'   => ['Verifikasi Laporan', 'admin.laporan', 'bi-clipboard-check'],
        'klaim'     => ['Verifikasi Klaim', 'admin.klaim', 'bi-shield-check'],
        'serah'     => ['Serah Terima', 'admin.serah', 'bi-box2-heart'],
        'master'    => ['Data Master', 'admin.master', 'bi-folder2-open'],
        'rekap'     => ['Rekap Laporan', 'admin.rekap', 'bi-printer'],
    ];
    $activeKey = View::getSection('admin_active', 'dashboard');
@endphp

@section('sidebar')
<aside class="admin-sidebar">
    <div class="brand">
        <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none text-reset">
            @include('partials.logo', ['size' => 26])
            <span>Lost&amp;Found</span>
            <span class="badge rounded-pill fw-medium" style="background-color:var(--lf-primary-soft);color:var(--lf-primary);font-size:0.65rem;">Admin</span>
        </a>
        <div class="d-flex align-items-center gap-1 text-muted small">
            <i class="bi bi-sun" style="font-size:0.78rem;"></i>
            <div class="form-check form-switch m-0">
                <input class="form-check-input" type="checkbox" role="switch" data-theme-switch onchange="toggleTheme()" aria-label="Mode Gelap">
            </div>
            <i class="bi bi-moon-stars" style="font-size:0.78rem;"></i>
        </div>
    </div>

    <div class="py-3 flex-grow-1 overflow-auto">
        <div class="px-3 pb-2 text-muted fw-medium" style="font-size:0.72rem;">Menu Utama</div>
        <nav class="nav flex-column">
            @foreach($adminMenu as $key => [$label, $routeName, $icon])
                <a class="nav-link {{ $activeKey === $key ? 'active' : '' }}" href="{{ route($routeName) }}">
                    <i class="bi {{ $icon }}"></i>
                    <span>{{ $label }}</span>
                </a>
            @endforeach
        </nav>
    </div>

    <div class="p-3 border-top" style="border-color:var(--lf-border) !important;">
        <a href="{{ route('profil.edit') }}" class="d-flex align-items-center gap-2 mb-2 px-2 py-1 rounded text-decoration-none text-reset {{ $activeKey === 'profil' ? 'bg-secondary-subtle' : '' }}">
            @include('partials.avatar', ['user' => Auth::user(), 'size' => 32])
            <div class="lh-1 text-truncate">
                <div class="fw-semibold small text-truncate">{{ Auth::user()->nama }}</div>
                <div class="text-muted" style="font-size:0.7rem;">Admin / Profil</div>
            </div>
        </a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                <i class="bi bi-box-arrow-right me-1"></i> Keluar
            </button>
        </form>
    </div>
</aside>
@endsection

@section('topbar')
<header class="admin-topbar">
    <div class="d-flex align-items-center gap-2">
        <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileAdminMenu">
            <i class="bi bi-list"></i>
        </button>
        <h6 class="fw-semibold mb-0">@yield('page_heading', 'Panel Admin')</h6>
    </div>
    <div class="d-flex align-items-center gap-2 small text-muted">
        <button type="button" onclick="toggleTheme()" class="btn btn-outline-secondary btn-sm d-lg-none" aria-label="Ganti Tema">
            <i data-theme-icon class="bi bi-moon-stars"></i>
        </button>
        <span class="d-none d-sm-inline"><i class="bi bi-calendar3 me-1"></i>{{ now()->format('d M Y, H:i') }} WIB</span>
    </div>
</header>

<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileAdminMenu">
    <div class="offcanvas-header border-bottom">
        <h6 class="offcanvas-title fw-semibold d-flex align-items-center gap-2">
            @include('partials.logo', ['size' => 24])
            <span>Lost&amp;Found</span>
        </h6>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column justify-content-between">
        <nav class="nav flex-column gap-1">
            @foreach($adminMenu as $key => [$label, $routeName, $icon])
                <a class="nav-link rounded {{ $activeKey === $key ? 'fw-semibold bg-secondary-subtle' : 'text-reset' }}" href="{{ route($routeName) }}">
                    <i class="bi {{ $icon }} me-2"></i>{{ $label }}
                </a>
            @endforeach
            <a class="nav-link rounded {{ $activeKey === 'profil' ? 'fw-semibold bg-secondary-subtle' : 'text-reset' }}" href="{{ route('profil.edit') }}">
                <i class="bi bi-person me-2"></i>Profil Saya
            </a>
        </nav>
        <form action="{{ route('logout') }}" method="POST" class="mt-3">
            @csrf
            <button type="submit" class="btn btn-outline-secondary btn-sm w-100">Keluar</button>
        </form>
    </div>
</div>
@endsection
