<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RolModel extends Model
{
    use HasFactory;

    protected $table = 'roles';

    protected $fillable = [
        'rol'
    ];

    // Si no estás utilizando las marcas de tiempo 'created_at' y 'updated_at', puedes desactivarlas
    public $timestamps = false;
}
