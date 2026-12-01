<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Elemento extends Model
{
    protected $table = 'elementos';

    protected $fillable = [
        'user_id',
        'titulo',
        'tipo',
        'descripcion',
        'x',
        'y',
        'completada',
        'prioridad',
        'estado_meta',
        'progreso_meta',
        'fecha_limite',
        'color_personalizado',
        'hojas',
        'recursos',
        'elementos_internos',
    ];

    protected $casts = [
        'completada' => 'boolean',
        'x' => 'float',
        'y' => 'float',
        'hojas' => 'array',
        'recursos' => 'array',
        'elementos_internos' => 'array',
    ];
}