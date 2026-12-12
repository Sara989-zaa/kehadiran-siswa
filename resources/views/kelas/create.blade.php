@extends('layouts.app')
@section('title', 'Tambah Kelas')

@section('content')
    <h3 class="page-title mb-3">Tambah Kelas</h3>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('kelas.store') }}" method="POST">
                @csrf
                @include('kelas._form')

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('kelas.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
@endsection