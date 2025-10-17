<div class="relative min-h-screen bg-gray-100 bg-center bg-no-repeat bg-cover" style="background-image: url('/profesiones/fondotam-blanco.png');">
    <div class="absolute inset-0 bg-gradient-to-br from-blue-900/70 via-gray-700/60 to-gray-400/40 backdrop-blur-md z-0"></div>

    <div class="relative z-10 max-w-4xl mx-auto mt-10 mb-10 bg-white/80 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-gray-200/40">
        <div class="mb-8 w-full text-center">
            <h1 class="text-3xl font-extrabold text-blue-700 drop-shadow-lg tracking-wide">Editar Documentos</h1>
            <p class="text-lg text-gray-700 font-semibold drop-shadow mt-2 mb-6">Actualiza la información y carga nuevos archivos si es necesario</p>
            <hr class="mt-4 border-t-2 border-yellow-200 w-1/2 mx-auto">
        </div>

        <div class="flex justify-end mb-6">
            <a href="{{ route('documentos.index') }}" class="px-4 py-2 rounded-lg bg-gradient-to-r from-yellow-400/90 to-yellow-600/90 text-gray-900 font-bold shadow hover:from-yellow-500 hover:to-yellow-700 hover:scale-105 transition-all border border-yellow-200/40 backdrop-blur">
                Volver
            </a>
        </div>

        <form wire:submit.prevent="guardar" enctype="multipart/form-data" class="space-y-8">
            @php
                $campos = [
                    ['campo' => 'carnetFile', 'label' => 'Carnet (PDF Requerido):'],
                    ['campo' => 'tituloFile', 'label' => 'Título (PDF/DOC Requerido):'],
                    ['campo' => 'contratoFile', 'label' => 'Contrato (PDF/DOC Opcional):'],
                    ['campo' => 'libretaFile', 'label' => 'Libreta (PDF/IMG Opcional):'],
                    ['campo' => 'croquisFile', 'label' => 'Croquis (PDF/IMG Requerido):'],
                    ['campo' => 'imgFuncionFile', 'label' => 'Documento de Función:'],
                    ['campo' => 'imgMemoFile', 'label' => 'Memorandum (PDF/IMG Requerido):'],
                    ['campo' => 'imgInicialFile', 'label' => 'Memorandum Inicial (PDF/IMG Requerido):'],
                    ['campo' => 'imgRecurrenteFile', 'label' => 'Memorandum Recurrente (PDF/IMG Opcional):'],
                    ['campo' => 'imgOtroFile', 'label' => 'Otros Documentos (Opcional):'],
                ];
            @endphp

            <div class="p-6 border-2 border-yellow-300 bg-yellow-50/40 rounded-xl shadow-inner">
                <h2 class="text-lg font-bold text-blue-900 mb-4 tracking-wide">Archivos del Documento</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach ($campos as $c)
                        <div>
                            <label class="block text-sm font-semibold text-blue-900 mb-1">{{ $c['label'] }}</label>
                            <input type="file" wire:model="{{ $c['campo'] }}" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-900 hover:file:bg-blue-100 transition-all" />
                            @error($c['campo']) <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            <div wire:loading wire:target="{{ $c['campo'] }}" class="text-xs text-blue-700 mt-1">Subiendo {{ strtolower(str_replace('File', '', $c['campo'])) }}...</div>

                            @php
                                $prev = $documento->{str_replace('File', '', $c['campo'])} ?? null;
                            @endphp

                            @if ($prev)
                                <div class="mt-3 bg-gray-50 p-3 rounded border border-gray-200 text-center">
                                    @php $ext = pathinfo($prev, PATHINFO_EXTENSION); @endphp
                                    @if(in_array($ext, ['jpg', 'jpeg', 'png']))
                                        <img src="{{ asset('storage/' . $prev) }}" alt="Vista previa" class="h-32 mx-auto rounded shadow">
                                    @elseif($ext === 'pdf')
                                        <embed src="{{ asset('storage/' . $prev) }}" type="application/pdf" class="mx-auto w-full h-48 border rounded shadow" />
                                    @else
                                        <span class="text-gray-400">Archivo no disponible</span>
                                    @endif
                                    <p class="mt-2 text-sm text-gray-600 truncate">{{ basename($prev) }}</p>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-center mt-8">
                <button type="submit" class="px-8 py-2 text-lg rounded-xl shadow-lg bg-blue-900/90 text-yellow-200 hover:bg-blue-800 hover:text-white transition-all font-bold border border-blue-200/40">
                    Guardar Cambios
                </button>
            </div>
        </form>
    </div>
</div>
