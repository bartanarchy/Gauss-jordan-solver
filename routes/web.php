<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GaussController;
use App\Http\Controllers\MatrixController;

Route::get('/', function (){
    return view('home');
});
Route::get('/', [GaussController::class, 'index']);
Route::post('/generate', [GaussController::class, 'generate']);
Route::post('/generate', [MatrixController::class, 'generate']);
Route::post('/calculate', [MatrixController::class, 'calculate']);
Route::post('/solve', [GaussController::class, 'solve']);