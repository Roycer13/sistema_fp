<div class="relative min-h-screen bg-gray-100 bg-center bg-no-repeat bg-cover"
     style="background-image: url('/profesiones/fondotam-blanco.png');">

    <div class="absolute inset-0 bg-gradient-to-br from-blue-900/80 via-gray-800/50 to-gray-500/30 backdrop-blur-sm z-0"></div>

    <div class="relative z-10 w-full max-w-7xl mx-auto p-6">

        <div class="mb-8 bg-white/90 backdrop-blur-xl rounded-3xl shadow-2xl p-8 border border-white/20">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="text-center md:text-left">
                    <h1 class="text-4xl font-black text-transparent bg-clip-text bg-gradient-to-r from-blue-900 to-blue-600 drop-shadow-sm tracking-tight">
                        {{ __('Control de Asistencias') }}
                    </h1>
                    <p class="text-lg text-gray-600 font-medium mt-2 flex items-center justify-center md:justify-start gap-2">
                        <svg class="w-5 h-5 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        {{ __('Marcaciones del día: ') }} <span class="text-blue-800 font-bold">{{ \Carbon\Carbon::parse($fechaHoy)->format('d/m/Y') }}</span>
                    </p>
                </div>

                <div class="flex flex-wrap justify-center gap-3">
                    @can('asistencias.crear')
                    <a href="{{ route('asistencias.create') }}"
                       class="group relative inline-flex items-center justify-center px-6 py-3 text-sm font-bold text-white transition-all duration-200 bg-yellow-500 font-pj rounded-xl focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-600 hover:bg-yellow-600 shadow-lg hover:shadow-yellow-500/40">
                        <span class="absolute top-0 right-0 flex w-3 h-3 -mt-1 -mr-1">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-yellow-200 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-yellow-300"></span>
                        </span>
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Registrar Manual
                    </a>
                    @endcan

                    <a href="{{ route('asistencias.reporte.diario') }}"
                       class="inline-flex items-center justify-center px-6 py-3 text-sm font-bold text-white transition-all duration-200 bg-blue-900 font-pj rounded-xl focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-900 hover:bg-blue-800 shadow-lg hover:shadow-blue-900/40">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        Reporte PDF
                    </a>
                </div>
            </div>
        </div>

        @session('success')
        <div class="flex items-center p-4 mb-6 text-green-800 border-l-4 border-green-500 bg-green-50/90 rounded-r-xl shadow-md animate-fade-in-down" role="alert">
            <svg class="flex-shrink-0 w-6 h-6 mr-3 text-green-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span class="font-bold">{{ $value }}</span>
        </div>
        @endsession

        @can('asistencias.ver')
        <div class="mb-6 relative max-w-md mx-auto md:mx-0">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <input type="text"
                   wire:model.live.debounce.300ms="filtro"
                   placeholder="Buscar por apellido, nombre o ID..."
                   class="block w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl leading-5 bg-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm shadow-sm transition duration-150 ease-in-out">
        </div>
        @endcan

        <div class="bg-white/80 backdrop-blur-md rounded-2xl shadow-xl border border-white/40 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full whitespace-nowrap">
                    <thead>
                        <tr class="bg-gray-50/80 border-b border-gray-200 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                        @can('asistencias.ver')
                            <th class="px-6 py-4">ID</th>
                        @endcan
                            <th class="px-6 py-4">Personal</th>
                            <th class="px-6 py-4">
                                <button wire:click.prevent="ordenar('apellido_pat')" class="group flex items-center space-x-1 hover:text-blue-600 focus:outline-none">
                                    <span>Nombre Completo</span>
                                    <span class="text-gray-400 group-hover:text-blue-500">
                                        @if ($ordenarPor == 'apellido_pat')
                                            {{ $direccionOrden == 'asc' ? '▲' : '▼' }}
                                        @else
                                            ↕
                                        @endif
                                    </span>
                                </button>
                            </th>
                            <th class="px-6 py-4 text-center">Estado</th>
                            <th class="px-6 py-4 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($datos as $fila)
                        <tr class="hover:bg-blue-50/50 transition-colors duration-150 ease-in-out group">
                        @can('asistencias.ver')
                            <td class="px-6 py-4 text-sm text-gray-500 font-mono">
                                #{{ $fila->user_id }}
                            </td>
                        @endcan
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="h-12 w-12 rounded-full ring-2 ring-white shadow-md overflow-hidden relative">
                                        @if($fila->foto)
                                            <img src="{{ asset('storage/' . $fila->foto) }}" alt="" class="h-full w-full object-cover">
                                        @else
                                            <div class="h-full w-full bg-gray-200 flex items-center justify-center text-gray-400 font-bold">
                                                {{ substr($fila->nombres, 0, 1) }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <div class="text-sm font-bold text-gray-900 group-hover:text-blue-700">
                                    {{ $fila->apellido_pat }} {{ $fila->apellido_mat }}
                                </div>
                                <div class="text-sm text-gray-500">{{ $fila->nombres }}</div>
                            </td>

                            <td class="px-6 py-4 text-center">
                                @php
                                    $ingreso = $fila->registrado_a;
                                    $salida  = $fila->salida_a;
                                @endphp

                                @if ($ingreso && $salida)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 border border-green-200">
                                        <span class="w-1.5 h-1.5 mr-1.5 bg-green-500 rounded-full"></span>
                                        Completado
                                    </span>
                                @elseif ($ingreso && !$salida)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 border border-yellow-200">
                                        <span class="w-1.5 h-1.5 mr-1.5 bg-yellow-500 rounded-full animate-pulse"></span>
                                        En turno
                                    </span>
                                @elseif (!$ingreso && $salida)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800 border border-orange-200">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                        Falta Ingreso
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 border border-red-200">
                                        Ausente
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-right text-sm font-medium">
                                <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                    @can('asistencias.mostrar')
                                    <a href="{{ route('asistencias.show', $fila->user_id) }}" class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 p-2 rounded-lg transition-colors" title="Ver detalle">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    @endcan

                                    @can('asistencias.editar')
                                    <a href="{{ route('asistencias.edit', $fila->user_id) }}" class="text-yellow-600 hover:text-yellow-900 bg-yellow-50 hover:bg-yellow-100 p-2 rounded-lg transition-colors" title="Editar">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </a>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                                    <p class="text-gray-500 text-lg font-medium">No se encontraron registros</p>
                                    <p class="text-gray-400 text-sm">Intenta ajustar los filtros de búsqueda</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                {{ $datos->links() }}
            </div>
        </div>
    </div>
</div>
