<?php

namespace App\Livewire\Asistencias;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Datos;
use Illuminate\Support\Facades\Auth;

class AsistenciasIndex extends Component
{
    use WithPagination;

    public $filtro = '';
    public $ordenarPor = 'asistencias.id';   // alias de la tabla join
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
        // Base: DATOS, porque la vista pinta la info personal + foto
        $query = Datos::query()
            ->join('users', 'datos.user_id', '=', 'users.id')
            ->leftJoin('asistencias', function ($join) {
                $join->on('asistencias.user_id', '=', 'datos.user_id')
                     ->whereDate('asistencias.registrado_a', '=', $this->fechaHoy);
            });

        // 🔒 Limitar por rol como en Finansas:
        // Si NO es admin, solo ve sus propias asistencias
        if (!Auth::user()->hasRole('admin')) {
            $query->where('datos.user_id', Auth::id());
        }

        // 🔍 Filtro: apellido, nombre o ID (como dice el placeholder de la vista)
        if ($this->filtro !== '') {
            $filtro = $this->filtro;
            $query->where(function ($q) use ($filtro) {
                $q->where('datos.apellido_pat', 'LIKE', "%{$filtro}%")
                  ->orWhere('datos.apellido_mat', 'LIKE', "%{$filtro}%")
                  ->orWhere('datos.nombres', 'LIKE', "%{$filtro}%")
                  ->orWhere('datos.user_id', $filtro);
            });
        }

        // 📌 Normalizamos la columna de orden
        $columnaOrden = $this->ordenarPor;

        if ($columnaOrden === 'apellido_pat') {
            $columnaOrden = 'datos.apellido_pat';
        } elseif ($columnaOrden === 'asistencias.id') {
            $columnaOrden = 'asistencias.id';
        } else {
            // Fallback seguro
            $columnaOrden = 'asistencias.id';
        }

        $query->orderBy($columnaOrden, $this->direccionOrden);

        // Seleccionamos lo que la vista usa: datos.* + las dos horas de asistencia
        $datos = $query->select(
                'datos.*',
                'asistencias.registrado_a',
                'asistencias.salida_a'
            )
            ->paginate(10);

        return view('livewire.asistencias.asistencias-index', compact('datos'));
    }
}
