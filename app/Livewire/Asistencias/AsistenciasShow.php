<?php

namespace App\Livewire\Asistencias;

use Livewire\Component;
use App\Models\Asistencias;
use App\Models\User;
use Illuminate\Support\Carbon;

class AsistenciasShow extends Component
{
    public $user;
    public $eventos = [];

   public function mount($id)
{
    $this->user = User::findOrFail($id);
    $this->cargarEventos(date('Y-m-01'));
}


public function cargarEventos($fechaBase)
{
    $inicio = Carbon::parse($fechaBase)->startOfMonth();
    $fin    = Carbon::parse($fechaBase)->endOfMonth();

    $asistencias = Asistencias::where('user_id', $this->user->id)
        ->where(function ($q) use ($inicio, $fin) {
            $q->whereBetween('registrado_a', [$inicio, $fin])
              ->orWhereBetween('salida_a', [$inicio, $fin]);
        })
        ->get();

    $this->eventos = $asistencias->map(function ($a) {

        $fecha = $a->registrado_a?->toDateString()
               ?? $a->salida_a?->toDateString();

        $titulo  = '';
        $clase   = '';

        if ($a->registrado_a && $a->salida_a) {
            $titulo = 'Ingreso: ' . $a->registrado_a->format('H:i') .
                      ' — Salida: ' . $a->salida_a->format('H:i');
            $clase  = 'estado-completo';   // verde
        }
        elseif ($a->registrado_a && !$a->salida_a) {
            $titulo = 'Ingreso: ' . $a->registrado_a->format('H:i') . ' — Falta salida';
            $clase  = 'estado-falta-salida'; // amarillo
        }
        elseif (!$a->registrado_a && $a->salida_a) {
            $titulo = 'Salida: ' . $a->salida_a->format('H:i') . ' — Falta ingreso';
            $clase  = 'estado-falta-ingreso'; // naranja
        }
        else {
            $titulo = 'Sin marcaciones';
            $clase  = 'estado-sin-marcaciones'; // rojo
        }

        return [
            'title'     => $titulo,
            'start'     => $fecha,
            'allDay'    => true,
            'className' => [$clase],
        ];
    });

    $this->dispatch('actualizar-calendario', [
        'eventos' => $this->eventos
    ]);
}



    public function actualizarMes($fecha)
    {
        $this->cargarEventos($fecha);
    }

    public function render()
    {
        return view('livewire.asistencias.asistencias-show');
    }
}
