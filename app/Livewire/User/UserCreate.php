<?php

namespace App\Livewire\User;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Str;
use Carbon\Carbon;

class UserCreate extends Component
{
    public $nombre, $email, $pass, $confirm;
    public $admin, $roles = [];
    public $isTemporary = false; // Controla si la cuenta es temporal
    public $expiryDate; // Fecha de expiración de la cuenta temporal

    public function mount()
    {
        $this->admin = Role::all(); // Obtiene todos los roles disponibles
    }

    public function render()
    {
        return view('livewire.user.user-create');
    }

    public function guardar()
    {
        // Validaciones
        $this->validate([
            "nombre" => "required|string|max:255",
            "email" => "required|email|unique:users,email",
            "roles" => "required|array",
            "pass" => $this->isTemporary ? 'nullable' : 'required|string|min:6|same:confirm',
            "expiryDate" => $this->isTemporary ? 'required|date' : 'nullable', // La fecha solo es necesaria si es temporal
        ]);

        $finalPassword = '';
        $expiryDate = null;

        // Si la cuenta es temporal, generamos una contraseña aleatoria y una fecha de expiración
        if ($this->isTemporary) {
            $temporaryPassword = Str::random(10); // Generamos una contraseña temporal
            $finalPassword = $temporaryPassword;

            // Convertimos la fecha de expiración a la zona horaria de Bolivia (UTC-4)
            $expiryDate = Carbon::parse($this->expiryDate)->setTimezone('America/La_Paz');

            // Almacenamos la contraseña temporal en la sesión para mostrarla una sola vez al administrador
            session()->flash('temporary_password', $temporaryPassword);
        } else {
            $finalPassword = $this->pass; // Si no es temporal, usamos la contraseña proporcionada
        }

        // Crear el usuario
        $user = User::create([
            "name" => $this->nombre,
            "email" => $this->email,
            "password" => Hash::make($finalPassword), // Guardamos la contraseña de forma segura
            'fecha_expiracion' => $expiryDate, // Guardamos la fecha de expiración si es temporal
            'temporal' => $this->isTemporary,   // Indicamos si la cuenta es temporal
        ]);

        // Asignamos los roles al usuario
        $user->syncRoles($this->roles);

        // Mensaje de éxito
        session()->flash("success", "Usuario '{$user->name}' añadido correctamente.");
        return to_route("users.index");
    }
}
