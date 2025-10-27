<?php

use App\Http\Controllers\AffecterController;
use App\Http\Controllers\EmployeController;
use App\Http\Controllers\LieuController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::apiResource('lieux', LieuController::class);

Route::apiResource('employes', EmployeController::class);

Route::apiResource('affectation', AffecterController::class);

Route::get('/employes/recherche', [EmployeController::class, 'search']);


