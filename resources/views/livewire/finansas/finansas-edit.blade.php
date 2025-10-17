<div class="relative min-h-screen bg-gradient-to-br from-yellow-100 via-white to-blue-100 p-6">
    <div class="absolute inset-0 bg-gradient-to-br from-blue-900/70 via-gray-700/60 to-gray-400/40 backdrop-blur-md z-0"></div>

    <div class="relative z-10 max-w-3xl mx-auto mt-10 mb-10 bg-white/80 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-gray-200/40">
        <div class="mb-8 w-full text-center">
            <h1 class="text-3xl font-extrabold text-blue-700 drop-shadow-lg tracking-wide">Editar Información Financiera</h1>
            <p class="text-lg text-gray-700 font-semibold drop-shadow mt-2 mb-6">Modifica tu información de cuentas bancarias</p>
            <hr class="mt-4 border-t-2 border-yellow-200 w-1/2 mx-auto">
        </div>

        <div class="flex justify-end mb-6">
            <a href="{{ route('finansas.index') }}" class="px-4 py-2 rounded-lg bg-gradient-to-r from-yellow-400/90 to-yellow-600/90 text-gray-900 font-bold shadow hover:from-yellow-500 hover:to-yellow-700 hover:scale-105 transition-all border border-yellow-200/40 backdrop-blur">
                ⬅ Volver
            </a>
        </div>

        <form wire:submit.prevent="guardar" class="space-y-8">
            <div class="p-6 border-2 border-blue-300 bg-blue-50/40 rounded-xl shadow-inner">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-blue-900 mb-1">Institución Financiera:</label>
                        <input type="text" wire:model="institucion" placeholder="Nombre del banco o institución" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 px-4 py-2 transition-all" />
                        @error('institucion') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-blue-900 mb-1">Número de Cuenta:</label>
                        <input type="text" wire:model="cuenta" placeholder="Número o código de cuenta" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 px-4 py-2 transition-all" />
                        @error('cuenta') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <div class="flex justify-center mt-6">
                <button type="submit" class="px-8 py-2 text-lg rounded-xl shadow-lg bg-blue-900/90 text-yellow-200 hover:bg-blue-800 hover:text-white transition-all font-bold border border-blue-200/40">
                    💾 Guardar Información
                </button>
            </div>
        </form>
    </div>
</div>
