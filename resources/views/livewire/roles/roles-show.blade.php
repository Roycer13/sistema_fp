<div class="min-h-screen bg-gradient-to-br from-yellow-100 via-white to-blue-100 p-6">
    <div class="relative mb-6 w-full text-center">
        <h1 class="text-3xl font-bold text-blue-600">{{ __('Mostrar Roles y Permisos') }}</h1>
        <p class="text-lg text-gray-600 mt-1">{{ __('Esta es tu información en el formulario') }}</p>
        <hr class="mt-4 border-t-2 border-yellow-200 w-1/2 mx-auto">
    </div>

    <div class="max-w-3xl mx-auto bg-white shadow-md rounded-lg p-6">
        <p class="text-xl text-gray-700 font-semibold mb-4">
            <strong class="text-blue-500">Nombre del Rol:</strong> {{ $rol->name }}
        </p>

        <p class="text-lg text-gray-600 font-medium mb-2">
            <strong class="text-blue-400">Permisos asignados:</strong>
        </p>

        @if ($rol->permissions && $rol->permissions->count())
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-x-4 gap-y-6 mt-4">
                @foreach ($rol->permissions as $permisos)
                    <span class="inline-block bg-lime-200 text-lime-800 text-xs px-3 py-2 rounded-full shadow">
                        {{ $permisos->name }}
                    </span>
                @endforeach
            </div>
        @else
            <p class="text-sm text-red-500 mt-2">⚠️ Este rol no tiene permisos asignados.</p>
        @endif

        <div class="mt-8 text-right">
            <a href="{{ route('roles.index') }}"
               class="inline-block px-4 py-2 bg-gradient-to-r from-yellow-400 to-yellow-300 text-white font-semibold text-sm rounded shadow hover:from-yellow-500">
                ← Volver
            </a>
        </div>
    </div>
</div>
