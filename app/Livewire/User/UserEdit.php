<?php

namespace App\Livewire\User;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class UserEdit extends Component
{
   public $user, $nombre, $email, $pass, $confirm, $admin;//admin== variable asignada para todos los roles en "Roles/RolesCreate"
    public $roles=[];

    public function mount($id)  {
        $this->user=User::find($id);
        $this->nombre=$this->user->name;
        $this->email=$this->user->email;
        $this->pass=$this->user->pass;
        $this->admin= Role::all();
        $this->roles =$this->user->roles()->pluck("name");
    }
    public function render()
    {
        return view('livewire.user.user-edit');
    }
    public function guardar() {
    $this->validate([
    "nombre"=>"required",
    "email"=>"required|email",
    "pass"=>"same:confirm"
    ]);

    $this->user->name=$this->nombre;
    $this->user->email=$this->email;
    if($this->pass){
        $this->user->password = Hash::make($this->pass);//modificar la contraseña en password, en base a la base de datos
    }
    $this->user->save();
    $this->user->syncRoles($this->roles);//Permisos para los roles, en la pagina web, detalles
    return to_route("users.index")->with("success","el usuario ha sido modificado");
    }
}
