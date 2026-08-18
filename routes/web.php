<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/dashboard-user', function () {
    return view('user.index');
})->middleware(['auth', 'rolecheck:user'])->name('dashboard-user');

Route::get('/dashboard-admin', function () {
    return view('dashboard');
})->middleware(['auth', 'rolecheck:admin'])->name('dashboard-admin');

Route::get('ruang-rahasia', function () {
    return 'ini ruang rahasia';
})->middleware('check.role');

Route::get('admin', function () {
    return 'ini halaman admin';
})->middleware('check.roleasli');

Route::get('admin-dewasa', function () {
    return 'ini halaman admin dewasa';
})->middleware(['check.roleasli', 'check.role']);
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
