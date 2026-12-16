<?php

use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\AumLocationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CadreMemberController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\MemberStatisticController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\PostManagementController;
use App\Http\Controllers\PostViewController;
use App\Http\Controllers\PublicAgendaController;
use App\Http\Controllers\PublicAssetController;
use App\Http\Controllers\PublicChannelController;
use App\Http\Controllers\PublicDocumentController;
use App\Http\Controllers\PublicHomeController;
use App\Http\Controllers\PublicPostController;
use App\Http\Controllers\PublicStatisticController;
use App\Http\Controllers\RoleManagementController;
use App\Http\Controllers\TaxonomyManagementController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', PublicHomeController::class)->name('home');
Route::get('/kanal/{ortom}', [PublicChannelController::class, 'show'])->name('channels.show');
Route::get('/kategori/{slug}', [TaxonomyManagementController::class, 'categoryArchive'])->name('posts.category');
Route::get('/tag/{slug}', [TaxonomyManagementController::class, 'tagArchive'])->name('posts.tag');

Route::get('/peta-aum', [AumLocationController::class, 'map'])->name('public.map');
Route::get('/peta-aum/geojson', [AumLocationController::class, 'geojson'])->name('public.map.geojson');
Route::get('/peta-aum/{aumLocation}/berita', [AumLocationController::class, 'relatedPosts'])->name('public.map.posts');
Route::get('/agenda', [PublicAgendaController::class, 'index'])->name('public.agenda');
Route::get('/pustaka', [PublicDocumentController::class, 'index'])->name('public.documents');
Route::get('/pustaka/{document}/unduh', [PublicDocumentController::class, 'download'])->name('public.documents.download');
Route::get('/data-kampar', [PublicStatisticController::class, 'index'])->name('public.statistics');
Route::get('/aset-wakaf', [PublicAssetController::class, 'index'])->name('public.assets');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.store');
Route::post('/register', [AuthController::class, 'apply'])->middleware('throttle:register')->name('register');
Route::post('/posts/{post}/views', [PostViewController::class, 'store'])->middleware('throttle:60,1')->name('posts.views');
Route::get('/posts/{post}/views/stream', [PostViewController::class, 'stream'])->middleware('throttle:30,1')->name('posts.views.stream');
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

    Route::get('/taxonomies', [TaxonomyManagementController::class, 'index'])->name('taxonomies.index');
    Route::post('/taxonomies/categories', [TaxonomyManagementController::class, 'storeCategory'])->name('taxonomies.categories.store');
    Route::put('/taxonomies/categories/{category}', [TaxonomyManagementController::class, 'updateCategory'])->name('taxonomies.categories.update');
    Route::delete('/taxonomies/categories/{category}', [TaxonomyManagementController::class, 'destroyCategory'])->name('taxonomies.categories.destroy');
    Route::post('/taxonomies/tags', [TaxonomyManagementController::class, 'storeTag'])->name('taxonomies.tags.store');
    Route::put('/taxonomies/tags/{tag}', [TaxonomyManagementController::class, 'updateTag'])->name('taxonomies.tags.update');
    Route::delete('/taxonomies/tags/{tag}', [TaxonomyManagementController::class, 'destroyTag'])->name('taxonomies.tags.destroy');

    Route::get('/aum', [AumLocationController::class, 'index'])->name('aum.index');
    Route::get('/aum/create', [AumLocationController::class, 'create'])->name('aum.create');
    Route::post('/aum', [AumLocationController::class, 'store'])->name('aum.store');
    Route::get('/aum/{aum}/edit', [AumLocationController::class, 'edit'])->name('aum.edit');
    Route::put('/aum/{aum}', [AumLocationController::class, 'update'])->name('aum.update');
    Route::delete('/aum/{aum}', [AumLocationController::class, 'destroy'])->name('aum.destroy');
    Route::post('/aum/{aum}/verify', [AumLocationController::class, 'verify'])->name('aum.verify');
    Route::post('/aum/{aum}/reject', [AumLocationController::class, 'reject'])->name('aum.reject');

    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
    Route::post('/events', [EventController::class, 'store'])->name('events.store');
    Route::get('/events/{event}/edit', [EventController::class, 'edit'])->name('events.edit');
    Route::put('/events/{event}', [EventController::class, 'update'])->name('events.update');
    Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('events.destroy');

    Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
    Route::get('/documents/create', [DocumentController::class, 'create'])->name('documents.create');
    Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');
    Route::get('/documents/{document}/edit', [DocumentController::class, 'edit'])->name('documents.edit');
    Route::put('/documents/{document}', [DocumentController::class, 'update'])->name('documents.update');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');

    Route::get('/statistics', [MemberStatisticController::class, 'index'])->name('statistics.index');
    Route::get('/statistics/create', [MemberStatisticController::class, 'create'])->name('statistics.create');
    Route::post('/statistics', [MemberStatisticController::class, 'store'])->name('statistics.store');
    Route::get('/statistics/{statistic}/edit', [MemberStatisticController::class, 'edit'])->name('statistics.edit');
    Route::put('/statistics/{statistic}', [MemberStatisticController::class, 'update'])->name('statistics.update');
    Route::post('/statistics/{statistic}/verify', [MemberStatisticController::class, 'verify'])->name('statistics.verify');
    Route::post('/statistics/{statistic}/reject', [MemberStatisticController::class, 'reject'])->name('statistics.reject');

    Route::get('/cadres', [CadreMemberController::class, 'index'])->name('cadres.index');
    Route::get('/cadres/create', [CadreMemberController::class, 'create'])->name('cadres.create');
    Route::post('/cadres', [CadreMemberController::class, 'store'])->name('cadres.store');
    Route::get('/cadres/{cadre}/edit', [CadreMemberController::class, 'edit'])->name('cadres.edit');
    Route::put('/cadres/{cadre}', [CadreMemberController::class, 'update'])->name('cadres.update');
    Route::delete('/cadres/{cadre}', [CadreMemberController::class, 'destroy'])->name('cadres.destroy');

    Route::get('/assets', [AssetController::class, 'index'])->name('assets.index');
    Route::get('/assets/create', [AssetController::class, 'create'])->name('assets.create');
    Route::post('/assets', [AssetController::class, 'store'])->name('assets.store');
    Route::get('/assets/{asset}/edit', [AssetController::class, 'edit'])->name('assets.edit');
    Route::put('/assets/{asset}', [AssetController::class, 'update'])->name('assets.update');
    Route::delete('/assets/{asset}', [AssetController::class, 'destroy'])->name('assets.destroy');
    Route::post('/assets/{asset}/verify', [AssetController::class, 'verify'])->name('assets.verify');
    Route::post('/assets/{asset}/reject', [AssetController::class, 'reject'])->name('assets.reject');

    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
    Route::get('/analytics/export', [AnalyticsController::class, 'export'])->name('analytics.export');
});
