<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Biblioteca extends Model
{
    protected $table = 'biblioteca';
    protected $primaryKey = 'id_recurso';
    public $timestamps = false;

    protected $fillable = [
        'titulo',
        'descripcion',
        'tipo',
        'enlace',
        'autor',
        'id_estado',
        'fecha_publicacion'
    ];
}
