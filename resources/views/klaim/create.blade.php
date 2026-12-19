@extends('layouts.app')

@section('title', 'Ajukan Klaim Kepemilikan - Lost & Found Kampus')

@section('navbar')
    @include('partials.navbar-mahasiswa', ['active' => 'cari'])
@endsection

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-1">Ajukan Klaim Kepemilikan</h4>
                    <p class="text-muted small mb-4">
                        Barang: <strong>{{ $barang->nama_barang }}</strong> &middot; {{ $barang->kategori->nama_kategori }}
                    </p>

                    <form action="{{ route('klaim.store', $barang->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="bukti_kepemilikan" class="form-label fw-semibold small text-uppercase">Bukti Kepemilikan</label>
                            <input type="file" id="bukti_kepemilikan" name="bukti_kepemilikan"
                                   accept=".jpg,.jpeg,.png,.pdf"
                                   class="form-control @error('bukti_kepemilikan') is-invalid @enderror" required>
                            <div class="form-text">Unggah bukti (foto dus / nota pembelian / foto lama barang, maks. 2 MB).</div>
                            @error('bukti_kepemilikan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi_klaim" class="form-label fw-semibold small text-uppercase">Deskripsi Klaim</label>
                            <textarea id="deskripsi_klaim" name="deskripsi_klaim" rows="3"
                                      class="form-control @error('deskripsi_klaim') is-invalid @enderror"
                                      placeholder="Jelaskan ciri khusus barang yang hanya diketahui pemilik..." required>{{ old('deskripsi_klaim') }}</textarea>
                            @error('deskripsi_klaim')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="kontak_aktif" class="form-label fw-semibold small text-uppercase">Kontak yang Bisa Dihubungi</label>
                            <input type="text" id="kontak_aktif" name="kontak_aktif"
                                   class="form-control @error('kontak_aktif') is-invalid @enderror"
                                   value="{{ old('kontak_aktif', Auth::user()->no_hp) }}"
                                   placeholder="08xxxxxxxxxx" required>
                            @error('kontak_aktif')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input @error('pernyataan') is-invalid @enderror"
                                   type="checkbox" id="pernyataan" name="pernyataan" value="1" required>
                            <label class="form-check-label small" for="pernyataan">
                                Saya menyatakan data yang saya isi adalah benar
                            </label>
                            @error('pernyataan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4 fw-semibold">KIRIM KLAIM</button>
                            <a href="{{ route('barang.show', $barang->id) }}" class="btn btn-outline-secondary px-4">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
