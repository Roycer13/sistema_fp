<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;
class Familiares extends Model
{
    protected $fillable = ['nom_par', 'dir_par','nom_hij','nom_hij1','nom_hij2',
'nom_pad','nom_mad','dir_pad', 'user_id'];
    public function datos()
    {
        return $this->hasMany(Datos::class, 'id_familiares');
    }
    public function user()
{
    return $this->belongsTo(User::class,'id', 'user_id');
}
}
