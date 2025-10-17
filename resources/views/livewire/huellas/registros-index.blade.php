<!-- registros-index.blade.php mejorado visualmente -->
<div class="relative min-h-screen bg-gray-100 bg-center bg-no-repeat bg-cover" style="background-image: url('/profesiones/fondotam-blanco.png');">
  <div class="absolute inset-0 bg-gradient-to-br from-blue-900/70 via-gray-700/60 to-gray-400/40 backdrop-blur-md z-0"></div>

  <div class="relative z-10 mb-8 w-full max-w-6xl mx-auto bg-white/70 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-gray-200/40">
    <h1 class="text-4xl text-yellow-600 font-extrabold text-center">Gestión de Huellas y Accesos</h1>
    <p class="text-lg text-gray-700 font-semibold text-center mt-2">Administra las huellas digitales y monitorea el historial de accesos.</p>
  </div>

  <div class="relative z-10 max-w-6xl mx-auto space-y-8">
    <div class="flex justify-end">
      <a href="{{ route('huellas.create') }}" class="inline-flex items-center px-6 py-2 rounded-xl bg-gradient-to-r from-yellow-400/90 to-yellow-600/90 text-gray-900 font-bold shadow-lg hover:from-yellow-500 hover:to-yellow-700 transition border border-yellow-200/40 backdrop-blur">
        + Registrar Nueva Huella
      </a>
    </div>

    <div>
      <h2 class="text-xl font-semibold text-gray-700 mb-4">Huellas Digitales Registradas</h2>
      <div class="overflow-x-auto rounded-2xl shadow-2xl bg-white/80 backdrop-blur-lg border border-gray-200/40">
        <table class="w-full text-sm text-left text-gray-900">
          <thead class="text-xs uppercase bg-gradient-to-r from-blue-900/80 to-gray-400/60 text-yellow-200">
            <tr>
              <th class="px-6 py-3">ID Sensor</th>
              <th class="px-6 py-3">Usuario Asignado</th>
              <th class="px-6 py-3">Estado</th>
              <th class="px-6 py-3">Fecha Registro</th>
              <th class="px-6 py-3 text-center">Acciones</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($huellas as $huella)
            <tr class="odd:bg-gray-100 even:bg-white hover:bg-yellow-50 transition">
              <td class="px-6 py-3 font-bold text-blue-900">{{ $huella->id }}</td>
              <td class="px-6 py-3 text-gray-800">{{ $huella->user?->name ?? 'Sin asignar' }}</td>
              <td class="px-6 py-3">{{ $huella->authorized ? '✅ Sí' : '❌ No' }}</td>
              <td class="px-6 py-3 text-gray-700">{{ $huella->created_at->format('d/m/Y') }}</td>
              <td class="px-6 py-3 text-center space-x-2">
                @if(!$huella->authorized)
                  <button wire:click="authorizeFingerprint({{ $huella->id }})" class="px-3 py-1 rounded-lg bg-green-500 text-white hover:bg-green-600 transition text-xs font-semibold">Autorizar</button>
                  <a href="{{ route('huellas.edit', $huella->id) }}" class="px-3 py-1 rounded-lg bg-blue-500 text-white hover:bg-blue-600 transition text-xs font-semibold">Editar</a>
                @else
                  <span class="text-sm font-medium text-green-700">Autorizado</span>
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

    <div wire:poll.5s>
      <h2 class="text-xl font-semibold text-gray-700 mb-4">Historial de Accesos Recientes</h2>
      <div class="overflow-x-auto rounded-2xl shadow-2xl bg-white/80 backdrop-blur-lg border border-gray-200/40">
        <table class="w-full text-sm text-left text-gray-900">
          <thead class="text-xs uppercase bg-gradient-to-r from-blue-900/80 to-gray-400/60 text-yellow-200">
            <tr>
              <th class="px-6 py-3">Usuario</th>
              <th class="px-6 py-3">Fecha y Hora</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($accesos as $acceso)
            <tr class="odd:bg-gray-100 even:bg-white hover:bg-yellow-50 transition">
              <td class="px-6 py-3 font-bold text-blue-900">{{ $acceso->user->name ?? 'Sin usuario' }}</td>
              <td class="px-6 py-3 text-gray-700">{{ \Carbon\Carbon::parse($acceso->ultimo_acceso)->format('d/m/Y H:i:s') }}</td>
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
</div>
