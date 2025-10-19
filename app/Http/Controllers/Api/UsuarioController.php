<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\UsuarioService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class UsuarioController extends Controller
{
    protected $usuarioService;

    public function __construct(UsuarioService $usuarioService)
    {
        $this->usuarioService = $usuarioService;
    }

    /**
     * Obtener todos los usuarios
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['email', 'documento', 'nombre']);
        $result = $this->usuarioService->getAll($filters);

        return response()->json($result, $result['success'] ? 200 : 400);
    }

    /**
     * Obtener usuario por ID
     */
    public function show(string $id): JsonResponse
    {
        $result = $this->usuarioService->getById($id);

        return response()->json($result, $result['success'] ? 200 : 404);
    }

    /**
     * Crear nuevo usuario
     */
    public function store(Request $request): JsonResponse
    {
        $result = $this->usuarioService->create($request->all());

        return response()->json($result, $result['success'] ? 201 : 400);
    }

    /**
     * Actualizar usuario
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $result = $this->usuarioService->update($id, $request->all());

        return response()->json($result, $result['success'] ? 200 : 404);
    }

    /**
     * Eliminar usuario
     */
    public function destroy(string $id): JsonResponse
    {
        $result = $this->usuarioService->delete($id);

        return response()->json($result, $result['success'] ? 200 : 404);
    }

    /**
     * Buscar usuarios
     */
    public function search(string $search): JsonResponse
    {
        $result = $this->usuarioService->search($search);

        return response()->json($result, $result['success'] ? 200 : 400);
    }

    /**
     * Realizar recarga con objeto Recarga
     */
    public function recarga(Request $request): JsonResponse
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'documento' => 'required|string',
            'telefono' => 'required|string',
            'monto' => 'required|numeric|min:0.01'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Datos de validación incorrectos',
                'errors' => $validator->errors()
            ], 400);
        }

        $result = $this->usuarioService->reloadWallet(
            $request->documento,
            $request->telefono,
            $request->monto
        );

        return response()->json($result, $result['success'] ? 200 : 400);
    }

    /**
     * Generar token de pago y enviarlo por correo
     */
    public function pagar(Request $request): JsonResponse
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'monto' => 'required|numeric|min:0.01'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Datos de validación incorrectos',
                'errors' => $validator->errors()
            ], 400);
        }

        $result = $this->usuarioService->pagar($request->monto);

        if ($result['success']) {
            // Crear la cookie con el monto
            $cookie = cookie('pago_monto', $request->monto, 10); // 10 minutos
            return response()->json($result, 200)->cookie($cookie);
        }

        return response()->json($result, 400);
    }

    /**
     * Confirmar pago con código de verificación
     */
    public function confirmarPago(Request $request): JsonResponse
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'codigo' => 'required|string|size:6'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Datos de validación incorrectos',
                'errors' => $validator->errors()
            ], 400);
        }

        $result = $this->usuarioService->confirmarPago($request->codigo);

        if ($result['success']) {
            // Eliminar la cookie después del pago exitoso
            $cookie = cookie()->forget('pago_monto');
            return response()->json($result, 200)->cookie($cookie);
        }

        return response()->json($result, 400);
    }

    /**
     * Obtener saldo del usuario autenticado
     */
    public function getSaldo(): JsonResponse
    {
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
    }
}