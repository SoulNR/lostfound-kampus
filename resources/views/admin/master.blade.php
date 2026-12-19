@extends('layouts.admin')

@section('title', 'Data Master - Admin')
@section('admin_active', 'master')
@section('page_heading', 'Kelola Data Master')

@section('content')
<div>
    <h4 class="fw-bold mb-1">Kelola Data Master</h4>
    <p class="text-muted small mb-4">Manajemen kategori barang dan daftar pengguna terdaftar</p>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header fw-semibold py-3">Kategori Barang</div>
                <div class="card-body">
                    <form action="{{ route('admin.kategori.store') }}" method="POST" class="d-flex gap-2 mb-3">
                        @csrf
                        <input type="text" name="nama_kategori" class="form-control form-control-sm @error('nama_kategori') is-invalid @enderror"
                               placeholder="Nama kategori baru..." required>
                        <button type="submit" class="btn btn-success btn-sm">Tambah</button>
                    </form>
                    @error('nama_kategori') <div class="text-danger small mb-2">{{ $message }}</div> @enderror

                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Kategori</th>
                                <th>Dipakai</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kategoriList as $kat)
                                <tr>
                                    <td>
                                        <form action="{{ route('admin.kategori.update', $kat->id) }}" method="POST" class="d-flex gap-1">
                                            @csrf
                                            @method('PUT')
                                            <input type="text" name="nama_kategori" value="{{ $kat->nama_kategori }}" class="form-control form-control-sm" required>
                                            <button class="btn btn-outline-primary btn-sm">Simpan</button>
                                        </form>
                                    </td>
                                    <td class="small text-muted">{{ $kat->barang_temuan_count }}</td>
                                    <td>
                                        <form action="{{ route('admin.kategori.destroy', $kat->id) }}" method="POST"
                                              data-confirm="Hapus kategori '{{ $kat->nama_kategori }}'?"
                                              data-confirm-btn="btn-danger">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card">
                <div class="card-header fw-semibold py-3">Daftar Pengguna ({{ $userList->count() }})</div>
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>NPM / NIP</th>
                                <th>Email</th>
                                <th>Role</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($userList as $u)
                                <tr>
                                    <td class="fw-semibold">{{ $u->nama }}</td>
                                    <td class="small">{{ $u->npm_nip }}</td>
                                    <td class="small">{{ $u->email }}</td>
                                    <td>
                                        <span class="badge {{ $u->role === 'admin' ? 'bg-success' : 'bg-primary' }}">
                                            {{ $u->role }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
