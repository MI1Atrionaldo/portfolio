<?php

use App\Http\Controllers\SppController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| TPQ Admin: SPP & Kas Iuran Bulanan Santri Routes
|--------------------------------------------------------------------------
| Pencatatan SPP Rp 15.000 / bulan, kuitansi resmi, dan rekap keuangan SPP.
*/

Route::get('/spp', [SppController::class, 'index'])->name('tpq.spp.index');
Route::post('/spp', [SppController::class, 'store'])->name('tpq.spp.store');
Route::delete('/spp', [SppController::class, 'destroyFallback'])->name('tpq.spp.destroy-fallback');
Route::delete('/spp/{payment}', [SppController::class, 'destroy'])->name('tpq.spp.destroy');
Route::get('/spp/report', [SppController::class, 'report'])->name('tpq.spp.report');
Route::get('/spp/{payment}/receipt', [SppController::class, 'receipt'])->name('tpq.spp.receipt');
