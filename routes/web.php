<?php

use App\Http\Controllers\FacilityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PracticeSiteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudyProgramController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/profil', ProfileController::class)->name('profil');
Route::get('/program-studi', StudyProgramController::class)->name('program-studi.index');
Route::get('/fasilitas', FacilityController::class)->name('fasilitas.index');
Route::get('/berita', [NewsController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('berita.show');
Route::get('/lahan-praktik', [PracticeSiteController::class, 'index'])->name('lahan-praktik.index');
Route::get('/lahan-praktik/{slug}', [PracticeSiteController::class, 'show'])->name('lahan-praktik.show');
