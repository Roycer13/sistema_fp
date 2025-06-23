<?php

namespace App\Livewire\Datos;

use App\Models\Datos;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class DatosIndex extends Component
{
    public function render(){
    $datos = Datos::get();
    $query = Datos::query();

    if (!Auth::user()->hasRole('admin')) {
        $query->where('user_id', Auth::id());
    }

    $datos = $query->get();

        return view('livewire.datos.datos-index',compact('datos'));
    }
    public function delete($id)
    {
        $datos= Datos::find($id);
        $datos->delete();
        session()->flash("success", "informacion eliminada");
    }
}
