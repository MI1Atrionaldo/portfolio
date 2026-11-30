<?php

use App\Http\Controllers\CashTransactionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| TPQ Admin: Buku Kas Umum (Pemasukan, Pengeluaran & Saldo Kas)
|--------------------------------------------------------------------------
| Pencatatan kas masuk operasional, infaq/donasi, belanja barang, nota & laporan.
*/

Route::get('/cash', [CashTransactionController::class, 'index'])->name('tpq.cash.index');
Route::post('/cash', [CashTransactionController::class, 'store'])->name('tpq.cash.store');
Route::delete('/cash', [CashTransactionController::class, 'destroyFallback'])->name('tpq.cash.destroy-fallback');
Route::put('/cash/{cash}', [CashTransactionController::class, 'update'])->name('tpq.cash.update');
Route::delete('/cash/{cash}', [CashTransactionController::class, 'destroy'])->name('tpq.cash.destroy');
Route::get('/cash/report', [CashTransactionController::class, 'report'])->name('tpq.cash.report');
