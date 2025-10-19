<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    protected $authService;
    
    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }
    
    /**
     * Login de usuario
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);
        
        $result = $this->authService->login(
            $request->email,
            $request->password
        );
        
        $statusCode = $result['success'] ? 200 : 401;
        return response()->json($result, $statusCode);
    }
    
    /**
     * Registro de usuario
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function register(Request $request): JsonResponse
    {
        $request->validate([
            'primer_nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'documento_identificacion' => 'required|string|max:50',
            'email' => 'required|email',
            'telefono' => 'required|string|max:20',
            'password' => 'required|string|min:6'
        ]);
        
        $result = $this->authService->register($request->all());
        
        $statusCode = $result['success'] ? 201 : 400;
        return response()->json($result, $statusCode);
    }
    
    /**
     * Logout de usuario
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function logout(Request $request): JsonResponse
    {
        $token = $request->bearerToken() ?? $request->input('token');
        
        if (!$token) {
            return response()->json([
                'success' => false,
                'message' => 'Token requerido'
            ], 400);
        }
        
        $result = $this->authService->logout($token);
        
        $statusCode = $result['success'] ? 200 : 400;
        return response()->json($result, $statusCode);
    }
    
    /**
     * Verificar token
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function verify(Request $request): JsonResponse
    {
        $token = $request->bearerToken() ?? $request->input('token');
        
        if (!$token) {
            return response()->json([
                'success' => false,
                'message' => 'Token requerido'
            ], 400);
        }
        
        $result = $this->authService->verifyToken($token);
        
        $statusCode = $result['success'] ? 200 : 401;
        return response()->json($result, $statusCode);
    }
    
    /**
     * Refrescar token
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function refresh(Request $request): JsonResponse
    {
        $token = $request->bearerToken() ?? $request->input('token');
        
        if (!$token) {
            return response()->json([
                'success' => false,
                'message' => 'Token requerido'
            ], 400);
        }
        
        $result = $this->authService->refreshToken($token);
        
        $statusCode = $result['success'] ? 200 : 401;
        return response()->json($result, $statusCode);
    }
}
