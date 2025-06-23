<div class="space-y-8">
    {{-- Sección de Encabezado y Acciones --}}
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Gestión de Huellas y Accesos</h1>
            <p class="text-sm text-gray-500">Administra las huellas digitales y monitorea el historial de accesos.</p>
        </div>
        <a href="{{ route('huellas.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring focus:ring-indigo-300 disabled:opacity-25 transition">
            Registrar Nueva Huella
        </a>
    </div>

    {{-- Sección de Huellas Registradas --}}
    <div>
        <h2 class="text-xl font-semibold text-gray-700 mb-4">Huellas Digitales Registradas</h2>
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-2 border px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID Sensor</th>
                        <th class="p-2 border px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Usuario Asignado</th>
                        <th class="p-2 border px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                        <th class="p-2 border px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha Registro</th>
                        <th class="p-2 border px-8 py-3 text-center text-xs font-medium text-gray-500 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($huellas as $huella)
                        <tr>
                            <td class="p-2 border">{{ $huella->id }}</td>
                    <td class="p-2 border">{{ $huella->user?->name ?? 'Sin asignar' }}</td>
                    <td class="p-2 border">{{ $huella->authorized ? '✅ Sí' : '❌ No' }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $huella->created_at->format('d/m/Y') }}</td>
                            <br>
                            <td class="p-2 border px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                        @if(!$huella->authorized)
                            <button wire:click="authorizeFingerprint({{ $huella->id }})"
                                    class="bg-green-500 text-white px-3 py-2 font-medium mr-1 cursor-pointer rounded">
                                Autorizar
                            </button>
                            <a href="{{ route('huellas.edit', $huella->id) }}" class="mr-1 cursor-pointer px-3 py-3 text-xs font-medium text-white bg-blue-500 rounded">Editar</a>
                        @else
                            Autorizado
                        @endif

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">No hay huellas registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Sección de Historial de Accesos --}}
<div wire:poll.5s>
    <h2 class="text-xl font-semibold text-gray-700 mb-4">Historial de Accesos Recientes</h2>
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Usuario</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha y Hora</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($accesos as $acceso)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            {{ $acceso->user->name ?? 'Sin usuario' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ \Carbon\Carbon::parse($acceso->ultimo_acceso)->format('d/m/Y H:i:s') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="px-6 py-4 text-center text-gray-500">No hay registros de acceso.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">
            {{ $accesos->links() }}
        </div>
    </div>
</div>

</div>
