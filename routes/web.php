<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Public\AchievementController;
use App\Http\Controllers\Public\DistinguishedAlumniController;
use App\Http\Controllers\Public\DownloadController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\NewsController;
use App\Http\Controllers\Public\PklPartnerController;
use App\Http\Controllers\Public\SitemapController;
use App\Http\Controllers\Public\SpmbController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
|
| Cache halaman publik kini ditangani middleware global CachePublicPage
| (dipasang via bootstrap/app.php sebelum StartSession), jadi route
| publik tidak perlu dibungkus group middleware cache lagi.
*/

Route::get('/', HomeController::class)->name('beranda');

Route::get('/join-us', [HomeController::class, 'joinUs'])->name('join-us');

Route::get('/school-map', [HomeController::class, 'schoolMap'])->name('school-map');

Route::get('/blud', [HomeController::class, 'blud'])->name('blud');

/* -------------------------------- Informasi -------------------------------- */
Route::prefix('informasi')->name('informasi.')->group(function () {
    Route::get('/', [NewsController::class, 'index'])->name('index');
    Route::get('/download', [DownloadController::class, 'index'])->name('download');
    Route::get('/spmb', [SpmbController::class, 'index'])->name('spmb');
    Route::get('/download/{download}/file', [DownloadController::class, 'download'])->name('download.file');
    Route::get('/prestasi', [AchievementController::class, 'index'])->name('prestasi');
    Route::get('/prestasi/{achievement}', [AchievementController::class, 'show'])->name('prestasi.show');
    Route::get('/lulusan-terbaik', [DistinguishedAlumniController::class, 'index'])->name('lulusan-terbaik');
    Route::get('/lulusan-terbaik/{alumni:slug}', [DistinguishedAlumniController::class, 'show'])->name('lulusan-terbaik.show');
    Route::get('/pkl', [PklPartnerController::class, 'index'])->name('pkl');
    Route::get('/{news:slug}', [NewsController::class, 'show'])->name('show');
});

/* --------------------------------- Kontak --------------------------------- */
Route::get('/kontak', [HomeController::class, 'kontak'])->name('kontak');

/* --------------------------------__ SEO ----------------------------------- */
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
