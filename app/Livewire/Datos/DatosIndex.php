<?php

namespace App\Livewire\Datos;

use App\Models\Datos;
use Livewire\Component;

class DatosIndex extends Component
{
    public function render()

    {
        $datos = Datos::get();

        return view('livewire.datos.datos-index',compact('datos'));
    }
    public function delete($id)
    {
        $datos= Datos::find($id);
        $datos->delete();
        session()->flash("success", "informacion eliminada");
    }
}
