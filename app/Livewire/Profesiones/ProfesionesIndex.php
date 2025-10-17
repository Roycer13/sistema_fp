<?php

namespace App\Livewire\Profesiones;

use App\Models\Profesiones;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ProfesionesIndex extends Component
{
    public function render()
    {

        $profesiones = Profesiones::get();
        $query = Profesiones::query();

    if (!Auth::user()->hasRole('admin')) {
        $query->where('user_id', Auth::id());
    }
   $profesiones = $query->with('user')->get();


        return view('livewire.profesiones.profesiones-index',compact('profesiones'));
    }
    public function delete($id)
    {
        $profesiones= Profesiones::find($id);
        $profesiones->delete();
        session()->flash("success", "informacion eliminada");
    }
}
