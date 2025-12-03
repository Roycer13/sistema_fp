<?php

namespace App\Livewire\Asistencias;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Datos;
use App\Models\Asistencias;
use Illuminate\Support\Facades\Auth;

class AsistenciasIndex extends Component
{
    use WithPagination;

    public $filtro = '';
    public $ordenarPor = 'asistencias.id';
    public $direccionOrden = 'desc';

    public $fechaHoy;

    public function mount()
    {
        $this->fechaHoy = now()->toDateString();
    }

    public function ordenar($columna)
    {
        if ($this->ordenarPor === $columna) {
            $this->direccionOrden = $this->direccionOrden === 'asc' ? 'desc' : 'asc';
        } else {
            $this->ordenarPor = $columna;
            $this->direccionOrden = 'asc';
        }
    }

    public function render()
    {
        $query = Datos::query()
            ->join('users', 'datos.user_id', '=', 'users.id')
            ->leftJoin('asistencias', function ($join) {
                $join->on('asistencias.user_id', '=', 'datos.user_id')
                     ->whereDate('asistencias.registrado_a', '=', $this->fechaHoy);
            });

        /** FILTRO SOLO POR APELLIDO O user_id */
        if ($this->filtro !== '') {
            $query->where(function ($q) {
                $q->where('datos.apellido_pat', 'LIKE', "%{$this->filtro}%")
                  ->orWhere('datos.user_id', $this->filtro);
            });
        }

        /** ORDENAR POR ID DE ASISTENCIAS */
        $query->orderBy($this->ordenarPor, $this->direccionOrden);

        $datos = $query->select('datos.*', 'asistencias.registrado_a', 'asistencias.salida_a')
                       ->paginate(10);

        return view('livewire.asistencias.asistencias-index', compact('datos'));
    }
}
