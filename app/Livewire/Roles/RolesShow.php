<?php

namespace App\Livewire\Roles;

use Livewire\Component;
use Spatie\Permission\Models\Role;

class RolesShow extends Component
{
    public $rol;
    public function mount($id){
        $this->rol =Role::find($id);
    }
    public function render()
    {
        return view('livewire.roles.roles-show');
    }
}
