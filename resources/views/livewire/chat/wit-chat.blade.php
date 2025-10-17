{{-- resources/views/livewire/chat/wit-chat.blade.php --}}
<div class="relative min-h-screen bg-gray-100 bg-center bg-no-repeat bg-cover"
     style="background-image: url('/profesiones/fondotam-blanco.png');">

  {{-- Overlay degradado --}}
  <div class="absolute inset-0 bg-gradient-to-br from-blue-900/70 via-gray-700/60 to-gray-400/40 backdrop-blur-md z-0"></div>

  {{-- Encabezado --}}
  <div class="relative z-10 mb-8 w-full max-w-6xl mx-auto bg-white/80 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-gray-200/40">
    <flux:heading size="xl" level="1" class="text-4xl text-yellow-600 font-extrabold drop-shadow-lg tracking-wide text-center">
      {{ __('Consulta tu información personal registrada') }}
    </flux:heading>
    <flux:subheading size="lg" class="text-lg text-gray-700 font-semibold drop-shadow text-center mt-2">
      {{ __('Hazme una pregunta sobre tus datos') }}
    </flux:subheading>
    <flux:separator variant="subtle" />
  </div>

  {{-- Zona principal del chat --}}
  <div
    x-data="{
      scrollToBottom(){
        const el = this.$refs.box;
        if (el) { el.scrollTop = el.scrollHeight; }
      }
    }"
    x-init="scrollToBottom()"
    x-on:chat-updated.window="scrollToBottom()"
    class="relative z-10 max-w-6xl mx-auto pb-28" {{-- pb extra para que no tape el footer --}}
  >
    {{-- Caja de conversación --}}
    <div class="mb-6">
      <div x-ref="box"
           class="chat-box h-[420px] overflow-y-auto border border-gray-300 rounded-2xl bg-white/70 backdrop-blur p-4 shadow-inner">

        {{-- Historial (si existe) --}}
        @if (!empty($history))
          <ul class="space-y-4">
            @foreach ($history as $msg)
              @if (($msg['role'] ?? '') === 'user')
                {{-- Mensaje del usuario --}}
                <li class="flex justify-end">
                  <div class="max-w-[75%] bg-blue-600 text-white rounded-2xl rounded-br-sm px-4 py-2 shadow">
                    <div class="text-sm leading-relaxed break-words">
                      {{ $msg['text'] }}
                    </div>
                  </div>
                </li>
              @else
                {{-- Mensaje del bot --}}
                <li class="flex justify-start">
                  <div class="max-w-[75%] bg-white text-gray-900 border border-gray-200 rounded-2xl rounded-bl-sm px-4 py-2 shadow">
                    <div class="text-xs font-semibold text-blue-900 mb-0.5">ChatBot</div>
                    <div class="text-sm leading-relaxed break-words">
                      {!! nl2br(e($msg['text'])) !!}
                    </div>
                  </div>
                </li>
              @endif
            @endforeach
          </ul>
        @else
          {{-- Mensaje inicial si no hay historial --}}
          <div class="text-sm leading-relaxed">
            <strong class="text-blue-900">ChatBot:</strong>
            {{ __('¡Hola! ¿En qué puedo ayudarte? Puedes preguntar: "¿Qué me falta?" o "Muéstrame mis datos".') }}
          </div>
        @endif

        {{-- Estado de envío --}}
        <div wire:loading.class.remove="hidden" wire:target="ask" class="hidden mt-4 flex items-center gap-2 text-xs text-gray-600">
          <svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3A5 5 0 009 12H4z"></path>
          </svg>
          Enviando...
        </div>
      </div>
    </div>
  </div>

  {{-- Footer fijo con input y botón --}}
  <div class="fixed bottom-0 left-0 right-0 z-20">
    <div class="max-w-6xl mx-auto px-4 pb-4">
      <div class="bg-white/85 backdrop-blur border border-gray-200/60 rounded-2xl shadow-2xl p-3">
        <form wire:submit.prevent="ask" x-data
              x-on:submit.window="setTimeout(() => window.dispatchEvent(new CustomEvent('chat-updated')), 50)">
          <div class="flex items-center gap-2">
            <input
              type="text"
              wire:model.defer="question"
              placeholder="Escribe tu pregunta aquí y presiona Enter…"
              class="w-full px-4 py-2 text-sm border border-yellow-400 rounded-lg shadow-sm focus:outline-none focus:ring-yellow-500 focus:border-yellow-600 bg-black/90 text-white backdrop-blur"
              x-on:keydown.enter.prevent="$wire.ask().then(() => window.dispatchEvent(new CustomEvent('chat-updated')))"
            >
            <button
              type="submit"
              class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow transition disabled:opacity-60"
              wire:loading.attr="disabled"
              wire:target="ask"
            >
              Enviar
            </button>
          </div>
          {{-- Hint de privacidad/permisos --}}
          <div class="mt-2 text-[11px] text-gray-600">
            Consejos: “Mis datos”, “¿Qué me falta?”, “¿Tengo cargado mi título?” @role('admin') , “Usuario por CI 12345678” @endrole
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

{{-- Dispara autoscroll cuando Livewire actualiza el DOM --}}
<script>
  document.addEventListener('livewire:navigated', () => {
    window.dispatchEvent(new CustomEvent('chat-updated'));
  });
  document.addEventListener('livewire:update', () => {
    window.dispatchEvent(new CustomEvent('chat-updated'));
  });
</script>
