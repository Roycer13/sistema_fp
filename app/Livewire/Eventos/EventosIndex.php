<?php

namespace App\Livewire\Eventos;

use App\Models\Eventos;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class EventosIndex extends Component
{
    public function render()
    {
         $user = Auth::user();
        $eventos = $user->eventos()->get() ?? collect();
        $asistencias = $user->asistencias()->get() ?? collect();

        $eventos = Eventos::get();
        $query = Eventos::query();

    if (!Auth::user()->hasRole('admin')) {
        $query->where('user_id', Auth::id());
    }

    $eventos = $query->get();

        return view('livewire.eventos.eventos-index', compact('eventos'));
    }
    public function delete($id)
    {
        $eventos= Eventos::find($id);
        $eventos->delete();
        session()->flash("success", "evento eliminado");
    }
}
