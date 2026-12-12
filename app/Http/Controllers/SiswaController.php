<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Models\Siswa;
use App\Models\Kelas;
use Barryvdh\DomPDF\Facade\Pdf;

class SiswaController extends Controller
{
    // Daftar siswa + pencarian + filter kelas + pagination
    public function index(Request $request)
    {
        $query = Siswa::with('kelas');

        // Pencarian berdasarkan NIS atau nama
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nis', 'like', '%' . $search . '%')
                  ->orWhere('nama', 'like', '%' . $search . '%');
            });
        }

        // Filter berdasarkan kelas
        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        $siswa = $query->orderBy('nama', 'asc')
                       ->paginate(5)
                       ->withQueryString();

        $kelas = Kelas::orderBy('nama_kelas')->get();

        return view('siswa.index', compact('siswa', 'kelas'));
    }

    // Form tambah
    public function create()
    {
        $kelas = Kelas::orderBy('nama_kelas')->get();

        return view('siswa.create', compact('kelas'));
    }

    // Simpan siswa baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis'           => 'required|unique:siswa,nis',
            'nama'          => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'alamat'        => 'nullable|string',
            'kelas_id'      => 'required|exists:kelas,id',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Upload foto (jika ada)
        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('foto-siswa', 'public');
        }

        Siswa::create($validated);

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil disimpan.');
    }

    // Form edit
    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
        $kelas = Kelas::orderBy('nama_kelas')->get();

        return view('siswa.edit', compact('siswa', 'kelas'));
    }

    // Simpan perubahan
    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $validated = $request->validate([
            'nis' => [
                'required',
                Rule::unique('siswa', 'nis')->ignore($siswa->id),
            ],
            'nama'          => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'alamat'        => 'nullable|string',
            'kelas_id'      => 'required|exists:kelas,id',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Ganti foto: hapus foto lama, simpan foto baru
        if ($request->hasFile('foto')) {
            if ($siswa->foto) {
                Storage::disk('public')->delete($siswa->foto);
            }
            $validated['foto'] = $request->file('foto')->store('foto-siswa', 'public');
        }

        $siswa->update($validated);

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    // Hapus siswa
    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);

        // Hapus file foto dari penyimpanan
        if ($siswa->foto) {
            Storage::disk('public')->delete($siswa->foto);
        }

        $siswa->delete();

        return redirect()->route('siswa.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }

        // Export PDF berdasarkan pencarian dan filter yang aktif
    public function exportFiltered(Request $request)
    {
        $query      = Siswa::with('kelas');
        $infoFilter = [];

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nis', 'like', '%' . $search . '%')
                  ->orWhere('nama', 'like', '%' . $search . '%');
            });
            $infoFilter[] = 'Kata kunci: ' . $search;
        }

        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);

            $kelas = Kelas::find($request->kelas_id);
            if ($kelas) {
                $infoFilter[] = 'Kelas: ' . $kelas->nama_kelas;
            }
        }

        // get() mengambil semua hasil, bukan satu halaman pagination
        $siswa = $query->orderBy('nama', 'asc')->get();

        return $this->buatPdf(
            $siswa,
            'Hasil Pencarian / Filter',
            $infoFilter,
            'data-siswa-filter.pdf'
        );
    }

    // Export PDF seluruh data siswa
    public function exportAll()
    {
        $siswa = Siswa::with('kelas')->orderBy('nama', 'asc')->get();

        return $this->buatPdf(
            $siswa,
            'Seluruh Data Siswa',
            [],
            'seluruh-data-siswa.pdf'
        );
    }

    // Menyusun dokumen PDF (dipakai oleh kedua method export)
    private function buatPdf($siswa, $judul, $infoFilter, $namaFile)
    {
        $logoPath = public_path('images/logo.png');
        $logo     = file_exists($logoPath)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
            : null;

        return Pdf::loadView('siswa.pdf', compact('siswa', 'judul', 'infoFilter', 'logo'))
            ->setPaper('a4', 'portrait')
            ->stream($namaFile);   // tampil langsung di tab browser
    }
}