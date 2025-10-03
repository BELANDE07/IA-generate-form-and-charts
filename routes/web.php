<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AIController;

// Page qui affiche le générateur
Route::get('/form-generator', function () {
    return view('form-generator');
});

Route::post('/generate-form', [AIController::class, 'generateForm']);

// Page du générateur de graphiques
Route::get('/chart-generator', function () {
    return view('chart-generator');
});

Route::post('/generate-chart', [AIController::class, 'generateChart']);
