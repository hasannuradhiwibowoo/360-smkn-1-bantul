<?php

namespace App\Http\Controllers;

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
