<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UsuarioController;

// Auth Routes
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/logout', [AuthController::class, 'logout']);
Route::get('/auth/verify', [AuthController::class, 'verify']);
Route::post('/auth/refresh', [AuthController::class, 'refresh']);


// Usuario Routes - Rutas específicas ANTES de apiResource
Route::get('/usuarios/saldo', [UsuarioController::class, 'getSaldo'])->middleware('jwt.auth');
Route::get('/usuarios/search/{search}', [UsuarioController::class, 'search']);
Route::post('/usuarios/recarga', [UsuarioController::class, 'recarga']);
Route::post('/usuarios/pagar', [UsuarioController::class, 'pagar'])->middleware('jwt.auth');
Route::post('/usuarios/confirmar-pago', [UsuarioController::class, 'confirmarPago'])->middleware('jwt.auth');

// Rutas de recursos DESPUÉS de las rutas específicas
Route::apiResource('usuarios', UsuarioController::class);


