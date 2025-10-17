<?php

namespace App\Livewire\Documentos;

use App\Models\Documentos;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class DocumentosIndex extends Component
{
    public function render()
    {
        // Inicializamos la consulta de Documentos
        $query = Documentos::query();

        // Filtrar si el usuario no es admin
        if (!Auth::user()->hasRole('admin')) {
            // Si no es admin, solo obtener los documentos del usuario autenticado
            $query->where('user_id', Auth::id());
        }

        // Cargar los documentos con la relación 'user' (para obtener el nombre del usuario)
        $documentos = $query->with('user')->get();

        // Pasar los datos a la vista
        return view('livewire.documentos.documentos-index', compact('documentos'));

    }
    public function delete($id)
    {
        $documentos= Documentos::find($id);
        $documentos->delete();
        session()->flash("success", "documentacion eliminada");
    }
}
