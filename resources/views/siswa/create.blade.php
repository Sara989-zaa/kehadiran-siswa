@extends('layouts.app')
@section('title', 'Tambah Siswa')

@section('content')
    <h3 class="page-title mb-3">Tambah Siswa</h3>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('siswa.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('siswa._form')

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
@endsection