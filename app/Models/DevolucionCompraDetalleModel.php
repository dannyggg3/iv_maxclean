<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DevolucionCompraDetalleModel extends Model
{
    use HasFactory;

    protected $table = 'devoluciones_compra_detalle';

    protected $fillable = [
        'devolucion_compra_id',
        'producto_id',
        'cantidad',
        'precio',
        'iva',
        'subtotal0',
        'subtotal12',
        'total'
    ];

    // Relaciones
    public function devolucionCompra()
    {
        return $this->belongsTo(DevolucionCompraModel::class, 'devolucion_compra_id');
    }

    public function producto()
    {
        return $this->belongsTo(ProductosModel::class, 'producto_id');
    }

    // Si no estás utilizando las marcas de tiempo 'created_at' y 'updated_at', puedes desactivarlas
    public $timestamps = false;
}
