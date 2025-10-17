<?php

namespace App\Livewire\Familiares;

use App\Models\Familiares;
use Livewire\Component;

class FamiliaresShow extends Component
{
    public $familiares;
    public function mount($id){
        $this->familiares =Familiares::find($id);
        if (!$this->familiares) {
        abort(404, 'Registro no encontrado');}
    }

    public function render()
    {
        return view('livewire.familiares.familiares-show');
    }
}
