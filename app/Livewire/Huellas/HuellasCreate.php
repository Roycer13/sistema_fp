<?php

namespace App\Livewire\Huellas;

use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Http;
use Livewire\Component;
use App\Models\User;

class HuellasCreate extends Component
{
    public $user_id;
    public $users;
    public $message;
    public $scanning = false;
    public $timeout = false;

    public function mount()
    {
        $this->users = User::all();
    }

    public function startScan()
    {
        $this->message = null;
        $this->timeout = false;
        $this->scanning = true;

        // Enviamos la orden al ESP32
        $response = Http::timeout(5)->get("http://192.168.1.10/start-enroll", [
            'user_id' => $this->user_id,
        ]);

        if ($response->successful()) {
            $this->message = "🟢 Escaneo iniciado. Tiene 2 minutos.";
            // Esperar 2 minutos (client-side en JavaScript)
        } else {
            $this->scanning = false;
            $this->message = "❌ Error al contactar con el ESP32.";
        }
    }

    public function render()
    {
        return view('livewire.huellas.huellas-create');
    }
}
