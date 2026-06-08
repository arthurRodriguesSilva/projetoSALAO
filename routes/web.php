<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ProfessionalController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AgendaController;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('clients', ClientController::class);

    Route::resource('services', ServiceController::class);

    Route::resource('professionals', ProfessionalController::class);

    Route::resource('appointments', AppointmentController::class);

    Route::get('/agenda', [AgendaController::class, 'index'])
        ->name('agenda');

    Route::get('/appointments/{id}/confirm', [AppointmentController::class, 'confirm'])
        ->name('appointments.confirm');

    Route::get('/appointments/{id}/cancel', [AppointmentController::class, 'cancel'])
        ->name('appointments.cancel');

    Route::get('/appointments/{id}/done', [AppointmentController::class, 'done'])
        ->name('appointments.done');
});

require __DIR__.'/auth.php';