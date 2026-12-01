<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\NexusController;
use Illuminate\Support\Facades\Route;

// Autenticación web
Route::get('/login', [AuthController::class, 'mostrarLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'mostrarRegistro'])->name('register');
Route::post('/register', [AuthController::class, 'registrar'])->name('register.post');
Route::post('/logout', [AuthController::class, 'cerrarSesion'])->name('logout');

Route::get('/forgot-password', [AuthController::class, 'mostrarOlvideContrasena'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'enviarCodigoCorreo'])->name('password.email');
Route::get('/reset-password', [AuthController::class, 'mostrarRestablecer'])->name('password.reset.form');
Route::post('/reset-password', [AuthController::class, 'restablecerContrasena'])->name('password.update');

// Panel principal protegido
Route::middleware('auth')->group(function () {
    Route::get('/', [NexusController::class, 'vistaPrincipal'])->name('nexus.index');
    Route::post('/elementos', [NexusController::class, 'guardarElemento'])->name('nexus.guardar');
    Route::delete('/elementos/{id}', [NexusController::class, 'eliminarElemento'])->name('nexus.eliminar');
});