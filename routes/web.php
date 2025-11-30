<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BagianAkController;
use App\Http\Controllers\PemilikController;
use App\Http\Controllers\BagianPqController;
use App\Http\Controllers\AuthController;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'processLogin']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('ak')->middleware('auth')->group(function () {
    Route::get('/dashboard', [BagianAkController::class, 'index'])->name('ak.dashboard');

    Route::get('/pengguna', [BagianAkController::class, 'pengguna'])->name('ak.pengguna'); 
    Route::post('/pengguna', [BagianAkController::class, 'storePengguna'])->name('ak.pengguna.store');
    Route::put('/pengguna/{id}', [BagianAkController::class, 'updatePengguna'])->name('ak.pengguna.update');
    Route::delete('/pengguna/{id}', [BagianAkController::class, 'destroyPengguna'])->name('ak.pengguna.destroy');

    Route::get('/pelanggan', [BagianAkController::class, 'pelanggan'])->name('ak.pelanggan'); 
    Route::post('/pelanggan', [BagianAkController::class, 'storePelanggan'])->name('ak.pelanggan.store');
    Route::put('/pelanggan/{id}', [BagianAkController::class, 'updatePelanggan'])->name('ak.pelanggan.update');
    Route::delete('/pelanggan/{id}', [BagianAkController::class, 'destroyPelanggan'])->name('ak.pelanggan.destroy');

    Route::get('/pesanan', [BagianAkController::class, 'pesanan'])->name('ak.pesanan');
    Route::post('/pesanan', [BagianAkController::class, 'storePesanan'])->name('ak.pesanan.store');
    Route::put('/pesanan/{id}', [BagianAkController::class, 'updatePesanan'])->name('ak.pesanan.update');
    Route::delete('/pesanan/{id}', [BagianAkController::class, 'destroyPesanan'])->name('ak.pesanan.destroy');

    Route::get('/hitung-harga', [BagianAkController::class, 'hitungHarga'])->name('ak.hitung');
    Route::put('/hitung-harga/{id}', [BagianAkController::class, 'updateHargaPesanan'])->name('ak.hitung.update');
    Route::post('/harga-dasar', [BagianAkController::class, 'updateHargaDasar'])->name('ak.hargadasar.update');

    Route::get('/pembayaran', [BagianAkController::class, 'pembayaran'])->name('ak.pembayaran');
    Route::post('/pembayaran', [BagianAkController::class, 'storePembayaran'])->name('ak.pembayaran.store');
    Route::put('/pembayaran/{id}', [BagianAkController::class, 'updatePembayaran'])->name('ak.pembayaran.update');

    Route::get('/laporan', [BagianAkController::class, 'laporan'])->name('ak.laporan');
});

Route::prefix('pemilik')->middleware('auth')->group(function () {
    Route::get('/dashboard', [PemilikController::class, 'index'])->name('pemilik.dashboard');

    Route::get('/hitung-harga', [PemilikController::class, 'hitungHarga'])->name('pemilik.hitung');
    Route::put('/hitung-harga/{id}', [PemilikController::class, 'updateHargaPesanan'])->name('pemilik.hitung.update');
    Route::post('/harga-dasar', [PemilikController::class, 'updateHargaDasar'])->name('pemilik.hargadasar.update');

    Route::get('/pembayaran', [PemilikController::class, 'pembayaran'])->name('pemilik.pembayaran');
    Route::post('/pembayaran', [PemilikController::class, 'storePembayaran'])->name('pemilik.pembayaran.store');
    Route::put('/pembayaran/{id}', [PemilikController::class, 'updatePembayaran'])->name('pemilik.pembayaran.update');

    Route::get('/laporan', [PemilikController::class, 'laporan'])->name('pemilik.laporan');
});

Route::prefix('pq')->middleware('auth')->group(function () {
    Route::get('/dashboard', [BagianPqController::class, 'index'])->name('pq.dashboard');

    Route::get('/status-sablon', [BagianPqController::class, 'statusSablon'])->name('pq.sablon');
    Route::post('/status-sablon', [BagianPqController::class, 'storeSampel'])->name('pq.sablon.store');
    Route::put('/status-sablon/{id}', [BagianPqController::class, 'updateSampel'])->name('pq.sablon.update');
    Route::delete('/status-sablon/{id}', [BagianPqController::class, 'destroySampel'])->name('pq.sablon.destroy');

    Route::get('/status-pesanan', [BagianPqController::class, 'statusPesanan'])->name('pq.pesanan');
    Route::post('/status-pesanan', [BagianPqController::class, 'storeProduksi'])->name('pq.pesanan.store');
    Route::put('/status-pesanan/{id}', [BagianPqController::class, 'updateProduksi'])->name('pq.pesanan.update');
});
