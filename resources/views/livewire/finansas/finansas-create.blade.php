<div class="relative min-h-screen bg-gray-100 bg-center bg-no-repeat bg-cover" style="background-image: url('/profesiones/fondotam-blanco.png');">

    <div class="absolute inset-0 bg-gradient-to-br from-blue-900/70 via-gray-700/60 to-gray-400/40 backdrop-blur-md z-0"></div>

    <div class="relative z-10 flex items-center justify-center min-h-screen py-10">

        <div class="w-full max-w-2xl bg-white/85 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-gray-200/40">

            <div class="text-center mb-8">
                <h1 class="text-3xl font-extrabold text-blue-800 drop-shadow-lg tracking-wide">Información Financiera</h1>
                <p class="text-md text-gray-600 mt-2">Registra los datos de tu cuenta bancaria para fines administrativos.</p>
                <hr class="mt-4 border-t-2 border-yellow-200 w-1/4 mx-auto">
            </div>

            <form wire:submit="guardar" class="space-y-6">

                <div>
                    <label for="institucion" class="block text-sm font-semibold text-blue-900 mb-1">Institución Financiera:</label>
                    <div class="relative mt-1">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M4.5 2A2.5 2.5 0 002 4.5v11A2.5 2.5 0 004.5 18h11a2.5 2.5 0 002.5-2.5v-11A2.5 2.5 0 0015.5 2h-11zM10 4a.75.75 0 01.75.75v1.5a.75.75 0 01-1.5 0v-1.5A.75.75 0 0110 4zM4 9.5a.75.75 0 01.75-.75h10.5a.75.75 0 010 1.5H4.75a.75.75 0 01-.75-.75zM4.75 12a.75.75 0 000 1.5h10.5a.75.75 0 000-1.5H4.75z" />
                            </svg>
                        </div>
                        <input type="text" id="institucion" wire:model="institucion"
                               placeholder="Ej: Banco Unión (uninet)"
                               class="block w-full pl-10 pr-3 py-2.5 text-sm text-gray-900 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                     @error('institucion') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="cuenta" class="block text-sm font-semibold text-blue-900 mb-1">Número de Cuenta:</label>
                    <div class="relative mt-1">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M2.5 4A2.5 2.5 0 015 1.5h10A2.5 2.5 0 0117.5 4v2.5h-15V4zM2.5 8.5h15v7A2.5 2.5 0 0115 18H5a2.5 2.5 0 01-2.5-2.5v-7zM8 12a1 1 0 100 2h4a1 1 0 100-2H8z" />
                            </svg>
                        </div>
                        <input type="text" id="cuenta" wire:model="cuenta"
                               placeholder="Añade el número de tu cuenta"
                               class="block w-full pl-10 pr-3 py-2.5 text-sm text-gray-900 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    @error('cuenta') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="mt-8 pt-6 border-t border-gray-300/60 flex items-center justify-end gap-4">

                    <a href="{{ route("finansas.index") }}"
                       class="inline-flex items-center justify-center px-5 py-2 text-sm font-bold text-gray-800 bg-gray-200 hover:bg-gray-300 rounded-xl shadow transition-colors">
                        <svg class="w-5 h-5 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                           <path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 01-.02 1.06L8.832 10l3.938 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z" clip-rule="evenodd" />
                        </svg>
                        Volver
                    </a>

                    <button type="submit"
                            class="inline-flex items-center justify-center px-5 py-2 text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-xl shadow-lg transition-colors">
                        <svg class="w-5 h-5 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                           <path d="M5.5 13.5v-5a.5.5 0 011 0v5a.5.5 0 01-1 0zM8.5 13.5v-5a.5.5 0 011 0v5a.5.5 0 01-1 0zM11.5 13.5v-5a.5.5 0 011 0v5a.5.5 0 01-1 0z" />
                           <path fill-rule="evenodd" d="M2 3a1 1 0 011-1h14a1 1 0 011 1v1a1 1 0 01-1 1H3a1 1 0 01-1-1V3zm2 4a1 1 0 011-1h10a1 1 0 011 1v9a1 1 0 01-1 1H5a1 1 0 01-1-1V7z" clip-rule="evenodd" />
                        </svg>
                        Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
