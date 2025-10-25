<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// Ruta para la página de inicio
Route::get('/', [PageController::class, 'home']);

// Ruta para la página de productos (lista desde el array)
Route::get('/productos', [PageController::class, 'productos']);

// Ruta para la página de contacto (formulario)
Route::get('/contacto', [PageController::class, 'contacto']);
