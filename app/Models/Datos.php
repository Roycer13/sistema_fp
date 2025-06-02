<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;
class Datos extends Model
{
    protected $fillable = ['foto', 'grado','especialidad','nombres','apellido_pat',
'apellido_mat','fecha_nac','provincia',
'canton', 'departamento','fecha_egres','inst_egres',
'carnet','carnet_mil',
'seguro', 'tipo_sangre','alergias','estado_civil',
'apellido_casada','domicilio',
'celular', 'email','contacto_emer','celular_emer','id_asistencias','id_eventos',
'id_documentos','id_finansas','id_familares','id_profesiones'
];
    public function asistencias()
    {
        return $this->belongsTo(Asistencias::class, 'id_asistencias', 'id');
    }
    public function eventos()
    {
        return $this->belongsTo(Eventos::class, 'id_eventos', 'id');
    }
    public function documentos()
    {
        return $this->belongsTo(Documentos::class, 'id_documentos', 'id');
    }
    public function finansas()
    {
        return $this->belongsTo(Finansas::class, 'id_finansas', 'id');
    }
    public function familiares()
    {
        return $this->belongsTo(Familiares::class, 'id_familiares', 'id');
    }public function profesiones()
    {
        return $this->belongsTo(Profesiones::class, 'id_profesiones', 'id');
    }
}
