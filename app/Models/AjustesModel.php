<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AjustesModel extends Model
{
    use HasFactory;

    protected $table = 'ajustes';

    protected $fillable = [
        'ajuste',
        'fecha',
        'usuario_id',
        'sucursal_id',
        'nota',
        'estado'
    ];

    // Si no estás usando las columnas 'created_at' y 'updated_at', deshabilítalas
    public $timestamps = false;

    // Relación con la tabla Usuarios
    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    // Relación con la tabla Sucursales
    public function sucursal()
    {
        return $this->belongsTo(SucursalesModel::class, 'sucursal_id');
    }

    // Relación con la tabla AjustesDetalle
    public function detalle()
    {
        return $this->hasMany(AjustesDetalleModel::class, 'ajuste_id');
    }
}
