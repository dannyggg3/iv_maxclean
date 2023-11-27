<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DevolucionModel extends Model
{
    use HasFactory;

    protected $table = 'devoluciones';

    protected $fillable = [
        'devolucion',
        'cliente_id',
        'venta_id',
        'sucursal_id',
        'usuario_id',
        'items',
        'iva',
        'subtotal0',
        'subtotal12',
        'total',
        'nota',
        'fecha',
        'estado'
    ];

    // Si no estás usando las columnas 'created_at' y 'updated_at', deshabilítalas
    public $timestamps = false;

    // Relación con Cliente
    public function cliente()
    {
        return $this->belongsTo(ClientesModel::class, 'cliente_id');
    }

    // Relación con Venta
    public function venta()
    {
        return $this->belongsTo(VentasModel::class, 'venta_id');
    }

    // Relación con Sucursal
    public function sucursal()
    {
        return $this->belongsTo(SucursalesModel::class, 'sucursal_id');
    }

    // Relación con Usuario
    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    // Relación con DetalleDevolucion
    public function detalle()
    {
        return $this->hasMany(DevolucionDetalleModel::class, 'devolucion_id');
    }
}
