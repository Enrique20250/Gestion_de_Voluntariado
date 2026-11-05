<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VoluntarioController;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

Route::get('/voluntario', [VoluntarioController::class, 'inicio'])
    ->name('voluntario.inicio');

require __DIR__.'/settings.php';
