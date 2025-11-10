<?php

use App\Http\Controllers\MainController;
use Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests;
use Illuminate\Support\Facades\Route;


Route::controller(MainController::class)->group(function () {
    Route::get('/', 'index')->name('home');
    Route::post('/convertAll', 'convertAll')->name('convertAll');
    Route::post('/convert', 'convert')->middleware([HandlePrecognitiveRequests::class])->name('convert');
    Route::get('/download/{filename}', 'download')->name('download');
});
