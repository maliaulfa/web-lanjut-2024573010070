<?php

use App\Http\Controllers\CalculatorController;
use Illuminate\Support\Facades\Route;


// tampilkan form kalkulator (GET)
Route::get('/calculator', [CalculatorController::class, 'index']);

// proses perhitungan dari form (POST)
Route::post('/calculator', [CalculatorController::class, 'calculate']);
