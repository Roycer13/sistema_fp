<div class="relative min-h-screen bg-gray-100 bg-center bg-no-repeat bg-cover" style="background-image: url('/profesiones/fondotam-blanco.png');">
  <!-- Overlay azul-gris translúcido -->
  <div class="absolute inset-0 bg-gradient-to-br from-blue-900/70 via-gray-700/60 to-gray-400/40 backdrop-blur-md z-0"></div>

  <div class="relative z-10 max-w-5xl mx-auto mt-10 mb-10 bg-white/80 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-gray-200/40">
    <div class="relative mb-8 w-full text-center">
      <h1 class="text-3xl font-extrabold text-blue-700">Formulario de Datos Personales</h1>
      <p class="text-lg text-gray-600 mt-1">Completa tu información personal, editando la información necesaria</p>
      <hr class="mt-4 border-t-2 border-yellow-200 w-1/2 mx-auto">
    </div>

    <form wire:submit.prevent="guardar" class="space-y-8">
      @csrf
      <a href="{{ route('datos.index') }}"
        class="inline-block px-6 py-2 rounded-xl bg-gradient-to-r from-yellow-400/90 to-yellow-600/90 text-gray-900 font-bold shadow-lg hover:from-yellow-500 hover:to-yellow-700 hover:scale-105 transition-all border border-yellow-200/40 backdrop-blur">
        Retornar a la anterior pagina
      </a>
      <!-- Foto -->
      <div class="flex justify-center">
        @if ($newFoto)
          <img src="{{ $newFoto->temporaryUrl() }}" class="h-32 w-28 object-cover border border-gray-300 rounded shadow">
        @elseif ($datos->foto)
          <img src="{{ asset('storage/' . $datos->foto) }}" class="h-32 w-28 object-cover border border-gray-300 rounded shadow">
        @else
          <div class="h-32 w-28 flex items-center justify-center text-blue-500 border border-dashed border-blue-300 rounded shadow">FOTO</div>
        @endif
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Subir nueva fotografía</label>
        <input type="file" wire:model="newFoto" accept="image/*" class="mt-1 block w-full text-sm text-gray-900 border border-gray-300 rounded cursor-pointer">
        @error('newFoto') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
      </div>

      <!-- 1. Profesión -->
      <div class="p-6 border-2 border-yellow-300 bg-yellow-50/40 rounded-xl shadow-inner">
        <h2 class="text-lg font-bold text-blue-900 mb-4 tracking-wide">1. PROFESIÓN</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label class="block text-sm font-semibold text-gray-700">Profesión y Especialidad</label>
            <input type="text" wire:model="especialidad" class="mt-1 block w-full border border-gray-300 rounded shadow-sm text-shadow-gray-950 text-sm">
            @error('especialidad') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700">Cargo Institucional</label>
            <input type="text" wire:model="grado" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
            @error('grado') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
          </div>
        </div>
      </div>

      <!-- 2. Datos Personales -->
      <div class="p-6 border-2 border-yellow-300 bg-yellow-50/40 rounded-xl shadow-inner">
        <h2 class="text-lg font-bold text-blue-900 mb-4 tracking-wide">2. DATOS PERSONALES</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label class="block text-sm font-semibold text-gray-700">Nombres</label>
            <input type="text" wire:model="nombres" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700">Apellido Paterno</label>
            <input type="text" wire:model="apellido_pat" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700">Apellido Materno</label>
            <input type="text" wire:model="apellido_mat" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700">Fecha de Nacimiento</label>
            <input type="date" wire:model="fecha_nac" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
          </div>
        </div>
      </div>

      <!-- 3. Lugar de Nacimiento -->
      <div class="p-6 border-2 border-yellow-300 bg-yellow-50/40 rounded-xl shadow-inner">
        <h2 class="text-lg font-bold text-blue-900 mb-4 tracking-wide">3. LUGAR DE NACIMIENTO</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <div>
            <label class="block text-sm font-semibold text-gray-700">Provincia</label>
            <input type="text" wire:model="provincia" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700">Cantón</label>
            <input type="text" wire:model="canton" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700">Departamento</label>
            <input type="text" wire:model="departamento" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
          </div>
        </div>
      </div>
      <!-- 4. Datos Generales -->
      <div class="p-6 border-2 border-yellow-300 bg-yellow-50/40 rounded-xl shadow-inner">
        <h2 class="text-lg font-bold text-blue-900 mb-4 tracking-wide">4. DATOS GENERALES</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label class="block text-sm font-semibold text-gray-700">Fecha de Egreso (militares)</label>
            <input type="date" wire:model="fecha_egres" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700">Instituto de Egreso (militares)</label>
            <input type="text" wire:model="inst_egres" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700">Carnet Militar (militares)</label>
            <input type="text" wire:model="carnet_mil" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700">Carnet de Identidad</label>
            <input type="text" wire:model="carnet" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
          </div>

        </div>
      </div>

      <!-- 5. Sanidad -->
      <div class="p-6 border-2 border-yellow-300 bg-yellow-50/40 rounded-xl shadow-inner">
        <h2 class="text-lg font-bold text-blue-900 mb-4 tracking-wide">5. SANIDAD</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
            <label class="block text-sm font-semibold text-gray-700">N° de Seguro</label>
            <input type="text" wire:model="seguro" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700">Tipo de Sangre</label>
            <input type="text" wire:model="tipo_sangre" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700">Alergias</label>
            <input type="text" wire:model="alergias" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
          </div>
        </div>
      </div>

      <!-- 6. Estado Civil -->
      <div class="p-6 border-2 border-yellow-300 bg-yellow-50/40 rounded-xl shadow-inner">
        <h2 class="text-lg font-bold text-blue-900 mb-4 tracking-wide">6. ESTADO CIVIL</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label class="block text-sm font-semibold text-gray-700">Estado Civil</label>
            <input type="text" wire:model="estado_civil" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700">Apellido Casada</label>
            <input type="text" wire:model="apellido_casada" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
          </div>
        </div>
      </div>

      <!-- 7. Datos de Contacto -->
      <div class="p-6 border-2 border-yellow-300 bg-yellow-50/40 rounded-xl shadow-inner">
        <h2 class="text-lg font-bold text-blue-900 mb-4 tracking-wide">7. DATOS DE CONTACTO</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <div>
            <label class="block text-sm font-semibold text-gray-700">Domicilio</label>
            <input type="text" wire:model="domicilio" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700">Celular</label>
            <input type="text" wire:model="celular" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700">Email</label>
            <input type="email" wire:model="email" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
          </div>
        </div>
      </div>

      <!-- 8. Contacto de Emergencia -->
      <div class="p-6 border-2 border-yellow-300 bg-yellow-50/40 rounded-xl shadow-inner">
        <h2 class="text-lg font-bold text-blue-900 mb-4 tracking-wide">8. CONTACTO DE EMERGENCIA</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label class="block text-sm font-semibold text-gray-700">Nombre del Contacto</label>
            <input type="text" wire:model="contacto_emer" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700">Celular del Contacto</label>
            <input type="text" wire:model="celular_emer" class="mt-1 block w-full border border-gray-300 rounded shadow-sm">
          </div>
        </div>
      </div>

      <div class="text-center">
        <button type="submit" class="mt-4 px-8 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded shadow">
          Guardar Cambios
        </button>
      </div>
    </form>
  </div>
</div>
