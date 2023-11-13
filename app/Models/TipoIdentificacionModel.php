<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoIdentificacionModel extends Model
{

    use HasFactory;

    protected $table = 'tipo_identificacion';

    // el id es string y no autoincrementable

    protected $primaryKey = 'id';

    // Si deseas que el ID no sea autoincrementable, añade la siguiente línea
    public $incrementing = false;

    // Si deseas que el ID sea de tipo string, añade la siguiente línea
    protected $keyType = 'string';



    protected $fillable = [
        'id', //campo string
        'tipo' // Agrega el nuevo campo aquí
    ];

    // Si no deseas usar las columnas `created_at` y `updated_at`, añade la siguiente línea
    public $timestamps = false;


}
