<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\RoleManagementController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.store');
Route::post('/register', [AuthController::class, 'apply'])->middleware('throttle:register')->name('register');
Route::get('/password/reset', [PasswordResetController::class, 'requestReset'])->name('password.reset-link');
Route::post('/password/reset/request', [PasswordResetController::class, 'sendResetLink'])->middleware('throttle:reset-password')->name('password.reset-request');
Route::get('/password/reset/{token}', [PasswordResetController::class, 'showResetLink'])->name('password.reset');
Route::post('/password/reset/{token}', [PasswordResetController::class, 'resetPassword'])->name('password.reset.store');
Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/me', [AuthController::class, 'me'])->name('me');
});

Route::middleware(['auth', 'active', 'ortom.isolation'])->prefix('manage')->name('manage.')->group(function () {
    Route::get('/', fn () => response()->json(['message' => 'Dashboard belum tersedia.']))->name('dashboard');

    Route::get('/users', [UserManagementController::class, 'index'])->name('users');
    Route::post('/users', [UserManagementController::class, 'store'])->middleware('permission:pengguna.kelola')->name('users.store');
    Route::patch('/users/{user}', [UserManagementController::class, 'update'])->middleware('permission:pengguna.kelola')->name('users.update');
    Route::post('/users/{user}/application', [UserManagementController::class, 'processApplication'])->middleware('permission:pengguna.kelola')->name('users.application');

    Route::get('/roles', [RoleManagementController::class, 'index'])->middleware('permission:peran.kelola')->name('roles');
    Route::put('/roles/{role}', [RoleManagementController::class, 'update'])->middleware('permission:peran.kelola')->name('roles.update');
});
