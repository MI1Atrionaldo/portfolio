<?php

use App\Http\Controllers\AdminArticleController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| TPQ Admin: Articles, Stories & Documentation Routes
|--------------------------------------------------------------------------
| Pengelolaan artikel sejarah, berita kegiatan, prestasi santri & hikmah.
*/

Route::get('/articles', [AdminArticleController::class, 'index'])->name('tpq.articles.index');
Route::get('/articles/create', [AdminArticleController::class, 'create'])->name('tpq.articles.create');
Route::post('/articles', [AdminArticleController::class, 'store'])->name('tpq.articles.store');
Route::get('/articles/{article}/edit', [AdminArticleController::class, 'edit'])->name('tpq.articles.edit');
Route::put('/articles/{article}', [AdminArticleController::class, 'update'])->name('tpq.articles.update');
Route::delete('/articles/{article}', [AdminArticleController::class, 'destroy'])->name('tpq.articles.destroy');
Route::post('/articles/{article}/toggle-publish', [AdminArticleController::class, 'togglePublish'])->name('tpq.articles.toggle-publish');
