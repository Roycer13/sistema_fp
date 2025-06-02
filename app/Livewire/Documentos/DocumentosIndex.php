<?php

namespace App\Livewire\Documentos;

use App\Models\Documentos;
use Livewire\Component;

class DocumentosIndex extends Component
{
    public function render()
    {
        $documentos = Documentos::get();

        return view('livewire.documentos.documentos-index', compact('documentos'));
        
    }
    public function delete($id)
    {
        $documentos= Documentos::find($id);
        $documentos->delete();
        session()->flash("success", "documentacion eliminada");
    }
}
