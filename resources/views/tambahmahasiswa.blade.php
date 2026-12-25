@extends('layouts.backend')

@section('content')

<div class="text-center mt-5">
    <h2>Tambah Data Mahasiswa</h2>
</div>
<div class="row justify-content-center">
    <div class="col-6">
        <div class="card mt-5 mb-5">
            <div class="card-body">
                <form action="{{ route('mahasiswa.insertmahasiswa') }}" method="post" enctype="multipart/form-data">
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
                        <input type="text" name="name" class="form-control" id="name" value="{{ old('name') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="nim" class="form-label">NIM</label>
                        <input type="text" name="nim" class="form-control" id="nim" value="{{ old('nim') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="prodi" class="form-label">Prodi</label>
                        <input type="text" name="prodi" class="form-control" id="prodi" value="{{ old('prodi') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="nohp" class="form-label">No HP</label>
                        <input type="tel" name="nohp" class="form-control" id="nohp" value="{{ old('nohp') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" id="email" value="{{ old('email') }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto</label>
                        <input type="file" name="foto" class="form-control" id="foto"
                            accept="image/jpeg,image/png,image/webp" aria-describedby="foto-help" required>
                        <div id="foto-help" class="form-text">JPG, PNG, atau WebP. Maksimal 2 MB.</div>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
