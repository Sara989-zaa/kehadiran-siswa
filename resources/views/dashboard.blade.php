@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
    <!-- Banner -->
    <div class="card mb-4 text-white"
         style="background: linear-gradient(90deg, rgba(15,118,110,.95), rgba(15,118,110,.6)),
                url('{{ asset('images/hero-dashboard.jpg') }}') center/cover, #0f766e;">
        <div class="card-body p-4 p-md-5">
            <h3 class="fw-semibold">Halo, {{ Auth::user()->name }}!</h3>
            <p class="mb-0">
                Selamat datang di SIPRESI. Berikut ringkasan kehadiran siswa
                per {{ now()->translatedFormat('d F Y') }}.
            </p>
        </div>
    </div>

    <!-- Kartu statistik -->
    <div class="row g-3 mb-3">
        <div class="col-md-3 col-6">
            <div class="card"><div class="card-body">
                <small class="text-muted"><i class="bi bi-people"></i> Total Siswa</small>
                <h2 class="mb-0">{{ $jumlahSiswa }}</h2>
            </div></div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card"><div class="card-body">
                <small class="text-muted"><i class="bi bi-building"></i> Total Kelas</small>
                <h2 class="mb-0">{{ $jumlahKelas }}</h2>
            </div></div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card"><div class="card-body">
                <small class="text-muted"><i class="bi bi-check-circle"></i> Hadir Hari Ini</small>
                <h2 class="mb-0 text-success">{{ $hadirHariIni }}</h2>
            </div></div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card"><div class="card-body">
                <small class="text-muted"><i class="bi bi-x-circle"></i> Tidak Hadir</small>
                <h2 class="mb-0 text-danger">{{ $tidakHadir }}</h2>
            </div></div>
        </div>
    </div>

    <!-- Persentase kehadiran hari ini -->
    <div class="card mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between mb-2">
                <strong>Tingkat kehadiran hari ini</strong>
                <strong>{{ $persenHariIni }}%</strong>
            </div>
            <div class="progress" style="height: 14px;">
                <div class="progress-bar bg-success" role="progressbar"
                     style="width: {{ $persenHariIni }}%"></div>
            </div>
            @if ($belumDiinput > 0)
                <small class="text-muted d-block mt-2">
                    <i class="bi bi-info-circle"></i>
                    {{ $belumDiinput }} siswa belum diinput kehadirannya hari ini.
                    <a href="{{ route('kehadiran.create') }}">Input sekarang</a>
                </small>
            @endif
        </div>
    </div>

    <!-- Grafik -->
    <div class="row g-3 mb-3">
        <div class="col-lg-8">
            <div class="card h-100"><div class="card-body">
                <h6 class="fw-semibold mb-3">Kehadiran 7 Hari Terakhir</h6>
                <div style="height: 300px;">
                    <canvas id="grafikTren"></canvas>
                </div>
            </div></div>
        </div>
        <div class="col-lg-4">
            <div class="card h-100"><div class="card-body">
                <h6 class="fw-semibold mb-3">
                    Komposisi Status {{ now()->translatedFormat('F Y') }}
                </h6>
                @if ($totalBulanIni > 0)
                    <div style="height: 300px;">
                        <canvas id="grafikKomposisi"></canvas>
                    </div>
                @else
                    <p class="text-center text-muted my-5">
                        Belum ada data kehadiran bulan ini.
                    </p>
                @endif
            </div></div>
        </div>
    </div>

    <!-- Siswa perlu perhatian -->
    <div class="card">
        <div class="card-body">
            <h6 class="fw-semibold mb-3">
                <i class="bi bi-exclamation-triangle text-danger"></i>
                Siswa dengan Alpa Terbanyak Bulan Ini
            </h6>

            @forelse ($perluPerhatian as $s)
                <div class="d-flex align-items-center justify-content-between py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                    <div class="d-flex align-items-center gap-3">
                        <img src="{{ $s->foto_url }}" alt="{{ $s->nama }}"
                             class="rounded-circle"
                             style="width: 42px; height: 42px; object-fit: cover;">
                        <div>
                            <div class="fw-semibold">{{ $s->nama }}</div>
                            <small class="text-muted">
                                {{ $s->nis }} | {{ $s->kelas->nama_kelas ?? '-' }}
                            </small>
                        </div>
                    </div>
                    <span class="badge bg-danger">{{ $s->alpa_bulan_ini }}x Alpa</span>
                </div>
            @empty
                <p class="text-muted mb-0">Tidak ada siswa yang Alpa bulan ini.</p>
            @endforelse
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const warna = {
        Hadir: '#22c55e',
        Izin:  '#06b6d4',
        Sakit: '#facc15',
        Alpa:  '#ef4444'
    };

    // ---------- Grafik batang: 7 hari terakhir ----------
    const dataTren = @json($dataTren);

    new Chart(document.getElementById('grafikTren'), {
        type: 'bar',
        data: {
            labels: @json($labelTren),
            datasets: Object.keys(dataTren).map(function (status) {
                return {
                    label: status,
                    data: dataTren[status],
                    backgroundColor: warna[status],
                    borderRadius: 4
                };
            })
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: { stacked: true, grid: { display: false } },
                y: { stacked: true, beginAtZero: true, ticks: { precision: 0 } }
            },
            plugins: { legend: { position: 'bottom' } }
        }
    });

    // ---------- Grafik donat: komposisi bulan ini ----------
    const elKomposisi = document.getElementById('grafikKomposisi');

    if (elKomposisi) {
        new Chart(elKomposisi, {
            type: 'doughnut',
            data: {
                labels: ['Hadir', 'Izin', 'Sakit', 'Alpa'],
                datasets: [{
                    data: @json($komposisi),
                    backgroundColor: [warna.Hadir, warna.Izin, warna.Sakit, warna.Alpa],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '62%',
                plugins: { legend: { position: 'bottom' } }
            }
        });
    }
</script>
@endpush