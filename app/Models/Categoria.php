<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    // Cambiamos 'public' por 'protected' para que Laravel lo reconozca correctamente
    protected $fillable = [
        'nombre',
        'descripcion'
    ];
}