<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    protected $table = 'proveedores'; // ← Asegúrate de que esta línea existe

    protected $fillable = [
        'nombre',
        'email',
        'telefono',
        'direccion',
    ];
}
