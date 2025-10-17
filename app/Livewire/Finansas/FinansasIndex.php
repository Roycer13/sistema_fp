<?php

namespace App\Livewire\Finansas;

use App\Models\Finansas;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class FinansasIndex extends Component
{
    public function render()
    {
        $query = Finansas::with('user');

    // 2. Aplica el filtro para usuarios no administradores
    if (!Auth::user()->hasRole('admin')) {
        $query->where('user_id', Auth::id());
    }

    // 3. Ejecuta la consulta
    $finansas = $query->get();

    return view('livewire.finansas.finansas-index', compact('finansas'));
    }
    public function delete($id)
    {
        $finansa= Finansas::find($id);
        $finansa->delete();
        session()->flash("success", "informacion eliminada");
    }
}
