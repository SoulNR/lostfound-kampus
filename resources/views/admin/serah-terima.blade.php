@extends('layouts.admin')

@section('title', 'Serah Terima Barang - Admin')
@section('admin_active', 'serah')
@section('page_heading', 'Serah Terima Barang')

@section('content')
<div>
    <h4 class="fw-bold mb-1">Serah Terima Barang</h4>
    <p class="text-muted small mb-4">Catat berita acara serah terima untuk klaim yang sudah disetujui</p>

    <div class="card mb-4">
        <div class="card-header fw-semibold py-3">Menunggu Serah Terima ({{ $siapSerah->count() }})</div>
        <div class="card-body">
            @forelse($siapSerah as $k)
                <form action="{{ route('admin.serah.store', $k->id) }}" method="POST" class="border rounded p-3 mb-3" style="background-color:var(--lf-subtle);">
                    @csrf
                    <div class="row g-2 align-items-end">
                        <div class="col-md-3">
                            <div class="small text-muted">Barang</div>
                            <div class="fw-bold">{{ $k->barangTemuan->nama_barang }}</div>
                            <div class="small">Pemilik: {{ $k->pengklaim->nama }} ({{ $k->pengklaim->npm_nip }})</div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Tanggal Serah Terima</label>
                            <input type="datetime-local" name="tanggal_serah" class="form-control form-control-sm"
                                   value="{{ now()->format('Y-m-d\TH:i') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Catatan Berita Acara</label>
                            <input type="text" name="catatan" class="form-control form-control-sm"
                                   placeholder="Misal: Identitas sesuai KTM, barang diterima baik">
                        </div>
                        <div class="col-md-2 d-grid">
                            <button type="submit" class="btn btn-success btn-sm fw-semibold">Catat &amp; Selesai</button>
                        </div>
                    </div>
                </form>
            @empty
                <p class="text-muted small mb-0">Tidak ada klaim yang menunggu serah terima.</p>
            @endforelse
        </div>
    </div>

    <div class="card">
        <div class="card-header fw-semibold py-3">Riwayat Serah Terima</div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th>Penerima (Pemilik)</th>
                        <th>Petugas</th>
                        <th>Tanggal Serah</th>
                        <th>Catatan</th>
                        <th>Berita Acara</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayatSerah as $st)
                        <tr>
                            <td class="fw-semibold">{{ $st->klaim->barangTemuan->nama_barang }}</td>
                            <td>{{ $st->klaim->pengklaim->nama }}</td>
                            <td>{{ $st->petugas->nama }}</td>
                            <td>{{ $st->tanggal_serah->format('d M Y, H:i') }}</td>
                            <td class="small">{{ $st->catatan ?? '-' }}</td>
                            <td>
                                <a href="{{ route('admin.serah.berita', $st->id) }}" target="_blank" class="btn btn-outline-success btn-sm">
                                    <i class="bi bi-printer me-1"></i>Cetak
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada riwayat serah terima.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
