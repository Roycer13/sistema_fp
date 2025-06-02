<div>
    <div class="relative mb-6 w-full">
    <flux:heading size="xl" level="1">{{ __('Llenar informacion academica') }}</flux:heading>
    <flux:subheading size="lg" class="mb-6">{{ __('Añade la informacion academica y otros cursos en el formulario') }}</flux:subheading>
    <flux:separator variant="subtle" />
    @vite('/resources/css/app.css')
     @vite(['/resources/css/app.css', '/resources/js/app.js'])
    </div>

    <div>

        <a href="{{ route("profesiones.index")}}" class="cursor-pointer px-3 py-2 text-xs font-medium text-white bg-green-400">
            Volver

        </a>

        <div class="w-150">
            <form wire:submit="guardar" class="mt-6 space-y-6">
                <flux:input wire:model="profesion" type="text" label="Profesion" placeholder="Añade tu profesion espacio obligatorio" />
                <flux:input wire:model="cargo" type="text" label="Cargo" placeholder="Añade tu cargo espacio obligatorio" />
                <flux:input wire:model="grado_aca" type="text" label="Grado academico" placeholder="Añade grado academico espacio obligatorio" />
                <flux:input wire:model="descripcion" type="text" label="Descripcion" placeholder="Añade su descripcion espacio obligatorio" />
                <flux:input wire:model="gestion" type="date" label="Fecha realizada" placeholder="Añade la fecha espacio obligatorio" />
                <flux:input wire:model="instituto" type="text" label="Instituto" placeholder="Añade el instituto donde se realizo espacio obligatorio" />
                <flux:input wire:model="ciudad_pais" type="text" label="Ciudad/Pais" placeholder="Añade el lugar donde se realizo espacio obligatorio" />
                <flux:input wire:model="folio_g" type="text" label="Numero de Folio" placeholder="Añade el numero de folio" />
                <div class="form-group">
                    <label for="">Otros titulos academicos</label>
                    <flux:input wire:model="titulo1" type="text" label="Titulo" placeholder="Añade en caso de tener "/>
                    <flux:input wire:model="descripcion1" type="text" label="Descripcion" placeholder="Añade en caso de tener "/>
                    <flux:input wire:model="gestion1" type="date" label="Fecha realizada" placeholder="Añade en caso de tener" />
                    <flux:input wire:model="instituto1" type="text" label="Instituto" placeholder="Añade en caso de tener" />
                    <flux:input wire:model="ciudad_pais1" type="text" label="Ciudad/Pais" placeholder="Añade en caso de tener" />
                    <flux:input wire:model="folio_g1" type="text" label="Numero de Folio" placeholder="Añade en caso de tener" />
                </div>
                <div class="form-group">
                    <label for="">Otros titulos academicos</label>
                    <flux:input wire:model="titulo2" type="text" label="Titulo" placeholder="Añade en caso de tener "/>
                    <flux:input wire:model="descripcion2" type="text" label="Descripcion" placeholder="Añade en caso de tener "/>
                    <flux:input wire:model="gestion2" type="date" label="Fecha de realizacion" placeholder="Añade en caso de tener" />
                    <flux:input wire:model="instituto2" type="text" label="Instituto" placeholder="Añade en caso de tener" />
                    <flux:input wire:model="ciudad_pais2" type="text" label="Ciudad/Pais" placeholder="Añade en caso de tener" />
                    <flux:input wire:model="folio_g2" type="text" label="Numero de Folio" placeholder="Añade en caso de tener" />
                </div>
                <div class="form-group">
                    <label for="">Experiencias laborales</label>
                {{-- realizar otra clase para este formulario --}}
                <flux:input wire:model="xp_desde" type="date" label="Desde cuando" placeholder="Añade en caso de tener "/>
                <flux:input wire:model="xp_hasta" type="date" label="Hasta cuando" placeholder="Añade en caso de tener "/>
                <flux:input wire:model="xp_cargo" type="text" label="Anterior cargo" placeholder="Añade en caso de tener" />
                <flux:input wire:model="xp_nom_empre" type="text" label="Nombre de la empresa" placeholder="Añade en caso de tener" />
                <flux:input wire:model="motivo" type="text" label="motivo de salida" placeholder="Añade en caso de tener" />
                <flux:input wire:model="xp_folio" type="text" label="Numero de Folio" placeholder="Añade en caso de tener" />
              </div>
                <flux:button type="guardar" variant="primary">Guardar</flux:button>

            </form>
        </div>

    </div>
</div>