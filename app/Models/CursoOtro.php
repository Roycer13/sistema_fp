<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CursoOtro extends Model
{
    protected $table = 'cursos_otro';

    protected $fillable = [
        'id_COtro',       // FK -> profesiones.id_COtro
        'ano_mes',
        'nombre_evento',
        'duracion',
        'n_folio',
        'documento',      // ruta del PDF en storage
    ];

    public function profesion()
    {
        return $this->belongsTo(Profesiones::class, 'id_COtro', 'id_COtro');
    }
}
