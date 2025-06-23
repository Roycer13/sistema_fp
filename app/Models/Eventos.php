<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;
class Eventos extends Model
{
    
    public function user()
{
    return $this->belongsTo(User::class,'id', 'user_id');
}
}
