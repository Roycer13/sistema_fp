<?php

namespace App\Livewire\Documentos;

use App\Models\Documentos;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class DocumentosShow extends Component
{
    public Documentos $documento;

    public function mount($id)
    {
        // Buscar documento o 404
        $doc = Documentos::findOrFail($id);

        // Usuario autenticado
        $user = Auth::user();
        if (!$user) {
            abort(403, 'Debes iniciar sesión.');
        }

<<<<<<< HEAD
        // DEBUG: esto nos dirá qué ve Laravel en el equipo B
=======
>>>>>>> ec1787a (revision de la ip ESP32)
        logger()->info('DEBUG DocumentosShow', [
            'auth_id'      => $user->id,
            'auth_email'   => $user->email,
            'auth_roles'   => $user->getRoleNames()->toArray(),
            'doc_id'       => $doc->id,
            'doc_user_id'  => $doc->user_id,
        ]);

        $esAdmin = $user->hasRole('admin');
        $esDueno = ($doc->user_id === $user->id);

        // Regla de acceso:
        //  - ADMIN: SIEMPRE puede ver
        //  - NO admin: solo si el doc le pertenece o si el user_id es null
        if (!$esAdmin && !$esDueno && !is_null($doc->user_id)) {
            abort(403, 'No tienes permiso para ver este documento.');
        }

        $this->documento = $doc;
    }

    public function render()
    {
        return view('livewire.documentos.documentos-show', [
            'documento' => $this->documento,
        ]);
    }
}
