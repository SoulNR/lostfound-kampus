@extends('layouts.admin')

@section('title', 'Detail Laporan - Admin')
@section('admin_active', 'laporan')
@section('page_heading', 'Detail Laporan Penemuan')

@section('content')
<div>
    <div class="mb-3">
        <a href="{{ route('admin.laporan') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar Laporan
        </a>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <div class="row g-4">
                <div class="col-md-5">
                    <img src="{{ asset('storage/' . $barang->foto) }}" alt="{{ $barang->nama_barang }}"
                         class="img-fluid rounded border w-100" style="max-height:360px;object-fit:cover;">
                </div>
                <div class="col-md-7">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="text-muted small fw-medium">{{ $barang->kategori->nama_kategori }}</span>
                        @include('partials.status-badge', ['status' => $barang->status])
                    </div>
                    <h4 class="fw-bold mb-3">{{ $barang->nama_barang }}</h4>

                    <div class="row g-2 small mb-3">
                        <div class="col-sm-4 text-muted">Lokasi Temuan</div>
                        <div class="col-sm-8 fw-medium">{{ $barang->lokasi_temuan }}</div>

                        <div class="col-sm-4 text-muted">Waktu Temuan</div>
                        <div class="col-sm-8 fw-medium">{{ $barang->waktu_temuan->format('d M Y, H:i') }} WIB</div>

                        <div class="col-sm-4 text-muted">Pelapor</div>
                        <div class="col-sm-8 fw-medium">{{ $barang->pelapor->nama }} ({{ $barang->pelapor->npm_nip }})</div>

                        <div class="col-sm-4 text-muted">Kontak Pelapor</div>
                        <div class="col-sm-8 fw-medium">{{ $barang->pelapor->no_hp }} &bull; {{ $barang->pelapor->email }}</div>
                    </div>

                    <div class="mb-4">
                        <div class="small fw-semibold mb-1">Deskripsi Lengkap</div>
                        <p class="text-muted mb-0">{{ $barang->deskripsi }}</p>
                    </div>

                    @if($barang->status === 'Menunggu Verifikasi Laporan')
                        <div class="d-flex flex-wrap gap-2 pt-3 border-top" style="border-color:var(--lf-border) !important;">
                            <form action="{{ route('admin.laporan.verifikasi', $barang->id) }}" method="POST"
                                  data-confirm="Setujui laporan '{{ $barang->nama_barang }}' menjadi Tersedia?"
                                  data-confirm-btn="btn-primary">
                                @csrf
                                <input type="hidden" name="keputusan" value="Tersedia">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-check-lg me-1"></i> Setujui (Publikasikan)
                                </button>
                            </form>
                            <form action="{{ route('admin.laporan.verifikasi', $barang->id) }}" method="POST"
                                  data-confirm="Tolak laporan '{{ $barang->nama_barang }}'?"
                                  data-confirm-btn="btn-danger">
                                @csrf
                                <input type="hidden" name="keputusan" value="Laporan Ditolak">
                                <button type="submit" class="btn btn-danger px-4">
                                    <i class="bi bi-x-lg me-1"></i> Tolak Laporan
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
