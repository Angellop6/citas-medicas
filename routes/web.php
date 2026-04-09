<?php

use App\Http\Controllers\CitaController;
use App\Models\Cita;

// Pantalla principal con los 2 botones
Route::get('/', function () {
    return view('welcome');
});

// Rutas para Agendar (Formulario y Guardar)
Route::get('/agendar', [CitaController::class, 'create'])->name('citas.create');
Route::post('/agendar', [CitaController::class, 'store'])->name('citas.store');

// Rutas para Ver y Editar (Listado y Actualizar Estado)
Route::get('/citas', [CitaController::class, 'index'])->name('citas.index');
Route::patch('/citas/{cita}/estado', [CitaController::class, 'updateEstado'])->name('citas.updateEstado');

// Rutas para Editar (Mostrar formulario y Actualizar datos)
Route::get('/citas/{cita}/editar', [CitaController::class, 'edit'])->name('citas.edit');
Route::put('/citas/{cita}', [CitaController::class, 'update'])->name('citas.update');
