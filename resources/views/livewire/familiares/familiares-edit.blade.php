<div>
    <div class="relative mb-6 w-full">
    <flux:heading size="xl" level="1">{{ __('Edita la informacion de Familiares') }}</flux:heading>
    <flux:subheading size="lg" class="mb-6">{{ __('Edita tu informacion en el formulario') }}</flux:subheading>
    <flux:separator variant="subtle" />
    @vite('/resources/css/app.css')
     @vite(['/resources/css/app.css', '/resources/js/app.js'])
    </div>

    <div>

        <a href="{{ route("familiares.index")}}" class="cursor-pointer px-3 py-2 text-xs font-medium text-white bg-green-400">
            Volver

        </a>

        <div class="w-150">
            <form wire:submit="guardar" class="mt-6 space-y-6">
                <flux:input wire:model="nom_par" type="text" label="Nombre de la pareja" placeholder="Añade tu informacion" />
                <flux:input wire:model="dir_par" type="text" label="Direccion de la pareja" placeholder="Añade tu informacion" />
                <flux:input wire:model="nom_hij" type="text" label="Nombre del hijo (en caso de tener)" placeholder="Añade tu informacion" />
                <flux:input wire:model="nom_hij1" type="text" label="Nombre del hijo (en caso de tener)" placeholder="Añade tu informacion" />
                <flux:input wire:model="nom_hij2" type="text" label="Nombre del hijo (en caso de tener)" placeholder="Añade tu informacion" />
                <flux:input wire:model="nom_pad" type="text" label="Nombre del padre (en caso de tener)" placeholder="Añade tu informacion" />
                <flux:input wire:model="nom_mad" type="text" label="Nombre de la madre" placeholder="Añade tu informacion" />
                <flux:input wire:model="dir_pad" type="text" label="Direccion de los familiares(Padres o cercanos)" placeholder="Añade tu informacion espacio obligatorio" />
                             
                <flux:button type="guardar" variant="primary">Guardar</flux:button>

            </form>
        </div>

    </div>
</div>