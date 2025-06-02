<?php

namespace App\Livewire\User;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class UserCreate extends Component
{
    public $nombre, $email, $pass, $confirm;//admin== variable asignada para todos los roles en "Roles/RolesCreate"
    public $admin,$roles=[];

    public  function mount(){
        $this->admin= Role::all();
    }
    public function render()
    {
        return view('livewire.user.user-create');
    }
    public function guardar() {
    $this->validate([
    "nombre"=>"required",
    "email"=>"required|email",
    "roles"=>"required",
    "pass"=>"required|same:confirm"
    ]);
    $user=User::create([
    "name"=>$this->nombre,
    "email"=>$this->email,
    "password"=>Hash::make($this->pass)

    ]);
    $user->syncRoles($this->roles);
    return to_route("users.index")->with("success","un usuario añadido");
    }
}
