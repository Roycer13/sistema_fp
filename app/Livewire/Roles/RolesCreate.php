<?php

namespace App\Livewire\Roles;

use Livewire\Component;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesCreate extends Component
{
    public $nombre;
    public $admin=[];
    public $permisos=[];
    public function mount(){
        $this->admin = Permission::get();
    }
    public function render()
    {
        return view('livewire.roles.roles-create');
    }
    public function guardar() {
    $this->validate([
    "nombre"=>"required|unique:roles,name",//segundo name hace referencia a el seeder
    "permisos"=>"required",
    ]);
    $rol= Role::create([
    "name"=>$this->nombre //segundo nombre es la variable a la que se le asigna el valor

    ]);
    $rol->syncPermissions($this->permisos);
    return to_route("roles.index")->with("success","un permiso añadido");
    }
}
