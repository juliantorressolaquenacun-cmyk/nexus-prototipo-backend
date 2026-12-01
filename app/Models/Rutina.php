<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rutina extends Model
{
    protected $table = 'rutinas';

    protected $fillable = [
        'user_id',
        'titulo',
        'hora',
        'minuto',
        'dias_semana',
        'racha',
        'ultima_fecha_completada',
        'activo',
    ];

    protected $casts = [
        'dias_semana' => 'array',
        'activo' => 'boolean',
    ];
}