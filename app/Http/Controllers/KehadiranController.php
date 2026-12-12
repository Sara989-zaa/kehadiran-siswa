<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Kehadiran;
use App\Models\Kelas;
use App\Models\Siswa;

class KehadiranController extends Controller
{
    // Daftar kehadiran + pencarian + filter + pagination
    public function index(Request $request)
    {
        $query = Kehadiran::with('siswa.kelas');

        // Pencarian berdasarkan NIS atau nama siswa
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('siswa', function ($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                  ->orWhere('nis', 'like', '%' . $search . '%');
            });
        }

        // Filter berdasarkan kelas
        if ($request->filled('kelas_id')) {
            $query->whereHas('siswa', function ($q) use ($request) {
                $q->where('kelas_id', $request->kelas_id);
            });
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan tanggal
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        $kehadiran = $query->orderBy('tanggal', 'desc')
                           ->orderBy('id', 'desc')
                           ->paginate(10)
                           ->withQueryString();

        $kelas = Kelas::orderBy('nama_kelas')->get();

        return view('kehadiran.index', compact('kehadiran', 'kelas'));
    }

    // Halaman input kehadiran harian (per kelas)
    public function create(Request $request)
    {
        $request->validate([
            'tanggal' => 'nullable|date',
        ]);

        $kelas   = Kelas::orderBy('nama_kelas')->get();
        $tanggal = $request->input('tanggal', today()->toDateString());
        $siswa    = collect();
        $existing = collect();

        if ($request->filled('kelas_id')) {
            $siswa = Siswa::where('kelas_id', $request->kelas_id)
                          ->orderBy('nama')
                          ->get();

            // Data kehadiran yang sudah tercatat pada tanggal tersebut
            $existing = Kehadiran::whereDate('tanggal', $tanggal)
                                 ->whereIn('siswa_id', $siswa->pluck('id'))
                                 ->get()
                                 ->keyBy('siswa_id');
        }

        return view('kehadiran.create', compact('kelas', 'siswa', 'existing', 'tanggal'));
    }

    // Simpan kehadiran satu kelas sekaligus
    public function store(Request $request)
    {
        $request->validate([
            'kelas_id'     => 'required|exists:kelas,id',
            'tanggal'      => 'required|date|before_or_equal:today',
            'status'       => 'required|array',
            'status.*'     => 'required|in:Hadir,Izin,Sakit,Alpa',
            'keterangan'   => 'nullable|array',
            'keterangan.*' => 'nullable|string|max:150',
        ]);

        // Hanya siswa milik kelas yang dipilih yang boleh disimpan
        $idSiswaValid = Siswa::where('kelas_id', $request->kelas_id)
                             ->pluck('id')
                             ->all();

        foreach ($request->status as $siswaId => $status) {
            if (!in_array($siswaId, $idSiswaValid)) {
                continue;
            }

            // Jika sudah ada catatan di tanggal itu, diperbarui; jika belum, dibuat
            Kehadiran::updateOrCreate(
                [
                    'siswa_id' => $siswaId,
                    'tanggal'  => $request->tanggal,
                ],
                [
                    'status'     => $status,
                    'keterangan' => $request->keterangan[$siswaId] ?? null,
                    'user_id'    => Auth::id(),
                ]
            );
        }

        return redirect()->route('kehadiran.index', [
            'kelas_id' => $request->kelas_id,
            'tanggal'  => $request->tanggal,
        ])->with('success', 'Data kehadiran berhasil disimpan.');
    }

    // Form edit satu catatan
    public function edit($id)
    {
        $kehadiran = Kehadiran::with('siswa.kelas')->findOrFail($id);

        return view('kehadiran.edit', compact('kehadiran'));
    }

    // Simpan perubahan + upload bukti surat
    public function update(Request $request, $id)
    {
        $kehadiran = Kehadiran::findOrFail($id);

        $validated = $request->validate([
            'status'      => 'required|in:Hadir,Izin,Sakit,Alpa',
            'keterangan'  => 'nullable|string|max:150',
            'bukti_surat' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $data = [
            'status'     => $validated['status'],
            'keterangan' => $validated['keterangan'] ?? null,
        ];

        // Ganti bukti surat: hapus file lama, simpan file baru
        if ($request->hasFile('bukti_surat')) {
            if ($kehadiran->bukti_surat) {
                Storage::disk('public')->delete($kehadiran->bukti_surat);
            }
            $data['bukti_surat'] = $request->file('bukti_surat')
                                           ->store('bukti-surat', 'public');
        }

        $kehadiran->update($data);

        return redirect()->route('kehadiran.index')
            ->with('success', 'Data kehadiran berhasil diperbarui.');
    }

    // Hapus satu catatan
    public function destroy($id)
    {
        $kehadiran = Kehadiran::findOrFail($id);

        if ($kehadiran->bukti_surat) {
            Storage::disk('public')->delete($kehadiran->bukti_surat);
        }

        $kehadiran->delete();

        return redirect()->route('kehadiran.index')
            ->with('success', 'Data kehadiran berhasil dihapus.');
    }
}