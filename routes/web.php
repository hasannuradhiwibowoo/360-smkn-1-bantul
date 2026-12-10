<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\SitemapController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
|
| Situs publik hanya menyajikan dua halaman: beranda (tur) dan school-map.
| Cache halaman publik ditangani middleware global CachePublicPage (dipasang
| via bootstrap/app.php sebelum StartSession), jadi route tidak perlu
| dibungkus group middleware cache lagi.
*/

Route::get('/', HomeController::class)->name('beranda');

Route::get('/school-map', [HomeController::class, 'schoolMap'])->name('school-map');

/* ----------------------------------- SEO ----------------------------------- */
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

/*
| Halaman login diletakkan di /login/admin, bukan /login atau /admin/login,
| supaya URL panel admin tidak mudah ditebak oleh pemindai otomatis.
| Route lama (/login dan /admin/login) sengaja dihapus agar tidak menjadi
| pintu masuk alternatif. Admin wajib melewati halaman ini sebelum /admin.
*/
Route::middleware('guest')->group(function () {
    Route::get('/login/admin', [AuthenticatedSessionController::class, 'create'])->name('admin.login');

    /* throttle di sini membatasi percobaan per IP, sebagai lapisan kedua di
       samping rate limiter per username + IP di dalam LoginRequest. */
    Route::post('/login/admin', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:20,1')
        ->name('admin.login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
