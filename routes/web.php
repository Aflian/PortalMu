<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\PostManagementController;
use App\Http\Controllers\PostViewController;
use App\Http\Controllers\PublicChannelController;
use App\Http\Controllers\PublicHomeController;
use App\Http\Controllers\PublicPostController;
use App\Http\Controllers\RoleManagementController;
use App\Http\Controllers\TaxonomyManagementController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', PublicHomeController::class)->name('home');
Route::get('/kanal/{ortom}', [PublicChannelController::class, 'show'])->name('channels.show');
Route::get('/kategori/{slug}', [TaxonomyManagementController::class, 'categoryArchive'])->name('posts.category');
Route::get('/tag/{slug}', [TaxonomyManagementController::class, 'tagArchive'])->name('posts.tag');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.store');
Route::post('/register', [AuthController::class, 'apply'])->middleware('throttle:register')->name('register');
Route::post('/posts/{post}/views', [PostViewController::class, 'store'])->middleware('throttle:60,1')->name('posts.views');
Route::get('/posts/{post:slug}', [PublicPostController::class, 'show'])->name('posts.show');
Route::get('/password/reset', [PasswordResetController::class, 'requestReset'])->name('password.reset-link');
Route::post('/password/reset/request', [PasswordResetController::class, 'sendResetLink'])->middleware('throttle:reset-password')->name('password.reset-request');
Route::get('/password/reset/{token}', [PasswordResetController::class, 'showResetLink'])->name('password.reset');
Route::post('/password/reset/{token}', [PasswordResetController::class, 'resetPassword'])->name('password.reset.store');
Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/me', [AuthController::class, 'me'])->name('me');
});

Route::middleware(['auth', 'active', 'ortom.isolation'])->prefix('manage')->name('manage.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/users', [UserManagementController::class, 'index'])->name('users');
    Route::post('/users', [UserManagementController::class, 'store'])->middleware('permission:pengguna.kelola')->name('users.store');
    Route::patch('/users/{user}', [UserManagementController::class, 'update'])->middleware('permission:pengguna.kelola')->name('users.update');
    Route::post('/users/{user}/application', [UserManagementController::class, 'processApplication'])->middleware('permission:pengguna.kelola')->name('users.application');

    Route::get('/roles', [RoleManagementController::class, 'index'])->middleware('permission:peran.kelola')->name('roles');
    Route::put('/roles/{role}', [RoleManagementController::class, 'update'])->middleware('permission:peran.kelola')->name('roles.update');

    Route::get('/posts', [PostManagementController::class, 'index'])->name('posts.index');
    Route::get('/posts/create', [PostManagementController::class, 'create'])->name('posts.create');
    Route::post('/posts', [PostManagementController::class, 'store'])->middleware('permission:berita.buat')->name('posts.store');
    Route::get('/posts/{post}/edit', [PostManagementController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [PostManagementController::class, 'update'])->name('posts.update');
    Route::put('/posts/{post}/review', [PostManagementController::class, 'review'])->middleware('permission:berita.moderasi')->name('posts.review');
    Route::post('/posts/{post}/soft-delete', [PostManagementController::class, 'destroy'])->middleware('permission:berita.hapus')->name('posts.destroy');
    Route::post('/posts/{post}/restore', [PostManagementController::class, 'restore'])->middleware('permission:berita.ubah_ortom')->name('posts.restore');
    Route::delete('/posts/{post}/force', [PostManagementController::class, 'forceDelete'])->middleware('permission:berita.hapus')->name('posts.force-delete');
});
