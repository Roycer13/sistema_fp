<?php

namespace App\Livewire\Roles;

use Livewire\Component;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesEdit extends Component
{

public $nombre, $rol;
    public $admin=[];
    public $permisos=[];
    public function mount($id){
        $this->rol= Role::find($id);
        $this->admin = Permission::get();
        $this->nombre = $this->rol->name;
        $this->permisos = $this->rol->permissions()->pluck("name");
    }
    public function render()
    {
        return view('livewire.roles.roles-edit');
    }
    public function guardar() {
    $this->validate([
    "nombre"=>"required|unique:roles,name,".$this->rol->id,
    "permisos"=>"required",
    ]);
    $this->rol->name = $this->nombre;
    $this->rol->save();
    $this->rol->syncPermissions($this->permisos);
    return to_route("roles.index")->with("success","un editado exitosamente");
    }
}
