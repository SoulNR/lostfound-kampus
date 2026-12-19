@extends('layouts.app')

@section('title', 'Cari Barang Hilang - Lost & Found Kampus')

@section('navbar')
    @include('partials.navbar-mahasiswa', ['active' => 'cari'])
@endsection

@section('content')
<div class="container">
    <h4 class="fw-bold mb-1">Cari Barang Hilang</h4>
    <p class="text-muted small mb-4">Telusuri barang temuan yang telah diverifikasi dan berstatus Tersedia</p>

    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('barang.cari') }}" method="GET" class="row g-2 align-items-center">
                <div class="col-md-6">
                    <input type="text" name="q" class="form-control"
                           placeholder="Cari nama barang, ciri, atau lokasi..." value="{{ $keyword }}">
                </div>
                <div class="col-md-4">
                    <select name="kategori_id" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoriList as $kat)
                            <option value="{{ $kat->id }}" @selected((string)$kategoriId === (string)$kat->id)>
                                {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if($barangList->isEmpty())
        <div class="card">
            <div class="card-body text-center py-5 text-muted">
                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                Data tidak ditemukan. Coba ubah kata kunci atau filter kategori.
            </div>
        </div>
    @else
        <div class="row g-3">
            @foreach($barangList as $b)
                <div class="col-md-4">
                    <div class="card card-hover h-100">
                        <img src="{{ asset('storage/' . $b->foto) }}" class="card-img-top item-card-img" alt="{{ $b->nama_barang }}">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted small fw-medium">{{ $b->kategori->nama_kategori }}</span>
                                @include('partials.status-badge', ['status' => $b->status])
                            </div>
                            <h6 class="fw-semibold mb-1">{{ $b->nama_barang }}</h6>
                            <p class="text-muted small mb-2">
                                <i class="bi bi-geo-alt me-1"></i>{{ $b->lokasi_temuan }}<br>
                                <i class="bi bi-clock me-1"></i>{{ $b->waktu_temuan->format('d M Y, H:i') }}
                            </p>
                            <p class="small text-muted mb-3">{{ \Illuminate\Support\Str::limit($b->deskripsi, 85) }}</p>
                            <a href="{{ route('barang.show', $b->id) }}" class="btn btn-primary btn-sm mt-auto">
                                Detail &amp; Ajukan Klaim
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $barangList->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
