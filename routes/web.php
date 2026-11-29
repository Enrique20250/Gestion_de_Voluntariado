<?php

use App\Http\Controllers\CoordinadorController;
use App\Http\Controllers\VoluntarioController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::view('/dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/voluntario', [VoluntarioController::class, 'inicio'])
    ->middleware(['auth', 'tipo.usuario:voluntario'])
    ->name('voluntario.inicio');
Route::post('/voluntario/inscribirse', [VoluntarioController::class, 'inscribirse'])
    ->middleware(['auth', 'tipo.usuario:voluntario'])
    ->name('voluntario.inscribirse');
Route::get('/coordinador', [CoordinadorController::class, 'inicio'])
    ->middleware(['auth', 'tipo.usuario:coordinador'])
    ->name('coordinador.inicio');
Route::post('/coordinador/actividades', [CoordinadorController::class, 'guardarActividad'])
    ->middleware(['auth', 'tipo.usuario:coordinador'])
    ->name('coordinador.actividades.guardar');
Route::patch('/coordinador/inscripciones/{inscripcion}', [CoordinadorController::class, 'actualizarEstado'])
    ->middleware(['auth', 'tipo.usuario:coordinador'])
    ->name('coordinador.inscripciones.actualizar');
Route::patch('/coordinador/inscripciones/{inscripcion}/asistencia', [CoordinadorController::class, 'actualizarAsistencia'])
    ->middleware(['auth', 'tipo.usuario:coordinador'])
    ->name('coordinador.inscripciones.asistencia');
Route::get('/voluntario/certificado/{inscripcion}', [VoluntarioController::class, 'certificado'])
    ->middleware(['auth', 'tipo.usuario:voluntario'])
    ->name('voluntario.certificado');
Route::get('/voluntario/perfil', [VoluntarioController::class, 'perfil'])
    ->middleware(['auth', 'tipo.usuario:voluntario'])
    ->name('voluntario.perfil');
Route::put('/voluntario/perfil', [VoluntarioController::class, 'actualizarPerfil'])
    ->middleware(['auth', 'tipo.usuario:voluntario'])
    ->name('voluntario.perfil.actualizar');
require __DIR__.'/settings.php';
