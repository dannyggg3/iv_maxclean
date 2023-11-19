<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstadosCVModel extends Model
{
    use HasFactory;

    protected $table = 'estados_cv';

    protected $fillable = [
        'estado',
        'tipo'
    ];

    // Desactivar los timestamps si no se usan en la tabla
    public $timestamps = false;
}
