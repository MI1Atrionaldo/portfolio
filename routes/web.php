<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\SantriController;
use App\Http\Controllers\SppController;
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
    Route::get('/belajar', [SantriController::class, 'belajar'])->name('santri.belajar');
    Route::get('/belajar/{material}', [SantriController::class, 'materi'])->name('santri.materi');
    Route::get('/kuis/{quiz}', [SantriController::class, 'kuis'])->name('santri.kuis');
    Route::post('/kuis/{quiz}/submit', [SantriController::class, 'submitKuis'])->name('santri.kuis.submit');
    Route::get('/rapor', [SantriController::class, 'rapor'])->name('santri.rapor');
    Route::get('/card', [SantriController::class, 'card'])->name('santri.card');
    Route::get('/spp/{payment}/receipt', [SantriController::class, 'sppReceipt'])->name('santri.spp.receipt');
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
    Route::get('/students/{student}/rapor', [TPQController::class, 'rapor'])->name('tpq.students.rapor');
    Route::post('/students/{student}/publish-rapor', [TPQController::class, 'togglePublishRapor'])->name('tpq.students.publish-rapor');

    // Admin: Kartu Santri & QR Kehadiran
    Route::get('/students/{student}/card', [TPQController::class, 'studentCard'])->name('tpq.students.card');
    Route::get('/students-cards', [TPQController::class, 'allCards'])->name('tpq.students.all-cards');
    Route::get('/attendance/scanner', [TPQController::class, 'attendanceScanner'])->name('tpq.attendance.scanner');
    Route::post('/attendance/scan', [TPQController::class, 'processScan'])->name('tpq.attendance.scan');
    Route::get('/attendance/today-logs', [TPQController::class, 'todayLogs'])->name('tpq.attendance.today-logs');

    // Admin: SPP & Kas Iuran Bulanan Santri (Rp 15.000 / Bulan)
    Route::get('/spp', [SppController::class, 'index'])->name('tpq.spp.index');
    Route::post('/spp', [SppController::class, 'store'])->name('tpq.spp.store');
    Route::delete('/spp/{payment}', [SppController::class, 'destroy'])->name('tpq.spp.destroy');
    Route::get('/spp/report', [SppController::class, 'report'])->name('tpq.spp.report');
    Route::get('/spp/{payment}/receipt', [SppController::class, 'receipt'])->name('tpq.spp.receipt');

    // Admin: Buku Kas Umum (Pemasukan, Pengeluaran & Saldo Kas TPQ)
    Route::get('/cash', [\App\Http\Controllers\CashTransactionController::class, 'index'])->name('tpq.cash.index');
    Route::post('/cash', [\App\Http\Controllers\CashTransactionController::class, 'store'])->name('tpq.cash.store');
    Route::put('/cash/{cash}', [\App\Http\Controllers\CashTransactionController::class, 'update'])->name('tpq.cash.update');
    Route::delete('/cash/{cash}', [\App\Http\Controllers\CashTransactionController::class, 'destroy'])->name('tpq.cash.destroy');
    Route::get('/cash/report', [\App\Http\Controllers\CashTransactionController::class, 'report'])->name('tpq.cash.report');

    // Admin: Learning Materials & Interactive Quizzes Management
    Route::get('/materials', [\App\Http\Controllers\LearningMaterialController::class, 'index'])->name('tpq.materials.index');
    Route::get('/materials/create', [\App\Http\Controllers\LearningMaterialController::class, 'create'])->name('tpq.materials.create');
    Route::post('/materials', [\App\Http\Controllers\LearningMaterialController::class, 'store'])->name('tpq.materials.store');
    Route::get('/materials/{material}/edit', [\App\Http\Controllers\LearningMaterialController::class, 'edit'])->name('tpq.materials.edit');
    Route::put('/materials/{material}', [\App\Http\Controllers\LearningMaterialController::class, 'update'])->name('tpq.materials.update');
    Route::delete('/materials/{material}', [\App\Http\Controllers\LearningMaterialController::class, 'destroy'])->name('tpq.materials.destroy');
    Route::get('/materials/{material}/quiz', [\App\Http\Controllers\LearningMaterialController::class, 'manageQuiz'])->name('tpq.materials.quiz');
    Route::post('/quizzes/{quiz}/questions', [\App\Http\Controllers\LearningMaterialController::class, 'storeQuestion'])->name('tpq.materials.questions.store');
    Route::delete('/questions/{question}', [\App\Http\Controllers\LearningMaterialController::class, 'destroyQuestion'])->name('tpq.materials.questions.destroy');
    Route::get('/leaderboard', [\App\Http\Controllers\LearningMaterialController::class, 'leaderboard'])->name('tpq.materials.leaderboard');

    // Admin: Profil & Keamanan Akun Pengurus
    Route::get('/profile', [\App\Http\Controllers\AdminProfileController::class, 'edit'])->name('tpq.profile');
    Route::put('/profile', [\App\Http\Controllers\AdminProfileController::class, 'update'])->name('tpq.profile.update');
    Route::delete('/profile/avatar', [\App\Http\Controllers\AdminProfileController::class, 'destroyAvatar'])->name('tpq.profile.destroy-avatar');
});

