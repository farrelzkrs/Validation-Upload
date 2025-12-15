@extends('layouts.app')

@section('title', 'Edit Proyek')

@section('content')
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Edit Proyek</h5>
            <form action="{{ route('proyek.update', $proyek->id) }}" method="post" enctype="multipart/form-data">
                @method('PUT')
                @include('proyek.form')
                <button class="btn btn-primary">Perbarui</button>
                <a href="{{ route('proyek.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
