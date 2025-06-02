<?php

namespace App\Livewire\Finansas;

use App\Models\Finansas;
use Livewire\Component;

class FinansasIndex extends Component
{
    public function render()
    {
        $finansas = Finansas::get();

        return view('livewire.finansas.finansas-index',compact('finansas'));
    }
    public function delete($id)
    {
        $finansa= Finansas::find($id);
        $finansa->delete();
        session()->flash("success", "informacion eliminada");
    }
}
