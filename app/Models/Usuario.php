<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Usuario extends Model
{
    protected $table = 'usuarios';
    protected $primaryKey = 'id_usuario';
    public $timestamps = false;

    protected $fillable = [
        'dni',
        'nombres',
        'apellidos',
        'correo',
        'telefono',
        'sexo',
        'pin_hash',
        'id_role',
        'id_estado',
    ];

    protected $hidden = [
        'pin_hash',
    ];

    protected $casts = [
        'fecha_registro' => 'datetime',
    ];

    // Relaciones
    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'id_role', 'id_role');
    }

    public function estado(): BelongsTo
    {
        return $this->belongsTo(Estado::class, 'id_estado', 'id_estado');
    }

    public function direcciones(): HasMany
    {
        return $this->hasMany(Direccion::class, 'id_usuario', 'id_usuario');
    }

    public function pedidos(): HasMany
    {
        return $this->hasMany(Pedido::class, 'id_usuario', 'id_usuario');
    }

    public function planes(): HasMany
    {
        return $this->hasMany(UsuarioPlan::class, 'id_usuario', 'id_usuario');
    }

    public function eventos(): HasMany
    {
        return $this->hasMany(EventoAsistente::class, 'id_usuario', 'id_usuario');
    }

    public function evidencias(): HasMany
    {
        return $this->hasMany(Evidencia::class, 'id_usuario', 'id_usuario');
    }

    public function loginHistory(): HasMany
    {
        return $this->hasMany(LoginHistory::class, 'id_usuario', 'id_usuario');
    }

    public function chatbotHistorial(): HasMany
    {
        return $this->hasMany(ChatbotHistorial::class, 'id_usuario', 'id_usuario');
    }
}
