<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientesModel extends Model
{
    use HasFactory;

    protected $table = 'clientes';

    protected $fillable = [
        'documento',
        'nombre',
        'direccion',
        'ciudad',
        'telefono',
        'email',
        'estado',
        'id_tipo_identificacion', // Agrega el nuevo campo aquí
    ];

    // Si no deseas usar las columnas `created_at` y `updated_at`, añade la siguiente línea
    public $timestamps = false;



    // Relación con la tabla tipo_identificacion
    public function tipoIdentificacion()
    {
        // Asumiendo que tienes un modelo llamado TipoIdentificacion y su llave primaria es 'id'
        return $this->belongsTo(TipoIdentificacionModel::class, 'id_tipo_identificacion');
    }

    // Aquí podrías añadir más métodos de tu modelo, como scopes, mutators, accessors, etc.
}
