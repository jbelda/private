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
     * @OA\Get(
     *     path="/api/usuarios",
     *     summary="Obtener todos los usuarios",
     *     tags={"Usuarios"},
     *     @OA\Parameter(
     *         name="email",
     *         in="query",
     *         description="Filtrar por email",
     *         required=false,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="documento",
     *         in="query",
     *         description="Filtrar por documento",
     *         required=false,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="nombre",
     *         in="query",
     *         description="Filtrar por nombre",
     *         required=false,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Lista de usuarios obtenida exitosamente"
     *     )
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['email', 'documento', 'nombre']);
        $result = $this->usuarioService->getAll($filters);

        return response()->json($result, $result['success'] ? 200 : 400);
    }

    /**
     * @OA\Get(
     *     path="/api/usuarios/{id}",
     *     summary="Obtener usuario por ID",
     *     tags={"Usuarios"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID del usuario",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Usuario obtenido exitosamente"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Usuario no encontrado"
     *     )
     * )
     */
    public function show(string $id): JsonResponse
    {
        $result = $this->usuarioService->getById($id);

        return response()->json($result, $result['success'] ? 200 : 404);
    }

    /**
     * @OA\Post(
     *     path="/api/usuarios",
     *     summary="Crear nuevo usuario",
     *     tags={"Usuarios"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"primer_nombre","apellido","documento_identificacion","email","telefono","password"},
     *             @OA\Property(property="primer_nombre", type="string", example="Juan"),
     *             @OA\Property(property="apellido", type="string", example="Pérez"),
     *             @OA\Property(property="documento_identificacion", type="string", example="12345678"),
     *             @OA\Property(property="email", type="string", format="email", example="juan@example.com"),
     *             @OA\Property(property="telefono", type="string", example="+573001234567"),
     *             @OA\Property(property="password", type="string", format="password", example="password123")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Usuario creado exitosamente"
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Error de validación"
     *     )
     * )
     */
    public function store(Request $request): JsonResponse
    {
        $result = $this->usuarioService->create($request->all());

        return response()->json($result, $result['success'] ? 201 : 400);
    }

    /**
     * @OA\Put(
     *     path="/api/usuarios/{id}",
     *     summary="Actualizar usuario",
     *     tags={"Usuarios"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID del usuario",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="primer_nombre", type="string", example="Juan"),
     *             @OA\Property(property="apellido", type="string", example="Pérez"),
     *             @OA\Property(property="documento_identificacion", type="string", example="12345678"),
     *             @OA\Property(property="email", type="string", format="email", example="juan@example.com"),
     *             @OA\Property(property="telefono", type="string", example="+573001234567"),
     *             @OA\Property(property="password", type="string", format="password", example="newpassword123")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Usuario actualizado exitosamente"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Usuario no encontrado"
     *     )
     * )
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $result = $this->usuarioService->update($id, $request->all());

        return response()->json($result, $result['success'] ? 200 : 404);
    }

    /**
     * @OA\Delete(
     *     path="/api/usuarios/{id}",
     *     summary="Eliminar usuario",
     *     tags={"Usuarios"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID del usuario",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Usuario eliminado exitosamente"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Usuario no encontrado"
     *     )
     * )
     */
    public function destroy(string $id): JsonResponse
    {
        $result = $this->usuarioService->delete($id);

        return response()->json($result, $result['success'] ? 200 : 404);
    }

    /**
     * @OA\Get(
     *     path="/api/usuarios/search/{search}",
     *     summary="Buscar usuarios",
     *     tags={"Usuarios"},
     *     @OA\Parameter(
     *         name="search",
     *         in="path",
     *         description="Término de búsqueda",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Búsqueda completada"
     *     )
     * )
     */
    public function search(string $search): JsonResponse
    {
        $result = $this->usuarioService->search($search);

        return response()->json($result, $result['success'] ? 200 : 400);
    }
}