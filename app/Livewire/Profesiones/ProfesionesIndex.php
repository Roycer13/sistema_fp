<?php

namespace App\Livewire\Profesiones;

use App\Models\Profesiones;
use Livewire\Component;

class ProfesionesIndex extends Component
{
    public function render()
    {
        $profesiones = Profesiones::get();

        return view('livewire.profesiones.profesiones-index',compact('profesiones'));
    }
    public function delete($id)
    {
        $profesiones= Profesiones::find($id);
        $profesiones->delete();
        session()->flash("success", "informacion eliminada");
    }
}
