    <div>
        <div class="relative mb-6 w-full">
        <flux:heading size="xl" level="1">{{ __('Roles') }}</flux:heading>
        <flux:subheading size="lg" class="mb-6">{{ __('Almacenamos todos los roles') }}</flux:subheading>
        <flux:separator variant="subtle" />
        @vite('/resources/css/app.css')
        @vite(['/resources/css/app.css', '/resources/js/app.js'])
        </div>

        <div>
    @session('success')
    <div class="flex items-center p-2 mb-4 text-sm text-green-800 border border-green-300 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400 dark:border-green-800" role="alert">
        <svg class="flex-shrink-0 w-5 h-5 mr-2 text-green-700 dark:text-green-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span class="font-medium">{{ $value }}</span>
    </div>
    @endsession
    @can('roles.crear')
                <a href="{{ route("roles.create")}}" class="cursor-pointer px-3 py-2 text-xs font-medium text-white bg-green-400">
                Crear Rol
            </a>
           @endcan
        <div class="overflow-x-auto mt-4">
    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
        <thead class="text-xs text-blue-200 uppercase bg-gray-50 dark:bg-gray-700 dark:text-tex">
        <tr>
            <th scope="col" class="px-6 py-3">ID</th>
            <th scope="col" class="px-6 py-3">Nombre</th>
            <th scope="col" class="px-6 py-3">Permisos</th>
            <th scope="col" class="px-6 py-3">Acciones</th>
        </tr>
        </thead>
        <tbody>
            @foreach ($roles as $rol)
            <tr class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800">
            <td class="px-6 py-2 font-medium text-gray-900 dark:text-white">{{$rol->id}}</td>
            <td class="mt-3 px-6 py-2 text-cyan-500 dark:text-gray-300">{{$rol->name}}</td>
            <td class="px-6 py-2 text-cyan-300 dark:text-gray-300">
                @if ($rol->permissions)
                    @foreach ($rol->permissions as $permisos)
                        <flux:badge class="mt-3" color="lime">{{$permisos->name}}</flux:badge>
                    @endforeach
                @endif
            </td>
  @can('roles.mostrar')
            <td class="px-6 py-2">
                <a href="{{route('roles.show', $rol->id)}}" class="mr-1 cursor-pointer px-3 py-2 text-xs font-medium text-white bg-gray-500">
                Mostrar
            </a>
             @endcan
   @can('roles.editar')
            <a href="{{route('roles.edit', $rol->id)}}" class="mr-1 cursor-pointer px-3 py-2 text-xs font-medium text-white bg-blue-500">
                Editar
            </a>
 @endcan

@can('roles.ver')
            <button wire:click="delete({{$rol->id}})" wire:confirm=" Estas seguro de borrar este rol" class="mr-1 cursor-pointer px-3 py-2 text-xs font-medium text-white bg-red-600">
                Borrar
            </button>
 @endcan

            @endforeach
            </td>
        </tr>
        </tbody>
    </table>
    </div>

        </div>
    </div>


