<div class="relative min-h-screen bg-gray-100 bg-center bg-no-repeat bg-cover"
     style="background-image: url('/profesiones/fondotam-blanco.png');">

    <!-- Overlay -->
    <div class="absolute inset-0 bg-gradient-to-br from-blue-900/70 via-gray-700/60 to-gray-400/40 backdrop-blur-md z-0"></div>

    <div class="relative z-10 max-w-3xl mx-auto mt-10 mb-10 bg-white/70 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-gray-200/40">

        <!-- Encabezado -->
        <h1 class="text-4xl text-yellow-600 font-extrabold text-center drop-shadow-lg">
            Editar Huella Registrada
        </h1>
        <p class="text-lg text-gray-700 text-center mt-2 font-semibold">
            Asigna la huella al usuario correspondiente y gestiona su estado.
        </p>

        <flux:separator variant="subtle" class="my-6" />

        <!-- Formulario -->
        <form wire:submit.prevent="update">

            <!-- ID del Sensor -->
            <div class="mb-5">
                <label class="block text-gray-700 font-semibold mb-2">ID del Sensor (AS608)</label>
                <input type="text" disabled
                       class="w-full px-4 py-2 border rounded-lg bg-gray-200 text-gray-700 shadow-sm"
                       value="{{ $huella->huellas_id }}">
            </div>

            <!-- Usuario Asignado -->
            <div class="mb-5">
                <label class="block text-gray-700 font-semibold mb-2">Asignar Usuario</label>

                <select wire:model="user_id"
                        class="w-full px-4 py-2 border border-yellow-500 rounded-lg shadow-sm bg-white focus:ring-yellow-600 focus:border-yellow-600">
                    <option value="">-- Sin asignar --</option>

                    @foreach($users as $user)
                        <option value="{{ $user->id }}">
                            {{ $user->name }} (ID: {{ $user->id }})
                        </option>
                    @endforeach
                </select>

                @error('user_id')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Etiqueta opcional del dedo -->
            <div class="mb-5">
                <label class="block text-gray-700 font-semibold mb-2">Etiqueta del dedo (Opcional)</label>
                <input type="text"
                       wire:model="finger_label"
                       class="w-full px-4 py-2 border rounded-lg shadow-sm bg-white focus:ring-yellow-600 focus:border-yellow-600"
                       placeholder="Ej: Índice derecho">
            </div>

            <!-- Calidad del template opcional -->
            <div class="mb-5">
                <label class="block text-gray-700 font-semibold mb-2">Calidad de la Huella (Opcional)</label>
                <input type="number"
                       wire:model="template_quality"
                       class="w-full px-4 py-2 border rounded-lg shadow-sm bg-white focus:ring-yellow-600 focus:border-yellow-600"
                       placeholder="Ej: 150">
            </div>

            <!-- Estado -->
            <div class="mb-5">
                <label class="block text-gray-700 font-semibold mb-2">Estado</label>
                <div class="flex items-center gap-4">

                    <label class="flex items-center gap-2">
                        <input type="radio" wire:model="authorized" value="1">
                        <span class="text-green-700 font-semibold">Autorizada</span>
                    </label>

                    <label class="flex items-center gap-2">
                        <input type="radio" wire:model="authorized" value="0">
                        <span class="text-red-700 font-semibold">No autorizada</span>
                    </label>

                </div>
            </div>

            <!-- Botones -->
            <div class="flex justify-between mt-8">
                <a href="{{ route('huellas.index') }}"
                   class="px-6 py-2 rounded-xl bg-red-700/80 text-white font-bold shadow-lg hover:bg-red-900/90 transition-all">
                    Cancelar
                </a>

                <button type="submit"
                        class="px-6 py-2 rounded-xl bg-gradient-to-r from-yellow-400 to-yellow-600 text-gray-900 font-bold shadow-lg hover:scale-105 transition-all border border-yellow-200/40">
                    Guardar cambios
                </button>
            </div>

        </form>
    </div>

</div>
