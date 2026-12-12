@extends('layouts.app')
@section('title', 'Laporan Kehadiran')

@section('content')
    <h3 class="page-title mb-3">Laporan Kehadiran</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Pilih kelas dan bulan -->
    <div class="card mb-3">
        <div class="card-body">
            <form action="{{ route('laporan.index') }}" method="GET">
                <div class="row g-2 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label">Kelas</label>
                        <select name="kelas_id" class="form-select" required>
                            <option value="">Pilih kelas</option>
                            @foreach ($kelas as $k)
                                <option value="{{ $k->id }}"
                                    {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kelas }} ({{ $k->tahun_ajaran }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Bulan</label>
                        <input type="month" name="bulan" class="form-control"
                               value="{{ $bulan }}" required>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Tampilkan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if ($data)
        <!-- Ringkasan -->
        <div class="row g-3 mb-3">
            <div class="col-md col-6">
                <div class="card"><div class="card-body">
                    <small class="text-muted">Hadir</small>
                    <h3 class="mb-0 text-success">{{ $data['ringkasan']['hadir'] }}</h3>
                </div></div>
            </div>
            <div class="col-md col-6">
                <div class="card"><div class="card-body">
                    <small class="text-muted">Izin</small>
                    <h3 class="mb-0 text-info">{{ $data['ringkasan']['izin'] }}</h3>
                </div></div>
            </div>
            <div class="col-md col-6">
                <div class="card"><div class="card-body">
                    <small class="text-muted">Sakit</small>
                    <h3 class="mb-0 text-warning">{{ $data['ringkasan']['sakit'] }}</h3>
                </div></div>
            </div>
            <div class="col-md col-6">
                <div class="card"><div class="card-body">
                    <small class="text-muted">Alpa</small>
                    <h3 class="mb-0 text-danger">{{ $data['ringkasan']['alpa'] }}</h3>
                </div></div>
            </div>
            <div class="col-md col-12">
                <div class="card"><div class="card-body">
                    <small class="text-muted">Rata-rata Kehadiran</small>
                    <h3 class="mb-0">{{ $data['ringkasan']['persen'] }}%</h3>
                </div></div>
            </div>
        </div>

        <!-- Tabel rekap -->
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="mb-0">Rekap Kelas {{ $data['kelas']->nama_kelas }}</h5>
                        <small class="text-muted">
                            Periode {{ $data['periode']->translatedFormat('F Y') }}
                        </small>
                    </div>
                    <a href="{{ route('laporan.pdf', ['kelas_id' => request('kelas_id'), 'bulan' => $bulan]) }}"
                       class="btn btn-danger">
                        <i class="bi bi-file-earmark-pdf"></i> Unduh PDF
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-primary">
                            <tr>
                                <th width="5%">No</th>
                                <th>NIS</th>
                                <th>Nama Siswa</th>
                                <th class="text-center">Hadir</th>
                                <th class="text-center">Izin</th>
                                <th class="text-center">Sakit</th>
                                <th class="text-center">Alpa</th>
                                <th class="text-center">Total</th>
                                <th class="text-center">% Hadir</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($data['rekap'] as $r)
                                @php
                                    $warna = $r->persen >= 90 ? 'success' : ($r->persen >= 75 ? 'warning' : 'danger');
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $r->nis }}</td>
                                    <td>{{ $r->nama }}</td>
                                    <td class="text-center">{{ $r->hadir }}</td>
                                    <td class="text-center">{{ $r->izin }}</td>
                                    <td class="text-center">{{ $r->sakit }}</td>
                                    <td class="text-center">{{ $r->alpa }}</td>
                                    <td class="text-center">{{ $r->total }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-{{ $warna }} {{ $warna == 'warning' ? 'text-dark' : '' }}">
                                            {{ $r->persen }}%
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center">Belum ada siswa di kelas ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <small class="text-muted">
                    Persentase dihitung dari jumlah hari yang tercatat: Hadir ÷ Total x 100%.
                </small>
            </div>
        </div>
    @endif
@endsection