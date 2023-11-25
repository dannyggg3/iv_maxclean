<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductosModel extends Model
{
    use HasFactory;

    protected $table = 'productos';
    protected $fillable = [
        'categorias_id',
        'marcas_id',
        'nombre',
        'codigo',
        'costo',
        'precio',
        'cantidad_alerta',
        'ubicacion',
        'imagen',
        'detalle',
        'lote_fecha',
        'estado',
        'tipo_producto_id',
        'unidades_id',
        'tiene_iva',
        'iva_incluido'
    ];

    // Si no estás usando las columnas 'created_at' y 'updated_at', deshabilítalas
    public $timestamps = false;

    public function categoria()
    {
        return $this->belongsTo(CategoriaModel::class, 'categorias_id');
    }

    public function marca()
    {
        return $this->belongsTo(MarcaModel::class, 'marcas_id');
    }

    public function tipoProducto()
    {
        return $this->belongsTo(TipoProductoModel::class, 'tipo_producto_id');
    }

    public function unidad()
    {
        return $this->belongsTo(UnidadesModel::class, 'unidades_id');
    }

    public function sucursal()
    {
        return $this->belongsToMany(SucursalesModel::class, 'producto_sucursal', 'productos_id', 'sucursales_id')
            ->withPivot('lote', 'fecha', 'cantidad', 'costo');
    }

    public function sucursalSola()
    {
        return $this->belongsToMany(SucursalesModel::class, 'producto_sucursal', 'productos_id', 'sucursales_id');
    }
}
