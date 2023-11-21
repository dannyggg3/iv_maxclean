<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoVentaModel extends Model
{
    use HasFactory;

    protected $table = 'tipo_venta'; // La tabla en la base de datos que este modelo representa

    // La propiedad $fillable permite la asignación masiva para estos campos en la base de datos
    protected $fillable = [
        'tipo',
    ];

    // Si tu tabla no usa los campos timestamps (created_at y updated_at), puedes desactivarlos con la siguiente línea
    public $timestamps = false;
}
