<?php

use App\Http\Controllers\LearningMaterialController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| TPQ Admin: Learning Materials & Interactive Quizzes Routes
|--------------------------------------------------------------------------
| Manajemen artikel materi, media edukasi, dan kuis pilihan ganda santri.
*/

Route::get('/materials', [LearningMaterialController::class, 'index'])->name('tpq.materials.index');
Route::get('/materials/create', [LearningMaterialController::class, 'create'])->name('tpq.materials.create');
Route::post('/materials', [LearningMaterialController::class, 'store'])->name('tpq.materials.store');
Route::get('/materials/{material}/edit', [LearningMaterialController::class, 'edit'])->name('tpq.materials.edit');
Route::put('/materials/{material}', [LearningMaterialController::class, 'update'])->name('tpq.materials.update');
Route::delete('/materials', [LearningMaterialController::class, 'destroyFallback'])->name('tpq.materials.destroy-fallback');
Route::delete('/materials/{material}', [LearningMaterialController::class, 'destroy'])->name('tpq.materials.destroy');
Route::get('/materials/{material}/quiz', [LearningMaterialController::class, 'manageQuiz'])->name('tpq.materials.quiz');
Route::post('/quizzes/{quiz}/questions', [LearningMaterialController::class, 'storeQuestion'])->name('tpq.materials.questions.store');
Route::delete('/questions/{question}', [LearningMaterialController::class, 'destroyQuestion'])->name('tpq.materials.questions.destroy');
Route::get('/leaderboard', [LearningMaterialController::class, 'leaderboard'])->name('tpq.materials.leaderboard');

// Manajemen Pesanan Modul & Soal PDF Umum
Route::get('/materials-orders', [LearningMaterialController::class, 'orders'])->name('tpq.materials.orders');
Route::post('/materials-orders/{order}/approve', [LearningMaterialController::class, 'approveOrder'])->name('tpq.materials.orders.approve');
Route::post('/materials-orders/{order}/reject', [LearningMaterialController::class, 'rejectOrder'])->name('tpq.materials.orders.reject');
