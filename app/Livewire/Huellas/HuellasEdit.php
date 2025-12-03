<?php

namespace App\Livewire\Huellas;

use Livewire\Component;
use App\Models\Huellas;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class HuellasEdit extends Component
{
    public $huella;
    public $user_id;
    public $finger_label;
    public $template_quality;
    public $authorized;

    public function mount($id)
{
    $huella = Huellas::findOrFail($id);

    // Permisos
    /*if (!Auth::user()->hasRole('admin') && $huella->user_id !== Auth::id()) {
        abort(403, 'No tienes permiso para ver esta información');
    }*/


    $this->huella = $huella;

    $this->user_id          = $huella->user_id;
    $this->finger_label     = $huella->finger_label;
    $this->template_quality = $huella->template_quality;
    $this->authorized       = $huella->authorized;
}


    public function update()
    {
        $this->validate([
            'user_id' => 'nullable|integer|exists:users,id',
            'finger_label' => 'nullable|string|max:100',
            'template_quality' => 'nullable|integer|min:0|max:255',
            'authorized' => 'required|boolean',
        ]);

        $this->huella->update([
            'user_id'          => $this->user_id,
            'finger_label'     => $this->finger_label,
            'template_quality' => $this->template_quality,
            'authorized'       => $this->authorized,
        ]);

        session()->flash('success', 'Huella actualizada correctamente.');

        return redirect()->route('huellas.index');
    }

    public function render()
    {
        $users = User::orderBy('name')->get();

        return view('livewire.huellas.huellas-edit', [
    'users' => $users,
    'huella' => $this->huella,
]);

    }
}
