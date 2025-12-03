<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;

class Profesiones extends Model
{
    protected $fillable = ['profesion', 'cargo','grado_aca',
    'descripcion','gestion',
'instituto','ciudad_pais','folio_g',
'titulo1', 'descripcion1','gestion1','instituto1',
'ciudad_pais1','folio_g1',
'titulo2', 'descripcion2','gestion2','instituto2',
'ciudad_pais2','folio_g2',
'xp_desde', 'xp_hasta','xp_cargo','xp_nom_empre','motivo',
'xp_folio', 'user_id'
];

public function cursosAereo()
{
    return $this->hasMany(CursoAero::class, 'profesiones_id');
}
public function cursosOtro() {

    return $this->hasMany(CursoOtro::class, 'profesiones_id');
}

    public function datos()
    {
        return $this->hasMany(Datos::class, 'id_profesiones');
    }
     public function titulos()
    {
        return $this->hasMany(Titulos::class, 'id_profesiones'); // Relación con la tabla titulos
    }
    public function user()
{
    return $this->belongsTo(User::class,'user_id', 'id');
}
}
