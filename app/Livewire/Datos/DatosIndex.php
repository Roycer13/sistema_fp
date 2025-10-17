<?php

namespace App\Livewire\Datos;

use App\Models\Datos;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class DatosIndex extends Component
{
    use WithPagination;

    // 1. Propiedades para el estado del filtro y orden
    public $filtroCarnetMil = '';
    public $ordenarPor = 'apellido_pat'; // Columna por defecto para ordenar
    public $direccionOrden = 'asc'; // Dirección por defecto

public function render()
    {
        // 1. Iniciar la consulta de forma eficiente
        $query = Datos::query();

        // 2. Aplicar la lógica de autenticación PRIMERO
        // Si el usuario no es 'admin', solo verá sus propios datos.
        if (!Auth::user()->hasRole('admin')) {
            $query->where('user_id', Auth::id());
        }

        // 3. Aplicar el filtrado específico por los primeros dígitos del carnet militar
        $query->when($this->filtroCarnetMil, function ($q) {
            // La consulta busca registros donde 'carnet_mil' COMIENCE CON el texto del filtro
            $q->where('carnet_mil', 'like', $this->filtroCarnetMil . '%');
        });

        // 4. Aplicar el ordenamiento inteligente
        $query->when($this->ordenarPor === 'carnet_mil', function ($q) {
            // Ordenamiento especial para 'carnet_mil' que agrupa los nulos al final
            $q->orderByRaw('carnet_mil IS NULL ASC, carnet_mil ' . $this->direccionOrden);
        }, function ($q) {
            // Ordenamiento normal para las demás columnas
            $q->orderBy($this->ordenarPor, $this->direccionOrden);
        });

        // 5. Paginar los resultados
        $datos = $query->paginate(10); // Usamos paginate() en lugar de get()

        return view('livewire.datos.datos-index', compact('datos'));
    }

    // 6. Método para manejar el clic en las cabeceras de la tabla
    public function ordenar($columna)
    {
        if ($this->ordenarPor === $columna) {
            $this->direccionOrden = $this->direccionOrden === 'asc' ? 'desc' : 'asc';
        } else {
            $this->ordenarPor = $columna;
            $this->direccionOrden = 'asc';
        }
    }

    // 7. Método para resetear la paginación al filtrar
    public function updatedFiltroCarnetMil()
    {
        $this->resetPage();
    }

    public function delete($id)
    {
        // Se puede añadir una capa de autorización aquí si es necesario
        // Por ejemplo: abort_if(!auth()->user()->can('datos.borrar'), 403);
        $datos = Datos::find($id);
        if ($datos) {
            $datos->delete();
            session()->flash("success", "Información eliminada correctamente.");
        }
    }
}
