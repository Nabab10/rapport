<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RapportController;
use App\Http\Controllers\DashbordController;
use App\Http\Controllers\ConversionController;

Route::get('/', [DashbordController::class, 'index'])->name('dashbord');

Route::get('/raport', [RapportController::class, 'index'])->name('rapport.index');

Route::get('/arrondissement', [ConversionController::class, 'index'])->name('arrondissement.index');
Route::post('/conversion/upload', [ConversionController::class, 'upload'])->name('arrondissement.upload');
