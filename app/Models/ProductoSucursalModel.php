<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductoSucursalModel extends Model
{
    use HasFactory;
    protected $table = 'producto_sucursal'; // Define el nombre de la tabla

    protected $fillable = [
        'productos_id',
        'lote',
        'fecha',
        'cantidad',
        'sucursales_id',
        'costo'
    ];

    // Relación con el modelo Producto
    public function producto()
    {
        return $this->belongsTo(ProductosModel::class, 'productos_id');
    }

    // Relación con el modelo Sucursal
    public function sucursal()
    {
        return $this->belongsTo(SucursalesModel::class, 'sucursales_id');
    }

    // Desactivar timestamps si no están presentes en la tabla
    public $timestamps = false;
}
