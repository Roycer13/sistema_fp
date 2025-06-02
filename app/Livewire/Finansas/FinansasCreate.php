<?php

namespace App\Livewire\Finansas;

use App\Models\Finansas;
use Livewire\Component;

class FinansasCreate extends Component
{
    public $institucion,$cuenta;
    public function render()
    {
        return view('livewire.finansas.finansas-create');
    }
    public function guardar() {
    $this->validate([
    "institucion"=>"required",
    "cuenta"=>"required",
    ]);
    $documento= Finansas::create([
    "institucion"=>$this->institucion, 
    "cuenta"=>$this->cuenta,
    ]);
    return to_route("finansas.index")->with("success","nueva informacion ha sido añadido");
}

}
