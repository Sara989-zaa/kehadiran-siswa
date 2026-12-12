<div class="row">
    <!-- Kolom foto -->
    <div class="col-md-3 text-center mb-3">
        <img id="previewFoto"
             src="{{ isset($siswa) ? $siswa->foto_url : 'https://ui-avatars.com/api/?background=0d9488&color=fff&name=Siswa' }}"
             alt="Foto siswa" class="rounded-circle mb-3 border"
             style="width: 150px; height: 150px; object-fit: cover;">

        <input type="file" name="foto" id="inputFoto"
               class="form-control form-control-sm" accept=".jpg,.jpeg,.png">
        <small class="text-muted">JPG/PNG, maks. 2 MB</small>
        @error('foto')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

    <!-- Kolom data -->
    <div class="col-md-9">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">NIS</label>
                <input type="text" name="nis" class="form-control"
                       placeholder="Nomor induk siswa"
                       value="{{ old('nis', $siswa->nis ?? '') }}">
                @error('nis')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Nama Siswa</label>
                <input type="text" name="nama" class="form-control"
                       placeholder="Nama lengkap"
                       value="{{ old('nama', $siswa->nama ?? '') }}">
                @error('nama')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-select">
                    <option value="">Pilih jenis kelamin</option>
                    <option value="Laki-laki"
                        {{ old('jenis_kelamin', $siswa->jenis_kelamin ?? '') == 'Laki-laki' ? 'selected' : '' }}>
                        Laki-laki
                    </option>
                    <option value="Perempuan"
                        {{ old('jenis_kelamin', $siswa->jenis_kelamin ?? '') == 'Perempuan' ? 'selected' : '' }}>
                        Perempuan
                    </option>
                </select>
                @error('jenis_kelamin')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Kelas</label>
                <select name="kelas_id" class="form-select">
                    <option value="">Pilih kelas</option>
                    @foreach ($kelas as $k)
                        <option value="{{ $k->id }}"
                            {{ old('kelas_id', $siswa->kelas_id ?? '') == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kelas }} ({{ $k->tahun_ajaran }})
                        </option>
                    @endforeach
                </select>
                @error('kelas_id')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" rows="3"
                      placeholder="Alamat siswa">{{ old('alamat', $siswa->alamat ?? '') }}</textarea>
            @error('alamat')
                <div class="text-danger small">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Pratinjau foto sebelum disimpan
    document.getElementById('inputFoto').addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
            document.getElementById('previewFoto').src = URL.createObjectURL(file);
        }
    });
</script>
@endpush