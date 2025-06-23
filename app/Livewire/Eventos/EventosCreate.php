<?php

namespace App\Livewire\Eventos;

use App\Models\Eventos;
use Livewire\Component;

class EventosCreate extends Component
{

    public function render()
    {
        $eventos = Eventos::get();


        return view('livewire.eventos.eventos-create');
    }
}
