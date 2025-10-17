<div class="relative min-h-screen bg-gray-100 bg-center bg-no-repeat bg-cover" style="background-image: url('/profesiones/fondotam-blanco.png');">
    <div class="absolute inset-0 bg-gradient-to-br from-blue-900/70 via-gray-700/60 to-gray-400/40 backdrop-blur-md z-0"></div>

    <div class="relative z-10 max-w-4xl mx-auto mt-10 mb-10 bg-white/80 backdrop-blur-lg rounded-2xl shadow-2xl p-8 border border-gray-200/40">
        <div class="mb-8 w-full text-center">
            <h1 class="text-3xl font-extbold text-blue-700 drop-shadow-lg tracking-wide">Crear Nuevo Usuario</h1>
            <p class="text-lg text-gray-700 font-semibold drop-shadow mt-2 mb-6">Añade un nuevo usuario al sistema</p>
            <hr class="mt-4 border-t-2 border-yellow-200 w-1/2 mx-auto">
        </div>

        <div class="mb-6 text-right">
      <a href="{{ route('users.index') }}" class="inline-block px-4 py-2 bg-green-500 hover:bg-green-600 text-gray-800 text-sm font-semibold rounded shadow transition">
        ⬅ Volver
      </a>
    </div>
        <form wire:submit.prevent="guardar" class="space-y-6">

    {{-- GRUPO 1: DATOS BÁSICOS (en dos columnas) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Input de Nombre con ícono --}}
        <div>
            <label for="nombre" class="block text-sm font-semibold text-blue-900 mb-1">Nombre del Usuario:</label>
            <div class="relative mt-1">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                    </svg>
                </div>
                <input type="text" id="nombre" wire:model="nombre"
                       class="block w-full pl-10 pr-3 py-2 text-sm text-gray-900 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       required />
            </div>
            @error('nombre') <span class="text-red-500 text-xs mt-1">{{ "Introduce el nombre completo del usuario" }}</span> @enderror
        </div>

        {{-- Input de Email con ícono --}}
        <div>
            <label for="email" class="block text-sm font-semibold text-blue-900 mb-1">Email:</label>
            <div class="relative mt-1">
                <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                    </svg>
                </div>
                <input type="email" id="email" wire:model="email"
                       class="block w-full pl-10 pr-3 py-2 text-sm text-gray-900 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                       required />
            </div>
            @error('email') <span class="text-red-500 text-xs mt-1">{{"Introduce un correo electronico valido" }}</span> @enderror
        </div>
    </div>

        {{-- GRUPO 3: CONTRASEÑA (si no es temporal) --}}
    @if (!$isTemporary)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Input de Contraseña con ícono --}}
            <div>
                <label for="pass" class="block text-sm font-semibold text-blue-900 mb-1">Contraseña:</label>
                <div class="relative mt-1">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 1a4.5 4.5 0 00-4.5 4.5V9H5a2 2 0 00-2 2v6a2 2 0 002 2h10a2 2 0 002-2v-6a2 2 0 00-2-2h-.5V5.5A4.5 4.5 0 0010 1zm3 8V5.5a3 3 0 10-6 0V9h6z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <input type="password" id="pass" wire:model="pass"
                           class="block w-full pl-10 pr-3 py-2 text-sm text-gray-900 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                </div>
                @error('pass') <span class="text-red-500 text-xs mt-1">{{ "Las contraseñas no son iguales" }}</span> @enderror
            </div>

            {{-- Input de Confirmar Contraseña con ícono --}}
            <div>
                <label for="confirm" class="block text-sm font-semibold text-blue-900 mb-1">Confirmar Contraseña:</label>
                <div class="relative mt-1">
                     <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 1a4.5 4.5 0 00-4.5 4.5V9H5a2 2 0 00-2 2v6a2 2 0 002 2h10a2 2 0 002-2v-6a2 2 0 00-2-2h-.5V5.5A4.5 4.5 0 0010 1zm3 8V5.5a3 3 0 10-6 0V9h6z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <input type="password" id="confirm" wire:model="confirm"
                           class="block w-full pl-10 pr-3 py-2 text-sm text-gray-900 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                </div>
            </div>
        </div>
    @endif
    {{-- GRUPO 2: OPCIÓN DE CUENTA TEMPORAL --}}
    <div class="bg-blue-50/50 p-4 rounded-lg border border-blue-200">
        <div class="flex items-center space-x-3">
            <input type="checkbox" id="isTemporary" wire:model.live="isTemporary"
                   class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500" />
            <label for="isTemporary" class="text-sm font-semibold text-blue-900">Generar Cuenta Temporal</label>
        </div>

        {{-- Contenido Condicional para Cuenta Temporal --}}
        @if ($isTemporary)
            <div class="mt-4">
                <label for="expiryDate" class="block text-sm font-semibold text-blue-900 mb-1">La cuenta expirará en:</label>
                <div class="relative mt-1">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <input type="datetime-local" id="expiryDate" wire:model="expiryDate"
                           class="block w-full pl-10 pr-3 py-2 text-sm text-gray-900 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
                </div>
                @error('expiryDate') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                <p class="text-xs text-gray-600 mt-2">Se generará una contraseña aleatoria segura que deberá ser entregada al usuario.</p>
            </div>
        @endif
    </div>

    {{-- GRUPO 4: ROLES --}}
    <div class="border border-gray-200 rounded-lg p-4">
        <label class="block text-sm font-semibold text-blue-900 mb-3">Roles que tiene la cuenta:</label>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
            @foreach ($admin as $role)
                <div class="flex items-center">
                    <input type="checkbox" id="role-{{$role->id}}" value="{{$role->name}}" wire:model="roles"
                           class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    <label for="role-{{$role->id}}" class="ml-2 block text-sm text-gray-900">{{$role->name}}</label>
                </div>
            @endforeach
        </div>
        @error('roles') <span class="text-red-500 text-xs mt-2 block">{{ $message }}</span> @enderror
    </div>

    {{-- BOTÓN DE ENVÍO --}}
    <div class="flex justify-center pt-4">
        <button type="submit"
                class="inline-flex items-center justify-center w-full sm:w-auto px-8 py-2.5 text-base font-bold text-yellow-200 bg-blue-900/90 rounded-xl shadow-lg hover:bg-blue-800 transition-all border border-blue-200/40 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
            <svg class="w-5 h-5 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                <path d="M5.5 13.5v-5a.5.5 0 011 0v5a.5.5 0 01-1 0zM8.5 13.5v-5a.5.5 0 011 0v5a.5.5 0 01-1 0zM11.5 13.5v-5a.5.5 0 011 0v5a.5.5 0 01-1 0z" />
                <path fill-rule="evenodd" d="M2 3a1 1 0 011-1h14a1 1 0 011 1v1a1 1 0 01-1 1H3a1 1 0 01-1-1V3zm2 4a1 1 0 011-1h10a1 1 0 011 1v9a1 1 0 01-1 1H5a1 1 0 01-1-1V7z" clip-rule="evenodd" />
            </svg>
            Guardar Usuario
        </button>
    </div>
</form>
    </div>
</div>
