<?php

namespace App\Livewire\Caero;

use App\Models\CursoAero;
use Livewire\Component;

class CaeroShow extends Component
{
    public CursoAero $curso;

    public function mount(int $id)
    {
        $this->curso = CursoAero::findOrFail($id);
    }

    public function render()
    {
        return view('livewire.cursos_aero.cursos_aero-show', [
            'curso' => $this->curso
        ]);
    }
}
