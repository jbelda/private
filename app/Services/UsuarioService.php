<?php

namespace App\Services;

use App\Models\Usuario;
use App\Models\Wallet;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UsuarioService
{
    /**
     * Obtener todos los usuarios
     *
     * @param array $filters
     * @return array
     */
    public function getAll(array $filters = []): array
    {
        try {
            $query = Usuario::query();

            // Aplicar filtros
            if (isset($filters['email'])) {
                $query->where('email', 'like', '%' . $filters['email'] . '%');
            }

            if (isset($filters['documento'])) {
                $query->where('documento_identificacion', 'like', '%' . $filters['documento'] . '%');
            }

            if (isset($filters['nombre'])) {
                $query->where(function($q) use ($filters) {
                    $q->where('primer_nombre', 'like', '%' . $filters['nombre'] . '%')
                      ->orWhere('apellido', 'like', '%' . $filters['nombre'] . '%');
                });
            }

            $usuarios = $query->with('wallets')->get();

            return [
                'success' => true,
                'message' => 'Usuarios obtenidos exitosamente',
                'data' => $usuarios
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error al obtener usuarios',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Obtener usuario por ID
     *
     * @param string $id
     * @return array
     */
    public function getById(string $id): array
    {
        try {
            $usuario = Usuario::with('wallets')->find($id);

            if (!$usuario) {
                return [
                    'success' => false,
                    'message' => 'Usuario no encontrado'
                ];
            }

            return [
                'success' => true,
                'message' => 'Usuario obtenido exitosamente',
                'data' => $usuario
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error al obtener usuario',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Crear nuevo usuario
     *
     * @param array $data
     * @return array
     */
    public function create(array $data): array
    {
        try {
            // Validar datos básicos
            $validator = Validator::make($data, [
                'primer_nombre' => 'required|string|max:255',
                'apellido' => 'required|string|max:255',
                'documento_identificacion' => 'required|string',
                'email' => 'required|email',
                'telefono' => 'required|string|max:20',
                'password' => 'required|string|min:6'
            ]);

            if ($validator->fails()) {
                return [
                    'success' => false,
                    'message' => 'Datos de validación incorrectos',
                    'errors' => $validator->errors()
                ];
            }

            // Verificar si el email ya existe
            if (Usuario::where('email', $data['email'])->exists()) {
                return [
                    'success' => false,
                    'message' => 'El email ya está registrado'
                ];
            }
            
            // Verificar si el documento ya existe
            if (Usuario::where('documento_identificacion', $data['documento_identificacion'])->exists()) {
                return [
                    'success' => false,
                    'message' => 'El documento de identificación ya está registrado'
                ];
            }

            // La contraseña se encripta automáticamente con el mutator

            // Crear usuario
            $usuario = Usuario::create($data);

            // Crear wallet principal para el usuario
            $this->createMainWallet($usuario->id);

            return [
                'success' => true,
                'message' => 'Usuario creado exitosamente',
                'data' => $usuario->load('wallets')
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error al crear usuario',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Actualizar usuario
     *
     * @param string $id
     * @param array $data
     * @return array
     */
    public function update(string $id, array $data): array
    {
        try {
            $usuario = Usuario::find($id);

            if (!$usuario) {
                return [
                    'success' => false,
                    'message' => 'Usuario no encontrado'
                ];
            }

            // Validar datos
            $validator = Validator::make($data, [
                'primer_nombre' => 'sometimes|string|max:255',
                'apellido' => 'sometimes|string|max:255',
                'documento_identificacion' => 'sometimes|string|unique:usuarios,documento_identificacion,' . $id,
                'email' => 'sometimes|email|unique:usuarios,email,' . $id,
                'telefono' => 'sometimes|string|max:20',
                'password' => 'sometimes|string|min:6'
            ]);

            if ($validator->fails()) {
                return [
                    'success' => false,
                    'message' => 'Datos de validación incorrectos',
                    'errors' => $validator->errors()
                ];
            }

            // La contraseña se encripta automáticamente con el mutator si se proporciona

            // Actualizar usuario
            $usuario->update($data);

            return [
                'success' => true,
                'message' => 'Usuario actualizado exitosamente',
                'data' => $usuario->load('wallets')
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error al actualizar usuario',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Eliminar usuario
     *
     * @param string $id
     * @return array
     */
    public function delete(string $id): array
    {
        try {
            $usuario = Usuario::find($id);

            if (!$usuario) {
                return [
                    'success' => false,
                    'message' => 'Usuario no encontrado'
                ];
            }

            // Eliminar wallets del usuario
            $usuario->wallets()->delete();

            // Eliminar usuario
            $usuario->delete();

            return [
                'success' => true,
                'message' => 'Usuario eliminado exitosamente'
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error al eliminar usuario',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Buscar usuarios
     *
     * @param string $search
     * @return array
     */
    public function search(string $search): array
    {
        try {
            $usuarios = Usuario::where(function($query) use ($search) {
                $query->where('primer_nombre', 'like', '%' . $search . '%')
                      ->orWhere('apellido', 'like', '%' . $search . '%')
                      ->orWhere('email', 'like', '%' . $search . '%')
                      ->orWhere('documento_identificacion', 'like', '%' . $search . '%');
            })->with('wallets')->get();

            return [
                'success' => true,
                'message' => 'Búsqueda completada',
                'data' => $usuarios
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error en la búsqueda',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Crear wallet principal para el usuario
     *
     * @param string $usuarioId
     * @return Wallet|null
     */
    private function createMainWallet(string $usuarioId): ?Wallet
    {
        try {
            return Wallet::create([
                'usuario_id' => $usuarioId,
                'saldo' => 0.00,
                'moneda' => 'COP',
                'estado' => 'activo'
            ]);
        } catch (\Exception $e) {
            return null;
        }
    }
}
