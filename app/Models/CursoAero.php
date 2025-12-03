<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CursoAero extends Model
{
    protected $table = 'cursos_aereo';

   protected $fillable = [
    'profesiones_id','ano_mes','nombre_evento','duracion','n_folio','documento'
];
    public function profesion()
{
    return $this->belongsTo(\App\Models\Profesiones::class, 'profesiones_id');
}
}
