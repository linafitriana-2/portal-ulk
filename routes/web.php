<?php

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
