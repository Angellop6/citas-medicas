<?php

use App\Http\Controllers\CitaController;
use App\Models\Cita;

use App\Http\Controllers\AppointmentController;

// La raíz ahora es la agenda del día
Route::get('/', [AppointmentController::class, 'index'])->name('home');

Route::get('/agendar', [AppointmentController::class, 'create'])->name('appointments.create');
Route::post('/agendar', [AppointmentController::class, 'store'])->name('appointments.store');

Route::get('/cita/{appointment}/editar', [AppointmentController::class, 'edit'])->name('appointments.edit');
Route::put('/cita/{appointment}', [AppointmentController::class, 'update'])->name('appointments.update');

Route::patch('/cita/{appointment}/estado', [AppointmentController::class, 'updateStatus'])->name('appointments.status');
