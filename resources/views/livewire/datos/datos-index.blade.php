<div class="relative min-h-screen bg-gray-100 bg-center bg-no-repeat bg-cover" style="background-image: url('/profesiones/fondotam-blanco.png');">
  <!-- Overlay degradado -->
  <div class="absolute inset-0 bg-gradient-to-br from-blue-900/70 via-gray-700/60 to-gray-400/40 backdrop-blur-md z-0"></div>

  <div class="relative z-10 mb-8 w-full max-w-6xl mx-auto bg-white/70 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-gray-200/40">
    <flux:heading size="xl" level="1" class="text-4xl text-yellow-600 font-extrabold drop-shadow-lg tracking-wide text-center">
      {{ __('Datos personales para la institución') }}
    </flux:heading>
    <flux:subheading size="lg" class="text-lg text-gray-700 font-semibold drop-shadow text-center mt-2">
      {{ __('Tabla de información personal registrada') }}
    </flux:subheading>
    <flux:separator variant="subtle" />
    @vite('/resources/css/app.css')
    @vite(['/resources/css/app.css', '/resources/js/app.js'])
  </div>

  <div class="relative z-10 max-w-6xl mx-auto">
    @session('success')
    <div class="flex items-center p-4 mb-6 text-gray-900 border-l-4 border-yellow-500 bg-yellow-50/90 rounded shadow" role="alert">
      <svg class="flex-shrink-0 w-6 h-6 mr-3 text-yellow-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
      </svg>
      <span class="font-semibold">{{ $value }}</span>
    </div>
    @endsession

    <div class="flex justify-between items-center mb-6">
      @can('datos.ver')
        <div class="w-1/3">
          <input
            type="text"
            wire:model.live.debounce.500ms="filtroCarnetMil"
            placeholder="Buscar Carnet Militar (inicio)..."
            maxlength="3"
            class="w-full px-4 py-2 text-sm border border-yellow-400 rounded-lg shadow-sm focus:outline-none focus:ring-yellow-500 focus:border-yellow-600 bg-black/90 text-white backdrop-blur"
          >
        </div>
      @endcan

      @can('datos.crear')
      <a href="{{ route('datos.create') }}"
        class="inline-block px-6 py-2 rounded-xl bg-gradient-to-r from-yellow-400/90 to-yellow-600/90 text-gray-900 font-bold shadow-lg hover:from-yellow-500 hover:to-yellow-700 hover:scale-105 transition-all border border-yellow-200/40 backdrop-blur">
        + Añadir información
      </a>
      @endcan
    </div>

    <div class="overflow-x-auto rounded-2xl shadow-2xl bg-white/80 backdrop-blur-lg border border-gray-200/40">
      <table class="w-full text-sm text-left text-gray-900">
        <thead class="text-xs uppercase bg-gradient-to-r from-blue-900/80 to-gray-400/60 text-yellow-200">
          <tr>
            @can('datos.ver')
              <th class="px-6 py-3">ID</th>
            @endcan
            <th class="px-6 py-3">Fotografía</th>
            <th class="px-6 py-3">
              <a href="#" wire:click.prevent="ordenar('especialidad')">
                Profesion/Especialidad @if ($ordenarPor == 'especialidad') <span>{{ $direccionOrden == 'asc' ? '↑' : '↓' }}</span> @endif
              </a>
            </th>
            <th class="px-6 py-3">
              <a href="#" wire:click.prevent="ordenar('apellido_pat')">
                Nombre completo @if ($ordenarPor == 'apellido_pat') <span>{{ $direccionOrden == 'asc' ? '↑' : '↓' }}</span> @endif
              </a>
            </th>
            <th class="px-6 py-3">
              <a href="#" wire:click.prevent="ordenar('carnet_mil')">
                Carnet Militar @if ($ordenarPor == 'carnet_mil') <span>{{ $direccionOrden == 'asc' ? '↑' : '↓' }}</span> @endif
              </a>
              </th>
             @can('datos.ver')
            <th class="px-6 py-3">Ultima hora de actualizacion</th>
            @endcan
                      </th>
            <th class="px-6 py-3">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($datos as $dato)
          <tr class="odd:bg-gray-100 even:bg-white hover:bg-yellow-50 transition">
            @can('datos.ver')
              <td class="px-6 py-3 font-bold text-blue-900">{{$dato->user->id}}</td>
            @endcan
            <td class="px-6 py-3">
              <img src="{{ asset('storage/' . $dato->foto) }}" alt="Foto" class="w-20 h-20 rounded-full shadow border border-gray-200">
            </td>
            <td class="px-6 py-3 text-gray-800">{{$dato->especialidad}}</td>
            <td class="px-6 py-3 text-gray-700">{{$dato->apellido_pat}} {{$dato->apellido_mat}} {{$dato->nombres}} </td>
            <td class="px-6 py-3 text-gray-700">{{$dato->carnet_mil ?? 'No aplica'}}</td>
             @can('datos.ver')
            <!-- Última modificación -->
            <td class="px-6 py-2">
              {{ $dato->updated_at->format('d/m/Y H:i') }}
            </td>
            @endcan
            <td class="px-6 py-3 flex flex-wrap gap-2">
              @can('datos.mostrar')
              <a href="{{route('datos.show', $dato->id)}}"
                class="px-3 py-1 rounded-lg bg-blue-900/80 text-yellow-200 hover:bg-blue-900 hover:text-white transition-all shadow text-xs font-semibold border border-blue-100/30">
                Mostrar
              </a>
              @endcan
              @can('datos.editar')
              <a href="{{route('datos.edit', $dato->id)}}"
                class="px-3 py-1 rounded-lg bg-yellow-400/80 text-gray-900 hover:bg-yellow-500/90 hover:scale-105 transition-all shadow text-xs font-semibold border border-yellow-100/30">
                Editar
              </a>
              @endcan
              @can('datos.ver')
              <button wire:click="delete({{$dato->id}})" wire:confirm="¿Estás seguro de borrar esta información?"
                class="px-3 py-1 rounded-lg bg-red-700/80 text-white hover:bg-red-900/90 hover:scale-105 transition-all shadow text-xs font-semibold border border-red-100/30">
                Borrar
              </button>
              @endcan
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="6" class="px-6 py-4 text-center text-gray-500">No hay datos personales registrados.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-6">
      {{ $datos->links() }}
    </div>
  </div>
</div>
