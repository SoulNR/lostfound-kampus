@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan (404) - Lost & Found Kampus')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card text-center p-4">
                <div class="card-body">
                    <div class="d-inline-flex align-items-center justify-content-center bg-warning-subtle text-warning-emphasis rounded-circle mb-3"
                         style="width:68px;height:68px;">
                        <i class="bi bi-search fs-2"></i>
                    </div>
                    <h4 class="fw-bold mb-2">Data / Halaman Tidak Ditemukan (404)</h4>
                    <p class="text-muted mb-4">Data yang kamu cari mungkin sudah dihapus atau alamat URL tidak tersedia.</p>
                    <a href="{{ url('/') }}" class="btn btn-primary">
                        <i class="bi bi-house-door me-1"></i> Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
