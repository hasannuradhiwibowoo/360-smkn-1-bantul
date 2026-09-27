<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Public\AchievementController;
use App\Http\Controllers\Public\AssistantController;
use App\Http\Controllers\Public\DownloadController;
use App\Http\Controllers\Public\ExtracurricularController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\NewsController;
use App\Http\Controllers\Public\OrganizationController;
use App\Http\Controllers\Public\SitemapController;
use App\Http\Controllers\Public\SpmbController;
use App\Http\Controllers\Public\StudyProgramController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', HomeController::class)->name('beranda');

Route::get('/join-us', [HomeController::class, 'joinUs'])->name('join-us');

Route::get('/school-map', [HomeController::class, 'schoolMap'])->name('school-map');

/* ------------------------------ Profil Sekolah ----------------------------- */
Route::prefix('profil')->name('profil.')->group(function () {
    Route::get('/sejarah', [HomeController::class, 'sejarah'])->name('sejarah');
    Route::get('/visi-misi', [HomeController::class, 'visiMisi'])->name('visi-misi');
    Route::get('/struktur-organisasi', [HomeController::class, 'strukturOrganisasi'])->name('struktur-organisasi');
    Route::get('/sarana-prasarana', [HomeController::class, 'saranaPrasarana'])->name('sarana-prasarana');
    Route::get('/teaching-factory', [HomeController::class, 'teachingFactory'])->name('teaching-factory');
});

/* -------------------------------- Informasi -------------------------------- */
Route::prefix('informasi')->name('informasi.')->group(function () {
    Route::get('/', [NewsController::class, 'index'])->name('index');
    Route::get('/download', [DownloadController::class, 'index'])->name('download');
    Route::get('/spmb', [SpmbController::class, 'index'])->name('spmb');
    Route::get('/download/{download}/file', [DownloadController::class, 'download'])->name('download.file');
    Route::get('/prestasi', [AchievementController::class, 'index'])->name('prestasi');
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

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

    Route::redirect('/admin/login', '/login')->name('login.admin');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
