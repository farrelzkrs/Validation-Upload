@extends('layouts.app')

@section('title', 'Detail Proyek')

@section('content')
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $proyek->judul }}</h5>
            <p><strong>Mahasiswa:</strong> {{ $proyek->mahasiswa->nama ?? '-' }} ({{ $proyek->mahasiswa->nim ?? '' }})</p>
            <p><strong>Dosen:</strong> {{ $proyek->dosen->nama ?? '-' }}</p>
            @php
                switch ($proyek->status) {
                    case 'submit':
                        $c = 'warning';
                        break;
                    case 'publish':
                        $c = 'success';
                        break;
                    case 'ditolak':
                        $c = 'danger';
                        break;
                    default:
                        $c = 'secondary';
                }
            @endphp
            <p><strong>Status:</strong> <span class="badge bg-{{ $c }}">{{ ucfirst($proyek->status) }}</span></p>
            <p>{{ $proyek->deskripsi }}</p>
            @if ($proyek->dokumen)
                <a href="{{ asset('storage/' . $proyek->dokumen) }}" target="_blank" class="btn btn-primary">Download
                    Dokumen</a>
            @endif
            <a href="{{ route('proyek.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
@endsection
