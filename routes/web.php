<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConversionController;

Route::get('/', [ConversionController::class, 'index'])->name('conversion.index');
Route::post('/conversion/upload', [ConversionController::class, 'upload'])->name('conversion.upload');
