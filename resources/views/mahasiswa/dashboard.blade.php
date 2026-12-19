@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa - Lost & Found Kampus')

@section('navbar')
    @include('partials.navbar-mahasiswa', ['active' => 'beranda'])
@endsection

@section('content')
<div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pb-3 mb-4 border-bottom" style="border-color:var(--lf-border) !important;">
        <div>
            <h4 class="fw-bold mb-1" style="letter-spacing:-0.02em;">Halo, {{ Auth::user()->nama }}</h4>
            <p class="text-muted small mb-0">Ringkasan laporan penemuan, klaim, dan barang tersedia di kampus.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('barang.lapor') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Lapor Temuan
            </a>
            <a href="{{ route('barang.cari') }}" class="btn btn-outline-secondary">
                <i class="bi bi-search me-1"></i> Cari Barang
            </a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-medium">Laporan Saya</span>
                        <i class="bi bi-megaphone text-primary"></i>
                    </div>
                    <div class="fs-2 fw-bold tabular-nums lh-1 mb-2">{{ $totalLaporanSaya }}</div>
                    <div class="text-muted" style="font-size:0.75rem;">Total barang yang pernah kamu laporkan</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-medium">Klaim Saya</span>
                        <i class="bi bi-hand-index-thumb text-info"></i>
                    </div>
                    <div class="fs-2 fw-bold tabular-nums lh-1 mb-2">{{ $totalKlaimSaya }}</div>
                    <div class="text-muted" style="font-size:0.75rem;">Pengajuan klaim kepemilikan aktif/riwayat</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small fw-medium">Barang Tersedia</span>
                        <i class="bi bi-box-seam text-success"></i>
                    </div>
                    <div class="fs-2 fw-bold tabular-nums lh-1 mb-2">{{ $totalBarangTersedia }}</div>
                    <div class="text-muted" style="font-size:0.75rem;">Siap dicari dan diklaim pemilik sah</div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-semibold mb-0">Barang Temuan Terbaru</h6>
        <a href="{{ route('barang.cari') }}" class="text-decoration-none text-muted small fw-medium">Lihat semua &rarr;</a>
    </div>

    @if($barangTerbaru->isEmpty())
        <div class="card">
            <div class="card-body text-center py-5 text-muted">
                Belum ada barang temuan berstatus Tersedia saat ini.
            </div>
        </div>
    @else
        <div class="row g-3">
            @foreach($barangTerbaru as $b)
                <div class="col-md-4">
                    <div class="card card-hover h-100">
                        <img src="{{ asset('storage/' . $b->foto) }}" class="card-img-top item-card-img" alt="{{ $b->nama_barang }}">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted small fw-medium">{{ $b->kategori->nama_kategori }}</span>
                                @include('partials.status-badge', ['status' => $b->status])
                            </div>
                            <h6 class="fw-semibold mb-2">{{ $b->nama_barang }}</h6>
                            <p class="text-muted small mb-3">
                                <i class="bi bi-geo-alt me-1"></i>{{ $b->lokasi_temuan }}<br>
                                <i class="bi bi-clock me-1"></i>{{ $b->waktu_temuan->format('d M Y, H:i') }}
                            </p>
                            <a href="{{ route('barang.show', $b->id) }}" class="btn btn-outline-secondary btn-sm mt-auto">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
