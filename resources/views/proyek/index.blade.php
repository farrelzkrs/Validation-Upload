@extends('layouts.app')

@section('title', 'Daftar Proyek')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h3>Proyek</h3>
        <a href="{{ route('proyek.create') }}" class="btn btn-danger"><b>Tambah</b></a>
    </div>

    <table class="table table-striped table-danger table-bordered">
        <thead class="table-active">
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Mahasiswa</th>
                <th>Dosen</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($proyeks as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>{{ $p->judul }}</td>
                    <td>{{ $p->mahasiswa->nama ?? '-' }}</td>
                    <td>{{ $p->dosen->nama ?? '-' }}</td>
                    @php
                        switch($p->status) {
                            case 'submit': $c = 'warning'; break;
                            case 'publish': $c = 'success'; break;
                            case 'ditolak': $c = 'danger'; break;
                            default: $c = 'secondary';
                        }
                    @endphp
                    <td><span class="badge bg-{{ $c }}">{{ ucfirst($p->status) }}</span></td>
                    <td>
                        <a href="{{ route('proyek.show', $p->id) }}" class="btn btn-sm btn-info">Lihat</a>
                        <a href="{{ route('proyek.edit', $p->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('proyek.destroy', $p->id) }}" method="post" style="display:inline-block"
                            onsubmit="return confirm('Yakin?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $proyeks->links() }}
@endsection
