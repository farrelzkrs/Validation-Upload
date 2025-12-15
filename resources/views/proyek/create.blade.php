@extends('layouts.app')

@section('title', 'Tambah Proyek')

@section('content')
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Tambah Proyek</h5>
            <form action="{{ route('proyek.store') }}" method="post" enctype="multipart/form-data">
                @include('proyek.form')
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('proyek.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
