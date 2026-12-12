@extends('layouts.app')
@section('title', 'Data Siswa')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="page-title mb-0">Data Siswa</h3>
        <a href="{{ route('siswa.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Siswa
        </a>
    </div>

        <!-- Tombol Export PDF -->
    <div class="mb-3">
        <!-- Sesuai pencarian dan filter yang sedang aktif -->
        <a href="{{ route('siswa.export.filtered', request()->query()) }}"
           class="btn btn-danger" target="_blank">
            <i class="bi bi-file-earmark-pdf"></i> Export Hasil Filter PDF
        </a>

        <!-- Seluruh data, tanpa pencarian, filter, dan pagination -->
        <a href="{{ route('siswa.export.all') }}"
           class="btn btn-success" target="_blank">
            <i class="bi bi-file-earmark-pdf"></i> Export Seluruh Data PDF
        </a>
    </div>

    <!-- Pencarian dan Filter -->
    <div class="card mb-3">
        <div class="card-body">
            <form action="{{ route('siswa.index') }}" method="GET">
                <div class="row g-2">
                    <div class="col-md-5">
                        <input type="text" name="search" class="form-control"
                               placeholder="Cari NIS atau nama siswa..."
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-4">
                        <select name="kelas_id" class="form-select">
                            <option value="">Semua Kelas</option>
                            @foreach ($kelas as $k)
                                <option value="{{ $k->id }}"
                                    {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary">Cari / Filter</button>
                        <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Reset</a>
                    </div>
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
                            <th width="8%">Foto</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Jenis Kelamin</th>
                            <th>Kelas</th>
                            <th width="18%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($siswa as $s)
                            <tr>
                                <td>{{ $siswa->firstItem() + $loop->index }}</td>
                                <td>
                                    <img src="{{ $s->foto_url }}" alt="{{ $s->nama }}"
                                         class="rounded-circle"
                                         style="width: 44px; height: 44px; object-fit: cover;">
                                </td>
                                <td>{{ $s->nis }}</td>
                                <td>{{ $s->nama }}</td>
                                <td>{{ $s->jenis_kelamin }}</td>
                                <td>
                                    <span class="badge bg-info text-dark">
                                        {{ $s->kelas->nama_kelas ?? '-' }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('siswa.edit', $s->id) }}"
                                       class="btn btn-warning btn-sm">Edit</a>

                                    <form action="{{ route('siswa.destroy', $s->id) }}"
                                          method="POST" style="display: inline;"
                                          onsubmit="return confirm('Menghapus siswa juga menghapus seluruh data kehadirannya. Lanjutkan?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Data siswa tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <small class="text-muted">
                    Menampilkan {{ $siswa->firstItem() ?? 0 }}
                    sampai {{ $siswa->lastItem() ?? 0 }}
                    dari {{ $siswa->total() }} data siswa.
                </small>
                {{ $siswa->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection