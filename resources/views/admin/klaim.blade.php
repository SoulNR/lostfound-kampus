@extends('layouts.admin')

@section('title', 'Verifikasi Klaim - Admin')
@section('admin_active', 'klaim')
@section('page_heading', 'Verifikasi Klaim Kepemilikan')

@section('content')
<div>
    <h4 class="fw-bold mb-1">Verifikasi Klaim Kepemilikan</h4>
    <p class="text-muted small mb-4">Bandingkan bukti dan deskripsi pengklaim sebelum menyetujui serah terima</p>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Barang Temuan</th>
                        <th>Pengklaim</th>
                        <th>Deskripsi &amp; Kontak</th>
                        <th>Bukti</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($klaimList as $k)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $k->barangTemuan->nama_barang }}</div>
                                <div class="small text-muted">{{ $k->barangTemuan->kategori->nama_kategori }}</div>
                            </td>
                            <td class="small">{{ $k->pengklaim->nama }}<br><span class="text-muted">{{ $k->pengklaim->npm_nip }}</span></td>
                            <td class="small">
                                {{ $k->deskripsi_klaim }}<br>
                                <span class="text-primary fw-semibold">Kontak: {{ $k->kontak_klaim }}</span>
                            </td>
                            <td>
                                <a href="{{ route('klaim.bukti', $k->id) }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-file-earmark-lock me-1"></i>Lihat Bukti
                                </a>
                            </td>
                            <td>@include('partials.status-badge', ['status' => $k->status_klaim])</td>
                            <td>
                                @if($k->status_klaim === 'Menunggu')
                                    <div class="d-flex gap-1">
                                        <form action="{{ route('admin.klaim.verifikasi', $k->id) }}" method="POST"
                                              data-confirm="Setujui klaim untuk '{{ $k->barangTemuan->nama_barang }}'?"
                                              data-confirm-btn="btn-success">
                                            @csrf
                                            <input type="hidden" name="keputusan" value="Disetujui">
                                            <button type="submit" class="btn btn-success btn-sm">Setujui</button>
                                        </form>
                                        <form action="{{ route('admin.klaim.verifikasi', $k->id) }}" method="POST"
                                              data-confirm="Tolak klaim ini dan kembalikan status barang menjadi Tersedia?"
                                              data-confirm-btn="btn-danger">
                                            @csrf
                                            <input type="hidden" name="keputusan" value="Ditolak">
                                            <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-muted small">Sudah diproses</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada pengajuan klaim.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $klaimList->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
