<div class="relative min-h-screen bg-gray-100 bg-center bg-no-repeat bg-cover p-6 md:p-8" style="background-image: url('/profesiones/fondotam-blanco.png');">

    {{-- Capa de degradado y blur --}}
    <div class="absolute inset-0 bg-gradient-to-br from-blue-900/80 via-gray-800/50 to-gray-500/30 backdrop-blur-sm z-0"></div>

    <main class="relative z-10 w-full max-w-7xl mx-auto space-y-6 md:space-y-8">

        {{-- ENCABEZADO PRINCIPAL --}}
        <section class="bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl border border-white/30 px-6 py-6 md:px-10 md:py-8 transition-transform duration-500 hover:scale-[1.01]">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="text-center md:text-left">
                    <h1 class="text-3xl md:text-4xl font-black text-transparent bg-clip-text bg-gradient-to-r from-blue-900 to-blue-600 tracking-tight uppercase">
                        Gestión de Roles
                    </h1>
                    <p class="mt-2 text-sm md:text-base text-gray-700 font-medium">
                        Administración centralizada de perfiles, permisos y niveles de acceso del sistema TAM-EP.
                    </p>
                    <div class="mt-4 w-24 h-1 bg-gradient-to-r from-yellow-400 to-yellow-600 mx-auto md:mx-0 rounded-full shadow-md"></div>
                </div>

                {{-- Botón Crear Rol --}}
                @can('roles.crear')
                    <div class="flex justify-center md:justify-end">
                        <a href="{{ route('roles.create') }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-gradient-to-r from-yellow-400 to-yellow-600 text-gray-900 font-bold shadow-lg hover:from-yellow-500 hover:to-yellow-700 hover:scale-[1.02] transition-all duration-300 border border-yellow-200/60">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Crear nuevo rol</span>
                        </a>
                    </div>
                @endcan
            </div>
        </section>

        {{-- ALERTA DE ÉXITO --}}
        @if (session('success'))
            <div class="flex items-start gap-3 p-4 md:p-5 mb-2 text-gray-900 border-l-4 border-emerald-500 bg-emerald-50/90 rounded-2xl shadow-lg">
                <div class="mt-0.5">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="text-sm md:text-base font-semibold">
                        {{ session('success') }}
                    </p>
                </div>
            </div>
        @endif

        {{-- CONTENEDOR TABLA --}}
        <section class="bg-white/90 backdrop-blur-lg rounded-3xl shadow-2xl border border-gray-200/60 overflow-hidden">
            {{-- Encabezado de sección / resumen --}}
            <div class="px-4 md:px-6 py-4 border-b border-gray-200/70 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                <div>
                    <h2 class="text-base md:text-lg font-bold text-blue-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Roles registrados
                    </h2>
                    <p class="text-xs md:text-sm text-gray-600">
                        Total: <span class="font-semibold">{{ $roles->count() }}</span> rol(es) configurado(s).
                    </p>
                </div>

                {{-- (Opcional) Barra de búsqueda - Livewire/Blade --}}
                {{-- Si ya tenemos búsqueda en el componente Livewire podemos usar esto:
                <div class="w-full md:w-64">
                    <input type="text"
                           wire:model.debounce.500ms="search"
                           placeholder="Buscar rol o permiso..."
                           class="w-full px-3 py-2 text-sm border border-gray-300 rounded-full shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500/70 focus:border-blue-500/70">
                </div>
                --}}
            </div>

            {{-- TABLA RESPONSIVE --}}
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-900">
                    <thead class="text-xs uppercase bg-gradient-to-r from-blue-900/90 to-blue-700/80 text-yellow-100 shadow">
                        <tr>
                            <th class="px-4 md:px-6 py-3 md:py-4 font-extrabold tracking-wider">ID</th>
                            <th class="px-4 md:px-6 py-3 md:py-4 font-extrabold tracking-wider">Nombre del rol</th>
                            <th class="px-4 md:px-6 py-3 md:py-4 font-extrabold tracking-wider">Permisos asignados</th>
                            <th class="px-4 md:px-6 py-3 md:py-4 font-extrabold tracking-wider text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($roles as $rol)
                            <tr class="border-b border-gray-200/80 odd:bg-white even:bg-gray-50 hover:bg-yellow-50/70 transition-colors duration-150">

                                {{-- ID --}}
                                <td class="px-4 md:px-6 py-3 md:py-4 font-bold text-blue-900 align-top">
                                    #{{ $rol->id }}
                                </td>

                                {{-- Nombre --}}
                                <td class="px-4 md:px-6 py-3 md:py-4 text-blue-800 font-semibold align-top">
                                    {{ $rol->name }}
                                </td>

                                {{-- Permisos --}}
                                <td class="px-4 md:px-6 py-3 md:py-4 align-top">
                                    @if ($rol->permissions->isEmpty())
                                        <span class="inline-flex items-center text-xs font-medium px-3 py-1 rounded-full text-gray-500 bg-gray-100 border border-gray-200">
                                            Sin permisos asignados
                                        </span>
                                    @else
                                        <div class="flex flex-wrap gap-1">
                                            @foreach ($rol->permissions as $permisos)
                                                <span class="inline-flex items-center text-[11px] font-medium px-2.5 py-1 rounded-full text-blue-800 bg-blue-50 border border-blue-200/70">
                                                    {{ $permisos->name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>

                                {{-- Acciones --}}
                                <td class="px-4 md:px-6 py-3 md:py-4">
                                    <div class="flex flex-wrap gap-2 justify-center">

                                        {{-- Ver --}}
                                        <a href="{{ route('roles.show', $rol->id) }}"
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-blue-800/90 text-yellow-200 hover:bg-blue-900 transition shadow-md text-[11px] font-semibold border border-blue-300/40">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            Ver
                                        </a>

                                        {{-- Editar --}}
                                        <a href="{{ route('roles.edit', $rol->id) }}"
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-yellow-400/95 text-gray-900 hover:bg-yellow-500 transition shadow-md text-[11px] font-semibold border border-yellow-200/60">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                            </svg>
                                            Editar
                                        </a>

                                        {{-- Borrar --}}
                                        <button
                                            wire:click="delete({{ $rol->id }})"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-red-700/90 text-white hover:bg-red-800 transition shadow-md text-[11px] font-semibold border border-red-300/50"
                                            onclick="confirm('¿Estás seguro de que quieres eliminar este rol? Esta acción es irreversible.') || event.stopImmediatePropagation()">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                            Borrar
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            {{-- Separador visual cada 4 filas (si queremos mantenerlo) --}}
                            @if ($loop->iteration % 4 === 0 && !$loop->last)
                                <tr class="h-3 bg-blue-50/60">
                                    <td colspan="4" class="py-0 border-t border-b border-blue-100/80"></td>
                                </tr>
                            @endif

                        @empty
                            <tr>
                                <td colspan="4" class="px-4 md:px-6 py-6 text-center text-sm text-gray-600">
                                    No se encontraron roles registrados. @can('roles.crear') <br>
                                    <span class="text-blue-800 font-semibold">
                                        Cree un nuevo rol para iniciar la configuración de permisos.
                                    </span>
                                    @endcan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Si usas paginación en $roles --}}
            {{-- <div class="px-4 md:px-6 py-4 border-t border-gray-200 bg-gray-50/80">
                {{ $roles->links() }}
            </div> --}}
        </section>
    </main>
</div>
