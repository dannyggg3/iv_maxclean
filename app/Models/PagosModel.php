<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PagosModel extends Model
{
    use HasFactory;

    protected $table = 'pagos';
    protected $primaryKey = 'id'; // Define el campo clave primaria
    public $incrementing = false; // Indica que el ID no es autoincrementable
    protected $keyType = 'string'; // Tipo de dato de la clave primaria
    public $timestamps = false; // Desactiva los timestamps si no los usas

    protected $fillable = [
        'id',
        'descripcion'
    ];
}
