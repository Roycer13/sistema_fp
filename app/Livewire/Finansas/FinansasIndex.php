<?php

namespace App\Livewire\Finansas;

use App\Models\Finansas;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class FinansasIndex extends Component
{
    public function render()
    {
        $finansas = Finansas::get();
        $query = Finansas::query();

    if (!Auth::user()->hasRole('admin')) {
        $query->where('user_id', Auth::id());
    }

    $finansas = $query->get();

        return view('livewire.finansas.finansas-index',compact('finansas'));
    }
    public function delete($id)
    {
        $finansa= Finansas::find($id);
        $finansa->delete();
        session()->flash("success", "informacion eliminada");
    }
}
