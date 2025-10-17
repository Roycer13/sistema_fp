<div class="relative min-h-screen bg-gray-100 bg-center bg-no-repeat bg-cover" style="background-image: url('/profesiones/fondotam-blanco.png');">
<div class="min-h-screen bg-gradient-to-br from-yellow-100 via-white to-blue-100 p-6">
    <div class="relative mb-8 w-full text-center">
        <h1 class="text-3xl font-extrabold text-blue-700">Información del Usuario</h1>
        <p class="text-lg text-gray-600 mt-1">Visualización de datos y roles asignados</p>
        <hr class="mt-4 border-t-2 border-yellow-200 w-1/2 mx-auto">
    </div>

    <div class="max-w-xl mx-auto bg-white/80 backdrop-blur rounded-xl shadow-lg border border-gray-300 p-6">
        <div class="mb-4">
            <p class="text-lg font-semibold text-blue-900">
                <span class="text-gray-700">👤 Nombre:</span> {{ $user->name }}
            </p>
            <p class="text-lg font-semibold text-blue-900 mt-2">
                <span class="text-gray-700">📧 Email:</span> {{ $user->email }}
            </p>
        </div>
@if (session()->has('temporary_password'))
    <div class="p-4 mb-4 text-sm text-blue-700 bg-blue-100 rounded-lg" role="alert">
        <strong>¡Importante!</strong> La contraseña temporal generada es:
        <span class="font-bold text-lg bg-gray-200 px-2 py-1 rounded">{{ session('temporary_password') }}</span>
        <br>Por favor, cópiela y entréguela al usuario. No se volverá a mostrar.
    </div>
@endif
        <div class="mt-6">
            <h2 class="text-md font-bold text-blue-700 mb-2">🔐 Roles Asignados:</h2>
            @if ($user->roles->isEmpty())
                <p class="text-gray-500 italic">Este usuario no tiene roles asignados.</p>
            @else
                <ul class="list-disc list-inside text-blue-800 space-y-1">
                    @foreach ($user->roles as $rol)
                        <li class="bg-blue-100 inline-block px-3 py-1 rounded-full shadow text-sm font-semibold">{{ $rol->name }}</li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="mt-8 text-center">
            <a href="{{ route('users.index') }}" class="inline-block mt-6 px-6 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm rounded-lg shadow">
                ⬅ Volver
            </a>
        </div>
    </div>
</div>
