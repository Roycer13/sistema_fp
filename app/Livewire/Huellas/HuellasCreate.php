<?php

namespace App\Livewire\Huellas;

use App\Models\Huellas;
use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\Http;

class HuellasCreate extends Component
{
    public $user_id;
    public $users;

    public $mensaje = null;
    public $paso = 0; // 0–4 pasos del enrolamiento

    public function mount()
    {
        $this->users = User::orderBy('name')->get();
    }

    public function iniciarEnrolamiento()
    {
        $this->validate([
            'user_id' => 'required|integer|exists:users,id'
        ]);

        $this->mensaje = "📡 Contactando al ESP32…";
        $this->paso = 1;

        // Registrar previamente en BD (estado preliminar)
        Huellas::updateOrCreate(
            ['huellas_id' => $this->user_id],
            [
                'user_id' => $this->user_id,
                'authorized' => false,
                'finger_label' => null,
                'template_quality' => null
            ]
        );

        // Llamar al ESP32
        $url = "http://192.168.1.7/start-enroll?user_id=" . $this->user_id;

        try {
            $resp = Http::timeout(5)->get($url);

            if ($resp->successful()) {
                $this->mensaje = "🟢 Comenzando registro. Siga las instrucciones del lector.";
                $this->paso = 2;
            } else {
                $this->mensaje = "❌ El lector no respondió.";
            }

        } catch (\Exception $e) {
            $this->mensaje = "❌ Error: No se pudo contactar al ESP32.";
        }
    }

    public function resetProceso()
{
    $this->mensaje = null;
    $this->paso = 0;
    $this->user_id = null;

    try {
        Http::timeout(3)->get('http://192.168.1.7/reset-enroll');
    } catch (\Exception $e) {
        // opcional: mostrar algo
    }
}

    protected $listeners = ['echo:huellas-channel,EstadoHuellaEvent' => 'actualizarEstado'];

    public function actualizarEstado($data)
    {
        $this->mensaje = $data['estado'];

        if (str_contains($data['estado'], 'Primer escaneo')) $this->paso = 2;
        if (str_contains($data['estado'], 'Segundo escaneo')) $this->paso = 3;
        if (str_contains($data['estado'], 'Huella registrada')) $this->paso = 4;
    }

    public function render()
    {
        return view('livewire.huellas.huellas-create');
    }
}
