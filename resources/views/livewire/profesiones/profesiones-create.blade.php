<div class="relative min-h-screen bg-gradient-to-br from-yellow-100 via-white to-blue-100 p-6">
  <!-- Overlay -->
  <div class="absolute inset-0 bg-gradient-to-br from-blue-900/70 via-gray-700/60 to-gray-400/40 backdrop-blur-md z-0"></div>

  <div class="relative z-10 max-w-5xl mx-auto mt-10 mb-10 bg-white/90 backdrop-blur-lg rounded-3xl shadow-2xl ring-1 ring-black/5">
    <!-- Header -->
    <div class="px-8 pt-8">
      <div class="text-center">
        <h1 class="text-3xl md:text-4xl font-extrabold text-blue-900 drop-shadow-sm tracking-tight">
          Formulario Académico y Laboral
        </h1>
        <p class="text-base md:text-lg text-gray-600 mt-2 font-medium">
          Completa la información académica, títulos adicionales y experiencia laboral
        </p>
        <div class="mt-4 flex justify-center">
          <hr class="border-t-2 border-yellow-300 w-1/2 rounded">
        </div>
      </div>

      <div class="mt-6 flex justify-between">
        <a href="{{ route('profesiones.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-gradient-to-r from-emerald-500 to-emerald-600 text-white font-semibold shadow hover:shadow-lg hover:scale-[1.01] transition">
          <svg class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 01-.02 1.06L8.83 10l3.94 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z" clip-rule="evenodd"/></svg>
          Volver
        </a>
      </div>
    </div>

    <div class="px-8 pb-10">
      <form wire:submit.prevent="guardar" class="space-y-10">

        {{-- SECCIÓN PRINCIPAL --}}
        <section class="border border-yellow-300/60 bg-yellow-50/50 p-6 rounded-2xl shadow-inner">
          <div class="flex items-center justify-between mb-5">
            <h2 class="text-xl font-bold text-blue-900 flex items-center gap-2">
              <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-yellow-200 text-blue-900 text-sm font-black">1</span>
              Información Académica Principal
            </h2>
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800 ring-1 ring-yellow-200">
              Requerido
            </span>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-5">
            <flux:input wire:model="profesion" type="text" label="Profesión" placeholder="Ej: Ingeniero en Sistemas" />
            <flux:input wire:model="cargo" type="text" label="Cargo" placeholder="Ej: Asesor del área…" />
            <flux:input wire:model="grado_aca" type="text" label="Grado Académico" placeholder="Licenciatura / Maestría" />
            <flux:input wire:model="descripcion" type="text" label="Descripción" placeholder="Descripción breve del título" />
            <flux:input wire:model="gestion" type="date" label="Fecha de realización" />
            <flux:input wire:model="instituto" type="text" label="Instituto" placeholder="Nombre del instituto" />
            <flux:input wire:model="ciudad_pais" type="text" label="Ciudad / País" placeholder="Ej: La Paz, Bolivia" />
            <flux:input wire:model="folio_g" type="text" label="Número de Folio" placeholder="Folio correspondiente" />
          </div>
        </section>

        {{-- TÍTULOS ADICIONALES --}}
        @for ($i = 1; $i <= 2; $i++)
          <section class="border border-blue-300/60 bg-blue-50/50 p-6 rounded-2xl shadow-inner">
            <div class="flex items-center justify-between mb-5">
              <h2 class="text-xl font-bold text-blue-900 flex items-center gap-2">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-blue-200 text-blue-900 text-sm font-black">{{ $i+1 }}</span>
                Otro Título Académico {{ $i }}
              </h2>
              <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 ring-1 ring-blue-200">
                Opcional
              </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-5">
              <flux:input wire:model="titulo{{ $i }}" type="text" label="Título" placeholder="Ej: Diplomado en Gestión Pública" />
              <flux:input wire:model="descripcion{{ $i }}" type="text" label="Descripción" placeholder="Breve descripción" />
              <flux:input wire:model="gestion{{ $i }}" type="date" label="Fecha de realización" />
              <flux:input wire:model="instituto{{ $i }}" type="text" label="Instituto" placeholder="Nombre del instituto" />
              <flux:input wire:model="ciudad_pais{{ $i }}" type="text" label="Ciudad / País" placeholder="Ej: Cochabamba, Bolivia" />
              <flux:input wire:model="folio_g{{ $i }}" type="text" label="Número de Folio" placeholder="Número de registro" />
            </div>
          </section>
        @endfor

        {{-- EXPERIENCIA LABORAL --}}
        <section class="border border-gray-300/70 bg-gray-50 p-6 rounded-2xl shadow-inner">
          <div class="flex items-center justify-between mb-5">
            <h2 class="text-xl font-bold text-blue-900 flex items-center gap-2">
              <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-gray-200 text-slate-800 text-sm font-black">4</span>
              Experiencia Laboral
            </h2>
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-800 ring-1 ring-gray-200">
              Opcional
            </span>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-5">
            <flux:input wire:model="xp_desde" type="date" label="Desde" />
            <flux:input wire:model="xp_hasta" type="date" label="Hasta" />
            <flux:input wire:model="xp_cargo" type="text" label="Cargo anterior" placeholder="Ej: Jefe de Proyectos" />
            <flux:input wire:model="xp_nom_empre" type="text" label="Empresa" placeholder="Nombre de la empresa" />
            <flux:input wire:model="motivo" type="text" label="Motivo de salida" placeholder="Razón de finalización del contrato" />
            <flux:input wire:model="xp_folio" type="text" label="Número de Folio" placeholder="Folio correspondiente" />
          </div>
        </section>

        {{-- ACCIONES --}}
        <div class="mt-10">
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <!-- Guardar -->
            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-blue-600 text-white font-semibold shadow-lg hover:bg-blue-700 hover:shadow-xl transition">
              <svg class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor"><path d="M17 8a1 1 0 01-1 1H4a1 1 0 010-2h12a1 1 0 011 1z"/><path d="M3 5a2 2 0 012-2h6l4 4v8a2 2 0 01-2 2H5a2 2 0 01-2-2V5z"/></svg>
              Añade tu Información
            </button>

            <!-- Cursos Aeronáuticos -->
            <a href="{{ route('cursos_aereo.create') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-indigo-600 text-white font-semibold shadow-lg hover:bg-indigo-700 hover:shadow-xl transition">
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M2.5 19.5l19-7-19-7 5 7-5 7zm7.5-7h4l-2 3-2-3z"/></svg>
              Añadir Cursos Aeronáuticos
            </a>

            <!-- Cursos Otros -->
            <a href="{{ route('cursos_otro.create') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-violet-600 text-white font-semibold shadow-lg hover:bg-violet-700 hover:shadow-xl transition">
              <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3l4 4H8l4-4zm-7 8h14v9H5v-9z"/></svg>
              Añadir Cursos Otros
            </a>
          </div>

          <!-- Tips -->
          <p class="mt-4 text-xs text-gray-500 text-center">
            También puedes cargar primero tus cursos y volver luego a completar este formulario.
          </p>
        </div>
      </form>
    </div>
  </div>
</div>
