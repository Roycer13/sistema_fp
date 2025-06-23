<?php

namespace App\Livewire\Familiares;

use App\Models\Familiares;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class FamiliaresEdit extends Component
{
    public $familiar, $nom_par,$dir_par,$nom_hij,$nom_hij1,$nom_hij2,
    $nom_pad,$nom_mad,$dir_pad;

    public function mount($id){
        $finansa = Familiares::findOrFail($id);

    if (!Auth::user()->hasRole('admin') && $finansa->user_id !== Auth::id()) {
        abort(403, 'No tienes permiso para ver esta información');
    }
        $this-> familiar = Familiares::find($id);
        $this-> nom_par= $this->familiar->nom_par;
        $this-> dir_par= $this->familiar->dir_par;
        $this-> nom_hij= $this->familiar->nom_hij;
        $this-> nom_hij1= $this->familiar->nom_hij1;
        $this-> nom_hij2= $this->familiar->nom_hij2;
        $this-> nom_pad= $this->familiar->nom_pad;
        $this-> nom_mad= $this->familiar->nom_mad;
        $this-> dir_pad= $this->familiar->dir_pad;
    }
    public function guardar() {
    $this->validate([
    "dir_pad"=>"required"
    ]);
        $this->familiar->nom_par=$this->nom_par;
        $this->familiar->dir_par=$this->dir_par;
        $this->familiar->nom_hij=$this->nom_hij;
        $this->familiar->nom_hij1=$this->nom_hij1;
        $this->familiar->nom_hij2=$this->nom_hij2;
        $this->familiar->nom_pad=$this->nom_pad;
        $this->familiar->nom_mad=$this->nom_mad;
        $this->familiar->dir_pad=$this->dir_pad;
        $this->familiar->save();
        return to_route("familiares.index")->with("success","tu informacion ha sido modificado");
    }
    public function render()
    {
        return view('livewire.familiares.familiares-edit');
    }
}
