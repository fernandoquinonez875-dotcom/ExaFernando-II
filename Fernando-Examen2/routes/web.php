<?php

use App\Http\Controllers\EquipoController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])
    ->middleware('throttle:6,1')->name('login.store');

Route::middleware('auth')->group(function () {
    Route::get('/inicio', function () {
        return redirect()->route('equipos.index');
    })->name('inicio');

    Route::get('/equipos', [EquipoController::class, 'index'])
        ->name('equipos.index');

    Route::get('/equipos/crear', [EquipoController::class, 'create'])
        ->name('equipos.create');
    Route::post('/equipos', [EquipoController::class, 'store'])
        ->name('equipos.store');

    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});
