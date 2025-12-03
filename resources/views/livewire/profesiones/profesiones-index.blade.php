<div class="relative min-h-screen bg-gray-100 bg-center bg-no-repeat bg-cover" style="background-image: url('/profesiones/fondotam-blanco.png');">

  <!-- Overlay gris-azulado con transparencia -->
  <div class="absolute inset-0 bg-gradient-to-br from-blue-900/70 via-gray-700/60 to-gray-400/40 backdrop-blur-md z-0"></div>

  <div class="relative z-10 mb-8 w-full mx-auto bg-white/70 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-gray-200/40">
    <flux:heading size="xl" level="1" class="text-4xl text-yellow-600 font-extrabold drop-shadow-lg tracking-wide text-center">
      {{ __('Profesión y grado académico') }}
    </flux:heading>
    <flux:subheading size="lg" class="text-lg text-gray-700 font-semibold drop-shadow text-center mt-2">
      {{ __('Tabla de títulos y grado académico') }}
    </flux:subheading>
    <flux:separator variant="subtle" />
    @vite('/resources/css/app.css')
    @vite(['/resources/css/app.css', '/resources/js/app.js'])
  </div>

  <div class="relative z-10 w-full mx-auto">
    @session('success')
    <div class="flex items-center p-4 mb-6 text-gray-900 border-l-4 border-yellow-500 bg-yellow-50/90 rounded shadow" role="alert">
      <svg class="flex-shrink-0 w-6 h-6 mr-3 text-yellow-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
      </svg>
      <span class="font-semibold">{{ $value }}</span>
    </div>
    @endsession

    @can('profesiones.crear')
    <a href="{{ route('profesiones.create') }}"
      class="inline-block mb-6 px-6 py-2 rounded-xl bg-gradient-to-r from-yellow-400/90 to-yellow-600/90 text-gray-900 font-bold shadow-lg hover:from-yellow-500 hover:to-yellow-700 hover:scale-105 transition-all border border-yellow-200/40 backdrop-blur">
      Añade tu información principal
    </a>
    <a href="{{ route('cursos_aereo.create') }}"
      class="inline-block mb-6 px-6 py-2 rounded-xl bg-gradient-to-r from-yellow-400/90 to-yellow-600/90 text-gray-900 font-bold shadow-lg hover:from-yellow-500 hover:to-yellow-700 hover:scale-105 transition-all border border-yellow-200/40 backdrop-blur">
      Añade tus cursos aéronauticos (en caso de tener)
    </a>
    <a href="{{ route('cursos_otro.create') }}"
      class="inline-block mb-6 px-6 py-2 rounded-xl bg-gradient-to-r from-yellow-400/90 to-yellow-600/90 text-gray-900 font-bold shadow-lg hover:from-yellow-500 hover:to-yellow-700 hover:scale-105 transition-all border border-yellow-200/40 backdrop-blur">
      Añade otros cursos (en caso de tener)
    </a>
    @endcan

    <!-- Ampliar la tabla para ocupar más espacio horizontalmente -->
    <div class="overflow-x-auto rounded-2xl shadow-2xl bg-white/80 backdrop-blur-lg border border-gray-200/40 w-full">
      <table class="w-full text-sm text-left text-gray-900">
        <thead class="text-xs uppercase bg-gradient-to-r from-blue-900/80 to-gray-400/60 text-yellow-200">
          <tr>
            @can('profesiones.ver')
            <th scope="col" class="px-6 py-3">ID</th>
            <th scope="col" class="px-6 py-3">Usuario</th>
            @endcan
            <th scope="col" class="px-6 py-3">Profesión</th>
            <th scope="col" class="px-6 py-3">Cargo</th>
            <th scope="col" class="px-6 py-3">Grado académico</th>
            <th scope="col" class="px-6 py-3">Título obtenido</th>
            <th scope="col" class="px-6 py-3">Título obtenido</th>
            @can('profesiones.ver')
            <th scope="col" class="px-6 py-3">Fecha de Modificación</th>
            @endcan
            <th scope="col" class="px-6 py-3">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($profesiones as $profesione)
          <tr class="odd:bg-gray-100 even:bg-white hover:bg-yellow-50 transition">
            @can('profesiones.ver')
            <td class="px-6 py-3 font-bold text-blue-900">{{ $profesione->id }}</td>

            <td class="px-6 py-3 text-blue-900">
              @if($profesione->user)
                {{ $profesione->user->id }},{{ $profesione->user->name }}
              @else
                Usuario no encontrado
              @endif
            </td>
            @endcan
            <td class="px-6 py-3 text-gray-800">{{ $profesione->profesion }}</td>
            <td class="px-6 py-3 text-gray-700">{{ $profesione->cargo }}</td>
            <td class="px-6 py-3 text-gray-700">{{ $profesione->grado_aca }}</td>
            <td class="px-6 py-3 text-gray-700">{{ $profesione->titulo1 }}</td>
            <td class="px-6 py-3 text-gray-700">{{ $profesione->titulo2 }}</td>
            @can('profesiones.ver')

            <td class="px-6 py-2 text-gray-700">
                    {{ $profesione->updated_at->format('d/m/Y H:i') }}
                </td>
            @endcan
            <td class="px-6 py-3 flex flex-wrap gap-2">
              @can('profesiones.mostrar')
              <a href="{{route('profesiones.show', $profesione->id)}}"
                class="px-3 py-1 rounded-lg bg-blue-900/80 text-yellow-200 hover:bg-blue-900 hover:text-white transition-all shadow text-xs font-semibold border border-blue-100/30">
                Mostrar
              </a>
              @endcan
              @can('profesiones.editar')
              <a href="{{route('profesiones.edit', $profesione->id)}}"
                class="px-3 py-1 rounded-lg bg-yellow-400/80 text-gray-900 hover:bg-yellow-500/90 hover:scale-105 transition-all shadow text-xs font-semibold border border-yellow-100/30">
                Editar
              </a>
              @endcan
              @can('profesiones.ver')
              <button wire:click="delete({{$profesione->id}})" wire:confirm="Estas seguro de borrar este producto"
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
