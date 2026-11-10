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
Route::get('/coordinador', [CoordinadorController::class, 'inicio'])
    ->middleware(['auth', 'tipo.usuario:coordinador'])
    ->name('coordinador.inicio');
Route::post('/voluntario/inscribirse', [VoluntarioController::class, 'inscribirse'])
    ->middleware(['auth', 'tipo.usuario:voluntario'])
    ->name('voluntario.inscribirse');
require __DIR__.'/settings.php';
