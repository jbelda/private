<?php

namespace App\Models;

use Jenssegers\Mongodb\Eloquent\Model;
use Jenssegers\Mongodb\Relations\BelongsTo;

class Wallet extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'wallets';
    public $timestamps = false;
    
    protected $fillable = [
        'usuario_id',
        'saldo',
        'moneda',
        'estado'
    ];
    
    protected $casts = [
        'saldo' => 'decimal:2'
    ];

    /**
     * Relación con el modelo Usuario
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    /**
     * Scope para wallets activos
     */
    public function scopeActivos($query)
    {
        return $query->where('estado', 'activo');
    }

    /**
     * Scope para wallets por moneda
     */
    public function scopePorMoneda($query, $moneda)
    {
        return $query->where('moneda', $moneda);
    }

}

