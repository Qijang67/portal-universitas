<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ReligiousEventController;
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

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/admin/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.attempt');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/agenda', [ReligiousEventController::class, 'index'])->name('religious-events.index');
    Route::get('/agenda/create', [ReligiousEventController::class, 'create'])->name('religious-events.create');
    Route::post('/agenda', [ReligiousEventController::class, 'store'])->name('religious-events.store');
    Route::get('/agenda/{religiousEvent:slug}/edit', [ReligiousEventController::class, 'edit'])->name('religious-events.edit');
    Route::put('/agenda/{religiousEvent:slug}', [ReligiousEventController::class, 'update'])->name('religious-events.update');
    Route::patch('/agenda/{religiousEvent:slug}/status', [ReligiousEventController::class, 'updateStatus'])->name('religious-events.status');
    Route::delete('/agenda/{religiousEvent:slug}', [ReligiousEventController::class, 'destroy'])->name('religious-events.destroy');
});
