<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\WellController;
use App\Http\Controllers\ChatController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('api')->group(function () {
    Route::get('/wells', [WellController::class, 'index']);
    Route::get('/wells/{well}', [WellController::class, 'show']);
    Route::post('/wells/upload', [WellController::class, 'upload'])->middleware('throttle:10,1');
    Route::post('/chat', [ChatController::class, 'chat'])->middleware('throttle:20,1');
});
