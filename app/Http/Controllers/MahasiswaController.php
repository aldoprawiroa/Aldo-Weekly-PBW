<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Contracts\View\View;

class MahasiswaController extends Controller
{
    public function index(): View
    {
        return view('mahasiswa', [
            'title' => 'Mahasiswa',
            'datas' => Mahasiswa::all(),
        ]);
    }
}
