@extends('layouts.app')
@section('title', 'Input Kehadiran')

@section('content')
    <h3 class="page-title mb-3">Input Kehadiran Harian</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Langkah 1: pilih kelas dan tanggal -->
    <div class="card mb-3">
        <div class="card-body">
            <form action="{{ route('kehadiran.create') }}" method="GET">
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
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control"
                               value="{{ $tanggal }}" max="{{ today()->toDateString() }}" required>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Tampilkan Siswa
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Langkah 2: tandai kehadiran -->
    @if (request('kelas_id'))
        <div class="card">
            <div class="card-body">
                @if ($siswa->isEmpty())
                    <p class="text-center text-muted mb-0">Belum ada siswa di kelas ini.</p>
                @else
                    @if ($existing->isNotEmpty())
                        <div class="alert alert-warning">
                            Kehadiran tanggal ini sudah pernah diinput. Menyimpan akan <strong>memperbarui</strong> data tersebut.
                        </div>
                    @endif

                    <form action="{{ route('kehadiran.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="kelas_id" value="{{ request('kelas_id') }}">
                        <input type="hidden" name="tanggal" value="{{ $tanggal }}">

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <strong>{{ $siswa->count() }} siswa</strong>
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-outline-success" onclick="setSemua('Hadir')">Hadir semua</button>
                                <button type="button" class="btn btn-outline-danger" onclick="setSemua('Alpa')">Alpa semua</button>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered align-middle" id="tabelAbsen">
                                <thead class="table-primary">
                                    <tr>
                                        <th width="5%">No</th>
                                        <th>Siswa</th>
                                        <th width="38%">Status</th>
                                        <th width="25%">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($siswa as $s)
                                        @php
                                            $dipilih = old('status.' . $s->id, $existing->get($s->id)?->status ?? 'Hadir');
                                        @endphp
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <img src="{{ $s->foto_url }}" alt="{{ $s->nama }}"
                                                         class="rounded-circle"
                                                         style="width: 38px; height: 38px; object-fit: cover;">
                                                    <div>
                                                        <div class="fw-semibold">{{ $s->nama }}</div>
                                                        <small class="text-muted">{{ $s->nis }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @foreach (['Hadir' => 'success', 'Izin' => 'info', 'Sakit' => 'warning', 'Alpa' => 'danger'] as $st => $warna)
                                                    <input type="radio" class="btn-check"
                                                           name="status[{{ $s->id }}]"
                                                           id="st-{{ $s->id }}-{{ $st }}"
                                                           value="{{ $st }}"
                                                           {{ $dipilih == $st ? 'checked' : '' }}>
                                                    <label class="btn btn-outline-{{ $warna }} btn-sm"
                                                           for="st-{{ $s->id }}-{{ $st }}">{{ $st }}</label>
                                                @endforeach
                                            </td>
                                            <td>
                                                <input type="text" name="keterangan[{{ $s->id }}]"
                                                       class="form-control form-control-sm"
                                                       placeholder="Opsional"
                                                       value="{{ old('keterangan.' . $s->id, $existing->get($s->id)?->keterangan) }}">
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check2-circle"></i> Simpan Kehadiran
                        </button>
                        <a href="{{ route('kehadiran.index') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                @endif
            </div>
        </div>
    @endif
@endsection

@push('scripts')
<script>
    // Menandai seluruh siswa dengan satu status
    function setSemua(status) {
        document
            .querySelectorAll('#tabelAbsen input[type=radio][value="' + status + '"]')
            .forEach(function (radio) { radio.checked = true; });
    }
</script>
@endpush