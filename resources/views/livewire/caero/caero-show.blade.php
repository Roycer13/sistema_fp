<div class="relative min-h-screen bg-gradient-to-br from-yellow-50 via-white to-blue-50 p-6">
  <div class="absolute inset-0 bg-gradient-to-br from-blue-900/60 via-gray-700/50 to-gray-400/40 backdrop-blur-md z-0"></div>

  <div class="relative z-10 max-w-3xl mx-auto bg-white/90 backdrop-blur rounded-2xl shadow-2xl p-6 border border-gray-200/40">
    <div class="flex items-center justify-between mb-4">
      <h1 class="text-2xl font-extrabold text-blue-800">Detalle Curso Aéreo</h1>
      <div class="flex gap-2">
        <a href="{{ route('caero.edit', $curso->id) }}" class="px-3 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded-lg">Editar</a>
        <a href="{{ route('caero.index') }}" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg">⬅ Volver</a>
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
      <div><span class="text-gray-600">ID Curso Aéreo (FK):</span> <span class="font-semibold">{{ $curso->id_CAereo }}</span></div>
      <div><span class="text-gray-600">Año-Mes:</span> <span class="font-semibold">{{ $curso->ano_mes ?: '—' }}</span></div>
      <div class="sm:col-span-2"><span class="text-gray-600">Nombre del Evento:</span> <span class="font-semibold">{{ $curso->nombre_evento }}</span></div>
      <div><span class="text-gray-600">Duración:</span> <span class="font-semibold">{{ $curso->duracion ?: '—' }}</span></div>
      <div><span class="text-gray-600">Folio:</span> <span class="font-semibold">{{ $curso->n_folio ?: '—' }}</span></div>
      <div class="sm:col-span-2">
        <span class="text-gray-600">Documento:</span>
        @if($curso->documento)
          <a href="{{ Storage::disk('public')->url($curso->documento) }}" target="_blank" class="text-blue-600 hover:underline">Ver PDF</a>
        @else
          <span class="text-gray-400">—</span>
        @endif
      </div>
    </div>
  </div>
</div>
