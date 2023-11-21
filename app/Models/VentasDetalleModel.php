<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VentasDetalleModel extends Model
{
    use HasFactory;

    protected $table = 'detalle_venta'; // Nombre de la tabla en la base de datos
    protected $fillable = [
        'ventas_id',
        'producto_sucursal_id',
        'cantidad',
        'precio',
        'tiene_iva',
        'iva',
        'total',
        'total_sin_impuestos',
        'descripcion',
        'codigo'
    ];

    // Define si la tabla usa o no timestamps (created_at, updated_at)
    public $timestamps = false;

    // Relaciones con otros modelos
    public function venta()
    {
        return $this->belongsTo(VentasModel::class, 'ventas_id');
    }

    public function productoSucursal()
    {
        return $this->belongsTo(ProductoSucursalModel::class, 'producto_sucursal_id');
    }

    //productos


}
