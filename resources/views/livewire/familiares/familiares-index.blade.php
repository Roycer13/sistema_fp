<div class="relative min-h-screen bg-gray-100 bg-center bg-no-repeat bg-cover" style="background-image: url('/profesiones/fondotam-blanco.png');">

  <!-- Overlay gris-azulado con transparencia -->
  <div class="absolute inset-0 bg-gradient-to-br from-blue-900/70 via-gray-700/60 to-gray-400/40 backdrop-blur-md z-0"></div>

  <div class="relative z-10 mb-8 w-full mx-auto bg-white/70 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-gray-200/40">
    <flux:heading size="xl" level="1" class="text-4xl text-yellow-600 font-extrabold drop-shadow-lg tracking-wide text-center">
      {{ __('Familiares') }}
    </flux:heading>
    <flux:subheading size="lg" class="text-lg text-gray-700 font-semibold drop-shadow text-center mt-2">
      {{ __('Información de la familia del personal') }}
    </flux:subheading>
    <flux:separator variant="subtle" />
    @vite('/resources/css/app.css')
    @vite(['/resources/css/app.css', '/resources/js/app.js'])
  </div>

  <div class="relative z-10 w-full mx-auto">  <!-- Cambié max-w-5xl por w-full -->
    @session('success')
    <div class="flex items-center p-4 mb-6 text-gray-900 border-l-4 border-yellow-500 bg-yellow-50/90 rounded shadow" role="alert">
      <svg class="flex-shrink-0 w-6 h-6 mr-3 text-yellow-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
      </svg>
      <span class="font-semibold">{{ $value }}</span>
    </div>
    @endsession

    @can('familiares.crear')
    <a href="{{ route('familiares.create') }}"
      class="inline-block mb-6 px-6 py-2 rounded-xl bg-gradient-to-r from-yellow-400/90 to-yellow-600/90 text-gray-900 font-bold shadow-lg hover:from-yellow-500 hover:to-yellow-700 hover:scale-105 transition-all border border-yellow-200/40 backdrop-blur">
      Añade tu documentación
    </a>
    @endcan

    <!-- Ampliar la tabla para ocupar más espacio horizontalmente -->
    <div class="overflow-x-auto rounded-2xl shadow-2xl bg-white/80 backdrop-blur-lg border border-gray-200/40 w-full">
      <table class="w-full text-sm text-left text-gray-900">
        <thead class="text-xs uppercase bg-gradient-to-r from-blue-900/80 to-gray-400/60 text-yellow-200">
          <tr>
            @can('familiares.ver')
            <th scope="col" class="px-6 py-3">ID</th>
            <th scope="col" class="px-6 py-3">Usuario</th>
            @endcan
            <th scope="col" class="px-6 py-3">Nombre de la pareja</th>
            <th scope="col" class="px-6 py-3">Dirección de la pareja</th>
            <th scope="col" class="px-6 py-3">Nombre del hijo (en caso de tener)</th>
            <th scope="col" class="px-6 py-3">Nombre del hijo (en caso de tener)</th>
            <th scope="col" class="px-6 py-3">Nombre del hijo (en caso de tener)</th>
            <th scope="col" class="px-6 py-3">Nombre del padre</th>
            <th scope="col" class="px-6 py-3">Nombre de la madre</th>
            <th scope="col" class="px-6 py-3">Dirección de los Familiares</th>
            @can('familiares.ver')
            <th scope="col" class="px-6 py-3">Última Modificación</th>
            @endcan
            <th scope="col" class="px-6 py-3">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($familiares as $familiar)
          <tr class="odd:bg-gray-100 even:bg-white hover:bg-yellow-50 transition">
            @can('familiares.ver')
            <td class="px-6 py-2 font-bold text-blue-900">{{$familiar->id}}</td>

            <td class="px-6 py-2 text-gray-800">
              @if ($familiar->user)
                 {{ $familiar->user->id }},{{ $familiar->user->name }}
              @else
                  Usuario no encontrado
              @endif
            </td>
            @endcan
            <td class="px-6 py-2 text-gray-700">
            @if($familiar->nom_par)
                <span class="inline-flex items-center gap-1 text-green-600 font-semibold">{{$familiar->nom_par}}</span>
              @else
                <span class="inline-flex items-center gap-1 text-red-600 font-semibold">Actualmente(No tiene)</span>
              @endif
            </td>
              <td class="px-6 py-2 text-gray-700">
            @if($familiar->dir_par)
                <span class="inline-flex items-center gap-1 text-green-600 font-semibold">{{ $familiar->dir_par }}</span>
              @else
                <span class="inline-flex items-center gap-1 text-red-600 font-semibold">Actualmente(No tiene)</span>
              @endif
            </td>
            <td class="px-6 py-2 text-gray-700">
              @if($familiar->nom_hij)
                <span class="inline-flex items-center gap-1 text-green-600 font-semibold">{{$familiar->nom_hij}}</span>
              @else
                <span class="inline-flex items-center gap-1 text-red-600 font-semibold">Actualmente(No tiene)</span>
              @endif
            </td>
            <td class="px-6 py-2 text-gray-700">
              @if($familiar->nom_hij1)
                <span class="inline-flex items-center gap-1 text-green-600 font-semibold">{{ $familiar->nom_hij1 }}</span>
              @else
                <span class="inline-flex items-center gap-1 text-red-600 font-semibold">Actualmente(No tiene)</span>
              @endif
            </td>
            <td class="px-6 py-2 text-gray-700">
              @if($familiar->nom_hij2)
                <span class="inline-flex items-center gap-1 text-green-600 font-semibold">{{$familiar->nom_hij2}}</span>
              @else
                <span class="inline-flex items-center gap-1 text-red-600 font-semibold">Actualmente(No tiene)</span>
              @endif
            </td>
            <td class="px-6 py-2 text-gray-700">
              @if($familiar->nom_pad)
                <span class="inline-flex items-center gap-1 text-green-600 font-semibold">{{$familiar->nom_pad}}</span>
              @else
                <span class="inline-flex items-center gap-1 text-red-600 font-semibold">Sin llenar</span>
              @endif
            </td>
            <td class="px-6 py-2 text-gray-700">
              @if($familiar->nom_mad)
                <span class="inline-flex items-center gap-1 text-green-600 font-semibold">{{$familiar->nom_mad}}</span>
              @else
                <span class="inline-flex items-center gap-1 text-red-600 font-semibold">Sin llenar</span>
              @endif
            </td>
            <td class="px-6 py-2 text-gray-700">{{$familiar->dir_pad}}</td>
              @can('familiares.ver')
            <td class="px-6 py-2 text-gray-600">
              {{ $familiar->updated_at->format('d/m/Y H:i') }}
            </td>
            @endcan
            <td class="px-6 py-2 flex flex-wrap gap-2">
              @can('familiares.mostrar')
              <a href="{{route('familiares.show', $familiar->id)}}"
                class="px-3 py-1 rounded-lg bg-blue-900/80 text-yellow-200 hover:bg-blue-900 hover:text-white transition-all shadow text-xs font-semibold border border-blue-100/30">
                Mostrar
              </a>
              @endcan
              @can('familiares.editar')
              <a href="{{route('familiares.edit', $familiar->id)}}"
                class="px-3 py-1 rounded-lg bg-yellow-400/80 text-gray-900 hover:bg-yellow-500/90 hover:scale-105 transition-all shadow text-xs font-semibold border border-yellow-100/30">
                Editar
              </a>
              @endcan
              @can('familiares.ver')
              <button wire:click="delete({{$familiar->id}})" wire:confirm="Estas seguro de borrar esta informacion"
                class="px-3 py-1 rounded-lg bg-red-700/80 text-white hover:bg-red-900/90 hover:scale-105 transition-all shadow text-xs font-semibold border border-red-100/30">
                Borrar
              </button>
              @endcan
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
