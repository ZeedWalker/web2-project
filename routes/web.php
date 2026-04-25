<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MatakuliahController;

use App\Models\Jurusan;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;

Route::get('/', function () {
    return redirect()->route('login');
});

// Route Authentication
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route Protected by middleware 'auth'
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $totalJurusan = Jurusan::count();
        $totalMahasiswa = Mahasiswa::count();
        $totalMatakuliah = Matakuliah::count();
        
        return view('dashboard', compact('totalJurusan', 'totalMahasiswa', 'totalMatakuliah'));
    })->name('dashboard');
    
    // CRUD Routes
    Route::resource('jurusans', JurusanController::class);
    Route::resource('mahasiswas', MahasiswaController::class);
    Route::resource('matakuliahs', MatakuliahController::class);
});
