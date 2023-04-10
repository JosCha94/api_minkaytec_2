<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Solicitud extends Model
{
    use HasFactory;

    protected $table = 'solicitudes';
    protected $primaryKey = 'idSolicitud';

    protected $fillable = [
        'ClientePK',
        'servicio',
        'equipo',
        'modo_atencion',
        'detalle_problema',
        'direccion',
        'fecha',
        'hora',

    ];
}
