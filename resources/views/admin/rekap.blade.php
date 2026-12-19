@extends('layouts.admin')

@section('title', 'Rekapitulasi Laporan - Admin')
@section('admin_active', 'rekap')
@section('page_heading', 'Rekapitulasi Laporan Barang')

@section('content')
<div>
    <div class="d-none d-print-block mb-4">
    <div class="d-flex align-items-center gap-3 pb-3 mb-3" style="border-bottom: 2px solid #18181b;">
        <img src="{{ asset('icons/icon-192.png') }}" alt="Logo Lost & Found" class="rounded-3" style="width:52px;height:52px;object-fit:cover;">
        <div class="flex-grow-1">
            <div class="fw-bold" style="font-size:15px;letter-spacing:-0.01em;">LOST &amp; FOUND KAMPUS</div>
            <div class="fw-medium" style="font-size:12px;">Sistem Pengelolaan Barang Hilang dan Ditemukan &mdash; Proyek RPL Kelompok 5</div>
            <div style="font-size:11px;color:#52525b;">Kampus B, Jl. Raya Tengah No.80, Gedong, Pasar Rebo, Jakarta Timur</div>
        </div>
    </div>
    <div class="d-flex justify-content-between align-items-end mb-2" style="font-size:11px;">
        <div>
            <div class="fw-bold text-uppercase" style="font-size:13px;">Laporan Rekapitulasi Barang</div>
            <div>Status: <strong>{{ $status ?: 'Semua Status' }}</strong> &bull; Periode: <strong>{{ $dari ?: 'Awal' }} s/d {{ $sampai ?: 'Sekarang' }}</strong></div>
        </div>
        <div class="text-end" style="color:#52525b;">
            Dicetak: {{ now()->format('d M Y, H:i') }} WIB
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <div>
        <h4 class="fw-bold mb-1">Rekapitulasi Laporan Barang</h4>
        <p class="text-muted small mb-0">Filter berdasarkan periode dan status untuk keperluan cetak laporan</p>
    </div>
    <button onclick="window.print()" class="btn btn-primary btn-sm">
        <i class="bi bi-printer me-1"></i> Cetak / Simpan PDF
    </button>
</div>

<div class="card mb-4 no-print">
        <div class="card-body">
            <form action="{{ route('admin.rekap') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Semua Status</option>
                        @foreach(['Menunggu Verifikasi Laporan', 'Tersedia', 'Diklaim', 'Selesai', 'Laporan Ditolak'] as $st)
                            <option value="{{ $st }}" @selected($status === $st)>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Dari Tanggal</label>
                    <input type="date" name="dari" value="{{ $dari }}" class="form-control form-control-sm">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Sampai Tanggal</label>
                    <input type="date" name="sampai" value="{{ $sampai }}" class="form-control form-control-sm">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-success btn-sm flex-fill">Filter</button>
                    <a href="{{ route('admin.rekap') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Lokasi Temuan</th>
                        <th>Waktu Temuan</th>
                        <th>Pelapor</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rekapList as $i => $b)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td class="fw-semibold">{{ $b->nama_barang }}</td>
                            <td>{{ $b->kategori->nama_kategori }}</td>
                            <td>{{ $b->lokasi_temuan }}</td>
                            <td>{{ $b->waktu_temuan->format('d M Y H:i') }}</td>
                            <td>{{ $b->pelapor->nama }}</td>
                            <td>@include('partials.status-badge', ['status' => $b->status])</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">Tidak ada data pada filter ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-none d-print-block mt-4">
        <div class="small mb-4">Total data tercatat: <strong>{{ $rekapList->count() }} barang</strong>.</div>
        <div class="row">
            <div class="col-7"></div>
            <div class="col-5 text-center" style="font-size:12px;">
                <div>Jakarta, {{ now()->format('d F Y') }}</div>
                <div class="mb-5">Petugas / Admin Pengelola,</div>
                <div class="fw-bold text-decoration-underline">{{ Auth::user()->nama }}</div>
                <div>NIP/NPM: {{ Auth::user()->npm_nip }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
