<div class="relative min-h-screen bg-gray-100 bg-center bg-no-repeat bg-cover"
     style="background-image: url('/profesiones/fondotam-blanco.png');">

    <div class="absolute inset-0 bg-gradient-to-br from-blue-900/70 via-gray-700/60 to-gray-400/40 backdrop-blur-md z-0"></div>

    <!-- CONTENEDOR PRINCIPAL -->
    <div class="relative z-10 max-w-3xl mx-auto mt-10 mb-16 bg-white/70 backdrop-blur-lg rounded-2xl shadow-2xl p-10 border border-gray-200/40">

        <h1 class="text-4xl text-yellow-600 font-extrabold text-center drop-shadow-lg">
            Registro de Huella AS608
        </h1>
        <p class="text-lg text-gray-700 text-center mt-2 font-semibold">
            Seleccione un usuario y siga los pasos del lector biométrico.
        </p>

        <flux:separator variant="subtle" class="my-6" />

        <!-- FORMULARIO -->
        <form wire:submit.prevent="iniciarEnrolamiento" class="space-y-6">

            <div>
                <label class="block text-gray-700 font-semibold mb-2">Seleccionar Usuario</label>
                <select wire:model="user_id"
                        class="w-full px-4 py-2 border border-yellow-600 rounded-lg shadow-sm bg-white focus:ring-yellow-600 focus:border-yellow-600">
                    <option value="">-- Seleccione un usuario --</option>

                    @foreach($users as $user)
                        <option value="{{ $user->id }}">
                            {{ $user->name }} — ID: {{ $user->id }}
                        </option>
                    @endforeach
                </select>

                @error('user_id')
                    <span class="text-red-600 text-sm mt-1 block">
                        Debe seleccionar un usuario.
                    </span>
                @enderror
            </div>

            <!-- BOTÓN ACTUALIZADO -->
            <div class="flex justify-center">
                <button type="submit"
                        class="px-8 py-3 rounded-xl bg-blue-700 text-white font-bold shadow-lg hover:bg-blue-800 hover:scale-105 transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                        wire:loading.attr="disabled">
                    📡 Iniciar registro de huella
                </button>
            </div>

        </form>

        <!-- ESTADO DEL PROCESO -->
        <div class="mt-8">
            @if($mensaje)
                <div class="p-4 bg-blue-100 text-blue-900 rounded-xl shadow text-center font-semibold">
                    {!! $mensaje !!}
                </div>
            @endif
        </div>
<button wire:click="resetProceso"
    class="mt-6 px-6 py-2 rounded-xl bg-gray-500 text-white font-bold shadow hover:bg-gray-600">
    🔁 Nueva huella / Reiniciar
</button>

        <!-- PASOS VISUALES -->
        <div class="mt-10 space-y-4">

            <div class="flex items-center gap-3">
                <div class="w-5 h-5 rounded-full
                    @if($paso >= 1) bg-green-600 @else bg-gray-400 @endif"></div>
                <p class="text-gray-800 font-semibold">Paso 1 — Sensor preparado</p>
            </div>

            <div class="flex items-center gap-3">
                <div class="w-5 h-5 rounded-full
                    @if($paso >= 2) bg-green-600 @else bg-gray-400 @endif"></div>
                <p class="text-gray-800 font-semibold">Paso 2 — Primer escaneo del dedo</p>
            </div>

            <div class="flex items-center gap-3">
                <div class="w-5 h-5 rounded-full
                    @if($paso >= 3) bg-green-600 @else bg-gray-400 @endif"></div>
                <p class="text-gray-800 font-semibold">Paso 3 — Segundo escaneo del dedo</p>
            </div>

            <div class="flex items-center gap-3">
                <div class="w-5 h-5 rounded-full
                    @if($paso >= 4) bg-green-600 @else bg-gray-400 @endif"></div>
                <p class="text-gray-800 font-semibold">Paso 4 — Modelo generado y huella guardada</p>
            </div>

        </div>

        <div class="mt-10 text-center">
            <a href="{{ route('huellas.index') }}"
               class="px-6 py-3 bg-red-600 text-white rounded-xl shadow font-bold hover:bg-red-700 hover:scale-105 transition-all">
                ← Volver al listado
            </a>
        </div>

    </div>

</div>
