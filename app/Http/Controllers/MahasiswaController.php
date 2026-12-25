<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = trim((string) $request->query('query'));
        $mahasiswa = Mahasiswa::query();

        if ($keyword !== '') {
            $mahasiswa->whereAny(['name', 'nim', 'prodi'], 'like', "%{$keyword}%");
        }

        return view('mahasiswa', [
            'title' => 'Mahasiswa',
            'datas' => $mahasiswa->orderBy('id')->paginate(3)->withQueryString(),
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
            'foto' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $foto = $validated['foto'];
        $validated['foto'] = $foto->hashName();
        $foto->move(public_path('images'), $validated['foto']);

        Mahasiswa::create($validated);

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function getmahasiswa($id): View
    {
        $data = Mahasiswa::findOrFail($id);

        return view('tampilmahasiswa', [
            'title' => 'Edit Data Mahasiswa',
            'data' => $data,
        ]);
    }

    public function editmahasiswa(Request $request, int $id): RedirectResponse
    {
        $data = Mahasiswa::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nim' => ['required', 'integer', Rule::unique('mahasiswas', 'nim')->ignore($data)],
            'prodi' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('mahasiswas', 'email')->ignore($data)],
            'nohp' => ['required', 'integer', Rule::unique('mahasiswas', 'nohp')->ignore($data)],
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $foto = $validated['foto'];
            $validated['foto'] = $foto->hashName();
            $foto->move(public_path('images'), $validated['foto']);
        } else {
            unset($validated['foto']);
        }

        $data->update($validated);

        return redirect()
            ->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function deletemahasiswa(int $id): RedirectResponse
    {
        $data = Mahasiswa::findOrFail($id);

        $data->delete();

        return redirect()
            ->route('mahasiswa.index')
            ->with('SUKSESS COY', 'Data mahasiswa BERHASIL DIHAPUSS.');
    }
}
