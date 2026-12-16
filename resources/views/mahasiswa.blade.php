@extends('layouts.backend')
@section('content')
    <h1>Mahasiswa</h1>
    <h3>Data Mahasiswa</h3>

    <a href="{{ route('mahasiswa.tambahmahasiswa') }}" class="btn btn-success">Tambah +</a>
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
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
            @foreach ($datas as $data)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{$data->name}}</td>
                    <td>{{$data->nim}}</td>
                    <td>{{$data->prodi}}</td>
                    <td>{{$data->nohp}}</td>
                    <td>{{$data->email}}</td>
                    <td><img src="{{ asset('images/' . $data->foto) }}" alt="Foto {{$data->name}}" width="50" height="50"></td>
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
            @endforeach
        </tbody>
    </table>

@endsection