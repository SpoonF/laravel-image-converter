<?php

use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainController::class, 'index'])->name('home');
Route::post('/convertAll', [MainController::class, 'convertAll'])->name('convertAll');
Route::post('/convertOne', [MainController::class, 'convertOne'])->name('convertOne');
