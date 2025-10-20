<?php

namespace App\Models;

use Jenssegers\Mongodb\Eloquent\Model;
use Jenssegers\Mongodb\Relations\HasMany;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Contracts\Auth\Authenticatable;

class Usuario extends Model implements Authenticatable, JWTSubject
{
    protected $connection = 'mongodb';
    protected $collection = 'usuarios';
    public $timestamps = false;
    
    protected $fillable = [
        'primer_nombre',
        'apellido',
        'documento_identificacion',
        'email',
        'telefono',
        'password',
        'codigo_confirmacion',
        'monto_pendiente',
        'fecha_codigo'
    ];
    
    protected $hidden = [
        'password'
    ];
    
    protected $casts = [
        'email' => 'string',
        'telefono' => 'string'
    ];

    /**
     * Get the password for the user.
     */
    public function getAuthPassword()
    {
        return $this->password;
    }

    /**
     * Get the name of the unique identifier for the user.
     */
    public function getAuthIdentifierName()
    {
        return $this->getKeyName();
    }

    /**
     * Get the unique identifier for the user.
     */
    public function getAuthIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Get the "remember me" token value.
     */
    public function getRememberToken()
    {
        return $this->{$this->getRememberTokenName()};
    }

    /**
     * Set the "remember me" token value.
     */
    public function setRememberToken($value)
    {
        $this->{$this->getRememberTokenName()} = $value;
    }

    /**
     * Get the column name for the "remember me" token.
     */
    public function getRememberTokenName()
    {
        return 'remember_token';
    }

    /**
     * Set the password attribute (mutator)
     */
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = bcrypt($value);
    }


    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }

    /**
     * Relación con wallets del usuario
     */
    public function wallets(): HasMany
    {
        return $this->hasMany(Wallet::class, 'usuario_id');
    }

    /**
     * Obtener wallet principal del usuario
     */
    public function walletPrincipal()
    {
        return $this->wallets()->where('estado', 'activo')->first();
    }
}
