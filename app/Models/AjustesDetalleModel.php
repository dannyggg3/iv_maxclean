<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AjustesDetalleModel extends Model
{
    use HasFactory;

    protected $table = 'ajustes_detalle';

    protected $fillable = [
        'producto_id',
        'opcion',
        'cantidad',
        'ajuste_id'
    ];

    // Si no estás usando las columnas 'created_at' y 'updated_at', deshabilítalas
    public $timestamps = false;

    // Relación con la tabla Productos
    public function producto()
    {
        return $this->belongsTo(ProductosModel::class, 'producto_id');
    }
}
