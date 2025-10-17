<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Huellas extends Model
{
     protected $table = 'huellas';

    protected $fillable = [
        'user_id',
        'huellas_id',
        'authorized',
        'ultimo_acceso',
        'ultimos_dias',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
