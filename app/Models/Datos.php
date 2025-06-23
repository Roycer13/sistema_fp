<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Datos extends Model
{
    // Asegúrate de que tu tabla se llame 'datos'.
    // Si se llama diferente, añade: protected $table = 'nombre_de_la_tabla';

    // El array fillable está bien, solo asegúrate que 'user_id' esté presente.
    protected $fillable = [
        'foto', 'grado', 'especialidad', 'nombres', 'apellido_pat',
        'apellido_mat', 'fecha_nac', 'provincia',
        'canton', 'departamento', 'fecha_egres', 'inst_egres',
        'carnet', 'carnet_mil',
        'seguro', 'tipo_sangre', 'alergias', 'estado_civil',
        'apellido_casada', 'domicilio',
        'celular', 'email', 'contacto_emer', 'celular_emer',
        'id_asistencias', // Corregir nombre
        'id_eventos',
        'id_documentos',
        'id_finansas',
        'id_familiares', // Corregir escritura (de 'id_familares' a 'id_familiares')
        'id_profesiones',
        'user_id'
    ];

    // --- RELACIONES CORREGIDAS ---
    // Un registro de "Dato" PERTENECE A un usuario.
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Un "Dato" PERTENECE A una "Profesion", etc.
    public function profesiones()
    {
        return $this->belongsTo(Profesiones::class, 'id_profesiones');
    }

    public function familiares()
    {
        return $this->belongsTo(Familiares::class, 'id_familiares');
    }

    public function finansas()
    {
        return $this->belongsTo(Finansas::class, 'id_finansas');
    }

    public function documentos()
    {
        return $this->belongsTo(Documentos::class, 'id_documentos');
    }

    public function eventos()
    {
        return $this->belongsTo(Eventos::class, 'id_eventos');
    }

    public function asistencias()
    {
        return $this->belongsTo(Asistencias::class, 'id_asistencias');
    }
}
