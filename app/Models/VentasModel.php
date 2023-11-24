<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VentasModel extends Model
{
    use HasFactory;

    protected $table = 'ventas'; // Nombre de tu tabla en la base de datos
    protected $fillable = [
        'factura',
        'estado_factura',
        'pagos_id',
        'claveacceso',
        'fecha',
        'descuento',
        'iva',
        'base_iva',
        'base_sin_iva',
        'total',
        'estados_cv_id',
        'sucursales_id',
        'tipo_venta_id',
        'clientes_id',
        'users_id',
        'numero_autorizacion',
        'nota',
        'descargada'
    ];

    public $timestamps = false;

    // Relaciones con otras tablas
    public function estadoCv()
    {
        return $this->belongsTo(EstadosCVModel::class, 'estados_cv_id');
    }

    public function sucursal()
    {
        return $this->belongsTo(SucursalesModel::class, 'sucursales_id');
    }

    public function tipoVenta()
    {
        return $this->belongsTo(TipoVentaModel::class, 'tipo_venta_id');
    }

    public function pago()
    {
        return $this->belongsTo(PagosModel::class, 'pagos_id');
    }

    public function cliente()
    {
        return $this->belongsTo(ClientesModel::class, 'clientes_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    //detalle
    public function detalle()
    {
        return $this->hasMany(VentasDetalleModel::class, 'ventas_id');
    }
}
