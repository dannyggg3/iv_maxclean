<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SucursalesModel extends Model
{
    use HasFactory;

    // Especifica el nombre de la tabla si es diferente al nombre del modelo en plural
    protected $table = 'sucursales';

    // Especifica las columnas que se pueden asignar masivamente
    protected $fillable = [
        'local',
        'establecimiento',
        'direccion',
        'punto_emision',
        'secuencial',
        'telefono',
        'email',
        'devolucion',
        'estado',
        'compra',
        'nota_venta'
    ];

    // Si no estás utilizando campos timestamp (created_at, updated_at) en tu tabla, añade esto
    public $timestamps = false;
}
