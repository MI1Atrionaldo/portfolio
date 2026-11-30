<?php

use App\Http\Controllers\SantriController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Santri & Wali Santri Portal Routes
|--------------------------------------------------------------------------
| Portal belajar ceria santri, materi pembelajaran, kuis, rapor, kartu & kuitansi SPP.
*/

Route::middleware('auth')->prefix('santri')->group(function () {
    Route::get('/portal', [SantriController::class, 'portal'])->name('santri.portal');
    Route::get('/belajar', [SantriController::class, 'belajar'])->name('santri.belajar');
    Route::get('/belajar/{material}', [SantriController::class, 'materi'])->name('santri.materi');
    Route::get('/kuis/{quiz}', [SantriController::class, 'kuis'])->name('santri.kuis');
    Route::post('/kuis/{quiz}/submit', [SantriController::class, 'submitKuis'])->name('santri.kuis.submit');
    Route::get('/rapor', [SantriController::class, 'rapor'])->name('santri.rapor');
    Route::get('/card', [SantriController::class, 'card'])->name('santri.card');
    Route::get('/spp/{payment}/receipt', [SantriController::class, 'sppReceipt'])->name('santri.spp.receipt');
});
