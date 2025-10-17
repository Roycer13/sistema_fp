<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hijos extends Model
{
 protected $fillable = [
        'nombre', 'fecha_nacimiento', 'id_familiares'
    ];

    /**
     * Relación con la tabla familiares
     */
    public function familiares()
    {
        return $this->belongsTo(Familiares::class, 'id_familiares');
    }//
}
