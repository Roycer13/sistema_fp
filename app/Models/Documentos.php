<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;
class Documentos extends Model
{
    protected $fillable = ['carnet', 'croquis', 'titulo', 'contrato',
    'libreta', 'img_funcion','img_memo', 'img_inicial',
    'img_recurrente','img_otro', 'user_id'];
    public function datos()
    {
        return $this->hasMany(\App\Models\Datos::class,  'id_documentos');
    }
    public function documentosTitulos()
    {
        return $this->hasMany(DocumentosTitulos::class, 'id_documentos'); // Relación con la tabla documentos_titulos
    }
    public function user()
{
    return $this->belongsTo(User::class, 'user_id', 'id');
}
}
