<?php

use App\Http\Controllers\Portal\AgendaController;
use App\Http\Controllers\Portal\AnnouncementController;
use App\Http\Controllers\Portal\FacilityController;
use App\Http\Controllers\Portal\HomeController;
use App\Http\Controllers\Portal\NewsController;
use App\Http\Controllers\Portal\ProfileController;
use App\Http\Controllers\Portal\ProgramController;
use Illuminate\Support\Facades\Route;

Route::name('portal.')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/profil', [ProfileController::class, 'index'])->name('profile');
    Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
    Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('news.show');
    Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('/program-studi', [ProgramController::class, 'index'])->name('programs.index');
    Route::get('/fasilitas', [FacilityController::class, 'index'])->name('facilities.index');
    Route::get('/agenda-keagamaan', [AgendaController::class, 'index'])->name('agenda.index');
    Route::get('/agenda-keagamaan/{slug}', [AgendaController::class, 'show'])->name('agenda.show');
});
