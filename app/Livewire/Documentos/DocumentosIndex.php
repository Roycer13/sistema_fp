<?php

namespace App\Livewire\Documentos;

use App\Models\Documentos;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class DocumentosIndex extends Component
{
    public function render()
    {
        $documentos = Documentos::get();
        $query = Documentos::query();

    if (!Auth::user()->hasRole('admin')) {
        $query->where('user_id', Auth::id());
    }

    $documentos = $query->get();

        return view('livewire.documentos.documentos-index', compact('documentos'));

    }
    public function delete($id)
    {
        $documentos= Documentos::find($id);
        $documentos->delete();
        session()->flash("success", "documentacion eliminada");
    }
}
