<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\PermisoSolicitud;
use Asantibanez\LivewireCalendar\LivewireCalendar;
use Illuminate\Support\Collection;
use Carbon\Carbon;
class Asistencias extends Model
{
    public function user()
{
    return $this->belongsTo(User::class,'user_id', 'id');
}
}
