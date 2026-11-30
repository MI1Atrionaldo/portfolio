<?php

use App\Http\Controllers\TPQController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| TPQ Admin: Student Management & Attendance Routes
|--------------------------------------------------------------------------
| Rute pengelolaan santri, nilai rapor, kartu tanda santri, dan scanner QR.
*/

// Dashboard Utama Administrasi TPQ
Route::get('/', [TPQController::class, 'dashboard'])->name('tpq.dashboard');

// Manajemen Data Santri (CRUD)
Route::get('/students', [TPQController::class, 'students'])->name('tpq.students');
Route::get('/students/create', [TPQController::class, 'create'])->name('tpq.students.create');
Route::post('/students', [TPQController::class, 'store'])->name('tpq.students.store');
Route::get('/students/{student}/edit', [TPQController::class, 'edit'])->name('tpq.students.edit');
Route::put('/students/{student}', [TPQController::class, 'update'])->name('tpq.students.update');
Route::delete('/students', [TPQController::class, 'destroyFallback'])->name('tpq.students.destroy-fallback');
Route::delete('/students/{student}', [TPQController::class, 'destroy'])->name('tpq.students.destroy');
Route::get('/students/{student}', [TPQController::class, 'show'])->name('tpq.students.show');

// Nilai Rapor Santri, Presensi, Program & Update Foto Profil
Route::post('/students/{student}/grade', [TPQController::class, 'updateGrade'])->name('tpq.students.grade');
Route::post('/students/{student}/attendance', [TPQController::class, 'updateAttendance'])->name('tpq.students.attendance');
Route::post('/students/{student}/program', [TPQController::class, 'updateProgram'])->name('tpq.students.program');
Route::post('/students/{student}/photo', [TPQController::class, 'updatePhoto'])->name('tpq.students.photo');
Route::get('/students/{student}/rapor', [TPQController::class, 'rapor'])->name('tpq.students.rapor');
Route::post('/students/{student}/publish-rapor', [TPQController::class, 'togglePublishRapor'])->name('tpq.students.publish-rapor');

// Kartu Tanda Santri & Presensi QR Code Scanner
Route::get('/students/{student}/card', [TPQController::class, 'studentCard'])->name('tpq.students.card');
Route::get('/students-cards', [TPQController::class, 'allCards'])->name('tpq.students.all-cards');
Route::get('/attendance/scanner', [TPQController::class, 'attendanceScanner'])->name('tpq.attendance.scanner');
Route::post('/attendance/scan', [TPQController::class, 'processScan'])->name('tpq.attendance.scan');
Route::get('/attendance/today-logs', [TPQController::class, 'todayLogs'])->name('tpq.attendance.today-logs');
