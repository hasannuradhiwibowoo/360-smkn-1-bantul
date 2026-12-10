<?php

use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Situs publik hanya menyajikan beranda dan school-map, jadi tidak ada lagi
| konten yang dikelola lewat CMS. Panel admin disisakan sebagai pintu masuk
| (login + dashboard) saja.
|
*/

Route::get('/', DashboardController::class)->name('dashboard');
