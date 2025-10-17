<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Titulos extends Model
{
    protected $fillable = [
        'titulo',
        'instituto',
        'fecha_obtencion',
        'id_profesiones', // Relación con la tabla profesiones
    ];
      public function profesiones()
    {
        return $this->belongsTo(Profesiones::class, 'id_profesiones');
    }
}
