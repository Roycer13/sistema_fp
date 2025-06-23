<?php

namespace App\Livewire\Datos;

use App\Models\Datos;
use Livewire\Component;

class DatosShow extends Component
{
    public $datos;
    public function mount($id){
        $this->datos =Datos::find($id);
    }
    public function render()
    {
        return view('livewire.datos.datos-show');
    }
}
