<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AbsensiController; // Ini controller untuk Admin
use App\Http\Controllers\AbsensiController as KaryawanAbsensiController; // Ini controller untuk Karyawan
use App\Http\Controllers\Admin\SettingController; // <-- TAMBAHKAN INI
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/



Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===============================================
// == GRUP RUTE UNTUK KARYAWAN ==
// ===============================================
Route::middleware(['auth', 'verified', 'cekrole:karyawan'])->group(function () {

    // --- DIPERBAIKI: Menggunakan alias 'KaryawanAbsensiController' ---
    // 
    Route::get('/dashboard', [KaryawanAbsensiController::class, 'dashboard'])
        ->name('dashboard.karyawan');

    Route::get('/absensi/isi', [KaryawanAbsensiController::class, 'create'])
        ->name('absensi.create');

    Route::get('/absensi/riwayat', [KaryawanAbsensiController::class, 'index'])
        ->name('absensi.riwayat');

    Route::post('/absensi/check-in', [KaryawanAbsensiController::class, 'storeCheckIn'])
        ->name('absensi.checkin');

    Route::post('/absensi/check-out', [KaryawanAbsensiController::class, 'storeCheckOut'])
        ->name('absensi.checkout');

    Route::post('/absensi/izin-sakit', [KaryawanAbsensiController::class, 'storeIzinSakit'])
        ->name('absensi.izinsakit');

});

// ===============================================
// == GRUP RUTE UNTUK ADMIN ==
// ===============================================
Route::middleware(['auth', 'verified', 'cekrole:admin'])
    ->prefix('admin') // URL diawali dengan /admin
    ->name('admin.') // Nama rute diawali dengan admin.
    ->group(function () {

    // Rute Dashboard Admin
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // Rute Resource untuk Kelola User
    Route::resource('users', UserController::class); 
    
    // --- DIPERBAIKI: Rute baru untuk Kelola Absensi ditambahkan di sini ---
    Route::get('/absensi', [AbsensiController::class, 'index'])
        ->name('absensi.index');

    Route::resource('users', UserController::class); 
    Route::resource('absensi', AbsensiController::class)->only([
    'index', 'edit', 'update', 'destroy'
]);

    // == TAMBAHKAN DUA RUTE INI ==
    // Rute untuk menampilkan halaman pengaturan
    Route::get('/pengaturan', [SettingController::class, 'edit'])->name('pengaturan.edit');

    // Rute untuk menyimpan data pengaturan (kita pakai PATCH)
    Route::patch('/pengaturan', [SettingController::class, 'update'])->name('pengaturan.update');
});


require __DIR__.'/auth.php';