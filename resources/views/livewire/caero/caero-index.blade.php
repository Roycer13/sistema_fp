<div class="relative min-h-screen bg-gradient-to-br from-yellow-50 via-white to-blue-50 p-6">
  <div class="absolute inset-0 bg-gradient-to-br from-blue-900/60 via-gray-700/50 to-gray-400/40 backdrop-blur-md z-0"></div>

  <div class="relative z-10 max-w-6xl mx-auto bg-white/85 backdrop-blur rounded-2xl shadow-2xl p-6 border border-gray-200/40">
    <div class="flex items-center justify-between gap-3 mb-4">
      <h1 class="text-2xl font-extrabold text-blue-800">Cursos Aeronáuticos</h1>
      <div class="flex items-center gap-2">
        <a href="{{ route('cursos_aereo.create') }}" class="px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow text-sm">
          + Nuevo Curso Aéreo
        </a>
        <a href="{{ route('profesiones.index') }}" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-lg shadow text-sm">
          ⬅ Volver
        </a>
      </div>
    </div>

    {{-- Filtros --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-4">
      <div>
        <label class="block text-xs text-gray-600 font-semibold">Buscar</label>
        <input type="text" wire:model.debounce.400ms="buscar" placeholder="Evento / año-mes / folio"
               class="w-full px-3 py-2 border rounded-lg focus:ring-blue-500 focus:border-blue-500 text-sm">
      </div>
      <div>
        <label class="block text-xs text-gray-600 font-semibold">Ordenar por</label>
        <select wire:model="orden" class="w-full px-3 py-2 border rounded-lg text-sm">
          <option value="created_at">Creado</option>
          <option value="nombre_evento">Nombre</option>
          <option value="ano_mes">Año-Mes</option>
          <option value="n_folio">Folio</option>
        </select>
      </div>
      <div>
        <label class="block text-xs text-gray-600 font-semibold">Dirección</label>
        <select wire:model="dir" class="w-full px-3 py-2 border rounded-lg text-sm">
          <option value="desc">Descendente</option>
          <option value="asc">Ascendente</option>
        </select>
      </div>
    </div>

    {{-- Tabla --}}
    <div class="overflow-x-auto">
      <table class="min-w-full text-sm">
        <thead>
          <tr class="bg-gray-50 text-left text-gray-700">
            <th class="px-3 py-2 cursor-pointer" wire:click="ordenar('nombre_evento')">Nombre</th>
            <th class="px-3 py-2 cursor-pointer" wire:click="ordenar('ano_mes')">Año-Mes</th>
            <th class="px-3 py-2">Duración</th>
            <th class="px-3 py-2 cursor-pointer" wire:click="ordenar('n_folio')">Folio</th>
            <th class="px-3 py-2">Documento</th>
            <th class="px-3 py-2 text-right">Acciones</th>
          </tr>
        </thead>
        <tbody class="divide-y">
          @forelse($items as $it)
            <tr class="hover:bg-gray-50">
              <td class="px-3 py-2 font-medium text-gray-900">{{ $it->nombre_evento }}</td>
              <td class="px-3 py-2">{{ $it->ano_mes ?: '—' }}</td>
              <td class="px-3 py-2">{{ $it->duracion ?: '—' }}</td>
              <td class="px-3 py-2">{{ $it->n_folio ?: '—' }}</td>
              <td class="px-3 py-2">
                @if($it->documento)
                  <a href="{{ Storage::disk('public')->url($it->documento) }}"
                     target="_blank"
                     class="text-blue-600 hover:underline">Ver PDF</a>
                @else
                  <span class="text-gray-400">—</span>
                @endif
              </td>
              <td class="px-3 py-2">
                <div class="flex justify-end gap-2">
                  <a href="{{ route('cursos_aereo.show', $it->id) }}" class="px-2 py-1 text-xs bg-gray-100 hover:bg-gray-200 rounded">Ver</a>
                  <a href="{{ route('cursos_aereo.edit', $it->id) }}" class="px-2 py-1 text-xs bg-yellow-500 hover:bg-yellow-600 text-white rounded">Editar</a>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="px-3 py-6 text-center text-gray-500">No hay cursos registrados.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-4">
      {{ $items->links() }}
    </div>
  </div>
</div>
