<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SolicitudUsuarioRolTecnico extends Model
{
    use HasFactory;

    protected $table = 'solicitud_usuario_rol_tecnico';
    protected $primaryKey = 'idSoliUsrRol';

    protected $fillable = [
        'idSolicitud',
        'TecnicoPK',
        'estado',
        'observaciones',


    ];
}
