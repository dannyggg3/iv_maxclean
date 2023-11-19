<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComprasModel extends Model
{
    use HasFactory;

    protected $table = 'compras';

    protected $fillable = [
        'referencia',
        'fecha',
        'estados_cv_id',
        'proveedores_id',
        'total',
        'iva',
        'documento',
        'pagada',
        'recibida',
        'decuento',
        'documento_adjunto',
        'sucursales_id',
        'nota'
    ];

    // Las fechas que serán tratadas como instancias de Carbon por Eloquent
    protected $dates = ['fecha'];

    // Relación con EstadoCV
    public function estadoCV()
    {
        return $this->belongsTo(EstadosCVModel::class, 'estados_cv_id');
    }

    // Relación con Proveedor
    public function proveedor()
    {
        return $this->belongsTo(ProveedorModel::class, 'proveedores_id');
    }

    // Relación con Sucursal
    public function sucursal()
    {
        return $this->belongsTo(SucursalesModel::class, 'sucursales_id');
    }

    //detalle  de la compra ComprasDetalleModel
    public function detalle()
    {
        return $this->hasMany(ComprasDetalleModel::class, 'compras_id');
    }

    // Si no estás utilizando las columnas 'created_at' y 'updated_at', puedes desactivarlas
    public $timestamps = false;
}
