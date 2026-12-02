<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DentistController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ProcedureController;
use App\Http\Controllers\TreatmentController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Módulo 1 - Pacientes
Route::resource('patients', PatientController::class);

// Módulo 2 - Dentistas
Route::resource('dentists', DentistController::class);

// Módulo 3 - Agendamentos
Route::resource('appointments', AppointmentController::class);

// Módulo 4 - Procedimentos
Route::resource('procedures', ProcedureController::class);

// Módulo 5 - Histórico de atendimentos
Route::resource('treatments', TreatmentController::class);
