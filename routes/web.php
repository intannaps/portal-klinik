<?php

use App\Http\Controllers\FacilityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PracticeSiteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudyProgramController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\PracticeSiteController as AdminPracticeSiteController;
use App\Http\Controllers\Admin\SiteLinkController;
use App\Http\Controllers\Admin\StudyProgramController as AdminStudyProgramController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store')->middleware('throttle:5,1');
});
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout')->middleware('auth');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard')->middleware('role:admin,editor');
    Route::resource('berita', AdminPostController::class)->parameters(['berita' => 'post'])->except('show');
    Route::resource('pengguna', UserController::class)->parameters(['pengguna' => 'user'])->except('show');
    Route::resource('halaman', PageController::class)->parameters(['halaman' => 'page'])->except('show');
    Route::resource('slide-hero', HeroSlideController::class)->parameters(['slide-hero' => 'hero_slide'])->except('show');
    Route::resource('program-studi', AdminStudyProgramController::class)->parameters(['program-studi' => 'study_program'])->except('show');
    Route::resource('lahan-praktik', AdminPracticeSiteController::class)->parameters(['lahan-praktik' => 'practice_site'])->except('show');
    Route::resource('fasilitas', AdminFacilityController::class)->parameters(['fasilitas' => 'facility'])->except('show');
    Route::resource('testimoni', TestimonialController::class)->parameters(['testimoni' => 'testimonial'])->except('show');
    Route::resource('tautan', SiteLinkController::class)->parameters(['tautan' => 'site_link'])->except('show');
});

Route::get('/', HomeController::class)->name('home');
Route::get('/profil', ProfileController::class)->name('profil');
Route::get('/program-studi', StudyProgramController::class)->name('program-studi.index');
Route::get('/fasilitas', FacilityController::class)->name('fasilitas.index');
Route::get('/berita', [NewsController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('berita.show');
Route::get('/lahan-praktik', [PracticeSiteController::class, 'index'])->name('lahan-praktik.index');
Route::get('/lahan-praktik/{slug}', [PracticeSiteController::class, 'show'])->name('lahan-praktik.show');
