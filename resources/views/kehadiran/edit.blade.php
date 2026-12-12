@extends('layouts.app')
@section('title', 'Edit Kehadiran')

@section('content')
    <h3 class="page-title mb-3">Edit Kehadiran</h3>

    <div class="card">
        <div class="card-body">

            <!-- Info siswa -->
            <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                <img src="{{ $kehadiran->siswa->foto_url }}" alt="{{ $kehadiran->siswa->nama }}"
                     class="rounded-circle"
                     style="width: 64px; height: 64px; object-fit: cover;">
                <div>
                    <h5 class="mb-0">{{ $kehadiran->siswa->nama }}</h5>
                    <small class="text-muted">
                        NIS {{ $kehadiran->siswa->nis }} |
                        {{ $kehadiran->siswa->kelas->nama_kelas ?? '-' }} |
                        {{ $kehadiran->tanggal->format('d-m-Y') }}
                    </small>
                </div>
            </div>

            <form action="{{ route('kehadiran.update', $kehadiran->id) }}"
                  method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label d-block">Status</label>
                    @foreach (['Hadir' => 'success', 'Izin' => 'info', 'Sakit' => 'warning', 'Alpa' => 'danger'] as $st => $warna)
                        <input type="radio" class="btn-check" name="status"
                               id="st-{{ $st }}" value="{{ $st }}"
                               {{ old('status', $kehadiran->status) == $st ? 'checked' : '' }}>
                        <label class="btn btn-outline-{{ $warna }}" for="st-{{ $st }}">{{ $st }}</label>
                    @endforeach
                    @error('status')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <input type="text" name="keterangan" class="form-control"
                           placeholder="Contoh: demam, acara keluarga"
                           value="{{ old('keterangan', $kehadiran->keterangan) }}">
                    @error('keterangan')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Bukti Surat (izin / sakit)</label>
                    <input type="file" name="bukti_surat" class="form-control"
                           accept=".jpg,.jpeg,.png,.pdf">
                    <small class="text-muted">JPG, PNG, atau PDF, maks. 2 MB</small>

                    @if ($kehadiran->bukti_surat)
                        <div class="mt-2">
                            Berkas saat ini:
                            <a href="{{ asset('storage/' . $kehadiran->bukti_surat) }}" target="_blank">
                                <i class="bi bi-paperclip"></i> Lihat bukti surat
                            </a>
                        </div>
                    @endif

                    @error('bukti_surat')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('kehadiran.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
@endsection