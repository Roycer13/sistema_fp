<div class="relative min-h-screen bg-gray-100 bg-center bg-no-repeat bg-cover" style="background-image: url('/profesiones/fondotam-blanco.png');">
  <!-- Overlay azul-gris translúcido -->
  <div class="absolute inset-0 bg-gradient-to-br from-blue-900/70 via-gray-700/60 to-gray-400/40 backdrop-blur-md z-0"></div>

  <div class="relative z-10 max-w-5xl mx-auto mt-10 mb-10 bg-white/80 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-gray-200/40">
    <div class="relative mb-8 w-full text-center">
      <h1 class="text-3xl font-extrabold text-blue-700">Formulario de Datos Personales</h1>
      <p class="text-lg text-gray-600 mt-1">Completa tu información personal según formato institucional</p>
      <hr class="mt-4 border-t-2 border-yellow-200 w-1/2 mx-auto">
    </div>
{{-- Debajo del <div class="relative z-10 max-w-5xl ..."> justo antes del <form> --}}
<script>
  document.addEventListener('alpine:init', () => {
    window.addEventListener('toast', e => {
      const { type, message } = e.detail;
      // Aquí muestra tu alerta: SweetAlert/Toastr/tu componente
      // Ejemplo simple:
      alert((type === 'error' ? '❌ ' : '✅ ') + message);
    });

    window.addEventListener('focus-field', e => {
      const name = e.detail.name;
      // Busca el primer input con name o wire:model que coincida y haz foco
      const input = document.querySelector(`[name="${name}"], [wire\\:model][wire\\:model*="${name}"]`);
      if (input) input.focus();
    });
  });
</script>



    <form wire:submit.prevent="guardar" class="space-y-8">
      @csrf
      <a href="{{ route('datos.index') }}"
        class="inline-block px-6 py-2 rounded-xl bg-gradient-to-r from-yellow-400/90 to-yellow-600/90 text-gray-900 font-bold shadow-lg hover:from-yellow-500 hover:to-yellow-700 hover:scale-105 transition-all border border-yellow-200/40 backdrop-blur">
        Retornar a la anterior pagina
      </a>

      <!-- Foto -->
      <div class="flex justify-end mb-6">
        @if ($fotoFile)
          <img src="{{ $fotoFile->temporaryUrl() }}" class="h-32 w-28 object-cover border border-gray-300 rounded shadow">
        @else
          <div class="h-32 w-28 flex items-center justify-center text-blue-500 border border-dashed border-blue-300 rounded shadow">FOTO</div>
        @endif
      </div>
      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700">Subir Fotografía</label>
        <div>
          <label class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-bold rounded shadow cursor-pointer hover:bg-blue-700">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1M12 12v6m0 0l-3-3m3 3l3-3M16 8a4 4 0 01-8 0 4 4 0 018 0z" />
            </svg>
            Seleccionar imagen
            <input type="file" wire:model="fotoFile" class="hidden" accept="image/*">
          </label>
        </div>
            @error('fotoFile') <span class="text-red-500 text-sm">{{ "Espacio Obligatorio" }}</span> @enderror
      </div>

      <!-- 1. Profesión -->
      <div class="p-6 border-2 border-yellow-300 bg-yellow-50/40 rounded-xl shadow-inner">
        <h2 class="text-lg font-bold text-blue-900 mb-4 tracking-wide">1. PROFESIÓN</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label class="block text-sm font-semibold text-gray-700">Profesión y Especialidad</label>
            <input type="text" wire:model.defer="especialidad" class="mt-1 block w-full border border-gray-300 rounded shadow-sm text-shadow-gray-950 text-sm">
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700">Cargo Institucional</label>
            <input type="text" wire:model.defer="grado" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
            @error('grado') <span class="text-red-500 text-sm">{{ "Espacio Obligatorio" }}</span> @enderror
          </div>
        </div>
      </div>

      <!-- 2. Datos Personales -->
      <div class="p-6 border-2 border-yellow-300 bg-yellow-50/40 rounded-xl shadow-inner">
        <h2 class="text-lg font-bold text-blue-900 mb-4 tracking-wide">2. DATOS PERSONALES</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label class="block text-sm font-semibold text-gray-700">Nombres</label>
            <input type="text" wire:model.defer="nombres" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
            @error('nombres') <span class="text-red-500 text-sm">{{ "Espacio Obligatorio" }}</span> @enderror
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700">Apellido Paterno</label>
            <input type="text" wire:model.defer="apellido_pat" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
            @error('apellido_pat') <span class="text-red-500 text-sm">{{ "Espacio Obligatorio" }}</span> @enderror
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700">Apellido Materno</label>
            <input type="text" wire:model.defer="apellido_mat" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700">Fecha de Nacimiento</label>
            <input type="date" wire:model.defer="fecha_nac" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
            @error('fecha_nac') <span class="text-red-500 text-sm">{{ "Espacio Obligatorio" }}</span> @enderror
          </div>
        </div>
      </div>

      <!-- 3. Lugar de Nacimiento -->
      <div class="p-6 border-2 border-yellow-300 bg-yellow-50/40 rounded-xl shadow-inner">
        <h2 class="text-lg font-bold text-blue-900 mb-4 tracking-wide">3. LUGAR DE NACIMIENTO</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <div>
            <label class="block text-sm font-semibold text-gray-700">Provincia</label>
            <input type="text" wire:model.defer="provincia" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
            @error('provincia') <span class="text-red-500 text-sm">{{ "Espacio Obligatorio" }}</span> @enderror
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700">Cantón</label>
            <input type="text" wire:model.defer="canton" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
            @error('canton') <span class="text-red-500 text-sm">{{ "Espacio Obligatorio" }}</span> @enderror
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700">Departamento</label>
            <input type="text" wire:model.defer="departamento" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
            @error('departamento') <span class="text-red-500 text-sm">{{ "Espacio Obligatorio" }}</span> @enderror
          </div>
        </div>
      </div>
      <!-- 4. Datos Generales -->
      <div class="p-6 border-2 border-yellow-300 bg-yellow-50/40 rounded-xl shadow-inner">
        <h2 class="text-lg font-bold text-blue-900 mb-4 tracking-wide">4. DATOS GENERALES</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label class="block text-sm font-semibold text-gray-700">Fecha de Egreso (militares)</label>
            <input type="date" wire:model.defer="fecha_egres" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700">Instituto de Egreso (militares)</label>
            <input type="text" wire:model.defer="inst_egres" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700">Carnet Militar (militares)</label>
            <input type="text" wire:model.defer="carnet_mil" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700">Carnet de Identidad</label>
            <input type="text" wire:model.defer="carnet" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
            @error('carnet') <span class="text-red-500 text-sm">{{ "Espacio Obligatorio" }}</span> @enderror
          </div>

        </div>
      </div>

      <!-- 5. Sanidad -->
      <div class="p-6 border-2 border-yellow-300 bg-yellow-50/40 rounded-xl shadow-inner">
        <h2 class="text-lg font-bold text-blue-900 mb-4 tracking-wide">5. SANIDAD</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
            <label class="block text-sm font-semibold text-gray-700">N° de Seguro</label>
            <input type="text" wire:model.defer="seguro" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
            @error('seguro') <span class="text-red-500 text-sm">{{ "Espacio Obligatorio" }}</span> @enderror
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700">Tipo de Sangre</label>
            <input type="text" wire:model.defer="tipo_sangre" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
            @error('tipo_sangre') <span class="text-red-500 text-sm">{{ "Espacio Obligatorio" }}</span> @enderror
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700">Alergias</label>
            <input type="text" wire:model.defer="alergias" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
            @error('alergias') <span class="text-red-500 text-sm">{{ "Espacio Obligatorio (poner ninguno en caso de no tener)" }}</span> @enderror
          </div>
        </div>
      </div>

      <!-- 6. Estado Civil -->
      <div class="p-6 border-2 border-yellow-300 bg-yellow-50/40 rounded-xl shadow-inner">
        <h2 class="text-lg font-bold text-blue-900 mb-4 tracking-wide">6. ESTADO CIVIL</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label class="block text-sm font-semibold text-gray-700">Estado Civil</label>
            <input type="text" wire:model.defer="estado_civil" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
            @error('tipo_sangre') <span class="text-red-500 text-sm">{{ "Espacio Obligatorio" }}</span> @enderror
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700">Apellido Casada</label>
            <input type="text" wire:model.defer="apellido_casada" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
          </div>
        </div>
      </div>

      <!-- 7. Datos de Contacto -->
      <div class="p-6 border-2 border-yellow-300 bg-yellow-50/40 rounded-xl shadow-inner">
        <h2 class="text-lg font-bold text-blue-900 mb-4 tracking-wide">7. DATOS DE CONTACTO</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <div>
            <label class="block text-sm font-semibold text-gray-700">Domicilio</label>
            <input type="text" wire:model.defer="domicilio" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
            @error('domicilio') <span class="text-red-500 text-sm">{{ "Espacio Obligatorio" }}</span> @enderror
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700">Celular</label>
            <input type="text" wire:model.defer="celular" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
            @error('celular') <span class="text-red-500 text-sm">{{ "Espacio Obligatorio" }}</span> @enderror
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700">Email</label>
            <input type="email" wire:model.defer="email" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
            @error('email') <span class="text-red-500 text-sm">{{ "Espacio Obligatorio" }}</span> @enderror
          </div>
        </div>
      </div>

      <!-- 8. Contacto de Emergencia -->
      <div class="p-6 border-2 border-yellow-300 bg-yellow-50/40 rounded-xl shadow-inner">
        <h2 class="text-lg font-bold text-blue-900 mb-4 tracking-wide">8. CONTACTO DE EMERGENCIA</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label class="block text-sm font-semibold text-gray-700">Nombre del Contacto</label>
            <input type="text" wire:model.defer="contacto_emer" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
            @error('contacto_emer') <span class="text-red-500 text-sm">{{ "Espacio Obligatorio" }}</span> @enderror
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700">Celular del Contacto</label>
            <input type="text" wire:model.defer="celular_emer" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
            @error('celular_emer') <span class="text-red-500 text-sm">{{ "Espacio Obligatorio" }}</span> @enderror
          </div>
        </div>
      </div>

      <div class="text-center">
        <button type="submit" class="mt-4 px-8 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded shadow">
          Guardar Información
        </button>
      </div>
    </form>
  </div>
  <!-- MODAL de resultado de guardado -->
<div x-data="{ open: @entangle('modalOpen') }" x-show="open"
     x-cloak
     class="fixed inset-0 z-50 flex items-center justify-center">
  <!-- FONDO -->
  <div class="absolute inset-0 bg-black/40" @click="open=false"></div>

  <!-- CONTENIDO -->
  <div class="relative z-10 w-full max-w-xl bg-white rounded-2xl shadow-2xl p-6">
    <div class="flex items-start gap-3">
      @if($percent >= 100)
        <div class="shrink-0 mt-1">
          <svg class="w-7 h-7 text-green-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M5 13l4 4L19 7" />
          </svg>
        </div>
      @else
        <div class="shrink-0 mt-1">
          <svg class="w-7 h-7 text-yellow-500" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 9v2m0 4h.01M12 5a7 7 0 100 14 7 7 0 000-14z" />
          </svg>
        </div>
      @endif

      <div class="grow">
        <h3 class="text-lg font-bold text-gray-800">
          {{ $modalMessage }}
        </h3>

        <p class="text-sm text-gray-600 mt-1">
          Porcentaje global de expediente: <span class="font-semibold">{{ $percent }}%</span>
        </p>

        @if($percent < 100 && count($missingBySection))
          <div class="mt-4 max-h-64 overflow-y-auto pr-2 space-y-3">
            @foreach($missingBySection as $sec)
              <div class="border rounded-lg p-3 bg-gray-50">
                <p class="font-semibold text-gray-800">
                  {{ $sec['label'] }}
                  @if(isset($sec['percent'])) <span class="text-xs text-gray-500">({{ $sec['percent'] }}%)</span> @endif
                </p>
                <ul class="list-disc ml-5 text-sm text-gray-700 mt-1">
                  @foreach($sec['items'] as $item)
                    <li>{{ $item }}</li>
                  @endforeach
                </ul>
              </div>
            @endforeach
          </div>
        @endif

        <div class="mt-6 flex justify-end gap-3">
          @if($percent < 100)
            <button wire:click="rememberAndGoIndex"
                    class="px-4 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700">
              Lo recordaré
            </button>
          @else
            <a href="{{ route('datos.index') }}"
               class="px-4 py-2 bg-green-600 text-white rounded-xl hover:bg-green-700">
              Ir al listado
            </a>
          @endif

          <button @click="open=false"
                  class="px-4 py-2 bg-gray-200 text-gray-800 rounded-xl hover:bg-gray-300">
            Cerrar
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

</div>
