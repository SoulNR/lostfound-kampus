@extends('layouts.admin')

@section('title', 'Dashboard Admin - Lost & Found Kampus')
@section('admin_active', 'dashboard')
@section('page_heading', 'Dashboard Admin / Petugas')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small fw-medium">Laporan Menunggu</span>
                    <i class="bi bi-hourglass-split text-warning"></i>
                </div>
                <div class="fs-2 fw-bold tabular-nums lh-1 mb-2">{{ $laporanMenunggu }}</div>
                <div class="text-muted" style="font-size:0.75rem;">Perlu verifikasi petugas</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small fw-medium">Klaim Menunggu</span>
                    <i class="bi bi-shield-exclamation text-info"></i>
                </div>
                <div class="fs-2 fw-bold tabular-nums lh-1 mb-2">{{ $klaimMenunggu }}</div>
                <div class="text-muted" style="font-size:0.75rem;">Menunggu pengecekan bukti</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small fw-medium">Barang Tersedia</span>
                    <i class="bi bi-box-seam text-primary"></i>
                </div>
                <div class="fs-2 fw-bold tabular-nums lh-1 mb-2">{{ $barangTersedia }}</div>
                <div class="text-muted" style="font-size:0.75rem;">Aktif di etalase pencarian</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small fw-medium">Sudah Diserahkan</span>
                    <i class="bi bi-check2-circle text-success"></i>
                </div>
                <div class="fs-2 fw-bold tabular-nums lh-1 mb-2">{{ $barangSelesai }}</div>
                <div class="text-muted" style="font-size:0.75rem;">Serah terima selesai</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center py-3">
                <span>Laporan Menunggu Verifikasi</span>
                <a href="{{ route('admin.laporan') }}" class="small text-muted text-decoration-none fw-medium">Kelola &rarr;</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Barang</th>
                            <th>Pelapor</th>
                            <th>Lokasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporanTerbaru as $l)
                            <tr style="cursor:pointer;" onclick="window.location='{{ route('admin.laporan.show', $l->id) }}'">
                                <td class="fw-semibold">{{ $l->nama_barang }}</td>
                                <td>{{ $l->pelapor->nama }}</td>
                                <td class="small text-muted">{{ $l->lokasi_temuan }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center py-4 text-muted small">Tidak ada laporan menunggu.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center py-3">
                <span>Klaim Menunggu Verifikasi</span>
                <a href="{{ route('admin.klaim') }}" class="small text-muted text-decoration-none fw-medium">Kelola &rarr;</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Barang</th>
                            <th>Pengklaim</th>
                            <th>Kontak</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($klaimTerbaru as $k)
                            <tr style="cursor:pointer;" onclick="window.location='{{ route('admin.klaim') }}'">
                                <td class="fw-semibold">{{ $k->barangTemuan->nama_barang }}</td>
                                <td>{{ $k->pengklaim->nama }}</td>
                                <td class="small">{{ $k->kontak_klaim }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center py-4 text-muted small">Tidak ada klaim menunggu.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
