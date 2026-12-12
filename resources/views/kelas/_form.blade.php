<div class="mb-3">
    <label class="form-label">Nama Kelas</label>
    <input type="text" name="nama_kelas" class="form-control"
           placeholder="Contoh: X IPA 1"
           value="{{ old('nama_kelas', $kelas->nama_kelas ?? '') }}">
    @error('nama_kelas')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Wali Kelas</label>
    <input type="text" name="wali_kelas" class="form-control"
           placeholder="Nama wali kelas"
           value="{{ old('wali_kelas', $kelas->wali_kelas ?? '') }}">
    @error('wali_kelas')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Tahun Ajaran</label>
    <input type="text" name="tahun_ajaran" class="form-control"
           placeholder="Contoh: 2026/2027"
           value="{{ old('tahun_ajaran', $kelas->tahun_ajaran ?? '') }}">
    @error('tahun_ajaran')
        <div class="text-danger small">{{ $message }}</div>
    @enderror
</div>