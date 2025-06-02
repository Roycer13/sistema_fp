<div>
    <div class="relative mb-6 w-full">
    <flux:heading size="xl" level="1">{{ __('Datos e informacion personal') }}</flux:heading>
    <flux:subheading size="lg" class="mb-6">{{ __('Añade tu informacion en el formulario') }}</flux:subheading>
    <flux:separator variant="subtle" />
    @vite('/resources/css/app.css')
     @vite(['/resources/css/app.css', '/resources/js/app.js'])
    </div>

    <div>

        <a href="{{ route("datos.index")}}" class="cursor-pointer px-3 py-2 text-xs font-medium text-white bg-green-400">
            Volver

        </a>

        <div class="w-150">
            <form wire:submit="guardar" class="mt-6 space-y-6">
                <flux:input wire:model="foto" type="text" label="Fotografia" placeholder="Añade tu profesion espacio obligatorio" />
                <flux:input wire:model="grado" type="text" label="Cargo" placeholder="Añade tu cargo espacio obligatorio" />
                <flux:input wire:model="nombres" type="text" label="Grado academico" placeholder="Añade grado academico espacio obligatorio" />
                <flux:input wire:model="apellido_pat" type="text" label="Descripcion" placeholder="Añade su descripcion espacio obligatorio" />
                <flux:input wire:model="apellido_mat" type="text" label="Fecha realizada" placeholder="Añade la fecha espacio obligatorio" />
                <flux:input wire:model="fecha_nac" type="date" label="Instituto" placeholder="Añade el instituto donde se realizo espacio obligatorio" />
                <flux:input wire:model="provincia" type="text" label="Ciudad/Pais" placeholder="Añade el lugar donde se realizo espacio obligatorio" />
                <flux:input wire:model="canton" type="text" label="Numero de Folio" placeholder="Añade el numero de folio" />
                <flux:input wire:model="departamento" type="text" label="Numero de Folio" placeholder="Añade el numero de folio" />
                <div class="form-group">
                    <label for="">Otros titulos academicos</label>
                    <flux:input wire:model="fecha_egres" type="text" label="Titulo" placeholder="Añade en caso de tener "/>
                    <flux:input wire:model="inst_egres" type="text" label="Descripcion" placeholder="Añade en caso de tener "/>
                    <flux:input wire:model="carnet" type="date" label="Fecha realizada" placeholder="Añade en caso de tener" />
                    <flux:input wire:model="carnet_mil" type="text" label="Instituto" placeholder="Añade en caso de tener" />
                    {{-- Sanidad --}}
                    <flux:input wire:model="seguro" type="text" label="Ciudad/Pais" placeholder="Añade en caso de tener" />
                    <flux:input wire:model="tipo_sangre" type="text" label="Numero de Folio" placeholder="Añade en caso de tener" />
                    <flux:input wire:model="alergias" type="text" label="Numero de Folio" placeholder="Añade en caso de tener" />
                </div>
                <div class="form-group">
                    <label for="">Otros titulos academicos</label>
                    <flux:input wire:model="estado_civil" type="text" label="Titulo" placeholder="Añade en caso de tener "/>
                    <flux:input wire:model="apellido_casada" type="text" label="Descripcion" placeholder="Añade en caso de tener "/>
                    <flux:input wire:model="domicilio" type="date" label="Fecha de realizacion" placeholder="Añade en caso de tener" />
                    <flux:input wire:model="celular" type="text" label="Instituto" placeholder="Añade en caso de tener" />
                    <flux:input wire:model="email" type="text" label="Ciudad/Pais" placeholder="Añade en caso de tener" />

                    <flux:input wire:model="contacto_emer" type="text" label="Numero de Folio" placeholder="Añade en caso de tener" />
                    <flux:input wire:model="celular_emer" type="text" label="Numero de Folio" placeholder="Añade en caso de tener" />
                </div>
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

                <flux:button type="guardar" variant="primary">Guardar</flux:button>

            </form>
        </div>

    </div>
</div>
