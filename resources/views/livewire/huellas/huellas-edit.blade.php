<div class="max-w-xl mx-auto">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold text-gray-800">Editando Huella #{{ $huella->huellas_id }}</h1>
        <a href="{{ route('huellas.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900">← Volver al listado</a>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-md">
        <form wire:submit.prevent="updateHuella">
            <div class="space-y-6">
                {{-- Asignar Usuario --}}
                <div>
                    <label for="user" class="block text-sm font-medium text-gray-700">Asignar a Usuario</label>
                    <select wire:model="selectedUserId" id="user" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                        <option value="">Sin asignar</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                    @error('selectedUserId') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                {{-- Autorizar Huella --}}
                <div class="relative flex items-start">
                    <div class="flex items-center h-5">
                        <input wire:model="isAuthorized" id="authorized" type="checkbox" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                    </div>
                    <div class="ml-3 text-sm">
                        <label for="authorized" class="font-medium text-gray-700">Autorizar Acceso</label>
                        <p class="text-gray-500">Marque esta casilla para permitir que esta huella conceda acceso.</p>
                    </div>
                </div>

                {{-- Botón Guardar --}}
                <div class="flex justify-end">
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                        Guardar Cambios
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
