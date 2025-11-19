<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsuarioPlan extends Model
{
    protected $table = 'usuario_planes';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'id_usuario',
        'id_plan',
        'fecha_inicio',
        'fecha_renovacion',
        'estado'
    ];
}
