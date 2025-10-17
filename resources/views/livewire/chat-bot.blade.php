<div class="relative min-h-screen bg-gray-100 bg-center bg-no-repeat bg-cover"
     style="background-image: url('/profesiones/fondotam-blanco.png');">

    <!-- Overlay degradado -->
    <div class="absolute inset-0 bg-gradient-to-br from-blue-900/70 via-gray-700/60 to-gray-400/40 backdrop-blur-md z-0"></div>

    <!-- ENCABEZADO -->
    <div class="relative z-10 mb-8 w-full max-w-6xl mx-auto
                bg-white/70 backdrop-blur-lg rounded-2xl shadow-2xl
                p-8 border border-gray-200/40">
        <flux:heading size="xl" level="1"
            class="text-4xl text-yellow-600 font-extrabold drop-shadow-lg tracking-wide text-center">
            {{ __('Consulta tu información personal registrada') }}
        </flux:heading>
        <flux:subheading size="lg"
            class="text-lg text-gray-700 font-semibold drop-shadow text-center mt-2">
            {{ __('Hazme una pregunta sobre tus datos') }}
        </flux:subheading>
        <flux:separator variant="subtle" />
    </div>

    <!-- CHAT -->
    <div class="relative z-10 max-w-6xl mx-auto">

        <!-- Caja de conversación -->
        <div class="mb-6">
            <div class="chat-box h-72 overflow-y-auto border border-gray-300
                        rounded-lg bg-white/80 p-4 shadow-inner">
                <div class="chat-message text-sm leading-relaxed">
                    <strong class="text-blue-900">ChatBot: </strong>
                    {{ $answer ?: '¡Hola! ¿En qué puedo ayudarte?' }}
                </div>
            </div>
        </div>

        <!-- Input + Botón -->
        <div class="flex justify-between items-center mb-6">
            <div class="w-full">
                <input
                    type="text"
                    wire:model.defer="question"
                    placeholder="Escribe tu pregunta aquí..."
                    class="w-full px-4 py-2 text-sm border border-yellow-400 rounded-lg shadow-sm
                           focus:outline-none focus:ring-yellow-500 focus:border-yellow-600
                           bg-black/90 text-white backdrop-blur"
                >
            </div>
            <button wire:click="ask"
                class="ml-2 px-5 py-2 bg-blue-600 hover:bg-blue-700
                       text-white text-sm rounded-xl shadow-lg transition">
                Enviar
            </button>
        </div>
    </div>
</div>
