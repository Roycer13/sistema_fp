<?php

namespace App\Livewire\Familiares;

use App\Models\Familiares;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class FamiliaresIndex extends Component
{
    public function render()
    {
        $familiares = Familiares::get();
        $query = Familiares::query();

    if (!Auth::user()->hasRole('admin')) {
        $query->where('user_id', Auth::id());
    }

    $familiares = $query->get();

        return view('livewire.familiares.familiares-index',compact('familiares'));
    }
    public function delete($id)
    {
        $familiares= Familiares::find($id);
        $familiares->delete();
        session()->flash("success", "documentacion eliminada");
    }
}
