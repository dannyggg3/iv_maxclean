<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnidadesModel extends Model
{
    use HasFactory;

    protected $table = 'unidades'; // Esto es opcional si el nombre de la tabla sigue las convenciones de Laravel

    protected $fillable = [
        'unidad',
        'estado',
        'simbolo',
    ];

     // Si no deseas usar las columnas `created_at` y `updated_at`, añade la siguiente línea
     public $timestamps = false;
}
