<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FormationController;
use App\Http\Controllers\SessioneController;
use App\Http\Controllers\EtudiantController;
use App\Http\Controllers\SpecialiteController;

Route::resource('sessions', SessioneController::class);
Route::resource('formations', FormationController::class);
Route::resource('etudiants', EtudiantController::class);
Route::resource('specialites', SpecialiteController::class);
