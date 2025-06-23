<?php

namespace App\Livewire\Huellas;

use App\Models\Huellas;
use App\Models\Registros;
use Livewire\Component;
use Livewire\WithPagination;

class RegistrosIndex extends Component
{
    use WithPagination;
    public $huellas;

    public function mount()
    {
        $this->huellas = Huellas::with('user')->get();
    }

    public function authorizeFingerprint($id)
    {
        $huella = Huellas::findOrFail($id);
        $huella->authorized = true;
        $huella->save();
        $this->huellas = Huellas::all();
    }

    public function render()
    {

        $accesos = Huellas::with('user')
                ->whereNotNull('ultimo_acceso')
                ->orderBy('ultimo_acceso', 'desc')
                ->paginate(10);

    return view('livewire.huellas.registros-index', compact('accesos'));
    }
}
