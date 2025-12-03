<div class="relative min-h-screen bg-gradient-to-br from-yellow-50 via-white to-blue-50 p-6">
  <div class="absolute inset-0 bg-gradient-to-br from-blue-900/60 via-gray-700/50 to-gray-400/40 backdrop-blur-md z-0"></div>

  <div class="relative z-10 max-w-3xl mx-auto bg-white/90 backdrop-blur rounded-2xl shadow-2xl p-6 border border-gray-200/40">
    <div class="flex items-center justify-between mb-4">
      <h1 class="text-2xl font-extrabold text-blue-800">Editar Curso Aéreo</h1>
      <a href="{{ route('cursos_aereo.index') }}" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg">⬅ Volver</a>
    </div>

    <form wire:submit.prevent="actualizar" class="space-y-6">
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-semibold text-gray-600">ID Curso Aéreo (FK en Profesiones)</label>
          <input type="number" wire:model.defer="id_CAereo" class="w-full px-3 py-2 border rounded-lg text-sm">
          @error('id_CAereo') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-600">Año-Mes</label>
          <input type="text" wire:model.defer="ano_mes" placeholder="YYYY-MM" class="w-full px-3 py-2 border rounded-lg text-sm">
          @error('ano_mes') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>
        <div class="sm:col-span-2">
          <label class="block text-xs font-semibold text-gray-600">Nombre del Evento</label>
          <input type="text" wire:model.defer="nombre_evento" class="w-full px-3 py-2 border rounded-lg text-sm">
          @error('nombre_evento') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-600">Duración</label>
          <input type="text" wire:model.defer="duracion" class="w-full px-3 py-2 border rounded-lg text-sm">
          @error('duracion') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>
        <div>
          <label class="block text-xs font-semibold text-gray-600">N° Folio</label>
          <input type="text" wire:model.defer="n_folio" class="w-full px-3 py-2 border rounded-lg text-sm">
          @error('n_folio') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <div class="sm:col-span-2">
          <label class="block text-xs font-semibold text-gray-600">Documento actual</label>
          @if($documentoActual)
            <a href="{{ Storage::disk('public')->url($documentoActual) }}" target="_blank" class="text-blue-600 hover:underline">
              Ver PDF actual
            </a>
          @else
            <span class="text-gray-400">—</span>
          @endif
        </div>

        <div class="sm:col-span-2">
          <label class="block text-xs font-semibold text-gray-600">Reemplazar documento (PDF)</label>
          <input type="file" wire:model="nuevoDocumento" accept="application/pdf" class="w-full px-3 py-2 border rounded-lg text-sm">
          @error('nuevoDocumento') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
          <div wire:loading wire:target="nuevoDocumento" class="text-xs text-gray-500 mt-1">Subiendo…</div>
        </div>
      </div>

      <div class="pt-2 flex items-center gap-3">
        <button type="submit" class="px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded-xl shadow">
          Guardar cambios
        </button>
        <a href="{{ route('cursos_aereo.show', $cursoId) }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 rounded-xl">Ver</a>
      </div>
    </form>
  </div>
</div>
