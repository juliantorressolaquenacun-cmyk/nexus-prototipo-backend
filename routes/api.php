<?php

use App\Http\Controllers\Api\NexusApiController;
use Illuminate\Support\Facades\Route;

// Auth API para Flutter
Route::post('/login', [NexusApiController::class, 'login']);
Route::post('/register', [NexusApiController::class, 'registrar']);
Route::post('/forgot-password', [NexusApiController::class, 'olvideContrasena']);
Route::post('/reset-password', [NexusApiController::class, 'restablecerContrasena']);

// Datos del mapa en PostgreSQL
Route::get('/mapa', [NexusApiController::class, 'obtenerMapa']);
Route::delete('/mapa/limpiar', [NexusApiController::class, 'limpiarMapa']);

Route::post('/elementos', [NexusApiController::class, 'crearElemento']);
Route::put('/elementos/{id}', [NexusApiController::class, 'actualizarElemento']);
Route::delete('/elementos/{id}', [NexusApiController::class, 'eliminarElemento']);

Route::post('/conexiones', [NexusApiController::class, 'crearConexion']);
Route::delete('/conexiones/{id}', [NexusApiController::class, 'eliminarConexion']);

Route::post('/rutinas', [NexusApiController::class, 'crearRutina']);
Route::put('/rutinas/{id}', [NexusApiController::class, 'actualizarRutina']);
Route::delete('/rutinas/{id}', [NexusApiController::class, 'eliminarRutina']);