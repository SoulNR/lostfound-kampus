@extends('layouts.admin')

@section('title', 'Verifikasi Laporan - Admin')
@section('admin_active', 'laporan')
@section('page_heading', 'Verifikasi Laporan Penemuan')

@section('content')
<div>
    <h4 class="fw-bold mb-1">Verifikasi Laporan Penemuan</h4>
    <p class="text-muted small mb-4">Periksa kelayakan laporan barang temuan sebelum dipublikasikan sebagai Tersedia</p>

    {{-- Desktop Table View --}}
    <div class="card d-none d-md-block">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nama Barang &amp; Deskripsi</th>
                        <th>Kategori</th>
                        <th>Pelapor</th>
                        <th>Lokasi &amp; Waktu</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporanList as $b)
                        <tr>
                            <td>
                                <img src="{{ asset('storage/' . $b->foto) }}" alt="{{ $b->nama_barang }}"
                                     class="rounded border" style="width:60px;height:60px;object-fit:cover;">
                            </td>
                            <td>
                                <div class="fw-bold">{{ $b->nama_barang }}</div>
                                <div class="small text-muted">{{ \Illuminate\Support\Str::limit($b->deskripsi, 70) }}</div>
                            </td>
                            <td>{{ $b->kategori->nama_kategori }}</td>
                            <td class="small">{{ $b->pelapor->nama }}<br><span class="text-muted">{{ $b->pelapor->npm_nip }}</span></td>
                            <td class="small">{{ $b->lokasi_temuan }}<br><span class="text-muted">{{ $b->waktu_temuan->format('d M Y H:i') }}</span></td>
                            <td>@include('partials.status-badge', ['status' => $b->status])</td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    <a href="{{ route('admin.laporan.show', $b->id) }}"
                                       class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1 text-nowrap">
                                        <i class="bi bi-eye"></i><span>Detail</span>
                                    </a>
                                    @if($b->status === 'Menunggu Verifikasi Laporan')
                                        <form action="{{ route('admin.laporan.verifikasi', $b->id) }}" method="POST"
                                              data-confirm="Setujui laporan '{{ $b->nama_barang }}' menjadi Tersedia?"
                                              data-confirm-btn="btn-primary">
                                            @csrf
                                            <input type="hidden" name="keputusan" value="Tersedia">
                                            <button type="submit" class="btn btn-primary btn-sm text-nowrap">Setujui</button>
                                        </form>
                                        <form action="{{ route('admin.laporan.verifikasi', $b->id) }}" method="POST"
                                              data-confirm="Tolak laporan '{{ $b->nama_barang }}'?"
                                              data-confirm-btn="btn-danger">
                                            @csrf
                                            <input type="hidden" name="keputusan" value="Laporan Ditolak">
                                            <button type="submit" class="btn btn-danger btn-sm text-nowrap">Tolak</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada laporan masuk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Mobile Card View (no horizontal scroll) --}}
    <div class="d-md-none d-flex flex-column gap-3">
        @forelse($laporanList as $b)
            <div class="card">
                <div class="card-body p-3">
                    <div class="d-flex gap-3 mb-2">
                        <img src="{{ asset('storage/' . $b->foto) }}" alt="{{ $b->nama_barang }}"
                             class="rounded border flex-shrink-0" style="width:68px;height:68px;object-fit:cover;">
                        <div class="min-w-0 flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                <span class="text-muted small">{{ $b->kategori->nama_kategori }}</span>
                                @include('partials.status-badge', ['status' => $b->status])
                            </div>
                            <h6 class="fw-bold mb-1 text-truncate">{{ $b->nama_barang }}</h6>
                            <div class="small text-muted">{{ $b->lokasi_temuan }}</div>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-2 pt-2 border-top" style="border-color:var(--lf-border) !important;">
                        <a href="{{ route('admin.laporan.show', $b->id) }}"
                           class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
                            <i class="bi bi-eye"></i><span>Detail</span>
                        </a>
                        @if($b->status === 'Menunggu Verifikasi Laporan')
                            <form action="{{ route('admin.laporan.verifikasi', $b->id) }}" method="POST"
                                  data-confirm="Setujui laporan '{{ $b->nama_barang }}' menjadi Tersedia?"
                                  data-confirm-btn="btn-primary">
                                @csrf
                                <input type="hidden" name="keputusan" value="Tersedia">
                                <button type="submit" class="btn btn-primary btn-sm">Setujui</button>
                            </form>
                            <form action="{{ route('admin.laporan.verifikasi', $b->id) }}" method="POST"
                                  data-confirm="Tolak laporan '{{ $b->nama_barang }}'?"
                                  data-confirm-btn="btn-danger">
                                @csrf
                                <input type="hidden" name="keputusan" value="Laporan Ditolak">
                                <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="card"><div class="card-body text-center py-4 text-muted">Belum ada laporan masuk.</div></div>
        @endforelse
    </div>

    <div class="mt-3">{{ $laporanList->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
