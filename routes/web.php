<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AttendanceController;

Route::get('/', function () {
    return view('welcome');
});

// Rutas de Estudiantes
Route::resource('students', StudentController::class);

// Rutas de Asistencia
Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store');
Route::post('/attendance/{id}/salida', [AttendanceController::class, 'registrarSalida'])->name('attendance.salida');
Route::get('/attendance/historial', [AttendanceController::class, 'historial'])->name('attendance.historial');
Route::get('/attendance/estudiante/{id}', [AttendanceController::class, 'estudianteHistorial'])->name('attendance.estudiante');