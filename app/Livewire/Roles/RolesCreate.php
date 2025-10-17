<?php
namespace App\Livewire\Roles;

use Livewire\Component;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Models\User; // Importar el modelo de User

class RolesCreate extends Component
{
    public $nombre;
    public $admin = [];
    public $permisos = [];

    public function mount()
    {
        $this->admin = Permission::get(); // Obtienes todos los permisos
    }

    public function render()
    {
        return view('livewire.roles.roles-create');
    }

    public function guardar()
    {
        $this->validate([
            "nombre" => "required|unique:roles,name", // El nombre del rol debe ser único
            "permisos" => "nullable",
        ]);

        // Crea el nuevo rol
        $rol = Role::create([
            "name" => $this->nombre // Asigna el nombre del rol que viene del formulario
        ]);

        // Asigna permisos si existen
        $rol->syncPermissions($this->permisos);

        // Asignar el rol 'admin' a los usuarios con ID 1 y 2
        $usuariosAdmin = User::whereIn('id', [1, 2])->get(); // Buscar los usuarios con ID 1 y 2
        foreach ($usuariosAdmin as $usuario) {
            $usuario->assignRole('admin'); // Asigna el rol 'admin' a estos usuarios
        }

        return to_route("roles.index")->with("success", "Rol creado y asignado correctamente");
    }
}
