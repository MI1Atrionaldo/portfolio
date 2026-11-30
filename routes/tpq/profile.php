<?php

use App\Http\Controllers\AdminProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| TPQ Admin: Profile & Account Security Routes
|--------------------------------------------------------------------------
| Ubah identitas nama, email, foto avatar, dan ganti kata sandi pengurus.
*/

Route::get('/profile', [AdminProfileController::class, 'edit'])->name('tpq.profile');
Route::put('/profile', [AdminProfileController::class, 'update'])->name('tpq.profile.update');
Route::delete('/profile/avatar', [AdminProfileController::class, 'destroyAvatar'])->name('tpq.profile.destroy-avatar');
