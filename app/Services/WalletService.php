<?php

namespace App\Services;

use App\Models\Wallet;
use App\Models\Usuario;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class WalletService
{
    /**
     * Obtener todos los wallets
     *
     * @param array $filters
     * @return array
     */
    public function getAll(array $filters = []): array
    {
        try {
            $query = Wallet::with('usuario');

            // Aplicar filtros
            if (isset($filters['usuario_id'])) {
                $query->where('usuario_id', $filters['usuario_id']);
            }

            if (isset($filters['moneda'])) {
                $query->where('moneda', $filters['moneda']);
            }

            if (isset($filters['estado'])) {
                $query->where('estado', $filters['estado']);
            }

            if (isset($filters['saldo_min'])) {
                $query->where('saldo', '>=', $filters['saldo_min']);
            }

            if (isset($filters['saldo_max'])) {
                $query->where('saldo', '<=', $filters['saldo_max']);
            }

            $wallets = $query->get();

            return [
                'success' => true,
                'message' => 'Wallets obtenidos exitosamente',
                'data' => $wallets
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error al obtener wallets',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Obtener wallet por ID
     *
     * @param string $id
     * @return array
     */
    public function getById(string $id): array
    {
        try {
            $wallet = Wallet::with('usuario')->find($id);

            if (!$wallet) {
                return [
                    'success' => false,
                    'message' => 'Wallet no encontrado'
                ];
            }

            return [
                'success' => true,
                'message' => 'Wallet obtenido exitosamente',
                'data' => $wallet
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error al obtener wallet',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Obtener wallets de un usuario
     *
     * @param string $usuarioId
     * @return array
     */
    public function getByUsuario(string $usuarioId): array
    {
        try {
            $usuario = Usuario::find($usuarioId);

            if (!$usuario) {
                return [
                    'success' => false,
                    'message' => 'Usuario no encontrado'
                ];
            }

            $wallets = Wallet::where('usuario_id', $usuarioId)->get();

            return [
                'success' => true,
                'message' => 'Wallets del usuario obtenidos exitosamente',
                'data' => $wallets
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error al obtener wallets del usuario',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Crear nuevo wallet
     *
     * @param array $data
     * @return array
     */
    public function create(array $data): array
    {
        try {
            // Validar datos
            $validator = Validator::make($data, [
                'usuario_id' => 'required|exists:usuarios,_id',
                'moneda' => 'required|string|in:COP,USD,EUR',
                'saldo_inicial' => 'sometimes|numeric|min:0'
            ]);

            if ($validator->fails()) {
                return [
                    'success' => false,
                    'message' => 'Datos de validación incorrectos',
                    'errors' => $validator->errors()
                ];
            }

            // Verificar si el usuario ya tiene un wallet en esa moneda
            $existingWallet = Wallet::where('usuario_id', $data['usuario_id'])
                                  ->where('moneda', $data['moneda'])
                                  ->where('estado', 'activo')
                                  ->first();

            if ($existingWallet) {
                return [
                    'success' => false,
                    'message' => 'El usuario ya tiene un wallet activo en esta moneda'
                ];
            }

            // Crear wallet
            $wallet = Wallet::create([
                'usuario_id' => $data['usuario_id'],
                'saldo' => $data['saldo_inicial'] ?? 0.00,
                'moneda' => $data['moneda'],
                'estado' => 'activo'
            ]);

            return [
                'success' => true,
                'message' => 'Wallet creado exitosamente',
                'data' => $wallet->load('usuario')
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error al crear wallet',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Actualizar saldo del wallet
     *
     * @param string $id
     * @param float $nuevoSaldo
     * @return array
     */
    public function updateSaldo(string $id, float $nuevoSaldo): array
    {
        try {
            $wallet = Wallet::find($id);

            if (!$wallet) {
                return [
                    'success' => false,
                    'message' => 'Wallet no encontrado'
                ];
            }

            if ($nuevoSaldo < 0) {
                return [
                    'success' => false,
                    'message' => 'El saldo no puede ser negativo'
                ];
            }

            $wallet->update([
                'saldo' => $nuevoSaldo,
            ]);

            return [
                'success' => true,
                'message' => 'Saldo actualizado exitosamente',
                'data' => $wallet
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error al actualizar saldo',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Depositar dinero al wallet
     *
     * @param string $id
     * @param float $monto
     * @return array
     */
    public function depositar(string $id, float $monto): array
    {
        try {
            if ($monto <= 0) {
                return [
                    'success' => false,
                    'message' => 'El monto debe ser mayor a 0'
                ];
            }

            $wallet = Wallet::find($id);

            if (!$wallet) {
                return [
                    'success' => false,
                    'message' => 'Wallet no encontrado'
                ];
            }

            if ($wallet->estado !== 'activo') {
                return [
                    'success' => false,
                    'message' => 'El wallet no está activo'
                ];
            }

            $nuevoSaldo = $wallet->saldo + $monto;

            $wallet->update([
                'saldo' => $nuevoSaldo,
            ]);

            return [
                'success' => true,
                'message' => 'Depósito realizado exitosamente',
                'data' => [
                    'wallet' => $wallet,
                    'monto_depositado' => $monto,
                    'saldo_anterior' => $wallet->saldo - $monto,
                    'saldo_actual' => $nuevoSaldo
                ]
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error al realizar depósito',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Retirar dinero del wallet
     *
     * @param string $id
     * @param float $monto
     * @return array
     */
    public function retirar(string $id, float $monto): array
    {
        try {
            if ($monto <= 0) {
                return [
                    'success' => false,
                    'message' => 'El monto debe ser mayor a 0'
                ];
            }

            $wallet = Wallet::find($id);

            if (!$wallet) {
                return [
                    'success' => false,
                    'message' => 'Wallet no encontrado'
                ];
            }

            if ($wallet->estado !== 'activo') {
                return [
                    'success' => false,
                    'message' => 'El wallet no está activo'
                ];
            }

            if ($wallet->saldo < $monto) {
                return [
                    'success' => false,
                    'message' => 'Saldo insuficiente'
                ];
            }

            $nuevoSaldo = $wallet->saldo - $monto;

            $wallet->update([
                'saldo' => $nuevoSaldo,
            ]);

            return [
                'success' => true,
                'message' => 'Retiro realizado exitosamente',
                'data' => [
                    'wallet' => $wallet,
                    'monto_retirado' => $monto,
                    'saldo_anterior' => $wallet->saldo + $monto,
                    'saldo_actual' => $nuevoSaldo
                ]
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error al realizar retiro',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Transferir dinero entre wallets
     *
     * @param string $walletOrigenId
     * @param string $walletDestinoId
     * @param float $monto
     * @return array
     */
    public function transferir(string $walletOrigenId, string $walletDestinoId, float $monto): array
    {
        try {
            if ($monto <= 0) {
                return [
                    'success' => false,
                    'message' => 'El monto debe ser mayor a 0'
                ];
            }

            if ($walletOrigenId === $walletDestinoId) {
                return [
                    'success' => false,
                    'message' => 'No se puede transferir al mismo wallet'
                ];
            }

            $walletOrigen = Wallet::find($walletOrigenId);
            $walletDestino = Wallet::find($walletDestinoId);

            if (!$walletOrigen || !$walletDestino) {
                return [
                    'success' => false,
                    'message' => 'Uno o ambos wallets no existen'
                ];
            }

            if ($walletOrigen->estado !== 'activo' || $walletDestino->estado !== 'activo') {
                return [
                    'success' => false,
                    'message' => 'Uno o ambos wallets no están activos'
                ];
            }

            if ($walletOrigen->saldo < $monto) {
                return [
                    'success' => false,
                    'message' => 'Saldo insuficiente en el wallet origen'
                ];
            }

            // Realizar transferencia en transacción
            DB::beginTransaction();

            try {
                // Retirar del wallet origen
                $walletOrigen->update([
                    'saldo' => $walletOrigen->saldo - $monto,
                ]);

                // Depositar al wallet destino
                $walletDestino->update([
                    'saldo' => $walletDestino->saldo + $monto,
                ]);

                DB::commit();

                return [
                    'success' => true,
                    'message' => 'Transferencia realizada exitosamente',
                    'data' => [
                        'wallet_origen' => $walletOrigen->fresh(),
                        'wallet_destino' => $walletDestino->fresh(),
                        'monto_transferido' => $monto
                    ]
                ];

            } catch (\Exception $e) {
                DB::rollback();
                throw $e;
            }

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error al realizar transferencia',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Desactivar wallet
     *
     * @param string $id
     * @return array
     */
    public function desactivar(string $id): array
    {
        try {
            $wallet = Wallet::find($id);

            if (!$wallet) {
                return [
                    'success' => false,
                    'message' => 'Wallet no encontrado'
                ];
            }

            if ($wallet->estado === 'inactivo') {
                return [
                    'success' => false,
                    'message' => 'El wallet ya está inactivo'
                ];
            }

            $wallet->update([
                'estado' => 'inactivo',
            ]);

            return [
                'success' => true,
                'message' => 'Wallet desactivado exitosamente',
                'data' => $wallet
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error al desactivar wallet',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Obtener resumen de saldos por usuario
     *
     * @param string $usuarioId
     * @return array
     */
    public function getResumenSaldos(string $usuarioId): array
    {
        try {
            $usuario = Usuario::find($usuarioId);

            if (!$usuario) {
                return [
                    'success' => false,
                    'message' => 'Usuario no encontrado'
                ];
            }

            $wallets = Wallet::where('usuario_id', $usuarioId)
                           ->where('estado', 'activo')
                           ->get();

            $resumen = [
                'usuario' => $usuario,
                'total_wallets' => $wallets->count(),
                'saldos_por_moneda' => $wallets->groupBy('moneda')->map(function($wallets) {
                    return [
                        'cantidad' => $wallets->count(),
                        'saldo_total' => $wallets->sum('saldo')
                    ];
                }),
                'saldo_total_general' => $wallets->sum('saldo')
            ];

            return [
                'success' => true,
                'message' => 'Resumen de saldos obtenido exitosamente',
                'data' => $resumen
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error al obtener resumen de saldos',
                'error' => $e->getMessage()
            ];
        }
    }
}
