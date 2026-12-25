@extends('layouts.backend')
@section('content')
    <h1>Mahasiswa</h1>
    <h3>Data Mahasiswa</h3>

    <a href="{{ route('mahasiswa.tambahmahasiswa') }}" class="btn btn-success">Tambah +</a>
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <form action="{{ route('mahasiswa.index') }}" method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" name="query" class="form-control" placeholder="Cari mahasiswa..."
                value="{{ request('query') }}">
            <button type="submit" class="btn btn-primary">Cari</button>
            @if (request()->filled('query'))
                <a href="{{ route('mahasiswa.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">No</th>
                <th scope="col">Nama</th>
                <th scope="col">NIM</th>
                <th scope="col">Prodi</th>
                <th scope="col">No HP</th>
                <th scope="col">Email</th>
                <th scope="col">Foto</th>
                <th scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($datas as $data)
                <tr>
                    <th scope="row">{{ $datas->firstItem() + $loop->index }}</th>
                    <td>{{$data->name}}</td>
                    <td>{{$data->nim}}</td>
                    <td>{{$data->prodi}}</td>
                    <td>{{$data->nohp}}</td>
                    <td>{{$data->email}}</td>
                    <td><img src="{{ asset('images/' . $data->foto) }}" alt="Foto {{$data->name}}" width="50" height="50">
                    </td>
                    <td>
                        <a href="/tampildata/{{ $data->id }}" class="btn btn-primary">Edit</a>

                        <form action="{{ route('mahasiswa.deletemahasiswa', $data->id) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Apakah anda yakinn ingin menghapus data ini?????')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Data mahasiswa tidak ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    {{ $datas->links('pagination::bootstrap-5') }}

@endsection
