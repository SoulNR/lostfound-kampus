@extends(Auth::user()->isAdmin() ? 'layouts.admin' : 'layouts.app')

@section('title', 'Profil Saya - Lost & Found Kampus')
@section('admin_active', 'profil')
@section('page_heading', 'Profil Pengguna')

@if(!Auth::user()->isAdmin())
    @section('navbar')
        @include('partials.navbar-mahasiswa', ['active' => 'profil'])
    @endsection
@endif

@section('content')
<div class="{{ Auth::user()->isAdmin() ? '' : 'container' }}">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header py-3">Profil {{ Auth::user()->isAdmin() ? 'Admin / Petugas' : 'Mahasiswa' }}</div>
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                        @include('partials.avatar', ['user' => $user, 'size' => 64])
                        <div>
                            <h5 class="fw-bold mb-0">{{ $user->nama }}</h5>
                            <div class="text-muted small">{{ $user->email }} &bull; {{ $user->npm_nip }}</div>
                            <span class="badge {{ $user->isAdmin() ? 'bg-success-subtle text-success' : 'bg-primary-subtle text-primary' }} mt-1">
                                {{ ucfirst($user->role) }}
                            </span>
                        </div>
                    </div>

                    <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="foto_profil" class="form-label fw-semibold">Foto Profil (Opsional)</label>
                            <input type="file" id="foto_profil" name="foto_profil" accept=".jpg,.jpeg,.png"
                                   class="form-control @error('foto_profil') is-invalid @enderror">
                            <div class="form-text">Jika belum mengunggah foto, sistem otomatis menampilkan avatar inisial nama.</div>
                            @error('foto_profil') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">{{ $user->isAdmin() ? 'NIP' : 'NPM' }}</label>
                                <input type="text" class="form-control" value="{{ $user->npm_nip }}" disabled>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" class="form-control" value="{{ $user->email }}" disabled>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="nama" class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" id="nama" name="nama"
                                   class="form-control @error('nama') is-invalid @enderror"
                                   value="{{ old('nama', $user->nama) }}" required>
                            @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="no_hp" class="form-label fw-semibold">Nomor HP / WhatsApp</label>
                            <input type="text" id="no_hp" name="no_hp"
                                   class="form-control @error('no_hp') is-invalid @enderror"
                                   value="{{ old('no_hp', $user->no_hp) }}" required>
                            @error('no_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <hr class="my-4">
                        <p class="small text-muted mb-2">Kosongkan jika tidak ingin mengganti kata sandi.</p>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label fw-semibold">Kata Sandi Baru</label>
                                <input type="password" id="password" name="password"
                                       class="form-control @error('password') is-invalid @enderror">
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-4">
                                <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Sandi Baru</label>
                                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
                            </div>
                        </div>

                        <button type="submit" class="btn {{ $user->isAdmin() ? 'btn-success' : 'btn-primary' }} px-4 fw-semibold">
                            Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
