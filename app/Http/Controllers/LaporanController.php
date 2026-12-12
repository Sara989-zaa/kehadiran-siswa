<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use App\Models\Kehadiran;
use App\Models\Kelas;
use App\Models\Siswa;

class LaporanController extends Controller
{
    // Halaman laporan: pilih kelas dan bulan, tampilkan rekap
    public function index(Request $request)
    {
        $kelas = Kelas::orderBy('nama_kelas')->get();
        $bulan = $request->input('bulan', now()->format('Y-m'));
        $data  = null;

        if ($request->filled('kelas_id')) {
            $request->validate([
                'kelas_id' => 'required|exists:kelas,id',
                'bulan'    => 'required|date_format:Y-m',
            ]);

            $data = $this->susunRekap($request->kelas_id, $bulan);
        }

        return view('laporan.index', compact('kelas', 'bulan', 'data'));
    }

    // Unduh laporan dalam bentuk PDF
    public function pdf(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'bulan'    => 'required|date_format:Y-m',
        ]);

        $data = $this->susunRekap($request->kelas_id, $request->bulan);

        // Logo disisipkan sebagai base64 agar pasti tampil di PDF
        $logoPath     = public_path('images/logo.png');
        $data['logo'] = file_exists($logoPath)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
            : null;

        $namaFile = 'Laporan-Kehadiran-'
            . Str::slug($data['kelas']->nama_kelas) . '-'
            . $request->bulan . '.pdf';

        return Pdf::loadView('laporan.pdf', $data)
            ->setPaper('a4', 'portrait')
            ->download($namaFile);
    }

    // Menyusun rekap kehadiran satu kelas pada satu bulan
    private function susunRekap($kelasId, $bulan)
    {
        $kelas   = Kelas::findOrFail($kelasId);
        $periode = Carbon::createFromFormat('Y-m', $bulan)->startOfMonth();

        $siswa = Siswa::where('kelas_id', $kelasId)
                      ->orderBy('nama')
                      ->get();

        // Seluruh catatan kehadiran bulan tersebut, dikelompokkan per siswa
        $kehadiran = Kehadiran::whereIn('siswa_id', $siswa->pluck('id'))
                              ->whereYear('tanggal', $periode->year)
                              ->whereMonth('tanggal', $periode->month)
                              ->get()
                              ->groupBy('siswa_id');

        $rekap = $siswa->map(function ($s) use ($kehadiran) {
            $catatan = $kehadiran->get($s->id, collect());

            $hadir = $catatan->where('status', 'Hadir')->count();
            $izin  = $catatan->where('status', 'Izin')->count();
            $sakit = $catatan->where('status', 'Sakit')->count();
            $alpa  = $catatan->where('status', 'Alpa')->count();
            $total = $catatan->count();

            return (object) [
                'nis'    => $s->nis,
                'nama'   => $s->nama,
                'hadir'  => $hadir,
                'izin'   => $izin,
                'sakit'  => $sakit,
                'alpa'   => $alpa,
                'total'  => $total,
                'persen' => $total > 0 ? round($hadir / $total * 100, 1) : 0,
            ];
        });

        $totalHadir = $rekap->sum('hadir');
        $totalSemua = $rekap->sum('total');

        $ringkasan = [
            'hadir'  => $totalHadir,
            'izin'   => $rekap->sum('izin'),
            'sakit'  => $rekap->sum('sakit'),
            'alpa'   => $rekap->sum('alpa'),
            'persen' => $totalSemua > 0 ? round($totalHadir / $totalSemua * 100, 1) : 0,
        ];

        return compact('kelas', 'periode', 'rekap', 'ringkasan');
    }
}