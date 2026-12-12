@extends('layouts.app')
@section('title', 'Data Kelas')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="page-title mb-0">Data Kelas</h3>
        <a href="{{ route('kelas.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Kelas
        </a>
    </div>

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Pencarian -->
    <div class="card mb-3">
        <div class="card-body">
            <form action="{{ route('kelas.index') }}" method="GET">
                <div class="input-group">
                    <input type="text" name="search" class="form-control"
                           placeholder="Cari nama kelas atau wali kelas..."
                           value="{{ request('search') }}">
                    <button type="submit" class="btn btn-primary">Cari</button>
                    <a href="{{ route('kelas.index') }}" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Kelas</th>
                            <th>Wali Kelas</th>
                            <th>Tahun Ajaran</th>
                            <th class="text-center">Jumlah Siswa</th>
                            <th width="18%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kelas as $k)
                            <tr>
                                <td>{{ $kelas->firstItem() + $loop->index }}</td>
                                <td>{{ $k->nama_kelas }}</td>
                                <td>{{ $k->wali_kelas ?? '-' }}</td>
                                <td>{{ $k->tahun_ajaran }}</td>
                                <td class="text-center">{{ $k->siswa_count }}</td>
                                <td>
                                    <a href="{{ route('kelas.edit', $k->id) }}"
                                       class="btn btn-warning btn-sm">Edit</a>

                                    <form action="{{ route('kelas.destroy', $k->id) }}"
                                          method="POST" style="display: inline;"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus kelas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Data kelas tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <small class="text-muted">
                    Menampilkan {{ $kelas->firstItem() ?? 0 }}
                    sampai {{ $kelas->lastItem() ?? 0 }}
                    dari {{ $kelas->total() }} data kelas.
                </small>
                {{ $kelas->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection