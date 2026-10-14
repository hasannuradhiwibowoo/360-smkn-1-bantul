<?php

use App\Http\Controllers\Admin\AchievementController;
use App\Http\Controllers\Admin\AlumniAchievementController;
use App\Http\Controllers\Admin\BusinessUnitController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DistinguishedAlumniController;
use App\Http\Controllers\Admin\DownloadController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\JoinUsController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\OrganizationController;
use App\Http\Controllers\Admin\PklPartnerController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\TeachingFactoryController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Konten yang dikelola melalui admin: Berita, Prestasi, Berkas Download,
| Lulusan Terbaik, Unit BLUD, Sarana Prasarana, dan seluruh isi halaman
| Join Us (teks, organisasi, jurusan, guru).
|
| Halaman publik lain (profil, kontak) masih statis dan ditentukan langsung
| melalui config/school.php.
|
*/

Route::get('/', DashboardController::class)->name('dashboard');

/* ------------------------------- Informasi ------------------------------- */
Route::resource('news', NewsController::class)->except('show');
Route::resource('achievements', AchievementController::class)->except('show');
Route::resource('downloads', DownloadController::class)->except('show');
Route::resource('distinguished-alumni', DistinguishedAlumniController::class)->except('show');
Route::resource('business-units', BusinessUnitController::class)->except('show');
Route::resource('pkl-partners', PklPartnerController::class)->except('show');

/* ----------------------------- Profil Sekolah ---------------------------- */
Route::resource('facilities', FacilityController::class)->except('show');
Route::resource('teaching-factories', TeachingFactoryController::class)->except('show');

/*
 * Pencapaian hidup di dalam satu alumni, jadi route-nya bersarang. Penatagan
 * memakai id alumni yang sama dengan alumni induk, sehingga URL-nya berbentuk
 * /admin/distinguished-alumni/12/achievements/7.
 */
Route::resource('distinguished-alumni.achievements', AlumniAchievementController::class)
    ->except('show')
    ->parameters(['distinguished-alumni' => 'alumni']);

/* -------------------------------- Join Us -------------------------------- */
Route::get('join-us', [JoinUsController::class, 'index'])->name('join-us.index');
Route::get('join-us/{id}/edit', [JoinUsController::class, 'edit'])->name('join-us.edit');
Route::put('join-us/{id}', [JoinUsController::class, 'update'])->name('join-us.update');

// Kembalikan satu field ke nilai bawaan config. Dipisah dari update() supaya
// staf bisa membatalkan satu field tanpa kehilangan perubahan lain di halaman
// yang sama — halaman ini menyimpan 85 field sekaligus.
Route::delete('join-us/{id}/field/{key}', [JoinUsController::class, 'resetField'])->name('join-us.reset-field');
Route::resource('organizations', OrganizationController::class)->except('show');
Route::resource('study-programs', StudyProgramController::class)->except('show');
Route::resource('subjects', SubjectController::class)->except('show');
Route::resource('teachers', TeacherController::class)->except('show');
