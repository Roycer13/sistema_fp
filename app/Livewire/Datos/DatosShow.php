<?php

namespace App\Livewire\Datos;

use App\Models\Datos;
use Livewire\Component;

class DatosShow extends Component
{
    public $datos;
    public function mount($id){
        $this->datos =Datos::find($id);
        if (!$this->datos) {
        abort(404, 'Registro no encontrado');}
    }

    public function render()
    {

        return view('livewire.datos.datos-show', [
        'datos' => $this->datos
    ]);
    }
}
