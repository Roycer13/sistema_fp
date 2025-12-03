<?php

namespace App\Livewire\Huellas;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Huellas;

class RegistrosIndex extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    public function render()
    {
        // Cargar todas las huellas registradas
        $huellas = Huellas::with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        // Accesos recientes (si quieres dejarlo en este componente)
        $accesos = Huellas::with('user')
            ->whereNotNull('ultimo_acceso')
            ->orderBy('ultimo_acceso', 'desc')
            ->paginate(10);

        return view('livewire.huellas.registros-index', [
            'huellas' => $huellas,
            'accesos' => $accesos,
        ]);
    }

    // Autorizar huella
    public function authorizeFingerprint($id)
    {
        $huella = Huellas::findOrFail($id);

        $huella->authorized = true;
        $huella->save();

        session()->flash('success', 'Huella autorizada.');
    }
}
