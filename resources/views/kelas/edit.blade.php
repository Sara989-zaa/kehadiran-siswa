@extends('layouts.app')
@section('title', 'Edit Kelas')

@section('content')
    <h3 class="page-title mb-3">Edit Kelas</h3>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('kelas.update', $kelas->id) }}" method="POST">
                @csrf
                @method('PUT')
                @include('kelas._form')

                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('kelas.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
@endsection