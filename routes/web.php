<?php

use App\Http\Controllers\Admin\CampusEventController as AdminCampusEventController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\PublicPortalController;
use Illuminate\Support\Facades\Route;

Route::controller(PublicPortalController::class)->group(function () {
    Route::get('/', 'home')->name('public.home');
    Route::get('/profil', 'profile')->name('public.profile');
    Route::get('/program-studi', 'studyPrograms')->name('public.study-programs');
    Route::get('/fasilitas', 'facilities')->name('public.facilities');

    Route::get('/berita', 'newsIndex')->name('public.news.index');
    Route::get('/berita/{slug}', 'newsShow')->name('public.news.show')->where('slug', '[a-z0-9-]+');

    Route::get('/agenda', 'eventsIndex')->name('public.events.index');
    Route::get('/agenda/{slug}', 'eventsShow')->name('public.events.show')->where('slug', '[a-z0-9-]+');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::middleware('role:admin')->group(function () {
        Route::get('/pengguna', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/agenda', [AdminCampusEventController::class, 'index'])->name('campus-events.index');
    });
});
