@extends('layouts.app')

@section('title', 'Daftar Dosen')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h3>Dosen</h3>
        <a href="{{ route('dosen.create') }}" class="btn btn-warning"><b>Tambah</b></a>
    </div>

    <table class="table table-striped table-warning table-bordered">
        <thead class="table-active">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIP</th>
                <th>Email</th>
                <th>Bidang Keahlian</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($dosens as $d)
                <tr>
                    <td>{{ $d->id }}</td>
                    <td>{{ $d->nama }}</td>
                    <td>{{ $d->nip }}</td>
                    <td>{{ $d->email }}</td>
                    <td>{{ $d->bidang_keahlian }}</td>
                    <td>
                        <a href="{{ route('dosen.edit', $d->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('dosen.destroy', $d->id) }}" method="post" style="display:inline-block"
                            onsubmit="return confirm('Yakin?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $dosens->links() }}
@endsection
