<?php

namespace App\Livewire\Huellas;

use App\Models\Huellas;
use App\Models\User;
use Livewire\Component;

class HuellasEdit extends Component
{
    public Huellas $huella;
    public $users;

    public $selectedUserId;
    public $isAuthorized;

    // Livewire inyecta automáticamente el modelo Huellas gracias al route-model binding
    public function mount(Huellas $huella)
    {
        $this->huella = $huella;
        $this->users = User::orderBy('name')->get();

        // Precargar los valores del formulario con los datos actuales de la huella
        $this->selectedUserId = $this->huella->user_id;
        $this->isAuthorized = $this->huella->authorized;
    }

    public function updateHuella()
    {
        $this->validate([
            // selectedUserId puede ser nulo, si queremos desasignar la huella
            'selectedUserId' => 'nullable|exists:users,id',
            'isAuthorized' => 'required|boolean',
        ]);

        $this->huella->update([
            'user_id' => $this->selectedUserId,
            'authorized' => $this->isAuthorized,
        ]);

        session()->flash('message', 'Huella actualizada correctamente.');

        return redirect()->route('huellas.index');
    }

    public function render()
    {
        return view('livewire.huellas.huellas-edit');
    }
}
