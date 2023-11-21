<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComprasDetalleModel extends Model
{
    use HasFactory;

    protected $table = 'detalle_compras';

    protected $fillable = [
        'costo',
        'descuento',
        'iva',
        'lote',
        'cantidad',
        'compras_id',
        'productos_id',
        'total',
        'tiene_iva',
    ];

    // Desactivar los timestamps si no se usan en la tabla
    public $timestamps = false;

    // Relación con la tabla compras
    public function compra()
    {
        return $this->belongsTo(ComprasModel::class, 'compras_id');
    }

    // Relación con la tabla productos
    public function producto()
    {
        return $this->belongsTo(ProductosModel::class, 'productos_id');
    }
}
