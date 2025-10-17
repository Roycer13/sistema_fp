<?php

namespace App\Livewire;

use Livewire\Component;
use App\Services\GroqService;
use Illuminate\Support\Facades\Auth;

class ChatBot extends Component
{
    public string $question = '';
    public string $answer = '';

    public function askQuestion(GroqService $groqService)
    {
        // Validar la pregunta del usuario
        $this->validate([
            'question' => 'required|string|min:3',
        ]);

        // Procesar la pregunta y obtener la respuesta (de la base de datos o de Groq)
        $this->answer = $groqService->processQuestion($this->question, Auth::id());

        // Limpiar la pregunta
        $this->question = '';
    }

    public function render()
    {
        return view('livewire.chat-bot');
    }
}

