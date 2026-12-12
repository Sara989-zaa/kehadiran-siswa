@extends('layouts.app')
@section('title', 'Profil Saya')

@section('content')
    <style>
        .foto-profil {
            position: relative; width: 150px; height: 150px; margin: 0 auto 16px;
            border-radius: 50%; overflow: hidden; background: #14b8a6; color: #fff;
            font-size: 3.5rem; font-weight: 600; border: 4px solid #0d9488;
            display: flex; align-items: center; justify-content: center;
        }
        .foto-profil img {
            position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover;
        }
    </style>

    <h3 class="page-title mb-3">Profil Saya</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3">

            <!-- Foto profil -->
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-body text-center py-4">
                        <div class="foto-profil">
                            <span id="inisial">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                            <img id="previewFoto" alt="Foto profil"
                                 @if ($user->foto) src="{{ $user->foto_url }}" @else style="display: none;" @endif>
                        </div>

                        <h5 class="mb-0">{{ $user->name }}</h5>
                        <small class="text-muted d-block mb-3">{{ '@' . $user->username }}</small>
                        <span class="badge bg-success-subtle text-success-emphasis mb-3">
                            {{ ucfirst($user->role) }}
                        </span>

                        <input type="file" name="foto" id="inputFoto"
                               class="form-control form-control-sm" accept=".jpg,.jpeg,.png">
                        <small class="text-muted">JPG/PNG, maks. 2 MB</small>
                    </div>
                </div>
            </div>

            <!-- Data akun -->
            <div class="col-lg-8">
                <div class="card mb-3">
                    <div class="card-body">
                        <h6 class="fw-semibold mb-3">Data Akun</h6>

                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control"
                                   value="{{ old('name', $user->name) }}">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control"
                                       value="{{ old('username', $user->username) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control"
                                       value="{{ old('email', $user->email) }}">
                            </div>
                        </div>

                        <div class="mb-0">
                            <label class="form-label">Peran</label>
                            <input type="text" class="form-control" value="{{ ucfirst($user->role) }}" disabled>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h6 class="fw-semibold mb-1">Ubah Password</h6>
                        <small class="text-muted d-block mb-3">Kosongkan jika tidak ingin mengganti password.</small>

                        <div class="mb-3">
                            <label class="form-label">Password Lama</label>
                            <input type="password" name="password_lama" class="form-control" autocomplete="current-password">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Password Baru</label>
                                <input type="password" name="password_baru" class="form-control" autocomplete="new-password">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Konfirmasi Password Baru</label>
                                <input type="password" name="password_baru_confirmation" class="form-control" autocomplete="new-password">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check2-circle"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    // Pratinjau foto sebelum disimpan
    document.getElementById('inputFoto').addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;

        const img = document.getElementById('previewFoto');
        img.src = URL.createObjectURL(file);
        img.style.display = 'block';
        document.getElementById('inisial').style.display = 'none';
    });
</script>
@endpush