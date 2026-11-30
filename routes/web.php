<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes Master File (SIMTAQ)
|--------------------------------------------------------------------------
| Seluruh rute aplikasi telah dimodularisasi ke dalam file-file terpisah
| agar rapi, terstruktur, dan mudah dikelola per modul:
|
| - routes/public.php        : Halaman publik (Beranda, Tentang, Program, Kontak)
| - routes/auth.php          : Autentikasi (Login, Register, Logout)
| - routes/santri.php        : Portal Siswa & Wali Santri
| - routes/tpq/students.php  : Data Santri, Nilai, Rapor, Presensi QR & Scanner
| - routes/tpq/spp.php       : Manajemen Kas SPP Santri & Kuitansi
| - routes/tpq/cash.php      : Buku Kas Umum (Masuk, Keluar, Laporan)
| - routes/tpq/materials.php : Media Pembelajaran & Kuis Interaktif
| - routes/tpq/profile.php   : Pengaturan Profil & Sandi Admin
|--------------------------------------------------------------------------
*/

// 1. Halaman Publik & Profil TPQ (Akses Umum / Tamu)
require __DIR__ . '/public.php';

// 2. Autentikasi Pengguna (Login, Register & Logout)
require __DIR__ . '/auth.php';

// 3. Portal Khusus Santri & Wali Santri (Middleware Auth)
require __DIR__ . '/santri.php';

// Shortcut URL /dashboard -> otomatis dialihkan ke dashboard sesuai peran akun
Route::get('/dashboard', function () {
    if (!Illuminate\Support\Facades\Auth::check()) {
        return redirect()->route('login');
    }

    return Illuminate\Support\Facades\Auth::user()->isAdmin()
        ? redirect()->route('tpq.dashboard')
        : redirect()->route('santri.portal');
})->name('dashboard');

// 4. Portal Administrasi TPQ (Middleware Auth & Admin)
Route::prefix('tpq')->middleware(['auth', 'admin'])->group(function () {
    // a. Data Santri, Nilai Rapor & Scanner Presensi QR
    require __DIR__ . '/tpq/students.php';

    // b. Kas Iuran Bulanan / SPP Santri
    require __DIR__ . '/tpq/spp.php';

    // c. Buku Kas Umum (Pemasukan, Pengeluaran & Saldo Kas TPQ)
    require __DIR__ . '/tpq/cash.php';

    // d. Materi Pembelajaran & Kuis Ceria
    require __DIR__ . '/tpq/materials.php';

    // e. Profil Akun & Keamanan Pengurus
    require __DIR__ . '/tpq/profile.php';

    // f. Artikel, Cerita Sejarah & Dokumentasi Kegiatan
    require __DIR__ . '/tpq/articles.php';
});


