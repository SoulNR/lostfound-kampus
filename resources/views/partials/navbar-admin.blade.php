{{-- Navbar Admin (hijau, sesuai Rancangan Layar L09) --}}
@php
    $menu = [
        'dashboard' => ['Dashboard', 'admin.dashboard', 'bi-speedometer2'],
        'laporan'   => ['Verifikasi Laporan', 'admin.laporan', 'bi-clipboard-check'],
        'klaim'     => ['Verifikasi Klaim', 'admin.klaim', 'bi-shield-check'],
        'serah'     => ['Serah Terima', 'admin.serah', 'bi-box2-heart'],
        'master'    => ['Data Master', 'admin.master', 'bi-folder2-open'],
        'rekap'     => ['Rekap Laporan', 'admin.rekap', 'bi-printer'],
    ];
@endphp
<nav class="navbar navbar-expand-lg navbar-dark bg-success mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-nowrap" href="{{ route('admin.dashboard') }}">
            <i class="bi bi-shield-lock me-1"></i> Admin Lost&amp;Found
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navAdm">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navAdm">
            <div class="navbar-nav me-auto small">
                @foreach($menu as $key => [$label, $routeName, $icon])
                    <a class="nav-link text-nowrap {{ ($active ?? '') === $key ? 'active fw-semibold' : '' }}"
                       href="{{ route($routeName) }}">
                        <i class="bi {{ $icon }} me-1"></i>{{ $label }}
                    </a>
                @endforeach
            </div>
            <div class="d-flex align-items-center gap-2 text-nowrap">
                <span class="navbar-text text-white small">
                    <i class="bi bi-person-badge me-1"></i>{{ Auth::user()->nama }}
                </span>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm text-nowrap">
                        <i class="bi bi-box-arrow-right me-1"></i>Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
