{{-- resources/views/livewire/documentos/documentos-create.blade.php --}}
<div class="relative min-h-screen bg-gray-100 bg-center bg-no-repeat bg-cover"
     style="background-image: url('/profesiones/fondotam-blanco.png');">

    {{-- Overlay --}}
    <div class="absolute inset-0 bg-gradient-to-br from-blue-900/70 via-gray-700/60 to-gray-400/40 backdrop-blur-md z-0"></div>

    <div class="relative z-10 max-w-5xl mx-auto mt-10 mb-10 bg-white/85 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-gray-200/40">

        {{-- Encabezado --}}
        <div class="mb-6 text-center">
            <flux:heading size="xl" level="1"
                          class="text-3xl text-yellow-600 font-extrabold drop-shadow-lg tracking-wide">
                {{ __('Carga de Documentos Personales') }}
            </flux:heading>
            <flux:subheading size="lg"
                             class="text-base text-gray-700 font-semibold drop-shadow mt-2">
                {{ __('Selecciona los archivos correspondientes a cada categoría del expediente') }}
            </flux:subheading>
            <flux:separator variant="subtle" class="mt-4" />
        </div>

        {{-- Mensajes de sesión --}}
        @session('message')
            <div class="flex items-center p-4 mb-4 text-green-800 border-l-4 border-green-500 bg-green-50/90 rounded shadow">
                <svg class="flex-shrink-0 w-6 h-6 mr-3 text-green-600" xmlns="http://www.w3.org/2000/svg"
                     fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-semibold">{{ $value }}</span>
            </div>
        @endsession

        @session('error')
            <div class="flex items-center p-4 mb-4 text-red-800 border-l-4 border-red-500 bg-red-50/90 rounded shadow">
                <svg class="flex-shrink-0 w-6 h-6 mr-3 text-red-600" xmlns="http://www.w3.org/2000/svg"
                     fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M6 18L18 6M6 6l12 12"/>
                </svg>
                <span class="font-semibold">{{ $value }}</span>
            </div>
        @endsession

        {{-- Botón regresar --}}
        <div class="mb-6 flex justify-between items-center">
            <a href="{{ route('documentos.index') }}"
               class="inline-flex items-center px-4 py-2 rounded-xl bg-gray-100 text-gray-800 text-sm font-semibold shadow hover:bg-gray-200 transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 19l-7-7 7-7"/>
                </svg>
                Volver a la lista
            </a>

            <span class="text-xs text-gray-500">
                Tamaño máximo: 5 MB | Formatos: PDF, JPG, PNG (según el campo)
            </span>
        </div>

        {{-- Formulario --}}
        <form wire:submit.prevent="guardar" class="space-y-8">
            @csrf

            {{-- 1. Documentos obligatorios --}}
            <div class="p-6 border-2 border-yellow-300 bg-yellow-50/60 rounded-xl shadow-inner">
                <h2 class="text-lg font-bold text-blue-900 mb-4 tracking-wide flex items-center gap-2">
                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-blue-900 text-yellow-300 text-sm font-black">
                        1
                    </span>
                    <span>Documentos Obligatorios</span>
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    {{-- Carnet --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Carnet de Identidad (PDF) <span class="text-red-500">*</span>
                        </label>

                        <div class="flex items-center gap-3">
                            <label class="inline-flex items-center px-4 py-2 rounded-xl bg-blue-900 text-yellow-100 text-xs font-semibold shadow cursor-pointer hover:bg-blue-800 transition">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M4 12l4-4m0 0l4 4m-4-4v12"/>
                                </svg>
                                Seleccionar archivo
                                <input type="file"
                                       wire:model="carnetFile"
                                       accept="application/pdf"
                                       class="sr-only">
                            </label>

                            <div class="flex-1 text-xs text-gray-600 truncate">
                                @if ($carnetFile)
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="w-3 h-3 text-green-500" fill="currentColor"
                                             viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                  d="M16.707 5.293a1 1 0 010 1.414L8.414 15l-4.121-4.121a1 1 0 111.414-1.414L8.414 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                  clip-rule="evenodd"/>
                                        </svg>
                                        {{ $carnetFile->getClientOriginalName() }}
                                    </span>
                                @else
                                    <span class="italic text-gray-400">
                                        Ningún archivo seleccionado
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="mt-1">
                            @error('carnetFile')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                            <div wire:loading wire:target="carnetFile"
                                 class="text-xs text-blue-600 mt-0.5">
                                Subiendo carnet...
                            </div>
                        </div>
                    </div>

                    {{-- Título --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Título profesional (PDF / DOC / DOCX) <span class="text-red-500">*</span>
                        </label>

                        <div class="flex items-center gap-3">
                            <label class="inline-flex items-center px-4 py-2 rounded-xl bg-blue-900 text-yellow-100 text-xs font-semibold shadow cursor-pointer hover:bg-blue-800 transition">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M4 12l4-4m0 0l4 4m-4-4v12"/>
                                </svg>
                                Seleccionar archivo
                                <input type="file"
                                       wire:model="tituloFile"
                                       accept=".pdf,.doc,.docx"
                                       class="sr-only">
                            </label>

                            <div class="flex-1 text-xs text-gray-600 truncate">
                                @if ($tituloFile)
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="w-3 h-3 text-green-500" fill="currentColor"
                                             viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                  d="M16.707 5.293a1 1 0 010 1.414L8.414 15l-4.121-4.121a1 1 0 111.414-1.414L8.414 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                  clip-rule="evenodd"/>
                                        </svg>
                                        {{ $tituloFile->getClientOriginalName() }}
                                    </span>
                                @else
                                    <span class="italic text-gray-400">
                                        Ningún archivo seleccionado
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="mt-1">
                            @error('tituloFile')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                            <div wire:loading wire:target="tituloFile"
                                 class="text-xs text-blue-600 mt-0.5">
                                Subiendo título...
                            </div>
                        </div>
                    </div>

                    {{-- Contrato --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Contrato (PDF) <span class="text-red-500">*</span>
                        </label>

                        <div class="flex items-center gap-3">
                            <label class="inline-flex items-center px-4 py-2 rounded-xl bg-blue-900 text-yellow-100 text-xs font-semibold shadow cursor-pointer hover:bg-blue-800 transition">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M4 12l4-4m0 0l4 4m-4-4v12"/>
                                </svg>
                                Seleccionar archivo
                                <input type="file"
                                       wire:model="contratoFile"
                                       accept="application/pdf"
                                       class="sr-only">
                            </label>

                            <div class="flex-1 text-xs text-gray-600 truncate">
                                @if ($contratoFile)
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="w-3 h-3 text-green-500" fill="currentColor"
                                             viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                  d="M16.707 5.293a1 1 0 010 1.414L8.414 15l-4.121-4.121a1 1 0 111.414-1.414L8.414 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                  clip-rule="evenodd"/>
                                        </svg>
                                        {{ $contratoFile->getClientOriginalName() }}
                                    </span>
                                @else
                                    <span class="italic text-gray-400">
                                        Ningún archivo seleccionado
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="mt-1">
                            @error('contratoFile')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                            <div wire:loading wire:target="contratoFile"
                                 class="text-xs text-blue-600 mt-0.5">
                                Subiendo contrato...
                            </div>
                        </div>
                    </div>

                    {{-- Croquis --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Croquis de domicilio (PDF / JPG / PNG) <span class="text-red-500">*</span>
                        </label>

                        <div class="flex items-center gap-3">
                            <label class="inline-flex items-center px-4 py-2 rounded-xl bg-blue-900 text-yellow-100 text-xs font-semibold shadow cursor-pointer hover:bg-blue-800 transition">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M4 12l4-4m0 0l4 4m-4-4v12"/>
                                </svg>
                                Seleccionar archivo
                                <input type="file"
                                       wire:model="croquisFile"
                                       accept="application/pdf,image/jpeg,image/png"
                                       class="sr-only">
                            </label>

                            <div class="flex-1 text-xs text-gray-600 truncate">
                                @if ($croquisFile)
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="w-3 h-3 text-green-500" fill="currentColor"
                                             viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                  d="M16.707 5.293a1 1 0 010 1.414L8.414 15l-4.121-4.121a1 1 0 111.414-1.414L8.414 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                  clip-rule="evenodd"/>
                                        </svg>
                                        {{ $croquisFile->getClientOriginalName() }}
                                    </span>
                                @else
                                    <span class="italic text-gray-400">
                                        Ningún archivo seleccionado
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="mt-1">
                            @error('croquisFile')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                            <div wire:loading wire:target="croquisFile"
                                 class="text-xs text-blue-600 mt-0.5">
                                Subiendo croquis...
                            </div>
                        </div>
                    </div>
                </div>

                <p class="mt-3 text-xs text-gray-500">
                    Los campos marcados con <span class="text-red-500">*</span> son obligatorios para el registro inicial.
                </p>
            </div>

            {{-- 2. Documentos complementarios --}}
            <div class="p-6 border-2 border-yellow-300 bg-yellow-50/60 rounded-xl shadow-inner">
                <h2 class="text-lg font-bold text-blue-900 mb-4 tracking-wide flex items-center gap-2">
                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-blue-900 text-yellow-300 text-sm font-black">
                        2
                    </span>
                    <span>Documentos Complementarios</span>
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    {{-- Libreta --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Libreta de servicio (PDF / JPG / PNG)
                        </label>

                        <div class="flex items-center gap-3">
                            <label class="inline-flex items-center px-4 py-2 rounded-xl bg-blue-900 text-yellow-100 text-xs font-semibold shadow cursor-pointer hover:bg-blue-800 transition">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M4 12l4-4m0 0l4 4m-4-4v12"/>
                                </svg>
                                Seleccionar archivo
                                <input type="file"
                                       wire:model="libretaFile"
                                       accept="application/pdf,image/jpeg,image/png"
                                       class="sr-only">
                            </label>

                            <div class="flex-1 text-xs text-gray-600 truncate">
                                @if ($libretaFile)
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="w-3 h-3 text-green-500" fill="currentColor"
                                             viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                  d="M16.707 5.293a1 1 0 010 1.414L8.414 15l-4.121-4.121a1 1 0 111.414-1.414L8.414 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                  clip-rule="evenodd"/>
                                        </svg>
                                        {{ $libretaFile->getClientOriginalName() }}
                                    </span>
                                @else
                                    <span class="italic text-gray-400">
                                        Ningún archivo seleccionado
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="mt-1">
                            @error('libretaFile')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                            <div wire:loading wire:target="libretaFile"
                                 class="text-xs text-blue-600 mt-0.5">
                                Subiendo libreta...
                            </div>
                        </div>
                    </div>

                    {{-- Memorándum de función --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Memorándum de función (PDF / JPG / PNG)
                        </label>

                        <div class="flex items-center gap-3">
                            <label class="inline-flex items-center px-4 py-2 rounded-xl bg-blue-900 text-yellow-100 text-xs font-semibold shadow cursor-pointer hover:bg-blue-800 transition">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M4 12l4-4m0 0l4 4m-4-4v12"/>
                                </svg>
                                Seleccionar archivo
                                <input type="file"
                                       wire:model="imgFuncionFile"
                                       accept="application/pdf,image/jpeg,image/png"
                                       class="sr-only">
                            </label>

                            <div class="flex-1 text-xs text-gray-600 truncate">
                                @if ($imgFuncionFile)
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="w-3 h-3 text-green-500" fill="currentColor"
                                             viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                  d="M16.707 5.293a1 1 0 010 1.414L8.414 15l-4.121-4.121a1 1 0 111.414-1.414L8.414 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                  clip-rule="evenodd"/>
                                        </svg>
                                        {{ $imgFuncionFile->getClientOriginalName() }}
                                    </span>
                                @else
                                    <span class="italic text-gray-400">
                                        Ningún archivo seleccionado
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="mt-1">
                            @error('imgFuncionFile')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                            <div wire:loading wire:target="imgFuncionFile"
                                 class="text-xs text-blue-600 mt-0.5">
                                Subiendo memorándum de función...
                            </div>
                        </div>
                    </div>

                    {{-- Memorándum --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Memorándum (PDF / JPG / PNG) <span class="text-red-500">*</span>
                        </label>

                        <div class="flex items-center gap-3">
                            <label class="inline-flex items-center px-4 py-2 rounded-xl bg-blue-900 text-yellow-100 text-xs font-semibold shadow cursor-pointer hover:bg-blue-800 transition">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M4 12l4-4m0 0l4 4m-4-4v12"/>
                                </svg>
                                Seleccionar archivo
                                <input type="file"
                                       wire:model="imgMemoFile"
                                       accept="application/pdf,image/jpeg,image/png"
                                       class="sr-only">
                            </label>

                            <div class="flex-1 text-xs text-gray-600 truncate">
                                @if ($imgMemoFile)
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="w-3 h-3 text-green-500" fill="currentColor"
                                             viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                  d="M16.707 5.293a1 1 0 010 1.414L8.414 15l-4.121-4.121a1 1 0 111.414-1.414L8.414 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                  clip-rule="evenodd"/>
                                        </svg>
                                        {{ $imgMemoFile->getClientOriginalName() }}
                                    </span>
                                @else
                                    <span class="italic text-gray-400">
                                        Ningún archivo seleccionado
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="mt-1">
                            @error('imgMemoFile')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                            <div wire:loading wire:target="imgMemoFile"
                                 class="text-xs text-blue-600 mt-0.5">
                                Subiendo memorándum...
                            </div>
                        </div>
                    </div>

                    {{-- Memorándum inicial --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Memorándum inicial (PDF / JPG / PNG) <span class="text-red-500">*</span>
                        </label>

                        <div class="flex items-center gap-3">
                            <label class="inline-flex items-center px-4 py-2 rounded-xl bg-blue-900 text-yellow-100 text-xs font-semibold shadow cursor-pointer hover:bg-blue-800 transition">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M4 12l4-4m0 0l4 4m-4-4v12"/>
                                </svg>
                                Seleccionar archivo
                                <input type="file"
                                       wire:model="imgInicialFile"
                                       accept="application/pdf,image/jpeg,image/png"
                                       class="sr-only">
                            </label>

                            <div class="flex-1 text-xs text-gray-600 truncate">
                                @if ($imgInicialFile)
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="w-3 h-3 text-green-500" fill="currentColor"
                                             viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                  d="M16.707 5.293a1 1 0 010 1.414L8.414 15l-4.121-4.121a1 1 0 111.414-1.414L8.414 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                  clip-rule="evenodd"/>
                                        </svg>
                                        {{ $imgInicialFile->getClientOriginalName() }}
                                    </span>
                                @else
                                    <span class="italic text-gray-400">
                                        Ningún archivo seleccionado
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="mt-1">
                            @error('imgInicialFile')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                            <div wire:loading wire:target="imgInicialFile"
                                 class="text-xs text-blue-600 mt-0.5">
                                Subiendo memorándum inicial...
                            </div>
                        </div>
                    </div>

                    {{-- Memorándum recurrente --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Memorándum recurrente (PDF / JPG / PNG)
                        </label>

                        <div class="flex items-center gap-3">
                            <label class="inline-flex items-center px-4 py-2 rounded-xl bg-blue-900 text-yellow-100 text-xs font-semibold shadow cursor-pointer hover:bg-blue-800 transition">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M4 12l4-4m0 0l4 4m-4-4v12"/>
                                </svg>
                                Seleccionar archivo
                                <input type="file"
                                       wire:model="imgRecurrenteFile"
                                       accept="application/pdf,image/jpeg,image/png"
                                       class="sr-only">
                            </label>

                            <div class="flex-1 text-xs text-gray-600 truncate">
                                @if ($imgRecurrenteFile)
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="w-3 h-3 text-green-500" fill="currentColor"
                                             viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                  d="M16.707 5.293a1 1 0 010 1.414L8.414 15l-4.121-4.121a1 1 0 111.414-1.414L8.414 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                  clip-rule="evenodd"/>
                                        </svg>
                                        {{ $imgRecurrenteFile->getClientOriginalName() }}
                                    </span>
                                @else
                                    <span class="italic text-gray-400">
                                        Ningún archivo seleccionado
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="mt-1">
                            @error('imgRecurrenteFile')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                            <div wire:loading wire:target="imgRecurrenteFile"
                                 class="text-xs text-blue-600 mt-0.5">
                                Subiendo memorándum recurrente...
                            </div>
                        </div>
                    </div>

                    {{-- Otro documento --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            Otro documento (PDF / JPG / PNG)
                        </label>

                        <div class="flex items-center gap-3">
                            <label class="inline-flex items-center px-4 py-2 rounded-xl bg-blue-900 text-yellow-100 text-xs font-semibold shadow cursor-pointer hover:bg-blue-800 transition">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M4 12l4-4m0 0l4 4m-4-4v12"/>
                                </svg>
                                Seleccionar archivo
                                <input type="file"
                                       wire:model="imgOtroFile"
                                       accept="application/pdf,image/jpeg,image/png"
                                       class="sr-only">
                            </label>

                            <div class="flex-1 text-xs text-gray-600 truncate">
                                @if ($imgOtroFile)
                                    <span class="inline-flex items-center gap-1">
                                        <svg class="w-3 h-3 text-green-500" fill="currentColor"
                                             viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                  d="M16.707 5.293a1 1 0 010 1.414L8.414 15l-4.121-4.121a1 1 0 111.414-1.414L8.414 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                  clip-rule="evenodd"/>
                                        </svg>
                                        {{ $imgOtroFile->getClientOriginalName() }}
                                    </span>
                                @else
                                    <span class="italic text-gray-400">
                                        Ningún archivo seleccionado
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="mt-1">
                            @error('imgOtroFile')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                            <div wire:loading wire:target="imgOtroFile"
                                 class="text-xs text-blue-600 mt-0.5">
                                Subiendo otro documento...
                            </div>
                        </div>
                    </div>
                </div>

                <p class="mt-3 text-xs text-gray-500">
                    Estos documentos complementan tu expediente y facilitan el proceso administrativo.
                </p>
            </div>

            {{-- Botones --}}
            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('documentos.index') }}"
                   class="px-5 py-2 rounded-xl bg-gray-200 text-gray-800 text-sm font-semibold shadow hover:bg-gray-300 transition">
                    Cancelar
                </a>
                <button type="submit"
                        class="px-6 py-2 rounded-xl bg-blue-700 text-white text-sm font-bold shadow-lg hover:bg-blue-800 hover:scale-105 transition">
                    Guardar Documentos
                </button>
            </div>
        </form>
    </div>
</div>
