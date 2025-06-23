<?php

namespace App\Livewire\Asistencias;

use App\Models\Asistencias;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class AsistenciasIndex extends Component
{
     public $mes;
    public $anio;

    public function mount()
    {
        $this->mes = now()->month;
        $this->anio = now()->year;
    }

    public function render()
    {
        $user = Auth::user();

        // Obtener asistencias y eventos del mes
        $asistencias = $user->asistencias()
            ->whereMonth('fecha_asistencia', $this->mes)
            ->whereYear('fecha_asistencia', $this->anio)
            ->pluck('fecha_asistencia')
            ->map(fn($f) => Carbon::parse($f)->toDateString());

        $eventos = $user->eventos()
            ->whereMonth('fecha_inicio', '<=', $this->mes)
            ->whereYear('fecha_inicio', '<=', $this->anio)
            ->get();

        // Construir el periodo del mes
        $inicio = Carbon::create($this->anio, $this->mes, 1);
        $fin = $inicio->copy()->endOfMonth();
        $periodo = CarbonPeriod::create($inicio, $fin);

        $calendario = [];

        foreach ($periodo as $dia) {
            $fecha = $dia->toDateString();
            $estado = 'Falta';

            if ($dia->isWeekend()) {
                $estado = 'Fin de semana';
            } elseif ($asistencias->contains($fecha)) {
                $estado = 'Presente';
            } else {
                foreach ($eventos as $evento) {
                    if ($fecha >= $evento->fecha_inicio && $fecha <= $evento->fecha_fin) {
                        $estado = ucfirst($evento->tipo);
                        break;
                    }
                }
            }

            $calendario[] = [
                'fecha' => $fecha,
                'dia' => $dia->format('d'),
                'estado' => $estado,
            ];
        }
$eventosCalendario = $eventos->concat($asistencias);
return view('livewire.asistencias.asistencias-index', [
    'eventos' => $eventosCalendario,
]);
    
    }
    
    public function delete($id)
    {
        $asistencias= Asistencias::find($id);
        $asistencias->delete();
        session()->flash("success", "asistencia eliminado");
    }
}
