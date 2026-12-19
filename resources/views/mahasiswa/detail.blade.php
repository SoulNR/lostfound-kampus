@extends('layouts.app')

@section('title', 'Detail Barang - Lost & Found Kampus')

@section('navbar')
    @include('partials.navbar-mahasiswa', ['active' => 'cari'])
@endsection

@section('content')
<div class="container">
    <a href="{{ route('barang.cari') }}" class="btn btn-outline-secondary btn-sm mb-3">
        &larr; Kembali ke Pencarian
    </a>

    <div class="card">
        <div class="card-body p-4">
            <div class="row g-4">
                <div class="col-md-5">
                    <img src="{{ asset('storage/' . $barang->foto) }}" class="img-fluid rounded border w-100"
                         style="max-height:360px; object-fit:cover;" alt="{{ $barang->nama_barang }}">
                </div>
                <div class="col-md-7">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="text-muted small fw-medium">{{ $barang->kategori->nama_kategori }}</span>
                        @include('partials.status-badge', ['status' => $barang->status])
                    </div>
                    <h3 class="fw-bold mb-3">{{ $barang->nama_barang }}</h3>

                    <table class="table table-sm table-borderless mb-3">
                        <tr>
                            <th class="text-muted" style="width:150px;">Lokasi Temuan</th>
                            <td>: {{ $barang->lokasi_temuan }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Waktu Temuan</th>
                            <td>: {{ $barang->waktu_temuan->format('d M Y, H:i') }} WIB</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Dilaporkan Oleh</th>
                            <td>: {{ $barang->pelapor->nama }}</td>
                        </tr>
                    </table>

                    <h6 class="fw-semibold">Deskripsi Barang</h6>
                    <p class="text-muted">{{ $barang->deskripsi }}</p>

                    <hr>
                    @if($barang->status === 'Tersedia' && $barang->id_pelapor !== Auth::id())
                        <a href="{{ route('klaim.create', $barang->id) }}" class="btn btn-primary px-4 fw-semibold">
                            <i class="bi bi-hand-index-thumb me-1"></i> Ajukan Klaim Kepemilikan
                        </a>
                    @elseif($barang->id_pelapor === Auth::id())
                        <div class="alert alert-info mb-0 small">
                            Anda adalah pelapor barang temuan ini.
                        </div>
                    @else
                        <div class="alert alert-secondary mb-0 small">
                            Barang ini berstatus <strong>{{ $barang->status }}</strong> sehingga tidak dapat diklaim saat ini.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
