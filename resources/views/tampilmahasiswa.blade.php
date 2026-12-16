@extends('layouts.backend')

@section('content')

<div class="text-center mt-5">
    <h2>Edit Data Mahasiswa</h2>
</div>
<div class="row justify-content-center">
    <div class="col-6">
        <div class="card mt-5 mb-5">
            <div class="card-body">
                <form action="/editmahasiswa/{{ $data->id }}" method="post">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama</label>
                        <input type="text" name="name" value="{{ $data->name }}" class="form-control" id="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="nim" class="form-label">NIM</label>
                        <input type="text" name="nim" value="{{ $data->nim }}" class="form-control" id="nim" required>
                    </div>
                    <div class="mb-3">
                        <label for="prodi" class="form-label">Prodi</label>
                        <input type="text" name="prodi" value="{{ $data->prodi }}" class="form-control" id="prodi" required>
                    </div>
                    <div class="mb-3">
                        <label for="nohp" class="form-label">No HP</label>
                        <input type="tel" name="nohp" value="{{ $data->nohp }}" class="form-control" id="nohp" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" value="{{ $data->email }}" class="form-control" id="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto</label>
                        <input type="text" name="foto" value="{{ $data->foto }}" class="form-control" id="foto" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Edit</button>
                    <a href="/mahasiswa" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection