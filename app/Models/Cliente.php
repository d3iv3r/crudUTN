<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    protected $table = 'clientes';

    // Campos que se pueden llenar masivamente
    protected $fillable = [
        'nombreCompleto',
        'identificacion',
        'telefono',
        'correo',
        'direccion',
        'fechaRegistro'
    ];

    // Si querés, podés desactivar timestamps si no los necesitás
    // public $timestamps = false;
}
