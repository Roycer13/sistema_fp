<?php

namespace App\Livewire\Familiares;

use App\Models\Familiares;
use App\Models\Hijos;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class FamiliaresCreate extends Component
{
    public $nom_par, $dir_par, $nom_pad, $nom_mad, $dir_pad;
    public $hijos = [
        ['nombre' => '', 'fecha_nacimiento' => ''],
        ['nombre' => '', 'fecha_nacimiento' => '']
    ];

    public function guardar()
    {
        $this->validate([
            "nom_par" => "nullable|string",
            "dir_par" => "nullable|string",
            "nom_pad" => "nullable|string",
            "nom_mad" => "nullable|string",
            "dir_pad" => "nullable|string",
            "hijos.*.nombre" => "required_with:hijos.*.fecha_nacimiento|string|nullable",
            "hijos.*.fecha_nacimiento" => "required_with:hijos.*.nombre|date|nullable",
        ]);

        // Crear el registro del familiar
        $familiares = Familiares::create([
            "nom_par" => $this->nom_par,
            "dir_par" => $this->dir_par,
            "nom_pad" => $this->nom_pad,
            "nom_mad" => $this->nom_mad,
            "dir_pad" => $this->dir_pad,
            'user_id' => Auth::id(),
        ]);

        // Crear hijos asociados a este familiar
        $rows = collect($this->hijos)
            ->filter(fn($h) => !empty($h['nombre']) && !empty($h['fecha_nacimiento']))
            ->map(fn($h) => [
                'nombre' => $h['nombre'],
                'fecha_nacimiento' => $h['fecha_nacimiento'],
                'id_familiares' => $familiares->id,
            ])
            ->values()
            ->all();

        if (!empty($rows)) {
            Hijos::insert($rows); // Insertar varios hijos al mismo tiempo
        }

        session()->flash('success', 'Información familiar guardada exitosamente.');
        return redirect()->route('familiares.index');
    }

    public function render()
    {
        return view('livewire.familiares.familiares-create');
    }
}
