@extends('layouts.app')

@section('title', 'Edit Mahasiswa')

@section('content')
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Edit Mahasiswa</h5>
            <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="post" enctype="multipart/form-data">
                @method('PUT')
                @include('mahasiswa.form')
                <button class="btn btn-primary">Perbarui</button>
                <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
