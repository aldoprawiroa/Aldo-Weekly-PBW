<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    public function index(): View
    {
        return view('mahasiswa', [
            'title' => 'Mahasiswa',
            'datas' => Mahasiswa::all(),
        ]);
    }

    public function tambahmahasiswa(): View
    {
        return view('tambahmahasiswa', [
            'title' => 'Tambah Data Mahasiswa',
        ]);
    }

    public function insertmahasiswa(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nim' => ['required', 'integer', Rule::unique('mahasiswas', 'nim')],
            'prodi' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('mahasiswas', 'email')],
            'nohp' => ['required', 'integer', Rule::unique('mahasiswas', 'nohp')],
            'foto' => 'required|string|max:255',
        ]);

        Mahasiswa::create($validated);

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }
}
