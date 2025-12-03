<div class="relative min-h-screen bg-gray-100 flex items-center justify-center bg-cover py-12"
     style="background-image: url('/profesiones/fondotam-blanco.png');">

    <div class="absolute inset-0 bg-gradient-to-br from-blue-900/90 via-gray-800/80 to-gray-900/90 backdrop-blur-sm z-0"></div>

    <div class="relative z-10 w-full max-w-2xl px-4">
        <div class="bg-white/95 backdrop-blur-xl rounded-2xl shadow-2xl border border-white/20 overflow-hidden">

            <div class="bg-gray-50 px-8 py-6 border-b border-gray-100 text-center">
                <h2 class="text-2xl font-bold text-blue-900">Registrar Asistencia Manual</h2>
                <p class="text-sm text-gray-500 mt-1">Complete los datos para generar una nueva entrada de asistencia.</p>
            </div>

            <div class="p-8">
                <form wire:submit.prevent="guardar" class="space-y-6">

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Seleccionar Personal</label>
                        <div class="relative">
                            <select wire:model="user_id"
                                    class="block w-full pl-4 pr-10 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-xl bg-gray-50 transition-shadow shadow-sm">
                                <option value="">-- Seleccione un usuario --</option>
                                @foreach($usuarios as $u)
                                    <option value="{{ $u->id }}">{{ $u->name }} (ID: {{ $u->id }})</option>
                                @endforeach
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </div>
                        </div>
                        @error('user_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Fecha de Asistencia</label>
                        <input type="date" wire:model="fecha"
                               class="block w-full px-4 py-3 border-gray-300 rounded-xl bg-gray-50 focus:ring-blue-500 focus:border-blue-500 shadow-sm sm:text-sm transition-all">
                        @error('fecha') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Hora de Ingreso</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                                </div>
                                <input type="time" wire:model="hora_ingreso"
                                       class="block w-full pl-10 px-4 py-3 border-gray-300 rounded-xl bg-gray-50 focus:ring-blue-500 focus:border-blue-500 shadow-sm sm:text-sm">
                            </div>
                            @error('hora_ingreso') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Hora de Salida</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                </div>
                                <input type="time" wire:model="hora_salida"
                                       class="block w-full pl-10 px-4 py-3 border-gray-300 rounded-xl bg-gray-50 focus:ring-blue-500 focus:border-blue-500 shadow-sm sm:text-sm">
                            </div>
                            @error('hora_salida') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-6 border-t border-gray-100 mt-4">
                        <a href="{{ route('asistencias.index') }}"
                           class="px-6 py-3 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-xl shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="px-8 py-3 text-sm font-bold text-white bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-xl shadow-lg hover:shadow-yellow-500/30 hover:from-yellow-600 hover:to-yellow-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition-all transform hover:scale-[1.02]">
                            Guardar Registro
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
