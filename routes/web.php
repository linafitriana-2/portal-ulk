<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\CampusEventController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\SiteLinkController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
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

    Route::middleware('role:admin,editor')->group(function () {
        Route::resource('berita', NewsController::class)
            ->parameters(['berita' => 'post'])
            ->names('news')
            ->except(['show']);

        Route::resource('pengumuman', AnnouncementController::class)
            ->parameters(['pengumuman' => 'post'])
            ->names('announcements')
            ->except(['show']);
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('pengguna', UserController::class)
            ->parameters(['pengguna' => 'user'])
            ->names('users')
            ->except(['show']);

        Route::resource('agenda', CampusEventController::class)
            ->parameters(['agenda' => 'event'])
            ->names('campus-events')
            ->except(['show']);

        Route::resource('hero-slides', HeroSlideController::class)
            ->parameters(['hero-slides' => 'slide'])
            ->names('hero-slides')
            ->except(['show']);

        Route::resource('halaman', PageController::class)
            ->parameters(['halaman' => 'page'])
            ->names('pages')
            ->except(['show']);

        Route::resource('program-studi', StudyProgramController::class)
            ->parameters(['program-studi' => 'program'])
            ->names('study-programs')
            ->except(['show']);

        Route::resource('fasilitas', FacilityController::class)
            ->parameters(['fasilitas' => 'facility'])
            ->names('facilities')
            ->except(['show']);

        Route::resource('testimoni', TestimonialController::class)
            ->parameters(['testimoni' => 'testimonial'])
            ->names('testimonials')
            ->except(['show']);

        Route::resource('tautan', SiteLinkController::class)
            ->parameters(['tautan' => 'link'])
            ->names('site-links')
            ->except(['show']);
    });
});
