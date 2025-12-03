<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
class Asistencias extends Model
{
    protected $table = 'asistencias';

    protected $fillable = [
        'user_id',
        'registrado_a',
        'salida_a',
        'tipo',          // 'ingreso' | 'salida'
        'punto_acceso',
    ];

    protected $casts = [
        'registrado_a' => 'datetime',
        'salida_a' => 'datetime',
    ];

    // Relación: una asistencia pertenece a un usuario
    public function user()
{
    return $this->belongsTo(User::class, 'user_id', 'id');
}


    // Asistencias de un día concreto (usando registrado_a)
    public function scopeDelDia(Builder $q, $fecha = null)
{
    // Si no viene fecha, usar hoy
    if ($fecha === null) {
        $fecha = now()->toDateString();
    }

    if ($fecha instanceof Carbon) {
        $fecha = $fecha->toDateString();
    }

    return $q->whereDate('registrado_a', $fecha);
}

    // Por tipo (ingreso/salida)
    public function scopeTipo(Builder $q, string $tipo): Builder
    {
        return $q->where('tipo', $tipo);
    }

    // De un usuario concreto
    public function scopeDeUsuario(Builder $q, int $userId): Builder
    {
        return $q->where('user_id', $userId);
    }
    public static function resumenDiario($fecha): Collection
{
    $fecha = $fecha instanceof Carbon ? $fecha->toDateString() : $fecha;

    // Obtenemos a TODOS los usuarios activos
    $usuarios = User::orderBy('name')->get();

    // Obtenemos todas las asistencias del día (si existen)
    $asistencias = static::query()
        ->with('user')
        ->whereDate('registrado_a', $fecha)
        ->orWhereDate('salida_a', $fecha)
        ->orderBy('registrado_a')
        ->get()
        ->groupBy('user_id');

    return $usuarios->map(function ($user) use ($asistencias, $fecha) {

        $items = $asistencias->get($user->id, collect());

        // Datos diarios
        $ingreso = $items->whereNotNull('registrado_a')->first();
        $salida  = $items->whereNotNull('salida_a')->first();

        $marcoIngreso = (bool) $ingreso;
        $marcoSalida  = (bool) $salida;

        // Lógica de estado
        if (!$marcoIngreso && !$marcoSalida) {
            $obs = 'Sin marcaciones';
        } elseif ($marcoIngreso && !$marcoSalida) {
            $obs = 'Falta salida (llamada de atención)';
        } elseif (!$marcoIngreso && $marcoSalida) {
            $obs = 'Falta ingreso (llamada de atención)';
        } else {
            $obs = 'OK';
        }

        return [
            'user_id'        => $user->id,
            'nombre'         => $user->name,
            'fecha'          => $fecha,
            'primer_ingreso' => $ingreso?->registrado_a?->format('H:i'),
            'ultima_salida'  => $salida?->salida_a?->format('H:i'),
            'observacion'    => $obs,
        ];
    });
}



}
