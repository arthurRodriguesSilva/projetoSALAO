<?php

use App\Http\Controllers\Api\AvailableTimeController;
use App\Http\Controllers\Api\BarbershopController;
use App\Http\Controllers\Api\ProfessionalController;
use App\Http\Controllers\Api\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/services', [ServiceController::class, 'index']);
Route::get('/professionals', [ProfessionalController::class, 'index']);
Route::get('/barbershop', [BarbershopController::class, 'show']);
Route::get('/appointments/available-times', [AvailableTimeController::class, 'index']);
