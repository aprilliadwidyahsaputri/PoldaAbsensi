<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController; // jangan lupa import AdminController
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\AdminManageController;
use App\Http\Controllers\LaporanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Auth
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Register
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::post('laporan/save', [LaporanController::class, 'store'])->name('laporan.store');
Route::put('laporan/update/{id}', [LaporanController::class, 'update'])->name('laporan.update');
Route::delete('laporan/destroy/{id}', [LaporanController::class, 'destroy'])->name('laporan.destroy');
Route::get('laporan/export/absensi', [LaporanController::class, 'exportAbsensi'])->name('laporan.export.absensi');
Route::get('laporan/export/laporan', [LaporanController::class, 'exportLaporan'])->name('laporan.export.laporan');

// Pegawai (hanya login user biasa)
Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

    Route::get('/pilihan', function() {
       return view('pilihan');
    })->name('pilihan');

    Route::get('/absensi', [AbsensiController::class, 'index'])->name('pegawai.absensi');
    Route::post('/absensi/store', [AbsensiController::class, 'store'])->name('pegawai.absensi.store');
    Route::get('/absensi/riwayat', [AbsensiController::class, 'riwayat'])->name('pegawai.absensi.riwayat');
    Route::get('/riwayat', [AbsensiController::class, 'riwayat'])->name('riwayat');

});

Route::middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/admin/seabsensi', [AdminController::class, 'seAbsensi'])->name('seabsensi');
    Route::resource('/admin/pegawai', PegawaiController::class);

    // ✅ CRUD Pegawai
    Route::get('/admin/pegawai', [PegawaiController::class, 'index'])->name('pegawai.index');
    Route::get('/admin/pegawai/create', [PegawaiController::class, 'create'])->name('pegawai.create');
    Route::post('/admin/pegawai', [PegawaiController::class, 'store'])->name('pegawai.store');
    Route::get('/admin/pegawai/{id}/edit', [PegawaiController::class, 'edit'])->name('pegawai.edit');
    Route::put('/admin/pegawai/{id}', [PegawaiController::class, 'update'])->name('pegawai.update');
    Route::delete('/admin/pegawai/{id}', [PegawaiController::class, 'destroy'])->name('pegawai.destroy');

    // ✅ Import & Export Pegawai
    Route::post('/admin/pegawai/import-excel', [PegawaiController::class, 'importExcel'])->name('pegawai.import.excel');
    Route::get('/admin/pegawai/export-excel', [PegawaiController::class, 'exportExcel'])->name('pegawai.export.excel');
    Route::get('/admin/pegawai/export-pdf', [PegawaiController::class, 'exportPdf'])->name('pegawai.export.pdf');

});
Route::prefix('admin/manage')->name('admin.manage.')->group(function () {
    Route::get('/', [AdminManageController::class, 'index'])->name('index');
    Route::get('/create', [AdminManageController::class, 'create'])->name('create');
    Route::post('/store', [AdminManageController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [AdminManageController::class, 'edit'])->name('edit');
    Route::put('/update/{id}', [AdminManageController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [AdminManageController::class, 'destroy'])->name('destroy');
});

