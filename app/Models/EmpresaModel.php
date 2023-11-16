<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmpresaModel extends Model
{

    use HasFactory;

    protected $table = 'empresa';

    public $timestamps = false;

    protected $fillable = [
        'ruc',
        'razon_social',
        'nombre_comercial',
        'direccion',
        'obligado_contabilidad',
        'ambiente',
        'correo',
        'telefono',
        'logo',
        'firma_electronica',
        'clave_firma',
        'regimen',
    ];
}
