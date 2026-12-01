<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conexion extends Model
{
    protected $table = 'conexiones';

    protected $fillable = [
        'user_id',
        'desde_id',
        'hasta_id',
    ];
}