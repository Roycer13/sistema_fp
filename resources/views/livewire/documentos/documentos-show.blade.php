@use('Illuminate\Support\Str')

<div class="relative min-h-screen bg-gray-100 bg-center bg-no-repeat bg-cover"
     style="background-image: url('/profesiones/fondotam-blanco.png');">

    <div class="absolute inset-0 bg-gradient-to-br from-blue-900/80 via-gray-700/50 to-gray-500/30 backdrop-blur-md z-0"></div>

    <div class="relative z-10 max-w-6xl mx-auto py-10 px-6">

        <!-- ENCABEZADO -->
        <div class="text-center mb-10">
            <h1 class="text-4xl font-extrabold text-yellow-400 drop-shadow-lg tracking-wide uppercase">
                Expediente Digital del Personal
            </h1>
            <p class="text-lg text-gray-200 font-semibold mt-2">
                Vista general de los documentos almacenados
            </p>
            <div class="mt-4 w-32 h-1 bg-yellow-500 mx-auto rounded-full shadow-lg"></div>
        </div>

        <!-- LISTA DE DOCUMENTOS -->
        @php
            $documentos = [
                ['campo' => $documento->carnet, 'label' => 'Carnet de Identidad'],
                ['campo' => $documento->croquis, 'label' => 'Croquis de Domicilio'],
                ['campo' => $documento->titulo, 'label' => 'Título Profesional'],
                ['campo' => $documento->contrato, 'label' => 'Contrato Vigente'],
                ['campo' => $documento->libreta, 'label' => 'Libreta Militar'],
                ['campo' => $documento->img_funcion, 'label' => 'Documento de Función'],
                ['campo' => $documento->img_memo, 'label' => 'Memorándum'],
                ['campo' => $documento->img_inicial, 'label' => 'Memorándum Inicial'],
                ['campo' => $documento->img_recurrente, 'label' => 'Memorándum Recurrente'],
                ['campo' => $documento->img_otro, 'label' => 'Otros Documentos'],
            ];
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

            @foreach($documentos as $doc)
                @php
                    $archivo = $doc['campo'];
                    $ext = $archivo ? Str::lower(pathinfo($archivo, PATHINFO_EXTENSION)) : null;
                @endphp

                <div class="bg-white/80 backdrop-blur-lg rounded-2xl shadow-xl border border-gray-200 overflow-hidden hover:shadow-2xl transition-all">

                    <div class="p-4 bg-blue-900/90 border-b border-yellow-300 flex justify-between items-center">
                        <span class="text-yellow-300 text-sm font-bold uppercase tracking-wide">
                            {{ $doc['label'] }}
                        </span>

                        @if($archivo)
                            <span class="text-xs bg-yellow-400 text-blue-900 px-2 py-1 rounded-full font-extrabold shadow">
                                DIGITALIZADO
                            </span>
                        @else
                            <span class="text-xs bg-red-700 text-white px-2 py-1 rounded-full font-bold shadow">
                                NO CARGADO
                            </span>
                        @endif
                    </div>

                    <div class="h-56 bg-gray-50 flex items-center justify-center p-3">

                        @if($archivo)

                            {{-- IMAGEN --}}
                            @if(in_array($ext, ['jpg','jpeg','png']))
                                <img src="{{ asset('storage/'.$archivo) }}"
                                     class="max-h-52 mx-auto rounded-lg shadow-lg object-contain">

                            {{-- PDF --}}
                            @elseif($ext === 'pdf')
                                <embed src="{{ asset('storage/'.$archivo) }}"
                                       type="application/pdf"
                                       class="w-full h-52 rounded-lg shadow">

                            {{-- FORMATOS DESCONOCIDOS --}}
                            @else
                                <div class="text-center text-gray-500">
                                    <svg class="w-16 h-16 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M12 4v16m8-8H4"></path>
                                    </svg>
                                    <p class="text-xs font-semibold">Archivo no compatible</p>
                                </div>
                            @endif

                        @else

                            <div class="text-center text-gray-400">
                                <svg class="w-16 h-16 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M18.364 18.364A9 9 0 005.636 5.636m12.728
                                          12.728A9 9 0 015.636 5.636"></path>
                                </svg>
                                <p class="text-sm italic">Sin documento</p>
                            </div>

                        @endif
                    </div>

                    {{-- PIE DE TARJETA --}}
                    @if($archivo)
                        <div class="bg-white/70 p-3 text-center">
                            <a href="{{ asset('storage/'.$archivo) }}"
                               target="_blank"
                               class="text-blue-700 hover:text-blue-900 font-bold text-sm underline tracking-wide">
                                Ver Documento Completo
                            </a>
                        </div>
                    @endif

                </div>

            @endforeach

        </div>

        <!-- BOTÓN VOLVER -->
        <div class="mt-12 text-center">
            <a href="{{ route('documentos.index') }}"
               class="inline-flex items-center justify-center px-8 py-3 text-base font-bold text-blue-900 bg-yellow-400/80
                      border border-yellow-500 rounded-full shadow-lg hover:bg-yellow-500 hover:scale-105 transition-all">

                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Volver al Listado
            </a>
        </div>

    </div>
</div>
