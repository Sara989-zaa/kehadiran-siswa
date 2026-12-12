<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Kehadiran;
use App\Models\Kelas;
use App\Models\Siswa;

class DashboardController extends Controller
{
    public function index()
    {
        $statusList = ['Hadir', 'Izin', 'Sakit', 'Alpa'];

        $jumlahSiswa = Siswa::count();
        $jumlahKelas = Kelas::count();

        // ---------- Statistik hari ini ----------
        $hariIni = Kehadiran::whereDate('tanggal', today())
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $hadirHariIni  = (int) ($hariIni['Hadir'] ?? 0);
        $totalHariIni  = (int) $hariIni->sum();
        $tidakHadir    = $totalHariIni - $hadirHariIni;
        $persenHariIni = $totalHariIni > 0
            ? round($hadirHariIni / $totalHariIni * 100, 1)
            : 0;
        $belumDiinput  = max($jumlahSiswa - $totalHariIni, 0);

        // ---------- Tren 7 hari terakhir ----------
        $tren = DB::table('kehadiran')
            ->selectRaw('tanggal, status, COUNT(*) as total')
            ->whereBetween('tanggal', [
                today()->subDays(6)->toDateString(),
                today()->toDateString(),
            ])
            ->groupBy('tanggal', 'status')
            ->get();

        $labelTren = [];
        $dataTren  = ['Hadir' => [], 'Izin' => [], 'Sakit' => [], 'Alpa' => []];

        for ($i = 6; $i >= 0; $i--) {
            $tgl = today()->subDays($i);
            $labelTren[] = $tgl->translatedFormat('d M');

            foreach ($statusList as $st) {
                $dataTren[$st][] = (int) $tren
                    ->where('tanggal', $tgl->toDateString())
                    ->where('status', $st)
                    ->sum('total');
            }
        }

        // ---------- Komposisi status bulan ini ----------
        $bulanIni = Kehadiran::whereYear('tanggal', now()->year)
            ->whereMonth('tanggal', now()->month)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $komposisi = [];
        foreach ($statusList as $st) {
            $komposisi[] = (int) ($bulanIni[$st] ?? 0);
        }
        $totalBulanIni = array_sum($komposisi);

        // ---------- 5 siswa dengan Alpa terbanyak bulan ini ----------
        $perluPerhatian = Siswa::with('kelas')
            ->withCount(['kehadiran as alpa_bulan_ini' => function ($q) {
                $q->where('status', 'Alpa')
                  ->whereYear('tanggal', now()->year)
                  ->whereMonth('tanggal', now()->month);
            }])
            ->having('alpa_bulan_ini', '>', 0)
            ->orderByDesc('alpa_bulan_ini')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'jumlahSiswa', 'jumlahKelas',
            'hadirHariIni', 'tidakHadir', 'persenHariIni', 'belumDiinput',
            'labelTren', 'dataTren',
            'komposisi', 'totalBulanIni',
            'perluPerhatian'
        ));
    }
}