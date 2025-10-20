<?php

namespace App\Services;

use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class AuthService
{
    /**
     * Autenticar usuario por email y contraseña
     *
     * @param string $email
     * @param string $password
     * @return array
     */
    public function login(string $email, string $password): array
    {
        try {
            // Intentar autenticar con JWT
            $credentials = ['email' => $email, 'password' => $password];

            if (!$token = JWTAuth::attempt($credentials)) {
                return [
                    'success' => false,
                    'message' => 'Credenciales inválidas'
                ];
            }

            // Obtener usuario autenticado
            $usuario = JWTAuth::user();

            return [
                'success' => true,
                'message' => 'Login exitoso',
                'data' => [
                    'usuario' => $usuario,
                    'token' => $token,
                    'token_type' => 'bearer',
                    'expires_in' => JWTAuth::factory()->getTTL() * 60
                ]
            ];

        } catch (JWTException $e) {
            return [
                'success' => false,
                'message' => 'Error al generar token',
                'error' => $e->getMessage()
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error en el login',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Registrar nuevo usuario
     *
     * @param array $data
     * @return array
     */
    public function register(array $data): array
    {
        try {
            // Validar datos requeridos
            $requiredFields = ['primer_nombre', 'apellido', 'documento_identificacion', 'email', 'telefono', 'password'];
            foreach ($requiredFields as $field) {
                if (!isset($data[$field]) || empty($data[$field])) {
                    return [
                        'success' => false,
                        'message' => "El campo {$field} es requerido"
                    ];
                }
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

            // No encriptar aquí, el mutator del modelo lo hará

            // Crear usuario
            $usuario = Usuario::create($data);

            return [
                'success' => true,
                'message' => 'Usuario registrado exitosamente',
                'data' => $usuario
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error en el registro',
                'error' => $e->getMessage()
            ];
        }
    }



    /**
     * Cerrar sesión
     *
     * @param string $token
     * @return array
     */
    public function logout(string $token): array
    {
        try {
            // Verificar que el token no esté vacío
            if (empty($token)) {
                return [
                    'success' => false,
                    'message' => 'Token vacío o inválido'
                ];
            }
            
            // Establecer el token antes de invalidarlo
            JWTAuth::setToken($token);
            
            // Invalidar el token JWT
            JWTAuth::invalidate();
            
            return [
                'success' => true,
                'message' => 'Sesión cerrada exitosamente'
            ];
            
        } catch (JWTException $e) {
            return [
                'success' => false,
                'message' => 'Error al cerrar sesión',
                'error' => $e->getMessage()
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error al cerrar sesión',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Verificar token de autenticación
     *
     * @param string $token
     * @return array
     */
    public function verifyToken(string $token): array
    {
        try {
            // Verificar y obtener usuario del token JWT
            $usuario = JWTAuth::setToken($token)->authenticate();

            if (!$usuario) {
                return [
                    'success' => false,
                    'message' => 'Token inválido o expirado'
                ];
            }

            return [
                'success' => true,
                'message' => 'Token válido',
                'data' => $usuario
            ];

        } catch (JWTException $e) {
            return [
                'success' => false,
                'message' => 'Token inválido o expirado',
                'error' => $e->getMessage()
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error al verificar token',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Refrescar token JWT
     *
     * @param string $token
     * @return array
     */
    public function refreshToken(string $token): array
    {
        try {
            $newToken = JWTAuth::setToken($token)->refresh();

            return [
                'success' => true,
                'message' => 'Token refrescado exitosamente',
                'data' => [
                    'token' => $newToken,
                    'token_type' => 'bearer',
                    'expires_in' => JWTAuth::factory()->getTTL() * 60
                ]
            ];

        } catch (JWTException $e) {
            return [
                'success' => false,
                'message' => 'Error al refrescar token',
                'error' => $e->getMessage()
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error al refrescar token',
                'error' => $e->getMessage()
            ];
        }
    }
}
