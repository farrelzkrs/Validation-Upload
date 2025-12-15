@extends('layouts.app')

@section('title', 'Tambah Mahasiswa')

@section('content')
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Tambah Mahasiswa</h5>
            <form action="{{ route('mahasiswa.store') }}" method="post" enctype="multipart/form-data">
                @include('mahasiswa.form')
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
