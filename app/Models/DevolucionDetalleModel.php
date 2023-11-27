<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DevolucionDetalleModel extends Model
{
    use HasFactory;

    protected $table = 'devoluciones_detalle';

    protected $fillable = [
        'devolucion_id',
        'producto_id',
        'cantidad',
        'precio',
        'iva',
        'subtotal0',
        'subtotal12',
        'total'
    ];

    // Si no estás usando las columnas 'created_at' y 'updated_at', deshabilítalas
    public $timestamps = false;

    // Relación con la tabla Devoluciones
    public function devolucion()
    {
        return $this->belongsTo(DevolucionModel::class, 'devolucion_id');
    }

    // Relación con la tabla Productos
    public function producto()
    {
        return $this->belongsTo(ProductosModel::class, 'producto_id');
    }
}
