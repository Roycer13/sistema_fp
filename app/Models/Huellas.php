<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Huellas extends Model
{
    protected $table = 'huellas';

    protected $fillable = [
        'user_id',        // FK a users.id
        'huellas_id',     // ID interno del AS608 (único en el sensor)
        'authorized',     // 1=activa | 0=deshabilitada
        'finger_label',   // opcional: 'índice der.', etc.
        'template_quality'// opcional
    ];
    protected $casts = [
        'authorized' => 'boolean',
    ];

    // Una huella pertenece a un usuario
    public function user()
    {
          return $this->belongsTo(User::class, 'user_id', 'id');
    }

    // Scopes útiles
    public function scopeActivas($q){ return $q->where('authorized', true); }
    public function scopePorHuellaId($q, int $hid){ return $q->where('huellas_id', $hid); }
}


