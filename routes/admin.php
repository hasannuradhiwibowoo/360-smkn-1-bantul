<?php

use App\Http\Controllers\Admin\AchievementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DownloadController;
use App\Http\Controllers\Admin\NewsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Hanya tiga jenis konten yang dikelola melalui admin:
| Berita, Prestasi, dan Berkas Download. Seluruh konten lain bersifat
| statis dan ditentukan langsung melalui source code / folder aset.
|
*/

Route::get('/', DashboardController::class)->name('dashboard');

/* ------------------------------- Informasi ------------------------------- */
Route::resource('news', NewsController::class)->except('show');
Route::resource('achievements', AchievementController::class)->except('show');
Route::resource('downloads', DownloadController::class)->except('show');
