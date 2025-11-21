<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UfController;
use App\Http\Controllers\MunicipioController;
use App\Http\Controllers\DashboardController;

// Página inicial abre o Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// CRUD de UFs
Route::resource('ufs', UfController::class);

// CRUD de Municípios
Route::resource('municipios', MunicipioController::class);