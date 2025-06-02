<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;
class Familiares extends Model
{
    protected $fillable = ['nom_par', 'dir_par','nom_hij','nom_hij1','nom_hij2',
'nom_pad','nom_mad','dir_pad'];
    public function datos()
    {
        return $this->hasMany(\App\Models\Datos::class, 'id', 'id_familiares');
    }
}
