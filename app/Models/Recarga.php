<?php

namespace App\Models;

use Jenssegers\Mongodb\Eloquent\Model;

class Recarga extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'recargas';
    public $timestamps = false; // Deshabilitar timestamps automáticos

    protected $fillable = [
        'documento',
        'telefono',
        'monto'
    ];

    protected $casts = [
        'monto' => 'decimal:2'
    ];

    /**
     * Scope para recargas por documento
     */
    public function scopePorDocumento($query, $documento)
    {
        return $query->where('documento', $documento);
    }

    /**
     * Scope para recargas por teléfono
     */
    public function scopePorTelefono($query, $telefono)
    {
        return $query->where('telefono', $telefono);
    }

    /**
     * Scope para recargas por rango de monto
     */
    public function scopePorMonto($query, $montoMin, $montoMax = null)
    {
        if ($montoMax) {
            return $query->whereBetween('monto', [$montoMin, $montoMax]);
        }
        return $query->where('monto', '>=', $montoMin);
    }
}
