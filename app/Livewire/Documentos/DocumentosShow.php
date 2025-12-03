<?php

namespace App\Livewire\Documentos;

use App\Models\Documentos;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class DocumentosShow extends Component
{
    public $documento; // Esta variable pública se pasa automáticamente a la vista

    public function mount($id)
    {
        // Buscamos el documento por ID
        $doc = Documentos::find($id);

        // Verificación de seguridad (Opcional pero recomendada):
        // Si no es admin y el documento no le pertenece, abortamos.
        if (!Auth::user()->hasRole('admin') && $doc->user_id !== Auth::id()) {
            abort(403, 'No tienes permiso para ver este documento.');
        }

        $this->documento = $doc;
    }

    public function render()
    {
        // NO SOBRESCRIBAS $this->documento AQUÍ.
        // Livewire ya pasa las propiedades públicas ($this->documento) a la vista automáticamente.

        return view('livewire.documentos.documentos-show');
    }
}
