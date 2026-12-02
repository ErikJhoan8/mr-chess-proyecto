<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\ClaseController;
use App\Http\Controllers\AprendizajeController;
use App\Http\Controllers\AsistenciaTareaController;
use App\Http\Controllers\PagoController;

// Redirige la raíz al login si no está autenticado, o al panel principal
Route::get('/', function () {
    return redirect()->route('empleados.index');
});

// Rutas protegidas por autenticación y control de permisos
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('empleados.index');
    })->name('dashboard');

    Route::resource('empleados',         EmpleadoController::class);
    Route::resource('estudiantes',       EstudianteController::class);
    Route::resource('clases',            ClaseController::class);
    Route::resource('aprendizajes',      AprendizajeController::class);
    Route::resource('asistencia-tareas', AsistenciaTareaController::class);
    Route::resource('pagos',             PagoController::class);
});

// Rutas de autenticación de Breeze (login, register, logout, etc.)
require __DIR__.'/auth.php';
