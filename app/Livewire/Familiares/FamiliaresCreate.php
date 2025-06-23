<?php

namespace App\Livewire\Familiares;

use App\Models\Familiares;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class FamiliaresCreate extends Component
{
    public $nom_par,$dir_par,$nom_hij,$nom_hij1,$nom_hij2,
    $nom_pad,$nom_mad,$dir_pad;

public function guardar() {
    $this->validate([
    "dir_pad"=>"required"
    ]);
    $familiares= Familiares::create([
    "nom_par"=>$this->nom_par, //segundo nombre es la variable a la que se le asigna el valor
    "dir_par"=>$this->dir_par,
    "nom_hij"=>$this->nom_hij,
    "nom_hij1"=>$this->nom_hij1,
    "nom_hij2"=>$this->nom_hij2,
    "nom_pad"=>$this->nom_pad,
    "nom_mad"=>$this->nom_mad,
    "dir_pad"=>$this->dir_pad,
    'user_id' => Auth::id(),
    ]);
    return to_route("familiares.index")->with("success","la informacion se ha añadido");
}

    public function render()
    {
        $query = Familiares::query();

    if (!Auth::user()->hasRole('admin')) {
        $query->where('user_id', Auth::id());
    }

    $finansas = $query->get();
        return view('livewire.familiares.familiares-create');
    }

}
