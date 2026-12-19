@extends('layouts.app')

@section('title', 'Lapor Barang Ditemukan - Lost & Found Kampus')

@section('navbar')
    @include('partials.navbar-mahasiswa', ['active' => 'lapor'])
@endsection

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-1">Form Lapor Penemuan Barang</h4>
                    <p class="text-muted small mb-4">Isi data barang yang kamu temukan di lingkungan kampus</p>

                    <form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="nama_barang" class="form-label fw-semibold small text-uppercase">Nama Barang</label>
                            <input type="text" id="nama_barang" name="nama_barang"
                                   class="form-control @error('nama_barang') is-invalid @enderror"
                                   value="{{ old('nama_barang') }}"
                                   placeholder="cth. Dompet kulit warna coklat" required>
                            @error('nama_barang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="kategori_id" class="form-label fw-semibold small text-uppercase">Kategori</label>
                            <select id="kategori_id" name="kategori_id"
                                    class="form-select @error('kategori_id') is-invalid @enderror" required>
                                <option value="">Pilih kategori</option>
                                @foreach($kategoriList as $kategori)
                                    <option value="{{ $kategori->id }}" @selected(old('kategori_id') == $kategori->id)>
                                        {{ $kategori->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kategori_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi" class="form-label fw-semibold small text-uppercase">Deskripsi</label>
                            <textarea id="deskripsi" name="deskripsi" rows="3"
                                      class="form-control @error('deskripsi') is-invalid @enderror"
                                      placeholder="Ciri-ciri barang secara rinci..." required>{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="lokasi_temuan" class="form-label fw-semibold small text-uppercase">Lokasi Ditemukan</label>
                                <input type="text" id="lokasi_temuan" name="lokasi_temuan"
                                       class="form-control @error('lokasi_temuan') is-invalid @enderror"
                                       value="{{ old('lokasi_temuan') }}"
                                       placeholder="cth. Gedung R.5, Lt. 2" required>
                                @error('lokasi_temuan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="waktu_temuan" class="form-label fw-semibold small text-uppercase">Tanggal / Waktu</label>
                                <input type="datetime-local" id="waktu_temuan" name="waktu_temuan"
                                       class="form-control @error('waktu_temuan') is-invalid @enderror"
                                       value="{{ old('waktu_temuan') }}" required>
                                @error('waktu_temuan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="foto" class="form-label fw-semibold small text-uppercase">Unggah Foto Barang</label>
                            <input type="file" id="foto" name="foto" accept="image/jpeg,image/png"
                                   class="form-control @error('foto') is-invalid @enderror" required>
                            <div class="form-text">Format JPG/PNG, maksimal 2 MB.</div>
                            @error('foto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4 fw-semibold">SIMPAN LAPORAN</button>
                            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary px-4">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
