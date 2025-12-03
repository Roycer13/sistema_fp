<div class="relative min-h-screen bg-gray-100 bg-center bg-no-repeat bg-cover p-6 md:p-8"
     style="background-image: url('/profesiones/fondotam-blanco.png');">

    {{-- Capa de degradado --}}
    <div class="absolute inset-0 bg-gradient-to-br from-blue-900/80 via-gray-800/50 to-gray-500/30 backdrop-blur-sm z-0"></div>

    <main class="relative z-10 w-full max-w-4xl mx-auto space-y-6 md:space-y-8">

        {{-- ENCABEZADO --}}
        <section class="bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl border border-white/30 px-6 py-6 md:px-10 md:py-8">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-3xl md:text-4xl font-black text-transparent bg-clip-text bg-gradient-to-r from-blue-900 to-blue-600 tracking-tight uppercase">
                        Mostrar Rol y Permisos
                    </h1>
                    <p class="mt-2 text-sm md:text-base text-gray-700 font-medium">
                        Esta es la información detallada del rol seleccionado dentro del sistema TAM-EP.
                    </p>
                    <div class="mt-4 w-24 h-1 bg-gradient-to-r from-yellow-400 to-yellow-600 rounded-full shadow-md"></div>
                </div>

                <div class="flex justify-start md:justify-end">
                    <a href="{{ route('roles.index') }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-gradient-to-r from-yellow-400 to-yellow-600 text-gray-900 text-xs md:text-sm font-bold shadow-lg hover:from-yellow-500 hover:to-yellow-700 hover:scale-[1.02] transition-all duration-300 border border-yellow-200/60">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Volver
                    </a>
                </div>
            </div>
        </section>

        {{-- DETALLE DEL ROL --}}
        <section class="bg-white/90 backdrop-blur-lg rounded-3xl shadow-2xl border border-gray-200/60">
            <div class="px-6 py-6 md:px-8 md:py-8 space-y-6">

                {{-- Nombre del rol --}}
                <div class="flex items-start gap-3">
                    <div class="mt-1">
                        <svg class="w-6 h-6 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold tracking-wide text-gray-500 uppercase">
                            Nombre del rol
                        </p>
                        <p class="mt-1 text-2xl font-extrabold text-blue-900">
                            {{ $rol->name }}
                        </p>
                    </div>
                </div>

                {{-- Permisos asignados --}}
                <div class="space-y-3">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 6v6l4 2"/>
                        </svg>
                        <p class="text-sm font-semibold text-gray-700 uppercase tracking-wide">
                            Permisos asignados
                        </p>
                    </div>

                    @if ($rol->permissions && $rol->permissions->count())
                        <div class="bg-blue-50/70 border border-blue-100/80 rounded-2xl p-4 md:p-5">
                            <div class="flex flex-wrap gap-2">
                                @foreach ($rol->permissions as $permisos)
                                    <span class="inline-flex items-center text-[11px] font-medium px-3 py-1.5 rounded-full text-blue-800 bg-blue-50 border border-blue-200/70 shadow-sm">
                                        {{ $permisos->name }}
                                    </span>

                                    {{-- Separador visual cada 4 permisos --}}
                                    @if ($loop->iteration % 4 === 0 && !$loop->last)
                                        <div class="w-full h-px my-1 border-t border-blue-100"></div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="flex items-start gap-2 bg-red-50 border border-red-200 rounded-2xl px-4 py-3">
                            <svg class="w-5 h-5 text-red-500 mt-0.5" fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 9v2m0 4h.01M4.93 4.93l14.14 14.14M12 2a10 10 0 1010 10A10.011 10.011 0 0012 2z"/>
                            </svg>
                            <p class="text-sm text-red-600">
                                Este rol no tiene permisos asignados actualmente.
                            </p>
                        </div>
                    @endif
                </div>

                {{-- Botón volver extra (para móviles) --}}
                <div class="mt-4 flex justify-end md:justify-end">
                    <a href="{{ route('roles.index') }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-gray-100 text-gray-700 text-xs md:text-sm font-semibold border border-gray-300 hover:bg-gray-200 hover:text-gray-900 transition">
                        ← Volver a la lista de roles
                    </a>
                </div>

            </div>
        </section>
    </main>
</div>
