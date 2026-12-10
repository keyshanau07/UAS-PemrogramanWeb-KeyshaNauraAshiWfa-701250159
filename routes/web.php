<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\AnggaranController;
use App\Http\Controllers\LaporanController;

Route::get('/', function () {
    return redirect('/transaksi');
});

Route::get('/transaksi', [TransaksiController::class, 'index']);
Route::post('/transaksi', [TransaksiController::class, 'store']);
Route::delete('/transaksi/{id}', [TransaksiController::class, 'destroy']);

Route::get('/anggaran', [AnggaranController::class, 'index']);
Route::post('/anggaran', [AnggaranController::class, 'store']);
Route::delete('/anggaran/{id}', [AnggaranController::class, 'destroy']);

Route::get('/laporan', [LaporanController::class, 'index']);