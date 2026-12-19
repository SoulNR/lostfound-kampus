@extends('layouts.app')

@section('title', 'Riwayat Laporan & Klaim - Lost & Found Kampus')

@section('navbar')
    @include('partials.navbar-mahasiswa', ['active' => 'riwayat'])
@endsection

@section('content')
<div class="container">
    <h4 class="fw-bold mb-1">Riwayat Saya</h4>
    <p class="text-muted small mb-4">Pantau status laporan penemuan dan klaim kepemilikan yang kamu ajukan</p>

    <ul class="nav nav-tabs mb-3" role="tablist">
        <li class="nav-item">
            <button class="nav-link active fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-laporan" type="button">
                Laporan Penemuan ({{ $laporanSaya->count() }})
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-klaim" type="button">
                Klaim Saya ({{ $klaimSaya->count() }})
            </button>
        </li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="tab-laporan">
            <div class="card">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="">
                            <tr>
                                <th>No</th>
                                <th>Barang</th>
                                <th>Kategori</th>
                                <th>Lokasi</th>
                                <th>Tanggal Lapor</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($laporanSaya as $i => $l)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td class="fw-semibold">{{ $l->nama_barang }}</td>
                                    <td>{{ $l->kategori->nama_kategori }}</td>
                                    <td>{{ $l->lokasi_temuan }}</td>
                                    <td>{{ $l->created_at->format('d M Y') }}</td>
                                    <td>@include('partials.status-badge', ['status' => $l->status])</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">Belum ada laporan penemuan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="tab-klaim">
            <div class="card">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="">
                            <tr>
                                <th>No</th>
                                <th>Barang</th>
                                <th>Tanggal Klaim</th>
                                <th>Status Klaim</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($klaimSaya as $i => $k)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td class="fw-semibold">{{ $k->barangTemuan->nama_barang }}</td>
                                    <td>{{ $k->tanggal_klaim->format('d M Y, H:i') }}</td>
                                    <td>@include('partials.status-badge', ['status' => $k->status_klaim])</td>
                                    <td class="small">
                                        @if($k->status_klaim === 'Disetujui' && !$k->serahTerima)
                                            Silakan datang ke bagian Kemahasiswaan dengan membawa KTM untuk serah terima.
                                        @elseif($k->serahTerima)
                                            Sudah diserahterimakan pada {{ $k->serahTerima->tanggal_serah->format('d M Y') }}.
                                        @elseif($k->status_klaim === 'Ditolak')
                                            Bukti kepemilikan belum sesuai.
                                        @else
                                            Menunggu verifikasi admin/petugas.
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">Belum ada pengajuan klaim.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
