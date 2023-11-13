<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProveedorModel extends Model
{
    use HasFactory;

    // Si la tabla no sigue el convenio de nombre de Laravel, necesitas especificarla
    protected $table = 'proveedores';

    // Si no estás usando las columnas 'created_at' y 'updated_at', deshabilítalas
    public $timestamps = false;

    // Atributos que son asignables en masa
    protected $fillable = [
        'documento',
        'tipo_identificacion_id',
        'nombre',
        'direccion',
        'empresa',
        'telefono',
        'correo',
        'estado'
    ];


    // Relaciones
    public function tipoIdentificacion()
    {
        // Esta relación asume que tienes un modelo llamado TipoIdentificacion
        // y que la tabla tipo_identificacion tiene una columna 'id' como clave primaria.
        return $this->belongsTo(TipoIdentificacionModel::class, 'tipo_identificacion_id');
    }
}
