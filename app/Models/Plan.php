<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model
{
    protected $table = 'planes';
    protected $primaryKey = 'id_plan';
    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'descripcion',
        'duracion_meses',
        'precio',
        'id_estado',
        'fecha_creacion'
    ];

    protected $casts = [
        'precio' => 'decimal:2',
    ];

    /**
     * Relación: Un plan tiene muchas suscripciones de usuarios
     */
    public function usuarios(): HasMany
    {
        return $this->hasMany(UsuarioPlan::class, 'id_plan', 'id_plan');
    }

    /**
     * Contar suscriptores activos del plan
     */
    public function contarSuscriptores(): int
    {
        return $this->usuarios()->count();
    }

    /**
     * Calcular ingresos totales del plan
     */
    public function calcularIngresos(): float
    {
        return (float)($this->precio ?? 0) * $this->contarSuscriptores();
    }
}
