<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', [
        'title' => 'Home',
    ]);
});

Route::get('/home', function () {
    return view('home', [
        'title' => 'Home',
    ]);
});

Route::get('/profile', function () {
    return view('profile', [
        'title' => 'Profile',
        'name' => 'Aldo Prawiro Akbar',
        'nim' => '13242520007',
        'prodi' => 'Teknologi Informasi',
        'img' => 'Aldo.png',
    ]);
});

Route::get('/contact', function () {
    return view('contact', [
        'title' => 'Contact',
    ]);
});

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('backend')->group(function (): void {
    Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa.index');
    Route::get('/tambahmahasiswa', [MahasiswaController::class, 'tambahmahasiswa'])->name('mahasiswa.tambahmahasiswa');
    Route::post('/insertmahasiswa', [MahasiswaController::class, 'insertmahasiswa'])->name('mahasiswa.insertmahasiswa');

    Route::get('/tampildata/{id}', [MahasiswaController::class, 'getmahasiswa'])->name('mahasiswa.tampildata');

    Route::post('/editmahasiswa/{id}', [MahasiswaController::class, 'editmahasiswa'])
        ->name('mahasiswa.editmahasiswa');
    Route::delete('/deletedata/{id}', [MahasiswaController::class, 'deletemahasiswa'])
        ->name('mahasiswa.deletemahasiswa');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Route::get('/mahasiswa', function () {
//     return view('mahasiswa', [
//         'title' => 'Mahasiswa',
//     ]);
// });

Route::get('/berita', [BeritaController::class, 'tampildata'])->name('berita.index');

Route::get('/berita/{slug}', [BeritaController::class, 'tampilberitatunggal'])->name('berita.show');

Route::redirect('/news', '/berita');
Route::redirect('/news/{slug}', '/berita/{slug}');
