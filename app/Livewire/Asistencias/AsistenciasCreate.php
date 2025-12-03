<?php

namespace App\Livewire\Asistencias;

use Livewire\Component;
use App\Models\User;
use App\Models\Asistencias;
use Illuminate\Support\Carbon;

class AsistenciasCreate extends Component
{
    public $user_id;
    public $fecha;
    public $tipo;
    public $hora_ingreso;
    public $hora_salida;

    public function mount()
    {
        $this->fecha = now()->toDateString();
    }

    public function guardar()
{
    $this->validate([
        'user_id'      => 'required|integer|exists:users,id',
        'fecha'        => 'required|date',
        'hora_ingreso' => 'nullable',
        'hora_salida'  => 'nullable',
    ]);

    // Generamos las fechas completas
    $registrado_a = $this->hora_ingreso
        ? Carbon::parse("{$this->fecha} {$this->hora_ingreso}")
        : null;

    $salida_a = $this->hora_salida
        ? Carbon::parse("{$this->fecha} {$this->hora_salida}")
        : null;

    // Calcular tipo basado en ingreso/salida
    $tipo = $this->calcularTipo(
    $this->hora_ingreso,
    $this->hora_salida
);
    // Buscamos asistencia existente
    $registro = Asistencias::where('user_id', $this->user_id)
                ->whereDate('registrado_a', $this->fecha)
                ->first();

    if ($registro) {

        $registro->update([
            'registrado_a' => $registrado_a,
            'salida_a'     => $salida_a,
            'tipo'         => $tipo,
            'punto_acceso' => 'Manual',
        ]);

    } else {

        Asistencias::create([
            'user_id'      => $this->user_id,
            'registrado_a' => $registrado_a,
            'salida_a'     => $salida_a,
            'tipo'         => $tipo,
            'punto_acceso' => 'Manual'
        ]);
    }

    return redirect()->route('asistencias.index')
        ->with('success', 'Asistencia registrada correctamente.');
}


    protected function calcularTipo($registrado_a, $salida_a): string
{
    // Si hay ambos horarios, marcar ingreso (valor permitido)
    if ($registrado_a && $salida_a) {
        return 'ingreso';
    }

    // Solo ingreso
    if ($registrado_a && !$salida_a) {
        return 'ingreso';
    }

    // Solo salida
    if (!$registrado_a && $salida_a) {
        return 'salida';
    }

    // Si no marcó nada → por defecto guardamos "ingreso"
    return 'ingreso';
}

    public function render()
    {
        $usuarios = User::orderBy('name')->get();
        return view('livewire.asistencias.asistencias-create', compact('usuarios'));
    }
}
