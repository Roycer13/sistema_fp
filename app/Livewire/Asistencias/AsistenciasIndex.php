<?php

namespace App\Livewire\Asistencias;

use App\Models\Asistencias;
use Livewire\Component;

class AsistenciasIndex extends Component
{
    public function render()
    {
        $asistencias = Asistencias::get();
        return view('livewire.asistencias.asistencias-index', compact('asistencias'));
    }
    public function delete($id)
    {
        $asistencias= Asistencias::find($id);
        $asistencias->delete();
        session()->flash("success", "asistencia eliminado");
    }
}
