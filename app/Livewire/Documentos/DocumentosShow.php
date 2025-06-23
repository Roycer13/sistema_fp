<?php

namespace App\Livewire\Documentos;

use App\Models\Documentos;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class DocumentosShow extends Component
{   public $documento;
    public function mount($id){
        $this->documento =Documentos::find($id);


    }
    public function render()
    {
        $documento = Documentos::get();
        $query = Documentos::query();

    if (!Auth::user()->hasRole('admin')) {
        $query->where('user_id', Auth::id());
    }

    $documento = $query->get();
        return view('livewire.documentos.documentos-show');
    }
}
