<?php

use App\Http\Controllers\Admin\AlumniController as AdminAlumniController;
use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\HeroSlideController as AdminHeroSlideController;
use App\Http\Controllers\Admin\JobVacancyController as AdminJobVacancyController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\PengumumanController as AdminPengumumanController;
use App\Http\Controllers\Admin\SiteLinkController as AdminSiteLinkController;
use App\Http\Controllers\Admin\StudyProgramController as AdminStudyProgramController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\FasilitasController;
use App\Http\Controllers\LowonganController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ProgramStudiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
Route::get('/program-studi', [ProgramStudiController::class, 'index'])->name('program-studi');
Route::get('/fasilitas', [FasilitasController::class, 'index'])->name('fasilitas');

Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('berita.show');

Route::get('/pengumuman', [PengumumanController::class, 'index'])->name('pengumuman.index');

Route::get('/lowongan', [LowonganController::class, 'index'])->name('lowongan.index');
Route::get('/lowongan/{slug}', [LowonganController::class, 'show'])->name('lowongan.show');

Route::get('/alumni', [AlumniController::class, 'index'])->name('alumni.index');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:admin,editor')->group(function () {
        Route::resource('berita', AdminBeritaController::class)
            ->except(['show'])
            ->parameters(['berita' => 'post']);

        Route::resource('pengumuman', AdminPengumumanController::class)
            ->except(['show'])
            ->parameters(['pengumuman' => 'post']);
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('hero-slides', AdminHeroSlideController::class)
            ->except(['show'])
            ->parameters(['hero-slides' => 'hero']);

        Route::resource('pages', AdminPageController::class)
            ->except(['show']);

        Route::resource('program-studi', AdminStudyProgramController::class)
            ->except(['show'])
            ->parameters(['program-studi' => 'program']);

        Route::resource('fasilitas', AdminFacilityController::class)
            ->except(['show'])
            ->parameters(['fasilitas' => 'facility']);

        Route::resource('testimoni', AdminTestimonialController::class)
            ->except(['show'])
            ->parameters(['testimoni' => 'testimonial']);

        Route::resource('tautan', AdminSiteLinkController::class)
            ->except(['show'])
            ->parameters(['tautan' => 'link']);

        Route::resource('lowongan', AdminJobVacancyController::class)
            ->except(['show'])
            ->parameters(['lowongan' => 'job']);

        Route::resource('alumni', AdminAlumniController::class)
            ->except(['show'])
            ->parameters(['alumni' => 'alumni']);

        Route::resource('users', UserController::class)
            ->except(['show']);
    });
});
