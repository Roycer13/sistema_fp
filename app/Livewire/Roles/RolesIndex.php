<?php

namespace App\Livewire\Roles;

use Livewire\Component;
use Spatie\Permission\Models\Role;

class RolesIndex extends Component
{
    public function render()
    {
        $roles = Role::with("permissions")->get();

        return view('livewire.roles.roles-index', compact("roles"));

    }
    public function delete($id)
    {
        $rol= Role::find($id);
        $rol->delete();
        session()->flash("success", "rol eliminado");
    }
}
