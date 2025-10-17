<?php

namespace App\Livewire\Finansas;

use App\Models\Finansas;
use Livewire\Component;

class FinansasShow extends Component
{
    public $finansa;
    public function mount($id){
        $this->finansa =Finansas::find($id);
        if (!$this->finansa) {
        abort(404, 'Registro no encontrado');}
    }

    public function render()
    {
        return view('livewire.finansas.finansas-show');
    }
}
