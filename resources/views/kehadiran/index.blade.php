@extends('layouts.app')
@section('title', 'Data Kehadiran')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="page-title mb-0">Data Kehadiran</h3>
        <a href="{{ route('kehadiran.create') }}" class="btn btn-primary">
            <i class="bi bi-pencil-square"></i> Input Kehadiran
        </a>
    </div>

    <!-- Pencarian dan Filter -->
    <div class="card mb-3">
        <div class="card-body">
            <form action="{{ route('kehadiran.index') }}" method="GET">
                <div class="row g-2">
                    <div class="col-md-3">
                        <input type="text" name="search" class="form-control"
                               placeholder="Cari NIS / nama siswa..."
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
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
                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            @foreach (['Hadir', 'Izin', 'Sakit', 'Alpa'] as $st)
                                <option value="{{ $st }}"
                                    {{ request('status') == $st ? 'selected' : '' }}>
                                    {{ $st }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="tanggal" class="form-control"
                               value="{{ request('tanggal') }}">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary">Cari / Filter</button>
                        <a href="{{ route('kehadiran.index') }}" class="btn btn-secondary">Reset</a>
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
                            <th>Tanggal</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                            <th>Bukti</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kehadiran as $k)
                            @php
                                $warna = [
                                    'Hadir' => 'success',
                                    'Izin'  => 'info',
                                    'Sakit' => 'warning',
                                    'Alpa'  => 'danger',
                                ][$k->status] ?? 'secondary';
                            @endphp
                            <tr>
                                <td>{{ $kehadiran->firstItem() + $loop->index }}</td>
                                <td>{{ $k->tanggal->format('d-m-Y') }}</td>
                                <td>{{ $k->siswa->nis ?? '-' }}</td>
                                <td>{{ $k->siswa->nama ?? '-' }}</td>
                                <td>{{ $k->siswa->kelas->nama_kelas ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-{{ $warna }} {{ in_array($warna, ['warning', 'info']) ? 'text-dark' : '' }}">
                                        {{ $k->status }}
                                    </span>
                                </td>
                                <td>{{ $k->keterangan ?? '-' }}</td>
                                <td>
                                    @if ($k->bukti_surat)
                                        <a href="{{ asset('storage/' . $k->bukti_surat) }}"
                                           target="_blank" class="btn btn-outline-secondary btn-sm">
                                            <i class="bi bi-paperclip"></i> Lihat
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('kehadiran.edit', $k->id) }}"
                                       class="btn btn-warning btn-sm">Edit</a>

                                    <form action="{{ route('kehadiran.destroy', $k->id) }}"
                                          method="POST" style="display: inline;"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus catatan kehadiran ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center">Data kehadiran tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <small class="text-muted">
                    Menampilkan {{ $kehadiran->firstItem() ?? 0 }}
                    sampai {{ $kehadiran->lastItem() ?? 0 }}
                    dari {{ $kehadiran->total() }} data kehadiran.
                </small>
                {{ $kehadiran->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection