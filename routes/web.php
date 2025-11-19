<?php

use App\Http\Controllers\ArrondissementController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RapportController;
use App\Http\Controllers\DashbordController;
use App\Http\Controllers\ConversionController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/', [DashbordController::class, 'index'])->name('dashbord');
    Route::get('/raport', [RapportController::class, 'index'])->name('rapport.index');

    // Route::get('/arrondissement', [ConversionController::class, 'index'])->name('arrondissement.index');
    Route::get('/arrondissement', [ArrondissementController::class, 'index'])->name('arrondissement.index');
    Route::post('/conversion/upload', [ConversionController::class, 'upload'])->name('arrondissement.upload');
    Route::post('/arrondissement/save-section', [ConversionController::class, 'saveSection'])->name('arrondissement.save-section');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
