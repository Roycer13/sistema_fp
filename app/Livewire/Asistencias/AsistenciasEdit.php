<?php

namespace App\Livewire\Asistencias;

use Livewire\Component;
use App\Models\Asistencias;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class AsistenciasEdit extends Component
{
    public $asistencia;
    public $fecha;
    public $hora_ingreso;
    public $hora_salida;

    public function mount($id)
    {
        $registro = Asistencias::with('user')->findOrFail($id);

        if (!Auth::user()->hasRole('admin') && $registro->user_id !== Auth::id()) {
            abort(403);
        }

        $this->asistencia = $registro;

        $this->fecha        = $registro->registrado_a?->toDateString() ?? now()->toDateString();
        $this->hora_ingreso = $registro->registrado_a?->format('H:i') ?? null;
        $this->hora_salida  = $registro->salida_a?->format('H:i') ?? null;
    }

    public function update()
    {
        $this->validate([
            'fecha'        => 'required|date',
            'hora_ingreso' => 'nullable',
            'hora_salida'  => 'nullable',
        ]);

        $this->asistencia->registrado_a = $this->hora_ingreso
            ? Carbon::parse($this->fecha.' '.$this->hora_ingreso)
            : null;

        $this->asistencia->salida_a = $this->hora_salida
            ? Carbon::parse($this->fecha.' '.$this->hora_salida)
            : null;
        $tipo = $this->calcularTipo($this->registrado_a, $this->salida_a);


        $this->asistencia->save([
        'registrado_a' => $this->registrado_a,
        'salida_a'     => $this->salida_a,
        'observacion'  => $this->observacion,
        'tipo'         => $tipo,             // 👈 evitar null también aquí
    ]);

        return redirect()->route('asistencias.index')
            ->with('success', 'Asistencia actualizada correctamente.');
    }

    public function render()
    {
        return view('livewire.asistencias.asistencias-edit');
    }
}
