<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UsuarioController;
use Illuminate\Http\Request;

// Auth Routes
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/logout', [AuthController::class, 'logout']);
Route::get('/auth/verify', [AuthController::class, 'verify']);
Route::post('/auth/refresh', [AuthController::class, 'refresh']);

// Test route
Route::get('/test', function () {
    return response()->json(['message' => 'API funcionando correctamente']);
});

// Test auth route
Route::get('/test-auth', function () {
    try {
        $token = request()->bearerToken();
        $user = null;
        $debug = [];
        
        // Probar diferentes métodos
        try {
            $user = auth('api')->user();
            $debug['auth_api'] = $user ? 'success' : 'failed';
        } catch (\Exception $e) {
            $debug['auth_api'] = 'error: ' . $e->getMessage();
        }
        
        try {
            if (!$user && $token) {
                $user = \Tymon\JWTAuth\Facades\JWTAuth::setToken($token)->authenticate();
                $debug['jwt_direct'] = $user ? 'success' : 'failed';
            }
        } catch (\Exception $e) {
            $debug['jwt_direct'] = 'error: ' . $e->getMessage();
        }
        
        $debug['token_present'] = $token ? 'yes' : 'no';
        $debug['token_length'] = $token ? strlen($token) : 0;
        $debug['jwt_secret'] = config('jwt.secret') ? 'set' : 'not_set';
        $debug['auth_guards'] = config('auth.guards');
        
        return response()->json([
            'message' => 'Test auth endpoint',
            'user_found' => $user ? 'yes' : 'no',
            'user_id' => $user ? $user->id : null,
            'debug' => $debug
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
    }
});

// Test saldo route
Route::get('/test-saldo', function () {
    try {
        $user = auth('api')->user();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Usuario no autenticado'
            ], 401);
        }
        
        $walletPrincipal = $user->walletPrincipal();
        
        if (!$walletPrincipal) {
            return response()->json([
                'success' => false,
                'message' => 'El usuario no tiene un wallet activo'
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Saldo obtenido exitosamente',
            'data' => [
                'usuario' => [
                    'id' => $user->id,
                    'nombre' => $user->primer_nombre . ' ' . $user->apellido,
                    'documento' => $user->documento_identificacion,
                    'telefono' => $user->telefono
                ],
                'wallet' => [
                    'id' => $walletPrincipal->id,
                    'saldo' => $walletPrincipal->saldo,
                    'moneda' => $walletPrincipal->moneda,
                    'estado' => $walletPrincipal->estado
                ]
            ]
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error al obtener saldo',
            'error' => $e->getMessage()
        ], 500);
    }
});

// Test controller route
Route::get('/test-controller', [UsuarioController::class, 'getSaldo']);

// Test JWT middleware route
Route::get('/test-jwt', function () {
    return response()->json([
        'message' => 'JWT middleware funcionando',
        'user_id' => auth('api')->user() ? auth('api')->user()->id : null
    ]);
})->middleware('jwt.auth');

// Test exact same route as saldo
Route::get('/test-saldo-exact', [UsuarioController::class, 'getSaldo'])->middleware('jwt.auth');

// Test confirmar-pago without controller
Route::post('/test-confirmar', function (Request $request) {
    return response()->json([
        'message' => 'Test confirmar sin controlador',
        'timestamp' => now(),
        'request_data' => $request->all()
    ]);
})->middleware('jwt.auth');

// Usuario Routes - Rutas específicas ANTES de apiResource
Route::get('/usuarios/saldo', [UsuarioController::class, 'getSaldo'])->middleware('jwt.auth');
Route::get('/usuarios/search/{search}', [UsuarioController::class, 'search']);
Route::post('/usuarios/recarga', [UsuarioController::class, 'recarga']);
Route::post('/usuarios/pagar', [UsuarioController::class, 'pagar'])->middleware('jwt.auth');
Route::post('/usuarios/confirmar-pago', [UsuarioController::class, 'confirmarPago'])->middleware('jwt.auth');

// Rutas de recursos DESPUÉS de las rutas específicas
Route::apiResource('usuarios', UsuarioController::class);


