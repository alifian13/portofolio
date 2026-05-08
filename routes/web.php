<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;

Route::view('/', 'welcome')->name('home');
Route::get('/', [PortfolioController::class, 'index']);

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

Route::get('/', [PortfolioController::class, 'index']);
Route::get('/pengalaman/{id}', [PortfolioController::class, 'showExperience'])->name('experience.show');
Route::get('/proyek/{id}', [PortfolioController::class, 'showProject'])->name('project.show');
Route::get('/gunung/{id}', [PortfolioController::class, 'showMountain'])->name('mountain.show');

require __DIR__.'/settings.php';
