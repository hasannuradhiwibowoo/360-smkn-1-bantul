<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Public\AchievementController;
use App\Http\Controllers\Public\AssistantController;
use App\Http\Controllers\Public\DistinguishedAlumniController;
use App\Http\Controllers\Public\DownloadController;
use App\Http\Controllers\Public\ExtracurricularController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\NewsController;
use App\Http\Controllers\Public\OrganizationController;
use App\Http\Controllers\Public\PartnerController;
use App\Http\Controllers\Public\PklPartnerController;
use App\Http\Controllers\Public\SitemapController;
use App\Http\Controllers\Public\SpmbController;
use App\Http\Controllers\Public\StudyProgramController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
|
| Semua route publik read-only dibungkus middleware cache.public supaya
| respons HTML-nya di-cache beberapa menit dan tidak setiap request
| mengeksekusi PHP + query penuh. Pengunjung dengan cookie session
| (admin yang login) otomatis tidak dilayani dari cache.
*/

Route::middleware('cache.public')->group(function () {
    Route::get('/', HomeController::class)->name('beranda');

    Route::get('/join-us', [HomeController::class, 'joinUs'])->name('join-us');

    Route::get('/school-map', [HomeController::class, 'schoolMap'])->name('school-map');

    Route::get('/blud', [HomeController::class, 'blud'])->name('blud');

    /* ------------------------------ Profil Sekolah ----------------------------- */
    Route::prefix('profil')->name('profil.')->group(function () {
        Route::get('/sejarah', [HomeController::class, 'sejarah'])->name('sejarah');
        Route::get('/visi-misi', [HomeController::class, 'visiMisi'])->name('visi-misi');
        Route::get('/struktur-organisasi', [HomeController::class, 'strukturOrganisasi'])->name('struktur-organisasi');
        Route::get('/sarana-prasarana', [HomeController::class, 'saranaPrasarana'])->name('sarana-prasarana');
        Route::get('/teaching-factory', [HomeController::class, 'teachingFactory'])->name('teaching-factory');
    });

    /* Kerja sama: URL di luar prefix profil sesuai spesifikasi (/kerja-sama),
       tetapi nama route memakai prefix profil. agar menu "Profil Sekolah"
       tetap termarka aktif di navbar. */
    Route::get('/kerja-sama', [PartnerController::class, 'index'])->name('profil.kerja-sama');
    Route::get('/kerja-sama/{slug}', [PartnerController::class, 'show'])->name('profil.kerja-sama.show');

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

    /* ----------------------------- Program Keahlian ---------------------------- */
    Route::prefix('program-keahlian')->name('program-keahlian.')->group(function () {
        Route::get('/', [StudyProgramController::class, 'index'])->name('index');
        Route::get('/{studyProgram}', [StudyProgramController::class, 'show'])->name('show');
    });

    /* --------------------------------- Lainnya --------------------------------- */
    Route::prefix('lainnya')->name('lainnya.')->group(function () {
        Route::get('/ekstrakurikuler', [ExtracurricularController::class, 'index'])->name('ekstrakurikuler');
        Route::get('/organisasi', [OrganizationController::class, 'index'])->name('organisasi');
    });

    /* --------------------------------- Kontak --------------------------------- */
    Route::get('/kontak', [HomeController::class, 'kontak'])->name('kontak');
});

/* --------------------------- Asisten Tanya Jawab --------------------------- */
Route::post('/asisten/chat', AssistantController::class)->name('asisten.chat');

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
