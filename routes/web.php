<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\SantriController;
use App\Http\Controllers\TPQController;
use Illuminate\Support\Facades\Route;

// Public Pages
Route::get('/', [PortfolioController::class, 'home'])->name('home');
Route::get('/beranda', [PortfolioController::class, 'home'])->name('home.beranda');
Route::get('/tentang', [PortfolioController::class, 'about'])->name('about');
Route::get('/program', [PortfolioController::class, 'projects'])->name('projects');
Route::get('/program/{id}', [PortfolioController::class, 'show'])->name('project.show');
Route::get('/kontak', [PortfolioController::class, 'contact'])->name('contact');
Route::post('/kontak', [PortfolioController::class, 'sendMessage'])->name('contact.send');

// Unified Authentication Routes (Admin & Santri)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Santri Portal (Akses Siswa & Wali Santri)
Route::middleware('auth')->prefix('santri')->group(function () {
    Route::get('/portal', [SantriController::class, 'portal'])->name('santri.portal');
});

// Protected TPQ Administration Portal (Akses Khusus Ustadz & Admin)
Route::prefix('tpq')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [TPQController::class, 'dashboard'])->name('tpq.dashboard');
    Route::get('/students', [TPQController::class, 'students'])->name('tpq.students');
    Route::get('/students/create', [TPQController::class, 'create'])->name('tpq.students.create');
    Route::post('/students', [TPQController::class, 'store'])->name('tpq.students.store');
    Route::get('/students/{student}/edit', [TPQController::class, 'edit'])->name('tpq.students.edit');
    Route::put('/students/{student}', [TPQController::class, 'update'])->name('tpq.students.update');
    Route::delete('/students/{student}', [TPQController::class, 'destroy'])->name('tpq.students.destroy');
    Route::get('/students/{student}', [TPQController::class, 'show'])->name('tpq.students.show');

    // Admin updates for student grades, attendance, program, and profile photo
    Route::post('/students/{student}/grade', [TPQController::class, 'updateGrade'])->name('tpq.students.grade');
    Route::post('/students/{student}/attendance', [TPQController::class, 'updateAttendance'])->name('tpq.students.attendance');
    Route::post('/students/{student}/program', [TPQController::class, 'updateProgram'])->name('tpq.students.program');
    Route::post('/students/{student}/photo', [TPQController::class, 'updatePhoto'])->name('tpq.students.photo');
});
