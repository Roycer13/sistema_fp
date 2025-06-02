<div>
    <div class="relative mb-6 w-full">
    <flux:heading size="xl" level="1">{{ __('Datos e informacion personal') }}</flux:heading>
    <flux:subheading size="lg" class="mb-6">{{ __('Añade tu informacion en el formulario') }}</flux:subheading>
    <flux:separator variant="subtle" />
    @vite('/resources/css/app.css') {{-- Probablemente solo necesitas un @vite --}}
    @vite(['/resources/css/app.css', '/resources/js/app.js']) {{-- Elimina el de arriba o este si son duplicados --}}
    </div>

    <div>
        <a href="{{ route("datos.index")}}" class="cursor-pointer px-3 py-2 text-xs font-medium text-white bg-green-400">
            Volver
        </a>

        <div class="w-150">
            {{-- *** CAMBIO IMPORTANTE: wire:submit.prevent *** --}}
            <form wire:submit.prevent="guardar" class="mt-6 space-y-6">

                <flux:input wire:model.defer="foto" type="text" label="Fotografia" placeholder="Añade tu fotografia espacio obligatorio" />
                @error('foto') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                <flux:input wire:model.defer="grado" type="text" label="Grado" placeholder="Añade tu grado dentro la institucion espacio obligatorio" />
                @error('grado') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                <flux:input wire:model.defer="especialidad" type="text" label="Especialidad" placeholder="Añade tu especialidad dentro la institucion espacio obligatorio" />
                @error('especialidad') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                <flux:input wire:model.defer="nombres" type="text" label="Nombre(s)" placeholder="Añade tu(s) nombre(s) espacio obligatorio" />
                @error('nombres') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                <flux:input wire:model.defer="apellido_pat" type="text" label="Apellido Paterno" placeholder="Añade tu apellido espacio obligatorio" />
                @error('apellido_pat') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                <flux:input wire:model.defer="apellido_mat" type="text" label="Apellido Materno" placeholder="Añade tu apellido espacio obligatorio" />
                @error('apellido_mat') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                <flux:input wire:model.defer="fecha_nac" type="date" label="Fecha de nacimiento" placeholder="espacio obligatorio" />
                @error('fecha_nac') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                <flux:input wire:model.defer="provincia" type="text" label="Provincia" placeholder="Añade el lugar espacio obligatorio" />
                @error('provincia') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                <flux:input wire:model.defer="canton" type="text" label="Canton" placeholder="Añade el lugar espacio obligatorio" />
                @error('canton') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                <flux:input wire:model.defer="departamento" type="text" label="Departamento" placeholder="Añade el lugar espacio obligatorio" />
                @error('departamento') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                <div class="form-group">
                    <label for="">Informacion de documentos</label>
                    <flux:input wire:model.defer="fecha_egres" type="date" label="Fecha de Egreso" placeholder="Añade en caso de tener "/>
                    @error('fecha_egres') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                    <flux:input wire:model.defer="inst_egres" type="text" label="Instituto del que egreso" placeholder="Añade en caso de tener "/>
                    @error('inst_egres') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                    <flux:input wire:model.defer="carnet_mil" type="text" label="Carnet Militar" placeholder="Añade tu numero de CI militar" />
                    @error('carnet_mil') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                    <flux:input wire:model.defer="carnet" type="text" label="Carnet" placeholder="Añade tu numero de CI espacio obligatorio" />
                    @error('carnet') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                    <label for="">Informacion para sanidad</label>
                    <flux:input wire:model.defer="seguro" type="text" label="Numero de seguro" placeholder="Añade tu numero de seguro espacio obligatorio" />
                    @error('seguro') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                    <flux:input wire:model.defer="tipo_sangre" type="text" label="Tipo de sangre" placeholder="Añade tu tipo de sangre espacio obligatorio" />
                    @error('tipo_sangre') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                    <flux:input wire:model.defer="alergias" type="text" label="Alergias" placeholder="Añade en caso de tener espacio obligatorio" />
                    @error('alergias') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div class="form-group">
                    <label for="">Informacion extra personal</label>
                    <flux:input wire:model.defer="estado_civil" type="text" label="Estado Civil" placeholder="Añade tu estado civil espacio obligatorio"/>
                    @error('estado_civil') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                    <flux:input wire:model.defer="apellido_casada" type="text" label="Apellido de casada" placeholder="Añade en caso de tener "/>
                    @error('apellido_casada') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                    <flux:input wire:model.defer="domicilio" type="text" label="Domicilio actual" placeholder="Añade la direccion de tu domicilio actual espacio obligatorio" />
                    @error('domicilio') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                    <flux:input wire:model.defer="celular" type="text" label="Celular actual" placeholder="Añade tu numero de celular espacio obligatorio" />
                    @error('celular') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                    <flux:input wire:model.defer="email" type="email" label="Email" placeholder="Añade tu correo electronico espacio obligatorio" />
                    @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                    <label for="">Contactos de emergencia</label>
                    <flux:input wire:model.defer="contacto_emer" type="text" label="Nombre de contacto emergencia" placeholder="Añade el nombre de tu contacto de emergencia" />
                    @error('contacto_emer') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                    <flux:input wire:model.defer="celular_emer" type="text" label="Numero de contacto de emergencia" placeholder="Añade el numero de contacto de emergencia" />
                    @error('celular_emer') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                {{-- Campos para las IDs foráneas --}}
                <div class="flex flex-col">
                    <label for="id_asistencias" class="text-sm font-medium text-gray-300">{{ __('Numero de asistencia') }}</label>
                    <input type="text"
                           wire:model.defer="id_asistencias" {{-- Agregado .defer --}}
                           id="id_asistencias"
                           placeholder="Ingrese el ID de asistencia"
                           class="mt-1 px-4 py-2 bg-gray-700 text-white border border-gray-600 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    @error('id_asistencias')
                        <span class="mt-1 text-sm text-red-400">{{ $message }}</span>
                    @enderror
                </div>
                <div class="flex flex-col">
                    <label for="id_eventos" class="text-sm font-medium text-gray-300">{{ __('Numero de evento') }}</label>
                    <input type="text"
                           wire:model.defer="id_eventos" {{-- Agregado .defer --}}
                           id="id_eventos"
                           placeholder="Ingrese el ID de evento"
                           class="mt-1 px-4 py-2 bg-gray-700 text-white border border-gray-600 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    @error('id_eventos')
                        <span class="mt-1 text-sm text-red-400">{{ $message }}</span>
                    @enderror
                </div>
                <div class="flex flex-col">
                    <label for="id_documentos" class="text-sm font-medium text-gray-300">{{ __('Numero de documentos') }}</label>
                    <input type="text"
                           wire:model.defer="id_documentos" {{-- Agregado .defer --}}
                           id="id_documentos"
                           placeholder="Ingrese el ID de documento"
                           class="mt-1 px-4 py-2 bg-gray-700 text-white border border-gray-600 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    @error('id_documentos')
                        <span class="mt-1 text-sm text-red-400">{{ $message }}</span>
                    @enderror
                </div>
                <div class="flex flex-col">
                    <label for="id_finansas" class="text-sm font-medium text-gray-300">{{ __('Numero de finanzas') }}</label>
                    <input type="text"
                           wire:model.defer="id_finansas" {{-- Agregado .defer --}}
                           id="id_finansas"
                           placeholder="Ingrese el ID de finanza"
                           class="mt-1 px-4 py-2 bg-gray-700 text-white border border-gray-600 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    @error('id_finansas')
                        <span class="mt-1 text-sm text-red-400">{{ $message }}</span>
                    @enderror
                </div>
                <div class="flex flex-col">
                    {{-- *** CAMBIO IMPORTANTE: Corregir "id_familares" a "id_familiares" *** --}}
                    <label for="id_familiares" class="text-sm font-medium text-gray-300">{{ __('Numero de id familia') }}</label>
                    <input type="text"
                           wire:model.defer="id_familiares" {{-- Agregado .defer --}}
                           id="id_familiares"
                           placeholder="Ingrese el ID de familiar"
                           class="mt-1 px-4 py-2 bg-gray-700 text-white border border-gray-600 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    @error('id_familiares')
                        <span class="mt-1 text-sm text-red-400">{{ $message }}</span>
                    @enderror
                </div>
                <div class="flex flex-col">
                    <label for="id_profesiones" class="text-sm font-medium text-gray-300">{{ __('Numero de profesiones') }}</label>
                    <input type="text"
                           wire:model.defer="id_profesiones" {{-- Agregado .defer --}}
                           id="id_profesiones"
                           placeholder="Ingrese el ID de profesión"
                           class="mt-1 px-4 py-2 bg-gray-700 text-white border border-gray-600 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    @error('id_profesiones')
                        <span class="mt-1 text-sm text-red-400">{{ $message }}</span>
                    @enderror
                </div>

                {{-- *** CAMBIO IMPORTANTE: Usar un botón HTML normal para probar el submit *** --}}
                <button type="guardar" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Guardar</button>

                {{-- Mensajes de sesión --}}
                @if (session()->has('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mt-4">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session()->has('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mt-4">
                        {{ session('error') }}
                    </div>
                @endif
            </form>
        </div>
    </div>
</div>
