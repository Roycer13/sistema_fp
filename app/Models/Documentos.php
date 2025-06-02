<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;
class Documentos extends Model
{
    protected $fillable = ['carnet', 'croquis', 'titulo', 'contrato',
    'libreta', 'img_funcion','img_memo', 'img_inicial',
    'img_recurrente','img_otro'];
    public function datos()
    {
        return $this->hasMany(\App\Models\Datos::class, 'id', 'id_documentos');
    }
}
