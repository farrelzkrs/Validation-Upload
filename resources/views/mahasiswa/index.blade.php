@extends('layouts.app')

@section('title', 'Daftar Mahasiswa')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h3>Mahasiswa</h3>
        <a href="{{ route('mahasiswa.create') }}" class="btn btn-success"><b>Tambah</b></a>
    </div>

    <table class="table table-striped table-success table-bordered">
        <thead class="table-active">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Email</th>
                <th>Foto</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($mahasiswas as $m)
                <tr>
                    <td>{{ $m->id }}</td>
                    <td>{{ $m->nama }}</td>
                    <td>{{ $m->nim }}</td>
                    <td>{{ $m->email }}</td>
                    <td>
                        @if ($m->foto)
                            <img src="{{ asset('storage/' . $m->foto) }}" style="height:100px; width: 100px;">
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('mahasiswa.edit', $m->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('mahasiswa.destroy', $m->id) }}" method="post" style="display:inline-block"
                            onsubmit="return confirm('Yakin?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $mahasiswas->links() }}
@endsection
<div>
    <!-- It is never too late to be what you might have been. - George Eliot -->
</div>
