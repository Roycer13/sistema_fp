<?php

namespace App\Livewire\Cotro;

use App\Models\CursoOtro;
use Livewire\Component;

class CotroShow extends Component
{
    public CursoOtro $curso;

    public function mount(int $id)
    {
        $this->curso = CursoOtro::findOrFail($id);
    }

    public function render()
    {
        return view('livewire.cotro.cotro-show', [
            'curso' => $this->curso
        ]);
    }
}
