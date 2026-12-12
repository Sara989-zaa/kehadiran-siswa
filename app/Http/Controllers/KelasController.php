<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;

class KelasController extends Controller
{
    // Daftar kelas + pencarian + pagination
    public function index(Request $request)
    {
        $query = Kelas::withCount('siswa');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_kelas', 'like', '%' . $search . '%')
                  ->orWhere('wali_kelas', 'like', '%' . $search . '%');
            });
        }

        $kelas = $query->orderBy('nama_kelas', 'asc')
                       ->paginate(5)
                       ->withQueryString();

        return view('kelas.index', compact('kelas'));
    }

    // Form tambah
    public function create()
    {
        return view('kelas.create');
    }

    // Simpan data baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kelas'   => 'required|string|max:50',
            'wali_kelas'   => 'nullable|string|max:100',
            'tahun_ajaran' => 'required|string|max:20',
        ]);

        Kelas::create($validated);

        return redirect()->route('kelas.index')
            ->with('success', 'Data kelas berhasil disimpan.');
    }

    // Form edit
    public function edit($id)
    {
        $kelas = Kelas::findOrFail($id);

        return view('kelas.edit', compact('kelas'));
    }

    // Simpan perubahan
    public function update(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);

        $validated = $request->validate([
            'nama_kelas'   => 'required|string|max:50',
            'wali_kelas'   => 'nullable|string|max:100',
            'tahun_ajaran' => 'required|string|max:20',
        ]);

        $kelas->update($validated);

        return redirect()->route('kelas.index')
            ->with('success', 'Data kelas berhasil diperbarui.');
    }

    // Hapus data
    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);

        // Kelas yang masih punya siswa tidak boleh dihapus
        if ($kelas->siswa()->exists()) {
            return redirect()->route('kelas.index')
                ->with('error', 'Kelas tidak bisa dihapus karena masih memiliki siswa.');
        }

        $kelas->delete();

        return redirect()->route('kelas.index')
            ->with('success', 'Data kelas berhasil dihapus.');
    }
}