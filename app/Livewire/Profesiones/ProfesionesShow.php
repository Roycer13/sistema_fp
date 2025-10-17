<?php

namespace App\Livewire\Profesiones;

use App\Models\Profesiones;
use Livewire\Component;

class ProfesionesShow extends Component
{
    public $profesion;
    public function mount($id){
        $this->profesion =Profesiones::find($id);
        if (!$this->profesion) {
        abort(404, 'Registro no encontrado');}
    }

    public function render()
    {
        return view('livewire.profesiones.profesiones-show');
    }
}
