<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PetugasController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\CriteriaController;
use App\Http\Controllers\Admin\DonorController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\Petugas\EventController as PetugasEventController;
use App\Http\Controllers\Petugas\ExaminationController;
use App\Http\Controllers\Petugas\HistoryController;

// Welcome page redirects to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Auth Routes
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('petugas', PetugasController::class);
    Route::post('events/{event}/assign-petugas', [AdminEventController::class, 'assignPetugas'])->name('events.assignPetugas');
    Route::resource('events', AdminEventController::class);
    Route::resource('donors', DonorController::class);
    Route::resource('criteria', CriteriaController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::post('criteria/update-all', [CriteriaController::class, 'updateAll'])->name('criteria.updateAll');
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
});

// Petugas Routes
Route::middleware(['auth', 'role:petugas'])->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('dashboard', [PetugasDashboardController::class, 'index'])->name('dashboard');
    Route::get('events', [PetugasEventController::class, 'index'])->name('events.index');
    Route::get('events/{event}', [PetugasEventController::class, 'show'])->name('events.show');
    Route::get('events/{event}/examinations/create', [ExaminationController::class, 'create'])->name('examinations.create');
    Route::post('events/{event}/examinations', [ExaminationController::class, 'store'])->name('examinations.store');
    Route::get('examinations/{examination}', [ExaminationController::class, 'show'])->name('examinations.show');
    Route::get('history', [HistoryController::class, 'index'])->name('history.index');
});