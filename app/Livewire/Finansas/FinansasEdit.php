<?php

namespace App\Livewire\Finansas;

use App\Models\Finansas;
use Livewire\Component;

class FinansasEdit extends Component
{
    public $institucion,$cuenta,$finansas;
    
    public function render()
    {
        return view('livewire.finansas.finansas-edit');
    }
    public function mount($id){
        $this-> finansas = Finansas::find($id);
        $this-> institucion= $this->finansas->institucion;
        $this-> cuenta= $this->finansas->cuenta;

    }
    public function guardar() {
    $this->validate([
    "institucion"=>"required",//segundo name hace referencia a el seeder
    "cuenta"=>"required",
    ]);
    $this->finansas->institucion=$this->institucion;
    $this->finansas->cuenta=$this->cuenta;
    $this->finansas->save();

    return to_route("finansas.index")->with("success","la informacion ha sido modificado");
    }
}
