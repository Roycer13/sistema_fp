<?php

namespace App\Livewire\Familiares;

use App\Models\Familiares;
use Livewire\Component;

class FamiliaresIndex extends Component
{
    public function render()
    {
        $familiares = Familiares::get();

        return view('livewire.familiares.familiares-index',compact('familiares'));
    }
    public function delete($id)
    {
        $familiares= Familiares::find($id);
        $familiares->delete();
        session()->flash("success", "documentacion eliminada");
    }
}
