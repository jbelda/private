<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\WalletService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class WalletController extends Controller
{
    protected $walletService;

    public function __construct(WalletService $walletService)
    {
        $this->walletService = $walletService;
    }

    /**
     * @OA\Get(
     *     path="/api/wallets",
     *     summary="Obtener todos los wallets",
     *     tags={"Wallets"},
     *     @OA\Parameter(
     *         name="usuario_id",
     *         in="query",
     *         description="Filtrar por usuario",
     *         required=false,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="moneda",
     *         in="query",
     *         description="Filtrar por moneda",
     *         required=false,
     *         @OA\Schema(type="string", enum={"COP", "USD", "EUR"})
     *     ),
     *     @OA\Parameter(
     *         name="estado",
     *         in="query",
     *         description="Filtrar por estado",
     *         required=false,
     *         @OA\Schema(type="string", enum={"activo", "inactivo"})
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Lista de wallets obtenida exitosamente"
     *     )
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['usuario_id', 'moneda', 'estado', 'saldo_min', 'saldo_max']);
        $result = $this->walletService->getAll($filters);

        return response()->json($result, $result['success'] ? 200 : 400);
    }

    /**
     * @OA\Get(
     *     path="/api/wallets/{id}",
     *     summary="Obtener wallet por ID",
     *     tags={"Wallets"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID del wallet",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Wallet obtenido exitosamente"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Wallet no encontrado"
     *     )
     * )
     */
    public function show(string $id): JsonResponse
    {
        $result = $this->walletService->getById($id);

        return response()->json($result, $result['success'] ? 200 : 404);
    }

    /**
     * @OA\Get(
     *     path="/api/wallets/usuario/{usuarioId}",
     *     summary="Obtener wallets de un usuario",
     *     tags={"Wallets"},
     *     @OA\Parameter(
     *         name="usuarioId",
     *         in="path",
     *         description="ID del usuario",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Wallets del usuario obtenidos exitosamente"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Usuario no encontrado"
     *     )
     * )
     */
    public function getByUsuario(string $usuarioId): JsonResponse
    {
        $result = $this->walletService->getByUsuario($usuarioId);

        return response()->json($result, $result['success'] ? 200 : 404);
    }

    /**
     * @OA\Post(
     *     path="/api/wallets",
     *     summary="Crear nuevo wallet",
     *     tags={"Wallets"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"usuario_id","moneda"},
     *             @OA\Property(property="usuario_id", type="string", example="60f7b3b3b3b3b3b3b3b3b3b3"),
     *             @OA\Property(property="moneda", type="string", enum={"COP", "USD", "EUR"}, example="COP"),
     *             @OA\Property(property="saldo_inicial", type="number", format="float", example=0.00)
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Wallet creado exitosamente"
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Error de validación"
     *     )
     * )
     */
    public function store(Request $request): JsonResponse
    {
        $result = $this->walletService->create($request->all());

        return response()->json($result, $result['success'] ? 201 : 400);
    }

    /**
     * @OA\Put(
     *     path="/api/wallets/{id}/saldo",
     *     summary="Actualizar saldo del wallet",
     *     tags={"Wallets"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID del wallet",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"nuevo_saldo"},
     *             @OA\Property(property="nuevo_saldo", type="number", format="float", example=100.50)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Saldo actualizado exitosamente"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Wallet no encontrado"
     *     )
     * )
     */
    public function updateSaldo(Request $request, string $id): JsonResponse
    {
        $request->validate([
            'nuevo_saldo' => 'required|numeric|min:0'
        ]);

        $result = $this->walletService->updateSaldo($id, $request->nuevo_saldo);

        return response()->json($result, $result['success'] ? 200 : 404);
    }

    /**
     * @OA\Post(
     *     path="/api/wallets/{id}/depositar",
     *     summary="Depositar dinero al wallet",
     *     tags={"Wallets"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID del wallet",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"monto"},
     *             @OA\Property(property="monto", type="number", format="float", example=50.00)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Depósito realizado exitosamente"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Wallet no encontrado"
     *     )
     * )
     */
    public function depositar(Request $request, string $id): JsonResponse
    {
        $request->validate([
            'monto' => 'required|numeric|min:0.01'
        ]);

        $result = $this->walletService->depositar($id, $request->monto);

        return response()->json($result, $result['success'] ? 200 : 400);
    }

    /**
     * @OA\Post(
     *     path="/api/wallets/{id}/retirar",
     *     summary="Retirar dinero del wallet",
     *     tags={"Wallets"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID del wallet",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"monto"},
     *             @OA\Property(property="monto", type="number", format="float", example=25.00)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Retiro realizado exitosamente"
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Saldo insuficiente o wallet inactivo"
     *     )
     * )
     */
    public function retirar(Request $request, string $id): JsonResponse
    {
        $request->validate([
            'monto' => 'required|numeric|min:0.01'
        ]);

        $result = $this->walletService->retirar($id, $request->monto);

        return response()->json($result, $result['success'] ? 200 : 400);
    }

    /**
     * @OA\Post(
     *     path="/api/wallets/transferir",
     *     summary="Transferir dinero entre wallets",
     *     tags={"Wallets"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"wallet_origen_id","wallet_destino_id","monto"},
     *             @OA\Property(property="wallet_origen_id", type="string", example="60f7b3b3b3b3b3b3b3b3b3b3"),
     *             @OA\Property(property="wallet_destino_id", type="string", example="60f7b3b3b3b3b3b3b3b3b3b4"),
     *             @OA\Property(property="monto", type="number", format="float", example=100.00)
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Transferencia realizada exitosamente"
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Error en la transferencia"
     *     )
     * )
     */
    public function transferir(Request $request): JsonResponse
    {
        $request->validate([
            'wallet_origen_id' => 'required|string',
            'wallet_destino_id' => 'required|string',
            'monto' => 'required|numeric|min:0.01'
        ]);

        $result = $this->walletService->transferir(
            $request->wallet_origen_id,
            $request->wallet_destino_id,
            $request->monto
        );

        return response()->json($result, $result['success'] ? 200 : 400);
    }

    /**
     * @OA\Put(
     *     path="/api/wallets/{id}/desactivar",
     *     summary="Desactivar wallet",
     *     tags={"Wallets"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID del wallet",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Wallet desactivado exitosamente"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Wallet no encontrado"
     *     )
     * )
     */
    public function desactivar(string $id): JsonResponse
    {
        $result = $this->walletService->desactivar($id);

        return response()->json($result, $result['success'] ? 200 : 404);
    }

    /**
     * @OA\Get(
     *     path="/api/wallets/usuario/{usuarioId}/resumen",
     *     summary="Obtener resumen de saldos por usuario",
     *     tags={"Wallets"},
     *     @OA\Parameter(
     *         name="usuarioId",
     *         in="path",
     *         description="ID del usuario",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Resumen de saldos obtenido exitosamente"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Usuario no encontrado"
     *     )
     * )
     */
    public function getResumenSaldos(string $usuarioId): JsonResponse
    {
        $result = $this->walletService->getResumenSaldos($usuarioId);

        return response()->json($result, $result['success'] ? 200 : 404);
    }
}