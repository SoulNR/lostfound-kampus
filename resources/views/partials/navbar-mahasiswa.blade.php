@php
    $menu = [
        'beranda' => ['Beranda', 'dashboard', 'bi-house-door'],
        'lapor'   => ['Lapor Barang', 'barang.lapor', 'bi-plus-circle'],
        'cari'    => ['Cari Barang', 'barang.cari', 'bi-search'],
        'riwayat' => ['Riwayat', 'riwayat.index', 'bi-clock-history'],
        'profil'  => ['Profil', 'profil.edit', 'bi-person'],
    ];
@endphp
<nav class="navbar navbar-expand-lg navbar-shadcn mb-4 py-2 sticky-top">
    <div class="container">
        <a class="navbar-brand fw-semibold d-flex align-items-center gap-2 text-reset" href="{{ route('dashboard') }}">
            @include('partials.logo', ['size' => 28])
            <span style="font-size:0.95rem;">Lost&amp;Found Kampus</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMhs">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMhs">
            <div class="navbar-nav mx-auto gap-1 mt-2 mt-lg-0">
                @foreach($menu as $key => [$label, $routeName, $icon])
                    <a class="nav-link {{ ($active ?? '') === $key ? 'active' : '' }}"
                       href="{{ route($routeName) }}">
                        <i class="bi {{ $icon }} me-1"></i>{{ $label }}
                    </a>
                @endforeach
            </div>
            <div class="d-flex align-items-center gap-2 mt-2 pt-2 border-top mt-lg-0 pt-lg-0 border-lg-0">
                <button type="button" onclick="toggleTheme()" class="btn btn-outline-secondary btn-sm" title="Ganti Tema Gelap/Terang" aria-label="Ganti Tema">
                    <i data-theme-icon class="bi bi-moon-stars"></i>
                </button>
                <a href="{{ route('profil.edit') }}" class="d-flex align-items-center gap-2 text-decoration-none text-reset px-1">
                    @include('partials.avatar', ['user' => Auth::user(), 'size' => 30])
                    <div class="lh-1 d-none d-sm-block">
                        <div class="fw-semibold" style="font-size:0.8rem;">{{ Auth::user()->nama }}</div>
                        <div class="text-muted" style="font-size:0.7rem;">{{ Auth::user()->npm_nip }}</div>
                    </div>
                </a>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-box-arrow-right me-1"></i>Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
