<?php

namespace App\Livewire\Eventos;

use App\Models\Eventos;
use Livewire\Component;

class EventosIndex extends Component
{
    public function render()
    {
        $eventos = Eventos::get();

        return view('livewire.eventos.eventos-index', compact('eventos'));
    }
    public function delete($id)
    {
        $eventos= Eventos::find($id);
        $eventos->delete();
        session()->flash("success", "evento eliminado");
    }
}
