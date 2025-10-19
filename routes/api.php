<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UsuarioController;
use App\Http\Controllers\Api\WalletController;

// Auth Routes
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/logout', [AuthController::class, 'logout']);
Route::get('/auth/verify', [AuthController::class, 'verify']);
Route::post('/auth/refresh', [AuthController::class, 'refresh']);

// Usuario Routes
Route::apiResource('usuarios', UsuarioController::class);
Route::get('/usuarios/search/{search}', [UsuarioController::class, 'search']);

// Wallet Routes
Route::apiResource('wallets', WalletController::class);
Route::get('/wallets/usuario/{usuarioId}', [WalletController::class, 'getByUsuario']);
Route::put('/wallets/{id}/saldo', [WalletController::class, 'updateSaldo']);
Route::post('/wallets/{id}/depositar', [WalletController::class, 'depositar']);
Route::post('/wallets/{id}/retirar', [WalletController::class, 'retirar']);
Route::post('/wallets/transferir', [WalletController::class, 'transferir']);
Route::put('/wallets/{id}/desactivar', [WalletController::class, 'desactivar']);
Route::get('/wallets/usuario/{usuarioId}/resumen', [WalletController::class, 'getResumenSaldos']);

