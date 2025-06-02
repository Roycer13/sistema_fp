<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;
class Finansas extends Model
{
    protected $fillable = ['institucion', 'cuenta'];
    public function datos()
    {
        return $this->hasMany(\App\Models\Datos::class, 'id', 'id_finansas');
    }
}
