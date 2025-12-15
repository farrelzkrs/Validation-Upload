@extends('layouts.app')

@section('title', 'Edit Dosen')

@section('content')
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Edit Dosen</h5>
            <form action="{{ route('dosen.update', $dosen->id) }}" method="post">
                @method('PUT') @csrf
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control" value="{{ old('nama', $dosen->nama) }}">
                    @error('nama')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">NIP</label>
                    <input type="text" name="nip" class="form-control" value="{{ old('nip', $dosen->nip) }}">
                    @error('nip')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $dosen->email) }}">
                    @error('email')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Bidang Keahlian</label>
                    <input type="text" name="bidang_keahlian" class="form-control"
                        value="{{ old('bidang_keahlian', $dosen->bidang_keahlian) }}">
                    @error('bidang_keahlian')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <button class="btn btn-primary">Perbarui</button>
                <a href="{{ route('dosen.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
