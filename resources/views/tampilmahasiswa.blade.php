@extends('layouts.backend')

@section('content')

<div class="text-center mt-5">
    <h2>Edit Data Mahasiswa</h2>
</div>
<div class="row justify-content-center">
    <div class="col-6">
        <div class="card mt-5 mb-5">
            <div class="card-body">
                <form action="{{ route('mahasiswa.editmahasiswa', $data->id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @if ($errors->any())
                        <ul class="alert alert-danger ps-4" role="alert">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama</label>
                        <input type="text" name="name" value="{{ old('name', $data->name) }}" class="form-control" id="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="nim" class="form-label">NIM</label>
                        <input type="text" name="nim" value="{{ old('nim', $data->nim) }}" class="form-control" id="nim" required>
                    </div>
                    <div class="mb-3">
                        <label for="prodi" class="form-label">Prodi</label>
                        <input type="text" name="prodi" value="{{ old('prodi', $data->prodi) }}" class="form-control" id="prodi" required>
                    </div>
                    <div class="mb-3">
                        <label for="nohp" class="form-label">No HP</label>
                        <input type="tel" name="nohp" value="{{ old('nohp', $data->nohp) }}" class="form-control" id="nohp" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email', $data->email) }}" class="form-control" id="email" required>
                    </div>
                    <div class="mb-3">
                        @if ($data->foto)
                            <img src="{{ asset('images/' . $data->foto) }}" alt="Foto {{ $data->name }} saat ini"
                                class="d-block img-thumbnail mb-2" width="120">
                        @endif
                        <label for="foto" class="form-label">Ganti foto (opsional)</label>
                        <input type="file" name="foto" class="form-control" id="foto"
                            accept="image/jpeg,image/png,image/webp" aria-describedby="foto-help">
                        <div id="foto-help" class="form-text">
                            Kosongkan untuk tetap memakai foto lama. JPG, PNG, atau WebP maksimal 2 MB.
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Edit</button>
                    <a href="/mahasiswa" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
