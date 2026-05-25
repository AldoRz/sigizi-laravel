<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrangTuaController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BidanController;

Route::get('/', [AuthController::class, 'loginPage'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:orang_tua'])->prefix('orangtua')->name('orangtua.')->group(function () {
    Route::get('/dashboard', [OrangTuaController::class, 'dashboard'])->name('dashboard');
    Route::get('/perkembangan', [OrangTuaController::class, 'perkembangan'])->name('perkembangan');
    Route::get('/artikel', [OrangTuaController::class, 'artikel'])->name('artikel');
    Route::get('/jadwal', [OrangTuaController::class, 'jadwal'])->name('jadwal');
    Route::get('/profil', [OrangTuaController::class, 'profil'])->name('profil');
    Route::post('/profil/update', [OrangTuaController::class, 'updateProfil'])->name('profil.update');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/registrasi-anak', [AdminController::class, 'registrasiAnak'])->name('registrasi-anak');
    Route::post('/registrasi-anak/simpan', [AdminController::class, 'simpanAnak'])->name('registrasi-anak.simpan');
    Route::post('/registrasi-anak/update/{id}', [AdminController::class, 'updateAnak'])->name('registrasi-anak.update');
    Route::delete('/registrasi-anak/hapus/{id}', [AdminController::class, 'hapusAnak'])->name('registrasi-anak.hapus');

    Route::get('/pengukuran-fisik', [AdminController::class, 'pengukuranFisik'])->name('pengukuran-fisik');
    Route::post('/pengukuran-fisik/simpan', [AdminController::class, 'simpanPengukuran'])->name('pengukuran-fisik.simpan');
    Route::post('/pengukuran-fisik/update/{id}', [AdminController::class, 'updatePengukuran'])->name('pengukuran-fisik.update');
    Route::delete('/pengukuran-fisik/hapus/{id}', [AdminController::class, 'hapusPengukuran'])->name('pengukuran-fisik.hapus');

    Route::get('/deteksi-stunting', [AdminController::class, 'deteksiStunting'])->name('deteksi-stunting');
    Route::get('/jadwal', [AdminController::class, 'jadwal'])->name('jadwal');
    Route::get('/artikel', [AdminController::class, 'artikel'])->name('artikel');
    Route::post('/artikel/simpan', [AdminController::class, 'simpanArtikel'])->name('artikel.simpan');
Route::post('/artikel/update/{id}', [AdminController::class, 'updateArtikel'])->name('artikel.update');
Route::delete('/artikel/hapus/{id}', [AdminController::class, 'hapusArtikel'])->name('artikel.hapus');
    Route::get('/pelaporan', [AdminController::class, 'pelaporan'])->name('pelaporan');
    Route::get('/manajemen-pengguna', [AdminController::class, 'manajemenPengguna'])->name('manajemen-pengguna');
    Route::post('/manajemen-pengguna/simpan', [AdminController::class, 'simpanPengguna'])->name('manajemen-pengguna.simpan');
Route::post('/manajemen-pengguna/update/{id}', [AdminController::class, 'updatePengguna'])->name('manajemen-pengguna.update');
Route::delete('/manajemen-pengguna/hapus/{id}', [AdminController::class, 'hapusPengguna'])->name('manajemen-pengguna.hapus');
    Route::get('/profil', [AdminController::class, 'profil'])->name('profil');
    Route::post('/profil/update', [AdminController::class, 'updateProfil'])->name('profil.update');
    Route::get('/jadwal', [AdminController::class, 'jadwal'])->name('jadwal');
Route::post('/jadwal/simpan', [AdminController::class, 'simpanJadwal'])->name('jadwal.simpan');
Route::post('/jadwal/update/{id}', [AdminController::class, 'updateJadwal'])->name('jadwal.update');
Route::delete('/jadwal/hapus/{id}', [AdminController::class, 'hapusJadwal'])->name('jadwal.hapus');
});

Route::middleware(['auth', 'role:bidan'])->prefix('bidan')->name('bidan.')->group(function () {
    Route::get('/dashboard', [BidanController::class, 'dashboard'])->name('dashboard');

    Route::get('/registrasi-anak', [BidanController::class, 'registrasiAnak'])->name('registrasi-anak');
    Route::post('/registrasi-anak/simpan', [BidanController::class, 'simpanAnak'])->name('registrasi-anak.simpan');
    Route::post('/registrasi-anak/update/{id}', [BidanController::class, 'updateAnak'])->name('registrasi-anak.update');
    Route::delete('/registrasi-anak/hapus/{id}', [BidanController::class, 'hapusAnak'])->name('registrasi-anak.hapus');

    Route::get('/pengukuran-fisik', [BidanController::class, 'pengukuranFisik'])->name('pengukuran-fisik');
    Route::post('/pengukuran-fisik/simpan', [BidanController::class, 'simpanPengukuran'])->name('pengukuran-fisik.simpan');
    Route::post('/pengukuran-fisik/update/{id}', [BidanController::class, 'updatePengukuran'])->name('pengukuran-fisik.update');
    Route::delete('/pengukuran-fisik/hapus/{id}', [BidanController::class, 'hapusPengukuran'])->name('pengukuran-fisik.hapus');

    Route::get('/deteksi-stunting', [BidanController::class, 'deteksiStunting'])->name('deteksi-stunting');
    Route::get('/jadwal', [BidanController::class, 'jadwal'])->name('jadwal');
    Route::get('/artikel', [BidanController::class, 'artikel'])->name('artikel');
    Route::post('/artikel/simpan', [BidanController::class, 'simpanArtikel'])->name('artikel.simpan');
Route::post('/artikel/update/{id}', [BidanController::class, 'updateArtikel'])->name('artikel.update');
Route::delete('/artikel/hapus/{id}', [BidanController::class, 'hapusArtikel'])->name('artikel.hapus');
    Route::get('/pelaporan', [BidanController::class, 'pelaporan'])->name('pelaporan');
    Route::get('/profil', [BidanController::class, 'profil'])->name('profil');
    Route::get('/jadwal', [BidanController::class, 'jadwal'])->name('jadwal');
    Route::post('/profil/update', [BidanController::class, 'updateProfil'])->name('profil.update');
Route::post('/jadwal/simpan', [BidanController::class, 'simpanJadwal'])->name('jadwal.simpan');
Route::post('/jadwal/update/{id}', [BidanController::class, 'updateJadwal'])->name('jadwal.update');
Route::delete('/jadwal/hapus/{id}', [BidanController::class, 'hapusJadwal'])->name('jadwal.hapus');
});