<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarcaModel extends Model
{
    use HasFactory;

    protected $table = 'marcas'; // Asegúrate de que el nombre de la tabla sea correcto

    public $timestamps = false;

    protected $fillable = [
        'marca',
        'imagen',
        'estado',
    ];
}
