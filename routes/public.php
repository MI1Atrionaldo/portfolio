<?php

use App\Http\Controllers\ArticlePublicController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public & Landing Page Routes
|--------------------------------------------------------------------------
| Halaman website profil TPQ Mushalla Al-Muttaqin yang dapat diakses publik.
*/

Route::get('/', [PortfolioController::class, 'home'])->name('home');
Route::get('/beranda', [PortfolioController::class, 'home'])->name('home.beranda');
Route::get('/tentang', [PortfolioController::class, 'about'])->name('about');
Route::get('/program', [PortfolioController::class, 'projects'])->name('projects');
Route::get('/program/{id}', [PortfolioController::class, 'show'])->name('project.show');
Route::get('/kontak', [PortfolioController::class, 'contact'])->name('contact');
Route::post('/kontak', [PortfolioController::class, 'sendMessage'])->name('contact.send');

// Rute Publik Artikel, Sejarah & Cerita Dokumentasi TPQ
Route::get('/artikel', [ArticlePublicController::class, 'index'])->name('articles.index');
Route::get('/cerita', [ArticlePublicController::class, 'index'])->name('articles.cerita');
Route::get('/artikel/{slug}', [ArticlePublicController::class, 'show'])->name('articles.show');

