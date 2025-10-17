<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentosTitulos extends Model
{
     protected $fillable = [
        'titulo', 'archivo_pdf', 'id_documentos'
    ];

    /**
     * Relación con la tabla documentos
     */
    public function documentos()
    {
        return $this->belongsTo(Documentos::class, 'id_documentos');
    }
}
