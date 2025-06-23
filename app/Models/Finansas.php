<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;
class Finansas extends Model
{
    protected $fillable = ['institucion', 'cuenta', 'user_id'];
    public function datos()
    {
        return $this->hasMany(Datos::class, 'id_finansas');
    }
    public function user()
{
    return $this->belongsTo(User::class,'id', 'user_id');
}
}
