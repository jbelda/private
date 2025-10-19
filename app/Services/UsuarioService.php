<?php

namespace App\Services;

use App\Models\Usuario;
use App\Models\Wallet;
use App\Models\Recarga;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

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
     * Recargar wallet del usuario por documento y teléfono
     *
     * @param string $documento
     * @param string $telefono
     * @param float $monto
     * @return array
     */
    public function reloadWallet(string $documento, string $telefono, float $monto): array
    {
        try {
            // Validar parámetros
            if ($monto <= 0) {
                return [
                    'success' => false,
                    'message' => 'El monto debe ser mayor a 0'
                ];
            }

            // Buscar usuario por documento y teléfono
            $usuario = Usuario::where('documento_identificacion', $documento)
                             ->where('telefono', $telefono)
                             ->first();

            if (!$usuario) {
                return [
                    'success' => false,
                    'message' => 'Usuario no encontrado con el documento y teléfono proporcionados'
                ];
            }

            // Obtener wallet principal del usuario
            $wallet = $usuario->walletPrincipal();

            if (!$wallet) {
                return [
                    'success' => false,
                    'message' => 'El usuario no tiene un wallet activo'
                ];
            }

            // Verificar que el wallet esté activo
            if ($wallet->estado !== 'activo') {
                return [
                    'success' => false,
                    'message' => 'El wallet del usuario no está activo'
                ];
            }

            // Actualizar saldo del wallet
            $saldoAnterior = $wallet->saldo;
            $wallet->saldo += $monto;
            $wallet->save();

            // Registrar la recarga en el historial
            $recarga = Recarga::create([
                'documento' => $documento,
                'telefono' => $telefono,
                'monto' => $monto
            ]);

            return [
                'success' => true,
                'message' => 'Wallet recargado exitosamente',
                'data' => [
                    'usuario' => [
                        'id' => $usuario->id,
                        'nombre' => $usuario->primer_nombre . ' ' . $usuario->apellido,
                        'documento' => $usuario->documento_identificacion,
                        'telefono' => $usuario->telefono
                    ],
                    'wallet' => [
                        'id' => $wallet->id,
                        'saldo_anterior' => $saldoAnterior,
                        'monto_recargado' => $monto,
                        'saldo_actual' => $wallet->saldo,
                        'moneda' => $wallet->moneda
                    ],
                    'recarga' => [
                        'id' => $recarga->id,
                        'documento' => $recarga->documento,
                        'telefono' => $recarga->telefono,
                        'monto' => $recarga->monto
                    ]
                ]
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error al recargar wallet',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Generar token de pago y enviarlo por correo
     *
     * @param float $monto
     * @return array
     */
    public function pagar(float $monto): array
    {
        try {
            // Obtener usuario autenticado
            $usuario = auth()->user();

            if (!$usuario) {
                return [
                    'success' => false,
                    'message' => 'Usuario no autenticado'
                ];
            }

            // Validar monto
            if ($monto <= 0) {
                return [
                    'success' => false,
                    'message' => 'El monto debe ser mayor a 0'
                ];
            }

            // Verificar que tenga saldo suficiente
            $wallet = $usuario->walletPrincipal();
            if (!$wallet || $wallet->saldo < $monto) {
                return [
                    'success' => false,
                    'message' => 'Saldo insuficiente para realizar el pago',
                    'data' => [
                        'saldo_actual' => $wallet ? $wallet->saldo : 0,
                        'monto_solicitado' => $monto
                    ]
                ];
            }

            // Generar token de 6 dígitos
            $token = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

            // El monto se guardará en cookie desde el controlador

            // Enviar token por correo al email registrado del usuario
            try {
                Mail::raw("Su token de pago es: {$token}\n\nMonto a pagar: $" . number_format($monto, 2) . " COP\n\nEste token es válido por 10 minutos.", function ($message) use ($usuario) {
                    $message->to($usuario->email)
                            ->subject('Token de Pago - ePayco')
                            ->from('noreply@epayco.com', 'ePayco');
                });

                return [
                    'success' => true,
                    'message' => 'Token generado y enviado exitosamente',
                    'data' => [
                        'token' => $token,
                        'usuario' => [
                            'id' => $usuario->id,
                            'nombre' => $usuario->primer_nombre . ' ' . $usuario->apellido,
                            'email' => $usuario->email
                        ]
                    ]
                ];

            } catch (\Exception $mailException) {
                // Si falla el envío del correo, aún retornamos el token
                return [
                    'success' => true,
                    'message' => 'Token generado exitosamente (Error al enviar correo)',
                    'data' => [
                        'token' => $token,
                        'usuario' => [
                            'id' => $usuario->id,
                            'nombre' => $usuario->primer_nombre . ' ' . $usuario->apellido,
                            'email' => $usuario->email
                        ]
                    ],
                    'warning' => 'El token fue generado pero no se pudo enviar por correo: ' . $mailException->getMessage()
                ];
            }

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error al generar token de pago',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Confirmar pago con código de verificación
     *
     * @param string $codigo
     * @return array
     */
    public function confirmarPago(string $codigo): array
    {
        try {
            // Obtener usuario autenticado
            $usuario = auth()->user();

            if (!$usuario) {
                return [
                    'success' => false,
                    'message' => 'Usuario no autenticado'
                ];
            }

            // Validar código
            if (strlen($codigo) !== 6 || !is_numeric($codigo)) {
                return [
                    'success' => false,
                    'message' => 'El código debe ser de 6 dígitos numéricos'
                ];
            }

            // Obtener wallet principal del usuario
            $wallet = $usuario->walletPrincipal();

            if (!$wallet) {
                return [
                    'success' => false,
                    'message' => 'El usuario no tiene un wallet activo'
                ];
            }

            // Verificar que el wallet esté activo
            if ($wallet->estado !== 'activo') {
                return [
                    'success' => false,
                    'message' => 'El wallet del usuario no está activo'
                ];
            }

            // Obtener el monto de la cookie
            $monto = request()->cookie('pago_monto');
            
            if ($monto === null) {
                return [
                    'success' => false,
                    'message' => 'No hay un pago pendiente. Debe generar un token primero.'
                ];
            }

            // Verificar que tenga saldo suficiente
            if ($wallet->saldo < $monto) {
                return [
                    'success' => false,
                    'message' => 'Saldo insuficiente para realizar el pago',
                    'data' => [
                        'saldo_actual' => $wallet->saldo,
                        'monto_solicitado' => $monto,
                        'saldo_faltante' => $monto - $wallet->saldo
                    ]
                ];
            }

            // Restar el monto del wallet
            $saldoAnterior = $wallet->saldo;
            $wallet->saldo -= $monto;
            $wallet->save();

            // Registrar la transacción de pago
            $recarga = Recarga::create([
                'documento' => $usuario->documento_identificacion,
                'telefono' => $usuario->telefono,
                'monto' => -$monto // Monto negativo para indicar pago
            ]);

            // La cookie se limpiará desde el controlador

            return [
                'success' => true,
                'message' => 'Pago confirmado exitosamente',
                'data' => [
                    'usuario' => [
                        'id' => $usuario->id,
                        'nombre' => $usuario->primer_nombre . ' ' . $usuario->apellido,
                        'documento' => $usuario->documento_identificacion,
                        'telefono' => $usuario->telefono
                    ],
                    'wallet' => [
                        'id' => $wallet->id,
                        'saldo_anterior' => $saldoAnterior,
                        'monto_pagado' => $monto,
                        'saldo_actual' => $wallet->saldo,
                        'moneda' => $wallet->moneda
                    ],
                    'transaccion' => [
                        'id' => $recarga->id,
                        'tipo' => 'pago',
                        'monto' => $monto,
                        'codigo_verificacion' => $codigo
                    ]
                ]
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error al confirmar pago',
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
