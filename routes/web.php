<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\BarbershopSettingController;
use App\Http\Controllers\ClientAreaController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfessionalAreaController;
use App\Http\Controllers\ProfessionalController;
use App\Http\Controllers\ProfessionalPerformanceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicBarbershopController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicBarbershopController::class, 'index'])->name('public.home');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('services', ServiceController::class)->except(['show']);
    Route::resource('professionals', ProfessionalController::class)->except(['show']);
    Route::resource('users', UserController::class)->except(['show']);
    Route::get('/professionals/{professional}/performance', [ProfessionalPerformanceController::class, 'show'])
        ->name('professionals.performance');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export/csv', [ReportController::class, 'exportCsv'])->name('reports.csv');

    Route::get('/settings', [BarbershopSettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [BarbershopSettingController::class, 'update'])->name('settings.update');

    Route::delete('/clients/{client}', [ClientController::class, 'destroy'])->name('clients.destroy');
    Route::delete('/appointments/{appointment}', [AppointmentController::class, 'destroy'])
        ->name('appointments.destroy');
    Route::patch('/appointments/{appointment}/done', [AppointmentController::class, 'done'])
        ->name('appointments.done');
});

Route::middleware(['auth', 'role:admin,receptionist'])->group(function () {
    Route::resource('clients', ClientController::class)
        ->except(['show', 'destroy']);

    Route::resource('appointments', AppointmentController::class)
        ->only(['index', 'create', 'store']);

    Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda');
    Route::patch('/appointments/{appointment}/confirm', [AppointmentController::class, 'confirm'])
        ->name('appointments.confirm');
    Route::patch('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])
        ->name('appointments.cancel');
});

Route::prefix('professional')
    ->name('professional.')
    ->middleware(['auth', 'role:professional'])
    ->group(function () {
        Route::get('/dashboard', [ProfessionalAreaController::class, 'dashboard'])->name('dashboard');
        Route::get('/performance', [ProfessionalPerformanceController::class, 'mine'])->name('performance');
        Route::patch('/appointments/{appointment}/confirm', [ProfessionalAreaController::class, 'confirm'])
            ->name('appointments.confirm');
        Route::patch('/appointments/{appointment}/done', [ProfessionalAreaController::class, 'done'])
            ->name('appointments.done');
    });

Route::prefix('client')
    ->name('client.')
    ->middleware(['auth', 'role:client'])
    ->group(function () {
        Route::get('/dashboard', [ClientAreaController::class, 'dashboard'])->name('dashboard');
        Route::get('/appointments', [ClientAreaController::class, 'index'])
            ->name('appointments.index');
        Route::get('/appointments/create', [ClientAreaController::class, 'create'])
            ->name('appointments.create');
        Route::post('/appointments', [ClientAreaController::class, 'store'])
            ->name('appointments.store');
        Route::get('/appointments/{appointment}', [ClientAreaController::class, 'show'])
            ->name('appointments.show');
        Route::patch('/appointments/{appointment}/cancel', [ClientAreaController::class, 'cancel'])
            ->name('appointments.cancel');
    });

require __DIR__.'/auth.php';
