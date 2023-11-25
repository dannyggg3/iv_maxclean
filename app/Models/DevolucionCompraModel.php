<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DevolucionCompraModel extends Model
{
    use HasFactory;

    protected $table = 'devoluciones_compra';

    protected $fillable = [
        'devolucion',
        'proveedor_id',
        'sucursal_id',
        'usuario_id',
        'items',
        'iva',
        'subtotal0',
        'subtotal12',
        'total',
        'nota',
        'fecha',
        'estado',
        'referencia'
    ];

    // Relaciones
    public function proveedor()
    {
        return $this->belongsTo(ProveedorModel::class, 'proveedor_id');
    }

    public function sucursal()
    {
        return $this->belongsTo(SucursalesModel::class, 'sucursal_id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function detalle()
    {
        return $this->hasMany(DevolucionCompraDetalleModel::class, 'devolucion_compra_id');
    }

    // Si no estás utilizando las marcas de tiempo 'created_at' y 'updated_at', puedes desactivarlas
    public $timestamps = false;
}
