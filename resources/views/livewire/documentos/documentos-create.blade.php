<div>
    <div class="relative mb-6 w-full">
    <flux:heading size="xl" level="1">{{ __('Llenar Documentos') }}</flux:heading>
    <flux:subheading size="lg" class="mb-6">{{ __('Añade informacion en el formulario') }}</flux:subheading>
    <flux:separator variant="subtle" />
    @vite('/resources/css/app.css')
     @vite(['/resources/css/app.css', '/resources/js/app.js'])
    </div>

    <div>

        <a href="{{ route("documentos.index")}}" class="cursor-pointer px-3 py-2 text-xs font-medium text-white bg-green-400">
            Volver

        </a>

        <div class="w-150">
            <form wire:submit="guardar" class="mt-6 space-y-6">
                <flux:input wire:model="carnet" type="text" label="Carnet" placeholder="Añade tu Cedula de identidad espacio obligatorio" />
                <flux:input wire:model="croquis" type="text" label="Croquis" placeholder="Añade el detalle espacio obligatorio" />
                <flux:input wire:model="titulo" type="text" label="Titulo" placeholder="Añade el detalle espacio obligatorio" />
                <flux:input wire:model="contrato" type="text" label="Contrato" placeholder="Añade el detalle" />
                <flux:input wire:model="libreta" type="text" label="Libreta" placeholder="Añade el detalle" />
                <flux:input wire:model="img_funcion" type="text" label="Funcion" placeholder="Añade el detalle espacio obligatorio" />
                <flux:input wire:model="img_memo" type="text" label="Memorandums" placeholder="Añade el detalle espacio obligatorio" />
                <flux:input wire:model="img_inicial" type="text" label="Memorandums inicial" placeholder="Añade el detalle espacio obligatorio" />
                <flux:input wire:model="img_recurrente" type="text" label="Memorandums recurrente" placeholder="Añade el detalle" />
                <flux:input wire:model="img_otro" type="text" label="Otro(s)" placeholder="Añade el detalle" />

             
                <flux:button type="guardar" variant="primary">Guardar</flux:button>

            </form>
        </div>

    </div>
</div>