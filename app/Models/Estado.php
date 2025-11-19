<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Estado extends Model
{
    protected $table = 'estados';
    protected $primaryKey = 'id_estado';
    public $timestamps = false;

    protected $fillable = [
        'tipo',
        'nombre',
        'descripcion',
    ];

    public function usuarios(): HasMany
    {
        return $this->hasMany(Usuario::class, 'id_estado', 'id_estado');
    }

    public function pedidos(): HasMany
    {
        return $this->hasMany(Pedido::class, 'id_estado', 'id_estado');
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class, 'id_estado', 'id_estado');
    }
}
