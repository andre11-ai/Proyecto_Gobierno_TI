<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;

Route::get('/', [ProjectController::class, 'inicio'])->name('inicio');
Route::get('/nosotros', [ProjectController::class, 'nosotros'])->name('nosotros');
Route::get('/estrategia', [ProjectController::class, 'estrategia'])->name('estrategia');
Route::get('/negocio', [ProjectController::class, 'negocio'])->name('negocio');
Route::get('/cedula', [ProjectController::class, 'cedula'])->name('cedula');
Route::get('/seguridad', [ProjectController::class, 'seguridad'])->name('seguridad');
Route::get('/continuidad', [ProjectController::class, 'continuidad'])->name('continuidad');
Route::get('/descargar-pdf', [ProjectController::class, 'descargarPdf'])->name('descargar-pdf');
