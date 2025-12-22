<div class="relative min-h-screen bg-gray-100 bg-center bg-no-repeat bg-cover" style="background-image: url('/profesiones/fondotam-blanco.png');">
    <div class="absolute inset-0 bg-gradient-to-br from-blue-900/70 via-gray-700/60 to-gray-400/40 backdrop-blur-md z-0"></div>

    <div class="relative z-10 max-w-4xl mx-auto mt-10 mb-10 bg-white/80 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-gray-200/40">
        <div class="mb-8 w-full text-center">
            <h1 class="text-3xl font-extrabold text-blue-700 drop-shadow-lg tracking-wide">Llenar Documentos</h1>
            <p class="text-lg text-gray-700 font-semibold drop-shadow mt-2 mb-6">Añade información en el formulario</p>
            <hr class="mt-4 border-t-2 border-yellow-200 w-1/2 mx-auto">
        </div>

        <div class="flex justify-between items-center mb-6">
             {{-- Mensajes de Sesión --}}
            @if (session()->has('message'))
                <div class="w-full p-3 text-sm text-green-800 bg-green-100 border border-green-300 rounded-lg" role="alert">
                    <span class="font-medium">Éxito:</span> {{ session('message') }}
                </div>
            @endif
            @if (session()->has('error'))
                 <div class="w-full p-3 text-sm text-red-800 bg-red-100 border border-red-300 rounded-lg" role="alert">
                    <span class="font-medium">Error:</span> {{ session('error') }}
                </div>
            @endif
        </div>

        <div class="flex justify-end mb-6">
            <a href="{{ route('documentos.index') }}" class="px-4 py-2 rounded-lg bg-gradient-to-r from-yellow-400/90 to-yellow-600/90 text-gray-900 font-bold shadow hover:from-yellow-500 hover:to-yellow-700 hover:scale-105 transition-all border border-yellow-200/40 backdrop-blur">
                Volver
            </a>
        </div>

        <form wire:submit.prevent="guardar" enctype="multipart/form-data" class="space-y-8">
            <div class="p-6 border-2 border-yellow-300 bg-yellow-50/40 rounded-xl shadow-inner">
                <h2 class="text-lg font-bold text-blue-900 mb-4 tracking-wide">Documentos Requeridos</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <label class="block text-sm font-semibold text-blue-900 mb-1">Carnet (PDF Requerido):</label>
                        <input type="file" wire:model="carnetFile" accept="application/pdf" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-900 hover:file:bg-blue-100 transition-all" />
                        @error('carnetFile') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        <div wire:loading wire:target="carnetFile" class="text-xs text-blue-700">Subiendo carnet...</div>
                        @if ($carnetFile)
                            <div class="mt-2 flex items-center space-x-2">
                                <span class="text-xs text-gray-700">{{ $carnetFile->getClientOriginalName() }}</span>
                            </div>
                        @endif
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-blue-900 mb-1">Título (PDF/DOC Requerido):</label>
                        <input type="file" wire:model="tituloFile" accept=".pdf,.doc,.docx" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-900 hover:file:bg-blue-100 transition-all" />
                        @error('tituloFile') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        <div wire:loading wire:target="tituloFile" class="text-xs text-blue-700">Subiendo título...</div>
                        @if ($tituloFile)
                             <div class="mt-2 flex items-center space-x-2">
                                <span class="text-xs text-gray-700">{{ $tituloFile->getClientOriginalName() }}</span>
                            </div>
                        @endif
                    </div>

                     <div>
                        <label class="block text-sm font-semibold text-blue-900 mb-1">Contrato (PDF/DOC Requerido):</label>
                        <input type="file" wire:model="contratoFile" accept=".pdf,.doc,.docx" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-900 hover:file:bg-blue-100 transition-all" />
                        @error('contratoFile') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-blue-900 mb-1">Libreta (PDF/DOC/IMG Opcional):</label>
                        <input type="file" wire:model="libretaFile" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-900 hover:file:bg-blue-100 transition-all" />
                        @error('libretaFile') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-blue-900 mb-1">Croquis (PDF/DOC/IMG Requerido):</label>
                        <input type="file" wire:model="croquisFile" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-900 hover:file:bg-blue-100 transition-all" />
                        @error('croquisFile') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-blue-900 mb-1">Función (PDF/DOC/IMG Opcional):</label>
                        <input type="file" wire:model="imgFuncionFile" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-900 hover:file:bg-blue-100 transition-all" />
                        @error('imgFuncionFile') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-blue-900 mb-1">Memorandum (PDF/DOC/IMG Requerido):</label>
                        <input type="file" wire:model="imgMemoFile" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-900 hover:file:bg-blue-100 transition-all" />
                        @error('imgMemoFile') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                     <div>
                        <label class="block text-sm font-semibold text-blue-900 mb-1">Memorandum Inicial (PDF/DOC/IMG Requerido):</label>
                        <input type="file" wire:model="imgInicialFile" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-900 hover:file:bg-blue-100 transition-all" />
                        @error('imgInicialFile') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-blue-900 mb-1">Memorandum Recurrente (PDF/DOC/IMG Opcional):</label>
                        <input type="file" wire:model="imgRecurrenteFile" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-900 hover:file:bg-blue-100 transition-all" />
                        @error('imgRecurrenteFile') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-blue-900 mb-1">Otros (PDF/DOC/IMG Opcional):</label>
                        <input type="file" wire:model="imgOtroFile" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-900 hover:file:bg-blue-100 transition-all" />
                        @error('imgOtroFile') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                </div>
            </div>

            <div class="flex justify-center mt-8">
                <button type="submit" class="px-8 py-2 text-lg rounded-xl shadow-lg bg-blue-900/90 text-yellow-200 hover:bg-blue-800 hover:text-white transition-all font-bold border border-blue-200/40">
                    Guardar Documentos
                </button>
            </div>
        </form>
    </div>
</div>
