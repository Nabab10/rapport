<?php

use App\Http\Controllers\ArrondissementController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RapportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ConversionController;
use App\Http\Controllers\GeneralController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashbord');
    Route::get('/raport', [RapportController::class, 'index'])->name('rapport.index');

   
    Route::get('/arrondissement', [ArrondissementController::class, 'index'])->name('arrondissement.index');
     Route::get('/arrondissement/{id}/create-rapport', [RapportController::class, 'index'])->name('arrondissement.create-rapport');
     Route::post('/conversion/upload', [ConversionController::class, 'upload'])->name('arrondissement.upload');
    Route::post('/arrondissement/save-section', [ConversionController::class, 'saveSection'])->name('arrondissement.save-section');
    Route::post('/general/store', [GeneralController::class, 'store'])->name('general.store');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/arrondissements', [ArrondissementController::class, 'index'])->name('arrondissements.index');
    Route::post('/arrondissements', [ArrondissementController::class, 'store'])->name('arrondissements.store');

    // AJAX
    Route::get('/departements/{departement}/communes', [ArrondissementController::class, 'getCommunes']);
    Route::get('/communes/arrondissements', [ArrondissementController::class, 'getArrondissements']);
    Route::get('/arrondissements/search', [ArrondissementController::class, 'search'])->name('arrondissements.search');
    Route::get('/arrondissements/datapart', [ArrondissementController::class, 'getDatapart'])->name('arrondissements.datapart');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('arrondissement/details/{id}', [ArrondissementController::class, 'details'])
        ->name('arrondissement.details');

    Route::get('/arrondissement/{id}/rapports/search', [ArrondissementController::class, 'searchRapports'])->name('arrondissement.rapports.search');

    Route::post('/arrondissement/{id}/rapports/export', [ArrondissementController::class, 'exportRapports'])
    ->name('arrondissement.rapports.export');
});
