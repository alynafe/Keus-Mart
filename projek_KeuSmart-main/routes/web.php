<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\DebtController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\PegawaiManageController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PegawaiPenjualanController;
Route::get('/', function () {
    return view('welcome');
});


Route::get('/pegawai/dashboard', [PegawaiController::class, 'index']);
Route::post('/pegawai/transaksi', [PegawaiController::class, 'storeTransaksi']);
Route::post('/pegawai/hutang-piutang', [PegawaiController::class, 'storeHutangPiutang']);
Route::get('/pegawai/barang', [PegawaiPenjualanController::class, 'index']); // lihat stok
// Route::post('/pegawai/jual', [PegawaiPenjualanController::class, 'jual']);   // penjualan barang
Route::get('/pegawai/barang', [PegawaiPenjualanController::class, 'index']);
Route::post('/pegawai/barang/store', [PegawaiPenjualanController::class, 'store']);
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/dashboard', [AuthController::class, 'dashboard']);
Route::get('/dashboard/chart-data', [TransactionController::class, 'chartData']);
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);
Route::get('/dashboard', [TransactionController::class, 'dashboard']);
Route::get('/laporan', [TransactionController::class, 'laporan']);
Route::get('/laporan/pdf', [TransactionController::class, 'laporanPDF']);
Route::post('/transaksi', [TransactionController::class, 'store']);
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);
Route::middleware('web')->group(function () {
    Route::get('/dashboard', [TransactionController::class, 'dashboard']);
    Route::post('/transaksi', [TransactionController::class, 'store']);
    Route::get('/transaksi/{id}/edit', [TransactionController::class, 'edit']);
    Route::post('/transaksi/{id}/update', [TransactionController::class, 'update']);
    Route::get('/transaksi/{id}/delete', [TransactionController::class, 'destroy']);
});
Route::get('/hutang-piutang', [DebtController::class, 'index']);
Route::post('/hutang-piutang', [DebtController::class, 'store']);
Route::get('/hutang-piutang/{id}/lunas', [DebtController::class, 'markLunas']);
Route::get('/hutang-piutang/{id}/delete', [DebtController::class, 'destroy']);
Route::middleware([])->group(function () {
    // Hanya admin yang bisa kelola pegawai
    Route::get('/users', [PegawaiManageController::class, 'index']);
    Route::post('/users/store', [PegawaiManageController::class, 'store']);
    Route::post('/users/update/{id}', [PegawaiManageController::class, 'update']);
    Route::get('/users/delete/{id}', [PegawaiManageController::class, 'destroy']);
});
Route::get('/barang', [BarangController::class, 'index']);
Route::post('/barang/store', [BarangController::class, 'store']);
Route::post('/barang/update/{id}', [BarangController::class, 'update']);
Route::get('/barang/delete/{id}', [BarangController::class, 'destroy']);



